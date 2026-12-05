# Knowmax website revamp: theme files (-rev)

This repo holds only the new revamp files for the knowmax.ai WordPress theme. The folders mirror the theme root, and the server copies them into the existing theme on staging. Old theme files are never stored here, so nothing here can overwrite or delete them.

## Naming rule

Every file ends in `-rev`. An update replaces the same file under the same name. Git keeps the history, so there are no `-rev2` or dated copies.

```
header-rev.php                 shared header   (get_header( 'rev' ))
footer-rev.php                 shared footer   (get_footer( 'rev' ))
templates/<page>-rev.php       one per page    (Template Name: <Page> Rev)
PRY/<name>-rev.<ext>           PRY folder beside templates/ (not synced by deploy/pull-rev.sh; set up separately)
assets/css/common-rev.css      shared skeleton: tokens, type, buttons, header, footer
assets/js/common-rev.js        only if ever needed (none today)
assets/svgs/<name>-rev.svg     every SVG, referenced from HTML with <img>
assets/images/<name>-rev.<ext>
assets/videos/<name>-rev.mp4
```

`README.md`, `.gitignore`, `.github/` and `deploy/` are repo-only and are never copied to the server.

## Safeguards

| Where | What it does |
|---|---|
| GitHub Actions: `rev-guard` | Fails any push that contains a theme file not following the `-rev` rule |
| Server: `deploy/pull-rev.sh` | Copies only `-rev` files, never deletes, backs up every file it replaces (outside the theme folder, last 20 runs) |
| Approval | Claude prepares changes. Pratik approves before anything is pushed |
| `functions.php` | Not in this repo. Changes there are made by hand |

## Server setup (one time)

1. The repo is public, so no token is needed on the server, the same as the Phygital and Unifymax setups. If the repo is ever made private, save a read-only token (Contents: Read) to `/etc/knowmax-rev/github-token` with `chmod 600`. The script picks it up automatically.
2. Copy `deploy/pull-rev.sh` to the server, for example `/usr/local/bin/pull-rev.sh`. `REPO` is already set to `raj9680/knowmax-staging`. Set `THEME_DIR` (and `WORK_DIR` if needed) at the top, then run `chmod +x`. Needs only bash, curl, tar and flock. No git.
3. Run it once by hand and check `WORK_DIR/deploy.log`.
4. Add a cron job, every 5 minutes, as the user that owns the theme files:
   `*/5 * * * * /usr/local/bin/pull-rev.sh`

To roll back, revert the commit on GitHub (the next run deploys the earlier version), or copy a file back from `WORK_DIR/backups/<time>/`.

## Current pages

| Template Name | File | Staging URL |
|---|---|---|
| Home Rev | `templates/home-rev.php` | /knowmax/home-rev/ |
| Industry Rev (Banking & Financial Services) | `templates/industry-rev.php` | not published yet |
| Industry Insurance Rev | `templates/industry-insurance-rev.php` | on staging |
| Industry Communications Rev | `templates/industry-communications-rev.php` | not published yet |

Each template carries all of its page CSS in its own `<style>` block. The industry templates share the same layout CSS, copied into each one.

## Old theme CSS

Each template switches off the old theme's Bootstrap 3 and `style.css` for itself, so `functions.php` is never edited. The snippet below was the earlier approach and is no longer needed.

## Earlier functions.php snippet (not needed)

This keeps the old theme CSS off the new templates. Without it, the old `style.css` adds a 76px gap above the new header.

```php
add_action( 'wp_enqueue_scripts', function () {
	if ( is_page_template( array( 'templates/home-rev.php', 'templates/industry-rev.php' ) ) ) {
		wp_dequeue_style( 'knowmax-bootstrap-css' ); // old Bootstrap 3
		wp_dequeue_style( 'knowmax-style' );         // old theme style.css
	}
}, 100 );
```
