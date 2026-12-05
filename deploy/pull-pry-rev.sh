#!/usr/bin/env bash
# Knowmax revamp: pull the PRY folder's -rev files from GitHub into a separate site folder.
# Repo PRY/<path> is copied to TARGET_DIR/<path> (the PRY/ prefix is dropped).
# Safe by design:
#   - copies only files whose names follow the -rev rule (see ALLOW below)
#   - never deletes anything in the theme folder
#   - backs up any file it replaces, outside the theme folder
#   - skips the run if nothing changed on the branch
# Needs: bash, curl, tar, sha256sum (or shasum). No git needed on the server.
set -euo pipefail

# ---- settings (edit these once) -------------------------------------------
REPO="raj9680/knowmax-staging"
BRANCH="main"
TARGET_DIR="/var/www/home/km"                       # where PRY content goes
TOKEN_FILE="/etc/km-pry/github-token"               # only needed if the repo is private (chmod 600)
WORK_DIR="/var/lib/km-pry"                          # outside the web root
KEEP_BACKUPS=20                                     # backup sets to keep
# ---------------------------------------------------------------------------

ALLOW='^(PRY/([a-z0-9._-]+/)*[a-z0-9._-]+-rev\.[a-z0-9]+|PRY/index\.html|PRY/index-1\.html)$'   # index.html (opens at /km/) and index-1.html: the only names without -rev
LOG="$WORK_DIR/deploy.log"
mkdir -p "$WORK_DIR/backups"
exec 9>"$WORK_DIR/.lock"; flock -n 9 || exit 0      # one run at a time
log(){ echo "$(date '+%F %T') $*" >> "$LOG"; }
hash(){ if command -v sha256sum >/dev/null; then sha256sum "$1" | cut -d' ' -f1; else shasum -a 256 "$1" | cut -d' ' -f1; fi; }

AUTH=()
[ -r "$TOKEN_FILE" ] && AUTH=(-H "Authorization: Bearer $(cat "$TOKEN_FILE")")   # public repo: no token needed
API="https://api.github.com/repos/$REPO"
SHA=$(curl -fsS ${AUTH[@]+"${AUTH[@]}"} -H "Accept: application/vnd.github+json" "$API/commits/$BRANCH" | sed -n 's/^  "sha": "\([0-9a-f]\{40\}\)".*/\1/p' | head -1)
[ -n "$SHA" ] || { log "ERROR could not read latest commit"; exit 1; }
[ "$(cat "$WORK_DIR/last-sha" 2>/dev/null)" = "$SHA" ] && exit 0

TMP=$(mktemp -d); trap 'rm -rf "$TMP"' EXIT
curl -fsSL ${AUTH[@]+"${AUTH[@]}"} "$API/tarball/$SHA" -o "$TMP/src.tgz"
mkdir "$TMP/src"; tar -xzf "$TMP/src.tgz" -C "$TMP/src" --strip-components=1

STAMP=$(date '+%Y%m%d-%H%M%S'); BK="$WORK_DIR/backups/$STAMP"
added=0; updated=0; skipped=0; failed=0
cd "$TMP/src"
while IFS= read -r -d '' f; do
  rel="${f#./}"
  case "$rel" in PRY/*) ;; *) continue;; esac          # only the PRY folder
  if ! [[ "$rel" =~ $ALLOW ]]; then log "SKIP (not -rev) $rel"; skipped=$((skipped+1)); continue; fi
  rel="${rel#PRY/}"
  dest="$TARGET_DIR/$rel"
  action=ADD
  if [ -f "$dest" ]; then
    [ "$(hash "$f")" = "$(hash "$dest")" ] && continue
    mkdir -p "$BK/$(dirname "$rel")"; cp -p "$dest" "$BK/$rel"
    action=UPDATE
  fi
  # atomic replace; a failed copy is logged and counted, never reported as done
  if mkdir -p "$(dirname "$dest")" 2>>"$LOG" && cp "$f" "$dest.tmp-rev" 2>>"$LOG" && mv -f "$dest.tmp-rev" "$dest" 2>>"$LOG"; then
    if [ "$action" = UPDATE ]; then updated=$((updated+1)); else added=$((added+1)); fi
    log "$action $rel"
  else
    rm -f "$dest.tmp-rev" 2>/dev/null || true
    failed=$((failed+1)); log "FAIL $rel"
  fi
done < <(find . -type f -print0)

if [ "$failed" -gt 0 ]; then
  log "ERROR $SHA added=$added updated=$updated skipped=$skipped failed=$failed (not marked as deployed; the next run tries again)"
  echo "pull-rev: $failed file(s) failed, see $LOG" >&2
  exit 1
fi
echo "$SHA" > "$WORK_DIR/last-sha"
log "DONE $SHA added=$added updated=$updated skipped=$skipped"
# keep only the newest backup sets
ls -1dt "$WORK_DIR"/backups/*/ 2>/dev/null | tail -n +$((KEEP_BACKUPS+1)) | xargs -r rm -rf || true
