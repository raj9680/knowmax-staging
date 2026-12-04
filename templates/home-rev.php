<?php
/**
 * Template Name: Home Rev
 * Knowmax revamp page template (DRAFT for staging).
 * All page CSS is in the <style> block below.
 * Common skeleton (tokens, type, buttons, header, footer) is in assets/css/common-rev.css.
 */
// Keep the old theme's Bootstrap 3 and style.css off this page (functions.php stays untouched).
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'knowmax-bootstrap-css' );
	wp_dequeue_style( 'knowmax-style' );
}, 100 );
get_header( 'rev' );
$km = esc_url( get_template_directory_uri() . '/assets' );
?>
<style id="home-rev-css">
a{color:var(--ink);text-decoration:none}
a:hover{color:var(--blue)}
.hq{background:#F4F6FB;color:#0B1533;font-family:Geist,Inter,system-ui,sans-serif}
.hq-w{max-width:1240px;margin:0 auto;box-sizing:border-box;padding:clamp(72px,9vw,136px) clamp(20px,4vw,48px);display:flex;flex-direction:column;gap:48px}
.hq-h{display:flex;flex-direction:column;gap:16px}
.hq-h h2{margin:0;font-weight:600;font-size:clamp(32px,4vw,56px);line-height:1.05;letter-spacing:-.035em;text-wrap:balance}
.hq-h h2 span{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;letter-spacing:-.02em}
.hq-h p{margin:0;max-width:680px;font-size:19px;line-height:1.5;color:#46506B}
.hq-g{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 48px;align-items:start}
.hq-c{display:flex;flex-direction:column;min-width:0}
.hq-i{border-top:1px solid #E1E5EF}
.hq-c .hq-i:last-child{border-bottom:1px solid #E1E5EF}
.hq-i summary{list-style:none;cursor:pointer;display:flex;align-items:flex-start;justify-content:space-between;gap:20px;padding:20px 0;font-size:18px;font-weight:600;letter-spacing:-.015em;line-height:1.3;color:#0B1533;transition:color .25s}
.hq-i summary::-webkit-details-marker{display:none}
.hq-i summary:hover{color:#2B4CF0}
.hq-i summary i{flex:none;position:relative;width:26px;height:26px;border-radius:50%;background:#FFFFFF;box-shadow:inset 0 0 0 1px #D5DBEE;transition:background-color .25s}
.hq-i summary i::before,.hq-i summary i::after{content:"";position:absolute;left:50%;top:50%;width:10px;height:1.8px;margin:-.9px 0 0 -5px;border-radius:2px;background:#0B1533;transition:transform .3s,opacity .3s}
.hq-i summary i::after{transform:rotate(90deg)}
.hq-i[open] summary i{background:#0B1533}
.hq-i[open] summary i::before,.hq-i[open] summary i::after{background:#FFFFFF}
.hq-i[open] summary i::after{transform:rotate(0deg);opacity:0}
.hq-i p{margin:-4px 0 0;padding:0 46px 22px 0;font-size:16px;line-height:1.55;color:#46506B}
@media (max-width:860px){
.hq-g{grid-template-columns:minmax(0,1fr)}
.hq-c+.hq-c .hq-i:first-child{border-top:0}
}
@keyframes kpop{0%,3%{opacity:0;transform:translateY(10px)}9%,94%{opacity:1;transform:none}99%,100%{opacity:0;transform:none}}
@keyframes kact{0%{background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF}3%,23%{background:var(--blue-1);box-shadow:0 0 0 2px var(--blue)}26%,100%{background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF}}
@keyframes kblink{0%,100%{opacity:1}50%{opacity:.25}}
.kx-sk{display:block;height:8px;border-radius:4px;background:#DADDE6}
.kx-alert{display:flex;align-items:center;gap:8px 12px;padding:14px 16px;border-radius:14px;background:#F4F6FB;font-size:15px;font-weight:500;animation:kpop 12s ease-out infinite both}
.kx-alert span{flex:1;min-width:0}
.kx-alert b{flex:none;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;letter-spacing:.04em;text-transform:uppercase}
.kx-alert u{flex:none;margin-left:auto;padding:6px 12px;border-radius:999px;background:var(--ink);color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none}
@keyframes gcyc{0%{opacity:0}2%,23%{opacity:1}25%,100%{opacity:0}}
@keyframes kring{0%{transform:translate(-50%,-50%) scale(.7);opacity:.9}100%{transform:translate(-50%,-50%) scale(1.9);opacity:0}}
.kx-pick{position:relative;cursor:pointer}
.kx-pick input{position:absolute;opacity:0;pointer-events:none}
.mono{font-family:'Geist Mono',ui-monospace,monospace}
.vn-c{position:absolute;width:60%;aspect-ratio:1/1;border-radius:50%;mix-blend-mode:multiply;cursor:pointer;transition:background .25s}
.c-know{background:#DFE5FF}
.c-guide{background:#FFE6D8}
.c-learn{background:#D9F4EA}
#venn:not(:has(input:checked)) .c-know,#venn:has(#vk:checked) .c-know{background:var(--blue-4)}
#venn:has(#vg:checked) .c-guide{background:var(--apr-4)}
#venn:has(#vl:checked) .c-learn{background:var(--mint-3)}
.vn-t{display:flex;align-items:center;gap:12px;padding:16px 20px;border-radius:16px;border:1px solid #E1E5EF;font-size:20px;font-weight:600;letter-spacing:-.02em}
.vn-t i{flex:none;width:14px;height:14px;border-radius:50%}
#venn:not(:has(input:checked)) .vn-t.t-k,#venn .vn-t:has(input:checked){border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.vn-p{display:none;flex-direction:column;gap:16px}
#venn:not(:has(input:checked)) .p-k,#venn:has(#vk:checked) .p-k,#venn:has(#vg:checked) .p-g,#venn:has(#vl:checked) .p-l{display:flex}
.vn-p span{padding:8px 14px;border-radius:999px;background:#F4F6FB;font-size:15px;font-weight:500}
.gd-step{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:14px;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF;font-weight:500;animation:kact 12s linear infinite both}
.gd-step b{flex:none;width:28px;height:28px;border-radius:50%;background:var(--ink);color:#FFFFFF;font-size:14px;font-weight:600;display:flex;align-items:center;justify-content:center}
#guide:has(input:checked) .gd-step{animation:none}
#guide .gd-step:has(input:checked){background:var(--blue-1);box-shadow:0 0 0 2px var(--blue)}
.gd-s{position:relative;grid-area:1/1;box-sizing:border-box;padding:18px 16px;display:flex;flex-direction:column;gap:12px;background:#F4F6FB;opacity:0;animation:gcyc 12s linear infinite both}
#guide:has(input:checked) .gd-s{animation:none;opacity:0}
#guide:has(input[value="1"]:checked) .s1,#guide:has(input[value="2"]:checked) .s2,#guide:has(input[value="3"]:checked) .s3,#guide:has(input[value="4"]:checked) .s4{opacity:1}
.ph-h{margin:0;font-size:20px;font-weight:600;letter-spacing:-.02em}
.ph-card{position:relative;box-sizing:border-box;height:128px;padding:16px;border-radius:16px;background:var(--ink);color:#FFFFFF;display:flex;flex-direction:column;justify-content:space-between;font-size:13px}
.ph-list{border-radius:14px;background:#FFFFFF;display:flex;flex-direction:column;font-size:14px;font-weight:500}
.ph-list p{position:relative;margin:0;display:flex;align-items:center;justify-content:space-between;gap:8px;padding:13px 14px;border-top:1px solid #ECEEF3}
.ph-list p:first-child{border-top:0}
.ph-tog{flex:none;width:38px;height:22px;border-radius:11px;background:#C3CBE6;position:relative}
.ph-tog::after{content:"";position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:#FFFFFF}
.ph-tog.on{background:var(--blue)}
.ph-tog.on::after{left:18px}
.ph-btn{margin:0;position:relative;padding:14px;border-radius:14px;background:var(--blue);color:#FFFFFF;font-size:15px;font-weight:600;text-align:center}
.ph-hot{position:absolute;left:50%;top:50%;width:44px;height:44px;border-radius:50%;border:3px solid var(--apr);animation:kring 1.4s ease-out infinite;pointer-events:none}
.ph-tip{position:absolute;z-index:2;padding:6px 10px;border-radius:8px;background:var(--apr);color:var(--ink);font-size:12px;font-weight:600;white-space:nowrap}
.br-l{position:absolute;transform:translate(-50%,-50%);display:flex;flex-direction:column;gap:1px;padding:9px 14px;border-radius:14px;background:#FFFFFF;box-shadow:0 8px 24px rgba(var(--ink-rgb),.14);font-size:15px;font-weight:600;line-height:1.25;white-space:nowrap}
.br-l small{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:500;color:#46506B}
.br-l small i{width:8px;height:8px;border-radius:50%}
@keyframes kq{0%{background:#FFFFFF;color:#46506B}1%,24%{background:var(--ink);color:#FFFFFF}26%,100%{background:#FFFFFF;color:#46506B}}
@keyframes hl1{0%{background-color:transparent}2%,96%{background-color:var(--apr-3)}100%{background-color:transparent}}
@keyframes pop2{0%,25%{opacity:0;transform:translateY(10px)}27%,96%{opacity:1;transform:none}100%{opacity:0;transform:none}}
@keyframes pop3{0%,50%{opacity:0;transform:translateX(16px)}52%,96%{opacity:1;transform:none}100%{opacity:0;transform:none}}
@keyframes pop4{0%,75%{opacity:0;transform:scale(.92)}77%,96%{opacity:1;transform:none}100%{opacity:0;transform:none}}
.sp-st{flex:1 1 150px;padding:11px 16px;border-radius:999px;background:#FFFFFF;font-size:14px;font-weight:600;color:#46506B;text-align:center;animation:kq 16s linear infinite both}
.sp-hl{padding:1px 3px;border-radius:4px;animation:hl1 16s linear infinite both}
.sp-ok{animation:pop4 16s ease-out infinite both}
.au-lock{display:inline-flex;align-items:center;gap:7px;padding:9px 14px;border-radius:12px;background:var(--blue);color:#FFFFFF;font-size:16px;font-weight:600}
.tb-n{position:absolute;box-sizing:border-box;width:13.2%;height:8.2%;padding:0 9px;border-radius:9px;display:flex;align-items:center;font-size:11.5px;font-weight:600;line-height:1.15;background:#FFFFFF;box-shadow:0 0 0 1px #C3CBE6;animation:pop2 16s ease-out infinite both}
.tb-n.ts{background:var(--ink);color:#FFFFFF;box-shadow:none}
.tb-n.tn{background:var(--blue-1);box-shadow:0 0 0 1px var(--blue-4)}
.tb-n.to{background:#E3F6EE;box-shadow:0 0 0 1px var(--mint-3)}
.tb-n.ta{background:var(--apr-1);box-shadow:0 0 0 1px var(--apr-line)}
.tb-z{position:absolute;right:-7px;top:-8px;width:19px;height:19px;border-radius:50%;background:var(--ink);animation:pop3 16s ease-out infinite both}
.tb-z::after{content:"";position:absolute;inset:6px;background:var(--apr-5);transform:rotate(45deg);border-radius:1.5px}
.tb-w{animation:pop2 16s ease-out infinite both}
.dk-s{grid-area:1/1;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr));gap:16px;align-items:start;opacity:0;pointer-events:none;animation:gcyc 16s linear infinite both}
.dk-tab{flex:1 1 90px;padding:9px 12px;border-radius:999px;background:#FFFFFF;font-size:13px;font-weight:600;color:#46506B;text-align:center;animation:kq 16s linear infinite both}
#desk:has(input:checked) .dk-s,#desk:has(input:checked) .dk-tab{animation:none}
#desk:has(input:checked) .dk-s{opacity:0}
#desk:has(input[value="1"]:checked) .k1,#desk:has(input[value="2"]:checked) .k2,#desk:has(input[value="3"]:checked) .k3,#desk:has(input[value="4"]:checked) .k4{opacity:1}
#desk .dk-tab:has(input:checked){background:var(--ink);color:#FFFFFF}
.dk-c{box-sizing:border-box;padding:18px;border-radius:16px;background:#FFFFFF;display:flex;flex-direction:column;gap:12px;min-height:250px}
.dk-o{padding:11px 14px;border-radius:12px;border:1px solid #D5DBEE;font-size:15px;font-weight:600}
.dk-l{margin:0;display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:var(--ink-2);color:#FFFFFF;font-size:13px}
.dk-l b{flex:none;width:96px;font-weight:500;color:var(--blue-4)}
.dk-l i{flex:none;margin-left:auto;width:8px;height:8px;border-radius:50%;background:#7BE3BF}
.dk-l i.w{background:var(--apr-5);animation:kblink 1.1s ease-in-out infinite}
.dk-w{margin:0 0 2px;display:flex;align-items:center;gap:9px;font-size:13px;font-weight:600}
.dk-w i{flex:none;width:28px;height:28px;border-radius:50%;object-fit:cover;display:flex;align-items:center;justify-content:center}
.dk-w small{margin-left:auto;font-size:12px;font-weight:500;color:#46506B}
.dk-b{align-self:flex-start;max-width:92%;padding:10px 14px;border-radius:14px 14px 14px 4px;background:var(--blue-1);font-size:15px;font-weight:500;line-height:1.35}
.dk-b.c{align-self:flex-end;border-radius:14px 14px 4px 14px;background:#F4F6FB}
.dk-n{margin:auto 0 0;display:flex;flex-wrap:wrap;align-items:center;gap:6px 8px;font-size:13px;color:#46506B}
.fx{box-sizing:border-box;padding:14px 18px;border-radius:16px;background:#16224A;display:flex;align-items:flex-start;gap:12px;flex:1 1 280px;font-size:16px;font-weight:600;line-height:1.3}
.fx>i{flex:none;width:38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center}
.fx small{display:inline-block;margin-bottom:4px;padding:2px 9px;border-radius:999px;font-size:11px;letter-spacing:.06em;text-transform:uppercase}
@media (max-width:860px){
.an-g{grid-template-columns:minmax(0,1fr)!important}
}
#guides .gt{padding:10px 18px;border-radius:999px;font-size:15px;font-weight:600;color:#46506B}
#guides:not(:has(input[name="gtab"]:checked)) .gt.g1,#guides .gt:has(input:checked){background:var(--ink);color:#FFFFFF}
#guides #guide2{display:none}
#guides:has(#gt2:checked) #guide{display:none!important}
#guides:has(#gt2:checked) #guide2{display:flex}
#guide2:has(input:checked) .gd-step{animation:none}
#guide2 .gd-step:has(input:checked){background:var(--blue-1);box-shadow:0 0 0 2px var(--blue)}
#guide2:has(input:checked) .gd-s{animation:none;opacity:0}
#guide2:has(input[value="1"]:checked) .e1,#guide2:has(input[value="2"]:checked) .e2,#guide2:has(input[value="3"]:checked) .e3,#guide2:has(input[value="4"]:checked) .e4{opacity:1}
.gw{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:40px 72px}
.fd-k{flex:1 1 280px;box-sizing:border-box;padding:26px;border-radius:24px;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF;display:flex;flex-direction:column;gap:4px}
.fd-r{margin:0;display:flex;gap:12px;padding:14px 0;border-top:1px solid #DADDE6;font-size:16px;font-weight:500;line-height:1.3}
.fd-r img[src$=".svg"]{flex:none;margin-top:1px}
.fd-r span{display:flex;flex-direction:column;gap:2px}
.fd-r small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#46506B}
@keyframes pgs{0%,7%{background:var(--apr)}8%,100%{background:#E9C9B8}}
.pb-pg{aspect-ratio:3/4;border-radius:3px;background:#E9C9B8;animation:pgs 7s linear infinite both}
.gx{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,300px);gap:32px 48px;align-items:center}
.gx .gw{gap:32px 40px}
.gx #guide2>div:first-child{flex-basis:300px!important}
.gx #guide2>div:last-child{flex-basis:340px!important}
.gx-c{margin:0;box-sizing:border-box;padding:18px;border-radius:20px;background:#FFFFFF;display:flex;flex-direction:column;gap:10px;font-size:14.5px;color:#46506B;line-height:1.35}
.gx-c b{font-size:17px;font-weight:600;letter-spacing:-.02em;line-height:1.2;color:var(--ink)}
.gx-c span.r{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.gx-c span.r u{text-decoration:none;padding:5px 10px;border-radius:999px;background:#F4F6FB;font-size:13px;font-weight:600;color:var(--ink)}
@media (max-width:1000px){
.gx{grid-template-columns:minmax(0,1fr)}
}
.fd-wave{position:absolute;left:0;bottom:calc(100% - 1px);display:block;width:100%;height:22px}
.as-r{display:flex;flex-direction:column;gap:12px;padding:16px;border-radius:16px;background:#F4F6FB}
.as-h{margin:0;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--blue-d)}
.as-l{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr));gap:12px 16px}
.as-g{margin:0;display:flex;flex-direction:column;gap:6px}
.as-g small{font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#46506B}
.as-g span{display:flex;flex-wrap:wrap;gap:5px}
.as-g u{text-decoration:none;padding:5px 9px;border-radius:999px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE;font-size:12.5px;font-weight:600;color:var(--ink)}
.gd-how{margin:0;display:flex;flex-direction:column;gap:6px;font-size:14.5px;color:#46506B;line-height:1.35}
.gd-how b{font-size:17px;font-weight:600;letter-spacing:-.01em;line-height:1.2;color:var(--ink)}
@keyframes gov{0%,74%{box-shadow:0 0 0 1px #D5DBEE}77%,96%{box-shadow:0 0 0 2px var(--blue),0 24px 60px rgba(var(--blue-rgb),.16)}100%{box-shadow:0 0 0 1px #D5DBEE}}
.sp-gov{animation:gov 16s linear infinite both}
.gv-s{margin:0;box-sizing:border-box;padding:16px;border-radius:16px;background:#F4F6FB;display:flex;flex-direction:column;gap:4px;font-size:14px;color:#46506B;line-height:1.35}
.gv-s span{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.gv-s img:not([src$=".svg"]),.gv-s span>i{width:36px;height:36px;border-radius:50%;object-fit:cover}
.gv-s b{font-size:16px;font-weight:600;color:var(--ink)}
.gv-k{margin:0;padding:14px 16px 0 0;display:flex;flex-direction:column;gap:3px;font-size:16px;font-weight:600;line-height:1.25}
.gv-k small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#46506B}
.px{width:100%;display:flex;flex-direction:column;align-items:center;gap:18px}
.px-v{display:none;width:100%;justify-content:center}
.px .v3{display:flex}
.dk{width:100%;max-width:980px;border-radius:22px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE,0 30px 70px rgba(var(--ink-rgb),.14);overflow:hidden}
.dk-n{margin:0;display:flex;gap:12px;align-items:flex-start;padding:11px 13px;border-radius:12px;background:#FFFFFF;box-shadow:inset 3px 0 0 #D45A39,0 6px 16px rgba(161,43,27,.08);font-size:13px;line-height:1.35;color:#46506B;animation:dkin 8s ease-out infinite both}
@keyframes dkin{0%{opacity:0;transform:translateX(24px)}6%,90%{opacity:1;transform:none}100%{opacity:0}}
@keyframes hsch{0%,40%,70%,100%{box-shadow:0 0 0 1px #E1E5EF,0 12px 28px rgba(var(--ink-rgb),.07)}48%,58%{box-shadow:0 0 0 2.5px var(--mint),0 14px 32px rgba(var(--mint-rgb),.22)}}
.hx-r{position:absolute;opacity:0;pointer-events:none}
.hx-app{width:min(100%,620px);border-radius:20px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE,0 30px 70px rgba(var(--ink-rgb),.14);overflow:hidden}
.hx-bar{display:flex;align-items:center;gap:6px;padding:10px 14px;background:#F4F6FB;border-bottom:1px solid #E1E5EF}
.hx-bar i{width:9px;height:9px;border-radius:50%;background:#D5DBEE}
.hx-bar span{margin-left:10px;display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600}
.hx-body{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr)}
.hx-doc{padding:18px;display:flex;flex-direction:column;gap:10px;border-right:1px solid #E1E5EF}
.hx-meta{margin:0;display:flex;flex-wrap:wrap;gap:6px}
.hx-meta span{padding:3px 9px;border-radius:999px;background:#F4F6FB;font-size:11.5px;font-weight:600;color:#46506B}
.hx-meta .ok{background:#E3F6EE;color:#0B6B4F}
.hx-doc h4{margin:2px 0 4px;font-size:19px;font-weight:600;letter-spacing:-.02em;line-height:1.2}
.hx-flow{display:flex;flex-wrap:wrap;align-items:center;gap:5px}
.hx-flow span{padding:6px 9px;border-radius:9px;background:var(--blue-1);font-size:12px;font-weight:600;color:var(--blue-d)}
.hx-flow span.on{background:var(--blue);color:#FFFFFF;animation:kblink 1.6s ease-in-out infinite}
.hx-flow em{font-style:normal;color:#9AA9E0;font-size:12px}
.hx-doc .sk{display:block;height:7px;border-radius:4px;background:#E4E7EF}
.hx-trail{margin:4px 0 0;display:flex;flex-direction:column;gap:6px;padding-top:10px;border-top:1px solid #E1E5EF}
.hx-trail small,.hx-live>small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#7A839C}
.hx-trail span{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600}
.hx-trail i{width:8px;height:8px;border-radius:50%}
.hx-live{padding:18px 16px;background:#FBFCFE;display:flex;flex-direction:column;gap:10px}
.hx-live ul{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px}
.hx-live li{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:12px;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF;animation:hsch 6s ease-in-out infinite}
.hx-live li:nth-child(2){animation-delay:.2s}
.hx-live li:nth-child(3){animation-delay:.4s}
.hx-live li:nth-child(4){animation-delay:.6s}
.hx-live li b{display:block;font-size:13.5px;font-weight:600}
.hx-live li small{display:block;font-size:11.5px;color:#5B6582}
.hx-live>p{margin:auto 0 0;padding:12px;border-radius:12px;background:var(--ink);color:#FFFFFF;font-size:15px;font-weight:600;line-height:1.25}
@media (max-width:560px){
.hx-body{grid-template-columns:minmax(0,1fr)}
.hx-doc{border-right:none;border-bottom:1px solid #E1E5EF}
}
.ki{display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr) auto minmax(0,1fr);gap:10px;align-items:stretch}
.ki-s{margin:0;display:flex;align-items:flex-start;gap:12px;padding:16px;border-radius:18px;background:#F4F6FB;font-size:14px;line-height:1.35;color:#46506B}
.ki-s i{flex:none;width:44px;height:44px;border-radius:13px;display:flex;align-items:center;justify-content:center}
.ki-s small{display:block;font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#7A839C}
.ki-s b{display:block;margin:1px 0 3px;font-size:18px;font-weight:600;letter-spacing:-.02em;color:var(--ink)}
.ki-ar{align-self:center;font-size:20px;color:#9AA9E0}
@media (max-width:860px){
.ki{grid-template-columns:minmax(0,1fr)}
.ki-ar{justify-self:center;rotate:90deg}
}
.tr-band{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(150px,100%),1fr));gap:1px;border-radius:24px;overflow:hidden;background:#E1E5EF;box-shadow:0 0 0 1px #E1E5EF}
.tr-seal{margin:0;display:flex;flex-direction:column;align-items:center;gap:4px;padding:26px 10px 22px;background:#FFFFFF;text-align:center;font-size:16px;font-weight:600;line-height:1.2}
.tr-seal img[src$=".svg"]{margin-bottom:8px}
.tr-seal small{font-size:12.5px;font-weight:500;color:#46506B}
.tr-c{box-sizing:border-box;min-width:0;padding:clamp(20px,2.4vw,28px);border-radius:24px;background:#FFFFFF;display:flex;flex-direction:column;gap:16px}
.tr-c h3{margin:0;font-size:21px;font-weight:600;letter-spacing:-.02em;line-height:1.2}
.tr-c>p{margin:-8px 0 0;font-size:15px;color:#46506B}
.tr-v{flex:1;box-sizing:border-box;min-height:176px;padding:16px;border-radius:16px;background:#F4F6FB;display:flex;flex-direction:column;justify-content:center;gap:8px;font-size:13px;font-weight:500}
.tr-reg{flex:1 1 120px;box-sizing:border-box;padding:12px;border-radius:14px;border:1.5px dashed #9AA9E0;display:flex;flex-direction:column;gap:7px}
.tr-reg b{font-size:11.5px;font-weight:600;letter-spacing:.08em;text-transform:uppercase}
.tr-reg span{display:flex;align-items:center;gap:8px;padding:7px 9px;border-radius:8px;background:#FFFFFF}
.tr-reg span i{flex:none;width:7px;height:7px;border-radius:50%;background:var(--mint)}
.tr-reg span u{flex:1;height:5px;border-radius:3px;background:#DADDE6;text-decoration:none}
.tr-m{display:grid;grid-template-columns:minmax(96px,1.5fr) repeat(4,minmax(0,1fr));align-items:center;gap:0 6px;font-size:13px}
.tr-m>*{padding:7px 0;border-top:1px solid #E1E5EF;text-align:center}
.tr-m>b{text-align:left;font-weight:600}
.tr-m>small{border-top:0;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#46506B}
.tr-m i{justify-self:center;display:block;width:10px;height:10px;margin:0 auto;border-radius:50%;background:var(--blue)}
.tr-m i.o{background:transparent;box-shadow:inset 0 0 0 1.5px #C3CBE6}
.tr-log{margin:0;display:flex;gap:12px;padding:8px 12px;border-radius:9px;background:#FFFFFF;font-size:12.5px;line-height:1.3}
.tr-log b{flex:none;font-weight:400;color:#46506B}
.tr-log u{flex:none;width:74px;text-decoration:none;font-weight:500;color:var(--blue-d)}
.pr-g{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:14px}
.pr-m{margin:0;box-sizing:border-box;padding:clamp(22px,2.6vw,30px);border-radius:24px;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF;display:flex;flex-direction:column;gap:10px;font-size:15px;color:#46506B;line-height:1.4}
.pr-m em{font-style:normal;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--ink)}
.pr-m b{font-size:clamp(40px,4vw,54px);font-weight:600;letter-spacing:-.045em;line-height:1;color:var(--ink)}
.pr-m b span{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;letter-spacing:-.02em;color:var(--blue)}
.pr-m small{font-size:12.5px;font-weight:500;color:#46506B}
.pr-m{--pp:clamp(22px,2.6vw,30px);overflow:hidden;padding-top:0!important;transition:box-shadow .3s,transform .3s}
.pr-m:hover{transform:translateY(-3px);box-shadow:0 0 0 1px #D5DBEE,0 18px 40px rgba(var(--ink-rgb),.10)}
.pr-ph{position:relative;display:block;height:176px;margin:0 calc(var(--pp)*-1) 10px;overflow:hidden;background:var(--blue-1)}
.pr-ph img:not([src$=".svg"]){display:block;width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.7,.2,1)}
.pr-m:hover .pr-ph img:not([src$=".svg"]){transform:scale(1.05)}
.pr-ph::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(var(--ink-rgb),0) 45%,rgba(var(--ink-rgb),.55) 100%)}
.pr-m .pr-ph em{position:absolute;z-index:1;left:var(--pp);bottom:14px;padding:6px 11px;border-radius:999px;background:rgba(255,255,255,.94);font-size:11px;letter-spacing:.08em;color:var(--ink)}
.pr-tag{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase}
.pr-tag.r{background:var(--blue-1);color:var(--blue-d)}
.pr-tag.c{background:#E3F6EE;color:#0B6B4F}
.pr-chip{margin:0;align-self:center;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:8px 14px;padding:12px 20px;border-radius:999px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE,0 12px 30px rgba(var(--ink-rgb),.07);font-size:15px;font-weight:500;color:#46506B}
.pr-chip b{font-size:22px;font-weight:600;letter-spacing:-.03em;color:var(--ink)}
.pr-chip u{text-decoration:none;padding:4px 10px;border-radius:999px;background:#E3F6EE;color:#0B6B4F;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase}
@keyframes stc{0%{box-shadow:0 0 0 1px #D5DBEE;transform:none}2%,30%{box-shadow:0 0 0 2px var(--blue),0 28px 60px rgba(var(--blue-rgb),.18);transform:translateY(-10px)}33.3%,100%{box-shadow:0 0 0 1px #D5DBEE;transform:none}}
@keyframes stdot{0%,30%{left:16.6%}33.3%,63.3%{left:50%}66.6%,96.6%{left:83.3%}100%{left:16.6%}}
@keyframes stfill{0%,2%{transform:scaleX(0)}12%,100%{transform:scaleX(1)}}
@keyframes stkc{0%{background:transparent}2%,30%{background:var(--blue-1)}33.3%,100%{background:transparent}}
.st-ax i{position:relative}
.st-dot{position:absolute;top:50%;width:18px;height:18px;margin:-9px 0 0 -9px;border-radius:50%;background:#FFFFFF;box-shadow:0 0 0 4px var(--blue),0 6px 16px rgba(var(--blue-rgb),.4);animation:stdot 12s ease-in-out infinite}
.st-k span i{transform-origin:left center;animation:stfill 12s cubic-bezier(.2,.7,.2,1) infinite both}
.st-kc{border-radius:14px;padding:8px 10px;margin:-8px -10px!important;animation:stkc 12s linear infinite both}
.st-ax{display:flex;align-items:center;gap:14px;font-size:13px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#46506B}
.st-ax i{flex:1;height:6px;border-radius:3px;background:linear-gradient(90deg,var(--apr-3),#9AA9E0 50%,var(--blue))}
.st-g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;align-items:end}
.st-c{box-sizing:border-box;min-width:0;border-radius:24px;background:#FFFFFF;display:flex;flex-direction:column;overflow:hidden;animation:stc 12s linear infinite both}
.st-b{padding:22px 22px 18px;display:flex;flex-direction:column;gap:14px;flex:1}
.st-n{margin:0;display:flex;align-items:center;gap:10px;font-size:24px;font-weight:600;letter-spacing:-.025em}
.st-n em{font-style:normal;flex:none;width:30px;height:30px;border-radius:50%;background:var(--blue-1);color:var(--blue-d);font-size:14px;display:flex;align-items:center;justify-content:center}
.st-r{margin:0;display:flex;flex-direction:column;gap:3px;padding-top:12px;border-top:1px solid #E1E5EF;font-size:16px;font-weight:600;line-height:1.3}
.st-r small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#46506B}
.st-w{align-self:flex-start;display:inline-flex;align-items:center;gap:7px;padding:5px 11px 5px 8px;border-radius:999px;font-size:14.5px;font-weight:600}
.st-k{padding:16px 22px 18px;background:var(--ink);color:#FFFFFF;display:flex;flex-direction:column;gap:8px}
.st-k small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--blue-4)}
.st-k b{font-size:22px;font-weight:600;letter-spacing:-.02em}
.st-k span{height:6px;border-radius:3px;background:#2A3A75}
.st-k span i{display:block;height:100%;border-radius:3px;background:var(--blue-4)}
.st-km{box-sizing:border-box;border-radius:24px;background:#FFFFFF;box-shadow:0 0 0 2px var(--blue);padding:18px 22px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 16px;align-items:center}
.st-km p{margin:0;font-size:15px;color:#46506B;line-height:1.35}
.st-km p b{display:block;font-size:16px;font-weight:600;color:var(--ink)}
@media (max-width:860px){
.st-g,.st-km{grid-template-columns:minmax(0,1fr)}
.st-c{min-height:0!important}
}
.v6-top{max-width:1360px;margin:0 auto;box-sizing:border-box;padding:8px clamp(12px,2vw,24px) 0}
.v6h{position:relative;overflow:hidden;border-radius:36px;min-height:clamp(620px,78vh,760px);display:flex;align-items:center;background:var(--ink)}
.v6h-vid{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:30% 30%}
.v6h-ov{position:absolute;inset:0;background:linear-gradient(90deg,rgba(var(--ink-rgb),.92) 0%,rgba(var(--ink-rgb),.72) 38%,rgba(var(--ink-rgb),.25) 70%,rgba(var(--ink-rgb),.1) 100%),linear-gradient(0deg,rgba(var(--ink-rgb),.35),transparent 40%)}
.v6h-in{position:relative;z-index:2;width:100%;max-width:1240px;margin:0 auto;box-sizing:border-box;padding:clamp(40px,6vw,80px) clamp(20px,4vw,56px);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:40px}
.v6h-app{position:relative;flex:0 1 560px;min-width:0;animation:v6float 7s ease-in-out infinite}
.v6h-app .hx-app{width:100%;box-shadow:0 40px 90px rgba(0,0,0,.35)}
.v6-chip{margin:0;position:absolute;display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:14px;background:#FFFFFF;box-shadow:0 18px 40px rgba(var(--ink-rgb),.25);font-size:13px;font-weight:600;color:var(--ink)}
.v6-chip i{width:10px;height:10px;border-radius:50%;background:var(--mint);box-shadow:0 0 0 4px rgba(var(--mint-rgb),.25)}
@keyframes v6float{0%,100%{translate:0 0}50%{translate:0 -10px}}
.v6g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.v6c{position:relative;margin:0;overflow:hidden;border-radius:28px;aspect-ratio:3/4;background:var(--ink)}
.v6c video{position:absolute;left:0;top:-8%;width:100%;height:116%;object-fit:cover}
.v6c-sh{position:absolute;inset:0;background:linear-gradient(180deg,rgba(var(--ink-rgb),.55) 0%,transparent 34%,transparent 55%,rgba(var(--ink-rgb),.75) 100%)}
.v6c figcaption{position:absolute;left:22px;top:20px;right:22px;color:#FFFFFF;display:flex;flex-direction:column;gap:2px}
.v6c figcaption small{font-size:12.5px;color:var(--blue-2)}
.v6c figcaption b{font-size:22px;font-weight:600;letter-spacing:-.025em}
.v6c-ui{margin:0;position:absolute;left:18px;right:18px;bottom:18px;display:flex;flex-direction:column;gap:6px;padding:12px;border-radius:16px;background:rgba(255,255,255,.94);backdrop-filter:blur(6px);box-shadow:0 16px 36px rgba(0,0,0,.25)}
.v6c-k{font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#7A839C}
@media (max-width:900px){
.v6g{grid-template-columns:minmax(0,1fr)}
.v6c{aspect-ratio:4/3}
.v6h-app{flex-basis:100%}
.v6-chip{left:12px!important}
}
@supports (animation-timeline: view()){
:where(section:not(#top)) > div > *:not(.sp-gov){animation:v6up linear both;animation-timeline:view();animation-range:entry 0% entry 70%}
.v6g > .v6c{animation:v6card linear both;animation-timeline:view();animation-range:entry 0% cover 35%}
.v6g > .v6c:nth-child(2){animation-range:entry 8% cover 40%}
.v6g > .v6c:nth-child(3){animation-range:entry 16% cover 45%}
.v6c video{animation:v6par linear both;animation-timeline:view();animation-range:cover}
.v6h-vid{animation:v6zoom linear both;animation-timeline:scroll(root);animation-range:0 700px}
.v6h-in > div:first-child{animation:v6fade linear both;animation-timeline:scroll(root);animation-range:0 600px}
}
@keyframes v6up{from{opacity:0;translate:0 56px}to{opacity:1;translate:0 0}}
@keyframes v6card{from{opacity:0;translate:0 80px;scale:.94}to{opacity:1;translate:0 0;scale:1}}
@keyframes v6par{from{translate:0 -6%}to{translate:0 6%}}
@keyframes v6zoom{from{scale:1}to{scale:1.12}}
@keyframes v6fade{from{opacity:1;translate:0 0}to{opacity:.2;translate:0 -60px}}
.v7-eb{margin:0;align-self:flex-start;display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:rgba(255,255,255,.14);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);box-shadow:inset 0 0 0 1px rgba(255,255,255,.3);color:#FFFFFF;font-size:14px;font-weight:600;letter-spacing:.02em}
.v7-eb img[src$=".svg"]{flex:none;display:block}
.v7-hl{background:linear-gradient(transparent 82%,rgba(var(--apr-rgb),.85) 82%,rgba(var(--apr-rgb),.85) 90%,transparent 90%);padding:0 .06em;margin:0 -.06em;-webkit-box-decoration-break:clone;box-decoration-break:clone}
.v6c img:not([src$=".svg"]){position:absolute;left:0;top:-8%;width:100%;height:116%;object-fit:cover;animation:v6par linear both;animation-timeline:view();animation-range:cover}
.v7w{width:100%;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,330px),1fr));gap:18px}
.v7c{box-sizing:border-box;min-width:0;padding:clamp(20px,2.2vw,28px);border-radius:28px;background:#FFFFFF;display:flex;flex-direction:column;gap:12px;transition:transform .35s var(--ease),box-shadow .35s}
.v7c:hover{transform:translateY(-4px);box-shadow:0 22px 50px rgba(var(--ink-rgb),.12)}
.v7c-h{margin:0;display:flex;align-items:center;gap:12px;font-size:21px;font-weight:600;letter-spacing:-.02em}
.v7c-h i{flex:none;width:46px;height:46px;border-radius:50%;object-fit:cover;display:flex;align-items:center;justify-content:center}
.v7c-h small{display:block;font-size:12px;font-weight:500;letter-spacing:0;color:#46506B}
.v7c-r{margin:0;box-sizing:border-box;padding:14px 16px;border-radius:18px;display:grid;grid-template-columns:minmax(0,1fr) 128px;align-items:center;gap:6px 14px;font-size:14px;line-height:1.3;color:#46506B}
.v7c-r small{grid-column:1/-1;font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--ink)}
.v7c-r b{display:block;font-size:19px;font-weight:600;letter-spacing:-.02em;line-height:1.15;color:var(--ink);margin-bottom:2px}
.v7c-r.bad{background:var(--apr-1)}
.v7c-r.good{background:var(--blue-1);box-shadow:0 0 0 2px var(--blue)}
.v7c-r.good small{color:var(--blue-d)}
.v7c-v{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:5px;min-height:72px}
.v7c-ar{align-self:center;width:28px;height:28px;border-radius:50%;background:var(--ink);color:#fff;display:flex;align-items:center;justify-content:center;font-size:15px;line-height:1;rotate:90deg}
.v7c-f{margin:2px 0 0;font-size:16px;font-weight:600;letter-spacing:-.01em}
.v7m{margin:0;width:100%;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:8px 10px;font-size:14px;font-weight:600;color:#46506B}
.v7m span{padding:8px 14px;border-radius:999px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE}
.v7m b{font-weight:600;color:var(--ink);margin-right:4px}
.v7c-bub{padding:7px 11px;border-radius:12px 12px 12px 4px;background:#FFFFFF;box-shadow:0 0 0 1px var(--apr-line);font-size:12.5px;font-weight:600;color:var(--ink)}
.v7c-chip{display:flex;align-items:center;gap:7px;padding:8px 12px;border-radius:12px;background:var(--blue);color:#fff;font-size:12.5px;font-weight:600;line-height:1.2;box-shadow:0 8px 20px rgba(var(--blue-rgb),.3)}
.v7c-chip i{flex:none;width:7px;height:7px;border-radius:50%;background:#fff;animation:kblink 1.2s ease-in-out infinite}
.br-w{position:relative}
.br-l{transition:box-shadow .4s ease}
.br-l:hover{box-shadow:0 0 0 1.5px currentColor,0 10px 26px rgba(var(--ink-rgb),.16)}
.br-cap{position:relative;margin:4px 0 0;width:min(100%,560px);min-height:46px;display:grid;font-size:14.5px;line-height:1.4;color:#46506B;text-align:center}
.br-cap>span{grid-area:1/1;opacity:0;transform:translateY(4px);transition:opacity .35s ease,transform .35s ease}
.br-cap>span b{font-weight:600;color:var(--ink)}
.br-cap>.c0{opacity:1;transform:none;color:#7A839C;font-size:13px}
#brain:has(.br-h:hover,.br-l:hover,.br-d:hover) .br-cap>.c0{opacity:0}
#brain:has(.hm:hover,.bm:hover,.dm:hover) .br-cap>.cm,#brain:has(.hj:hover,.bj:hover,.dj:hover) .br-cap>.cj,#brain:has(.hl:hover,.bl2:hover,.dl:hover) .br-cap>.cl,#brain:has(.hc:hover,.bc:hover,.dc:hover) .br-cap>.cc{opacity:1;transform:none}
.br-d{margin:0;transition:background-color .35s ease}
#brain:has(.hm:hover,.bm:hover) .dm,#brain:has(.hj:hover,.bj:hover) .dj,#brain:has(.hl:hover,.bl2:hover) .dl,#brain:has(.hc:hover,.bc:hover) .dc,.br-d:hover{background:#F4F6FB}
.vn-c{transition:background .25s,transform .45s var(--ease),filter .3s}
.vn-c:hover{transform:scale(1.035)}
.c-know:hover{background:var(--blue-4)}
.c-guide:hover{background:var(--apr-4)}
.c-learn:hover{background:var(--mint-3)}
#venn:has(.vn-c:hover) .vn-c:not(:hover){filter:saturate(.7) opacity(.85)}
.vn-t{transition:transform .3s var(--ease),box-shadow .3s}
.vn-t:hover{transform:translateX(6px)}
#venn:has(.c-know:hover) .vn-t.t-k,#venn:has(.c-guide:hover) .vn-t:nth-child(2),#venn:has(.c-learn:hover) .vn-t:nth-child(3){transform:translateX(6px);box-shadow:0 0 0 1px var(--ink)}
.tbc{container:tbc/inline-size;background:#FBFCFE;background-image:radial-gradient(#D5DBEE 1px,transparent 1px);background-size:18px 18px;overflow:hidden}
.tbc .tb-n{font-size:clamp(8px,1.28cqw,13px);padding:0 .7em;border-radius:.8em}
.tbc .tb-n.ts,.tbc .tb-n.tq{font-weight:600}
.tbc .tb-n.ts{box-shadow:0 8px 18px rgba(var(--ink-rgb),.18)}
.tbc .tb-n{transition:box-shadow .25s,transform .25s var(--ease)}
.tbc .tb-n:hover{transform:scale(1.07);z-index:2;box-shadow:0 0 0 1.5px var(--blue),0 10px 22px rgba(var(--ink-rgb),.2)}
.tb-alt{display:none;flex-direction:column;gap:8px;padding:16px}
.tb-alt p{margin:0;display:flex;flex-direction:column;gap:3px;padding:12px 14px;border-radius:14px;font-size:14px;font-weight:600;line-height:1.3;color:var(--ink)}
.tb-alt small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#46506B}
@container tbc (max-width:620px){
.tb-tree{display:none!important}
.tb-alt{display:flex}
}
.tb-lg{margin:0;display:flex;flex-wrap:wrap;align-items:center;gap:8px 16px;padding:12px 18px;border-top:1px solid #E1E5EF;background:#FFFFFF;font-size:12.5px;font-weight:500;color:#46506B}
.tb-lg span{display:inline-flex;align-items:center;gap:7px}
.tb-lg i{width:14px;height:14px;border-radius:5px;box-shadow:0 0 0 1px #C3CBE6;background:#FFFFFF}
.tb-lg i.ts{background:var(--ink);box-shadow:none}
.tb-lg i.tn{background:var(--blue-1);box-shadow:0 0 0 1px var(--blue-4)}
.tb-lg i.to{background:var(--mint-0);box-shadow:0 0 0 1px var(--mint-3)}
.tb-lg i.ta{background:var(--apr-1);box-shadow:0 0 0 1px var(--apr-line)}
.tb-lg i.tz{position:relative;width:15px;height:15px;border-radius:50%;background:var(--ink);box-shadow:none}
.tb-lg i.tz::after{content:"";position:absolute;inset:5px;background:var(--apr-5);transform:rotate(45deg);border-radius:1px}
@property --rot{syntax:'<angle>';inherits:true;initial-value:0deg}
@keyframes whs{to{--rot:360deg}}
#integrations{position:relative;overflow:hidden;height:clamp(600px,64vw,780px);border-top:1px solid #E1E5EF;background:linear-gradient(#FFFFFF,var(--blue-1))}
.wh{--rot:0deg;--w:clamp(600px,90vw,1200px);position:absolute;left:50%;top:70px;width:var(--w);height:var(--w);margin-left:calc(var(--w) / -2);border-radius:50%;border:2px dashed var(--blue-4);animation:whs 140s linear infinite}
.wh::before{content:"";position:absolute;inset:9%;border-radius:50%;border:1.5px dashed var(--blue-2)}
#integrations:hover .wh{animation-play-state:paused}
.wh-i{position:absolute;left:50%;top:50%;width:0;height:0;transform:rotate(calc(var(--a) + var(--rot))) translateY(calc(var(--w) / -2))}
.wh-i span{position:absolute;left:0;top:0;transform:translate(-50%,-50%) rotate(calc(-1 * (var(--a) + var(--rot))));display:inline-flex;align-items:center;gap:10px;padding:8px 18px 8px 9px;border-radius:999px;background:#FFFFFF;border:1px solid #E1E5EF;box-shadow:0 10px 26px rgba(var(--ink-rgb),.10);font-size:15px;font-weight:600;white-space:nowrap;transition:box-shadow .25s,border-color .25s,scale .25s var(--ease)}
.wh-i span:hover{scale:1.1;border-color:var(--blue);box-shadow:0 14px 32px rgba(var(--ink-rgb),.2)}
.wh-i span i{flex:none;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-style:normal;font-size:14px;font-weight:600;color:#fff;box-sizing:border-box}
.wh-t{position:absolute;left:50%;top:clamp(200px,23vw,290px);transform:translateX(-50%);width:min(640px,calc(100% - 40px));display:flex;flex-direction:column;align-items:center;gap:18px;text-align:center}
.wh-t p{margin:0;max-width:540px;color:#46506B}
.wh-core{display:inline-flex;align-items:center;gap:10px;padding:10px 18px 10px 12px;border-radius:999px;background:var(--ink);color:#FFFFFF!important;font-size:15px;font-weight:600}
.wh-list{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;font-size:13px;font-weight:600}
.wh-list span{padding:7px 13px;border-radius:999px;background:var(--blue-1);color:var(--blue-d)}
@media (prefers-reduced-motion:reduce){
.wh{animation:none}
}
#integrations .wh-i,#integrations .wh-t>*{animation:none!important}
@media (max-width:700px){
#integrations{height:auto;display:flex;flex-direction:column;gap:24px;padding:56px 16px}
.wh{position:static;order:2;width:auto;height:auto;margin:0;border:0;border-radius:0;animation:none;display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.wh::before{display:none}
.wh-i{position:static;width:auto;height:auto;transform:none}
.wh-i span{position:static;transform:none;font-size:14px}
.wh-t{position:static;transform:none;width:auto;margin:0 auto}
}
.ev-src{display:flex;flex-wrap:wrap;align-items:stretch;justify-content:center;gap:12px;margin-bottom:-28px}
.ev-q{margin:0;display:flex;flex-direction:column;justify-content:center;gap:2px;padding:14px 20px;border-radius:18px;background:#F4F6FB;font-size:18px;font-weight:600;letter-spacing:-.015em}
.ev-q small,.ev-one small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#7A839C}
.ev-one{margin:0;display:flex;align-items:center;gap:14px;padding:14px 16px 14px 18px;border-radius:18px;background:var(--ink);color:#FFFFFF;font-size:18px;font-weight:600;letter-spacing:-.015em;box-shadow:0 18px 40px rgba(var(--blue-rgb),.26)}
.ev-one span{display:flex;flex-direction:column;gap:2px}
.ev-one small{color:var(--blue-4)}
.ev-one em,.ev-a em{font-style:normal;flex:none;padding:4px 9px;border-radius:8px;background:var(--apr);color:var(--ink);font-size:12px;font-weight:600}
.ev-wire{display:block;width:100%;height:56px;margin:0 0 -40px}
.ev-a{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 10px 9px 13px;border-radius:12px;background:var(--blue);color:#FFFFFF;font-size:14px;font-weight:600;line-height:1.25}
.ev-a em{background:#FFFFFF;color:var(--blue-d)}
.ev-tally{margin:0;display:flex;flex-wrap:wrap;justify-content:center;gap:10px 40px;font-size:16px;color:#46506B}
.ev-tally span{display:flex;align-items:baseline;gap:10px}
.ev-tally b{font-size:clamp(36px,3.6vw,48px);font-weight:600;letter-spacing:-.04em;color:var(--ink)}
@media (max-width:760px){
.ev-wire{display:none}
.ev-src{margin-bottom:0}
.v6g{grid-template-columns:minmax(0,1fr)}
}
.dx{display:flex;flex-direction:column;gap:16px}
.dx-rule{margin:0;display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.25fr);border-radius:18px;overflow:hidden;font-size:clamp(18px,1.9vw,24px);font-weight:600;letter-spacing:-.02em}
.dx-rule span{display:flex;align-items:center;gap:10px;padding:16px 22px}
.dx-rule small{font-size:14px;font-weight:500;letter-spacing:0;opacity:.75}
.dx-rule .g{background:var(--apr-1);color:#7A5A48}
.dx-rule .d{background:var(--blue);color:#FFFFFF;font-size:clamp(22px,2.4vw,30px)}
.dx-g{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.25fr);gap:16px;align-items:stretch}
@media (max-width:860px){
.dx-rule,.dx-g{grid-template-columns:minmax(0,1fr)}
}
.dx-a,.dx-b{box-sizing:border-box;padding:clamp(18px,2.2vw,26px);border-radius:24px;display:flex;flex-direction:column;gap:10px}
.dx-a{background:#F4F6FB}
.dx-b{background:var(--ink);color:#FFFFFF;box-shadow:0 0 0 2px var(--blue),0 26px 60px rgba(var(--blue-rgb),.3)}
.dx-k{margin:0 0 4px;display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#46506B}
.dx-b .dx-k{color:var(--blue-4)}
.dx-row{margin:0;display:grid;grid-template-columns:52px minmax(0,1fr) auto;align-items:center;gap:10px;padding:11px 12px;border-radius:14px;background:#FFFFFF;font-size:15.5px;font-weight:500}
.dx-b .dx-row{background:rgba(255,255,255,.07)}
.dx-row small{font-size:12px;color:#7A839C}
.dx-b .dx-row small{color:var(--blue-4)}
.dx-row i{font-style:normal;display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:8px;font-size:13px;font-weight:600;white-space:nowrap}
.dx-row i.v1{background:#E3F6EE;color:#0B6B4F}
.dx-row i.v2{background:#FFF1D6;color:#8A5A00}
.dx-row i.v3{background:#FCE4E0;color:#A12B1B}
.dx-row i.ok{background:var(--apr);color:var(--ink)}
.dx-trace{margin:4px 0 0;display:flex;flex-direction:column;gap:3px;padding:10px 12px;border-radius:12px;border:1px dashed rgba(255,255,255,.25);font-size:14px;color:var(--blue-3)}
.dx-trace small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--blue-4)}
.dx-trace b{color:#FFFFFF;font-weight:600}
.dx-res{margin:auto 0 0;padding-top:8px;display:flex;align-items:center;gap:10px;font-size:15.5px;font-weight:600}
@keyframes dxlock{0%,8%{box-shadow:0 0 0 0 rgba(var(--apr-rgb),.0)}14%{box-shadow:0 0 0 6px rgba(var(--apr-rgb),.35)}24%,100%{box-shadow:0 0 0 0 rgba(var(--apr-rgb),0)}}
.dx-b .dx-row i.ok{animation:dxlock 6s ease-out infinite}
.dx-b .dx-row:nth-of-type(3) i.ok{animation-delay:.5s}
.dx-b .dx-row:nth-of-type(4) i.ok{animation-delay:1s}
.st-c{animation:none!important;box-shadow:0 0 0 1px #D5DBEE}
.st-kc{animation:none!important}
.st-dot{animation-duration:18s}
.cq{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4vw,56px);align-items:center;padding:clamp(24px,3.6vw,52px);border-radius:32px;background:var(--ink);color:#FFFFFF}
.cq::before{content:"";position:absolute;right:-10%;bottom:-40%;width:70%;aspect-ratio:1;border-radius:50%;background:radial-gradient(rgba(var(--blue-rgb),.55),transparent 65%);pointer-events:none;animation:cqglow 12s ease-in-out infinite}
@media (max-width:900px){
.cq{grid-template-columns:minmax(0,1fr)}
}
.cq-l,.cq-r{position:relative;min-width:0}
.cq-l{display:flex;flex-direction:column;gap:16px}
.cq-eb{margin:0;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--apr)}
.cq-h{margin:0;font-size:clamp(28px,3.3vw,44px);font-weight:600;letter-spacing:-.035em;line-height:1.05}
.cq-h span{display:block;font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;color:var(--blue-3)}
.cq-sub{margin:0;max-width:440px;font-size:16px;color:var(--blue-3)}
.cq-sw{align-self:flex-start;display:inline-flex;gap:2px;padding:4px;border-radius:999px;background:rgba(255,255,255,.1)}
.cq-sw label{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 16px;border-radius:999px;font-size:14px;font-weight:600;color:var(--blue-3);cursor:pointer}
.cq-sw label img[src$=".svg"]{width:20px;height:19px}
.cq-list{margin:4px 0 0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;font-size:15.5px;color:var(--blue-3)}
.cq-list li{padding-left:18px;position:relative}
.cq-list li::before{content:"";position:absolute;left:0;top:.55em;width:8px;height:8px;border-radius:50%;background:var(--mint)}
.cq-list b{color:#FFFFFF;font-weight:600}
.cq-win{position:relative;z-index:2;border-radius:22px;background:#FFFFFF;color:var(--ink);overflow:hidden;box-shadow:0 30px 70px rgba(0,0,0,.35)}
.cq-bar{margin:0;display:flex;align-items:center;gap:6px;padding:11px 16px;background:#F4F6FB;border-bottom:1px solid #E1E5EF;font-size:13px;font-weight:600}
.cq-bar i{width:9px;height:9px;border-radius:50%;background:#D5DBEE}
.cq-bar span{margin-left:8px}
.cq-body{padding:18px;display:grid;gap:12px;min-height:290px;align-content:start}
.cq-u{justify-self:end;max-width:86%;padding:10px 15px;border-radius:16px 16px 4px 16px;background:#F4F6FB;font-size:15px}
.cq-st{grid-row:2;grid-column:1;display:flex;flex-direction:column;gap:12px}
.cq-ai{align-self:flex-start;max-width:92%;padding:11px 15px;border-radius:16px 16px 16px 4px;font-size:15.5px;font-weight:600;line-height:1.35}
.cq-ai.g{background:#E4E7EF;color:#5B6582;border:1.5px dashed #9AA3BA}
.cq-ai.k{background:var(--blue);color:#FFFFFF;box-shadow:0 10px 26px rgba(var(--blue-rgb),.35)}
.cq-tags,.cq-acts{margin:0;display:flex;flex-wrap:wrap;gap:6px}
.cq-tags span{padding:5px 10px;border-radius:999px;font-size:12.5px;font-weight:600}
.cq-tags .bad{background:#FCE4E0;color:#A12B1B}
.cq-tags .src{background:var(--blue-1);color:var(--blue-d)}
.cq-acts span{display:inline-flex;align-items:center;gap:6px;padding:7px 11px;border-radius:10px;background:#E3F6EE;color:#0B6B4F;font-size:13px;font-weight:600}
.cq-acts img[src$=".svg"]{width:15px;height:15px}
.cq-out{margin:4px 0 0;padding-top:12px;border-top:1px solid #E1E5EF;display:flex;align-items:center;gap:9px;font-size:15px;font-weight:600}
.cq-km{position:relative;z-index:1;margin:-14px 22px 0;display:flex;align-items:center;gap:12px;padding:24px 18px 14px;border-radius:0 0 18px 18px;background:var(--blue);color:#FFFFFF;font-size:13.5px;box-shadow:0 18px 40px rgba(var(--blue-rgb),.45)}
.cq-km span{display:flex;flex-direction:column}
.cq-km b{font-size:15px;font-weight:600}
@keyframes cq0{0%,44%{opacity:1;visibility:visible}50%,94%{opacity:0;visibility:hidden}100%{opacity:1;visibility:visible}}
@keyframes cq1{0%,44%{opacity:0;visibility:hidden}50%,94%{opacity:1;visibility:visible}100%{opacity:0;visibility:hidden}}
@keyframes cqk{0%,44%{transform:translateY(-100%);opacity:0}52%,94%{transform:none;opacity:1}100%{transform:translateY(-100%);opacity:0}}
@keyframes cql0{0%,44%{background:#FFFFFF;color:var(--ink)}50%,94%{background:transparent;color:var(--blue-3)}100%{background:#FFFFFF;color:var(--ink)}}
@keyframes cql1{0%,44%{background:transparent;color:var(--blue-3)}50%,94%{background:var(--apr);color:var(--ink)}100%{background:transparent;color:var(--blue-3)}}
@keyframes cqglow{0%,44%{opacity:.15}50%,94%{opacity:1}100%{opacity:.15}}
.cq .s0{animation:cq0 12s ease-in-out infinite both}
.cq .s1{animation:cq1 12s ease-in-out infinite both}
.cq .cq-km{animation:cqk 12s ease-in-out infinite both}
.cq .o0{animation:cql0 12s ease-in-out infinite both}
.cq .o1{animation:cql1 12s ease-in-out infinite both}
.cq:has(input:checked) .s0,.cq:has(input:checked) .s1,.cq:has(input:checked) .cq-km,.cq:has(input:checked) .o0,.cq:has(input:checked) .o1,.cq:has(input:checked)::before{animation:none}
.cq:has(#cq0:checked) .s1,.cq:has(#cq1:checked) .s0{opacity:0;visibility:hidden}
.cq:has(#cq0:checked) .cq-km{opacity:0;transform:translateY(-100%)}
.cq:has(#cq0:checked)::before{opacity:.15}
.cq:has(#cq0:checked) .o0{background:#FFFFFF;color:var(--ink)}
.cq:has(#cq1:checked) .o1{background:var(--apr);color:var(--ink)}
@media (prefers-reduced-motion:reduce){
.cq .s0{opacity:0}
.cq .s1{opacity:1;visibility:visible}
}
#sop,#sop *{cursor:url(<?php echo $km; ?>/svgs/cursor-hand-rev.svg) 3 2,auto}
.wh-i span.lgo{padding:12px 20px;min-height:58px;box-sizing:border-box;border-radius:18px;justify-content:center}
.wh-i span.lgo img:not([src$=".svg"]){display:block;width:auto;max-width:150px;object-fit:contain}
@media (max-width:520px){
.cq-sw label{padding:0 12px;white-space:nowrap;font-size:13px}
.cq-body{min-height:0}
.wh-i span.lgo{min-height:48px;padding:9px 14px}
.wh-i span.lgo img:not([src$=".svg"]){max-height:30px}
}
@media (prefers-reduced-motion:reduce){
.kmx *{animation:none!important}
}
.kmx.kdk{color:#FFFFFF!important}
.kmi{display:block;overflow:visible}
section[id]{scroll-margin-top:96px}
.v7-hgrp{display:flex;flex-direction:column;gap:14px}
.v7-sub{margin:0;font-size:clamp(24px,2.3vw,34px);font-weight:600;letter-spacing:-.03em;line-height:1.15;color:#FFFFFF;text-wrap:balance}
.sx{width:100%;max-width:1120px;display:flex;flex-direction:column;align-items:center;gap:16px}
.sx-v{display:none;width:100%}
.sx-wrap{box-sizing:border-box;width:100%;padding:clamp(22px,3.2vw,44px);border-radius:32px;background:#F4F6FB;display:flex;flex-direction:column;align-items:center;gap:18px}
.tm{border-top:1px solid #E1E5EF;background:#FFFFFF}
.tm-in{max-width:1240px;margin:0 auto;box-sizing:border-box;padding:clamp(64px,7vw,104px) clamp(20px,4vw,48px);display:flex;flex-direction:column;gap:clamp(28px,3vw,40px)}
.tm-hd{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px 40px}
.tm-hd h2{margin:0;max-width:740px;font-weight:600;font-size:clamp(32px,4vw,56px);line-height:1.05;letter-spacing:-.035em;text-wrap:balance}
.tm-hd h2 span{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;letter-spacing:-.02em}
.tm-hd p{margin:0;max-width:360px;font-size:17px;color:#46506B}
.tm-lg{overflow:hidden;padding:4px 0;-webkit-mask-image:linear-gradient(90deg,transparent,#000 10%,#000 90%,transparent);mask-image:linear-gradient(90deg,transparent,#000 10%,#000 90%,transparent)}
.tm-lgt{display:flex;align-items:center;width:max-content;animation:tmm 55s linear infinite}
.tm-lg:hover .tm-lgt{animation-play-state:paused}
.tm-lgt img:not([src$=".svg"]){display:block;flex:none;margin-right:64px;opacity:.5;transition:opacity .3s}
.tm-lgt img:not([src$=".svg"]):hover{opacity:.9}
@keyframes tmm{to{transform:translateX(-50%)}}
.tm-car{display:flex;flex-direction:column;gap:20px}
.tm-vp{container-type:inline-size;overflow:hidden;padding:6px 0 10px}
.tm-tr{display:flex;gap:14px;width:max-content;transition:transform .8s cubic-bezier(.65,0,.25,1)}
.tm-car:has(#tmc2:checked) .tm-tr{transform:translateX(calc((100cqw - 3098px) / 2))}
.tm-car:has(#tmc3:checked) .tm-tr{transform:translateX(calc(100cqw - 3098px))}
.tm-c{position:relative;flex:none;box-sizing:border-box;height:360px;border-radius:24px;overflow:hidden;padding:26px;display:flex;flex-direction:column;transition:transform .35s var(--ease),box-shadow .35s}
.tm-c:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(var(--ink-rgb),.12)}
.tm-c>*{position:relative;z-index:1}
.tm-qt{margin:auto 0 0;font-size:clamp(21px,1.9vw,26px);font-weight:600;letter-spacing:-.025em;line-height:1.2;text-wrap:balance}
.tm-who{margin-top:18px;display:flex;align-items:center;gap:12px}
.tm-who p{margin:0;display:flex;flex-direction:column;line-height:1.3}
.tm-who b{font-size:15.5px;font-weight:600}
.tm-who span{font-size:13.5px;color:#46506B}
.tm-mt{margin:0;display:flex;flex-direction:column;align-items:flex-end;text-align:right;font-size:12.5px;color:#46506B}
.tm-mt b{font-size:24px;font-weight:600;letter-spacing:-.03em;color:var(--ink)}
.tm-c.lg{width:250px;background:#F4F6FB;justify-content:flex-end}
.tm-c.lg>img:not([src$=".svg"]){display:block;max-width:170px;max-height:46px;width:auto;height:auto;object-fit:contain;object-position:left bottom}
.tm-ar{position:absolute!important;top:20px;right:20px;width:44px;height:44px;border-radius:50%;background:#FFFFFF;color:var(--ink);display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 1px #E1E5EF;transition:background-color .25s,color .25s}
.tm-ar:hover{background:var(--ink);color:#FFFFFF}
.tm-c.ph{width:480px;background:var(--ink);color:#FFFFFF}
.tm-c.ph>img:not([src$=".svg"]).tm-bg{position:absolute;z-index:0;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s var(--ease)}
.tm-c.ph:hover>img:not([src$=".svg"]).tm-bg{transform:scale(1.04)}
.tm-c.ph::after{content:"";position:absolute;inset:0;z-index:0;background:linear-gradient(180deg,rgba(var(--ink-rgb),.25) 0%,rgba(var(--ink-rgb),.1) 35%,rgba(var(--ink-rgb),.82) 100%)}
.tm-c.ph .tm-who span,.tm-c.dk .tm-who span{color:rgba(255,255,255,.75)}
.tm-c.dk{width:420px;background:radial-gradient(80% 60% at 100% 0%,rgba(var(--blue-rgb),.55),transparent 70%),var(--ink);color:#FFFFFF}
.tm-c.ph .tm-mt{color:rgba(255,255,255,.78)}
.tm-c.ph .tm-mt b{color:#FFFFFF}
.tm-tag{align-self:flex-start;padding:5px 11px;border-radius:999px;background:rgba(255,255,255,.16);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);font-size:11.5px;font-weight:600;letter-spacing:.04em;color:#FFFFFF}
.tm-nav{display:flex;justify-content:center;gap:10px}
.tm-a{display:none;width:48px;height:48px;border-radius:50%;background:#F4F6FB;box-shadow:0 0 0 1px #E1E5EF;color:var(--ink);align-items:center;justify-content:center;cursor:pointer;transition:background-color .25s,color .25s}
.tm-a:hover{background:var(--ink);color:#FFFFFF}
.tm-a.off{opacity:.35;cursor:default}
.tm-a.off:hover{background:#F4F6FB;color:var(--ink)}
.tm-car:has(#tmc1:checked) .tm-a.s1,.tm-car:has(#tmc2:checked) .tm-a.s2,.tm-car:has(#tmc3:checked) .tm-a.s3{display:flex}
@media (max-width:760px){
.tm-vp{overflow-x:auto;scroll-snap-type:x mandatory}
.tm-tr{transform:none!important}
.tm-c{scroll-snap-align:start}
.tm-c.ph,.tm-c.dk{width:84vw}
.tm-c.lg{width:60vw}
.tm-nav{display:none}
}
.tm-c.ph.dp{width:620px}
.tm-c.ph.dp>img:not([src$=".svg"]).tm-bg{object-position:0 0;transform:scale(1.15);transform-origin:0 0}
.tm-c.ph.dp:hover>img:not([src$=".svg"]).tm-bg{transform:scale(1.19)}
.tm-c.ph.dp::after{background:linear-gradient(90deg,rgba(var(--ink-rgb),.9) 0%,rgba(var(--ink-rgb),.74) 34%,rgba(var(--ink-rgb),.12) 62%,rgba(var(--ink-rgb),0) 78%),linear-gradient(0deg,rgba(var(--ink-rgb),.6),rgba(var(--ink-rgb),0) 42%)}
.tm-dpl{display:block;align-self:flex-start;height:34px;width:auto}
.tm-c.dp .tm-qt{max-width:330px}
.tm-c.dp .tm-mt{padding:8px 12px;border-radius:14px;background:rgba(255,255,255,.14);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);box-shadow:inset 0 0 0 1px rgba(255,255,255,.28)}
@media (max-width:760px){
.tm-c.ph.dp{width:88vw}
.tm-c.ph.dp>img:not([src$=".svg"]).tm-bg{transform:none;object-position:60% 0}
.tm-c.ph.dp::after{background:linear-gradient(180deg,rgba(var(--ink-rgb),.3) 0%,rgba(var(--ink-rgb),.2) 30%,rgba(var(--ink-rgb),.88) 100%)}
.tm-c.dp .tm-qt{max-width:none}
.tm-c.dp .tm-mt{display:none}
}
.dg2{width:100%;max-width:1160px;display:grid;grid-template-columns:minmax(0,300px) 56px minmax(0,1fr);border-radius:32px;overflow:hidden;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF,0 30px 70px rgba(var(--ink-rgb),.1)}
.dg2-v{position:relative;min-height:620px;background:var(--ink)}
.dg2-svg{position:absolute;inset:0;width:100%;height:100%;display:block}
.dg2-g{position:relative;background:linear-gradient(#FFFFFF 0,#FFFFFF 124px,var(--blue-1) 124px,color-mix(in srgb,var(--ink) 10%,var(--blue-1)) 100%);border-left:1px solid #E1E5EF;border-right:1px solid #E1E5EF}
.dg2-sk{position:absolute;left:0;right:0;top:124px;bottom:0}
.dg2-sk u{position:absolute;right:0;width:12px;height:1px;background:#9AA9E0}
.dg2-sk u.m{width:24px;height:1.5px;background:var(--blue-d)}
.dg2-ind{position:absolute;left:8px;width:12px;height:12px;margin-top:-6px;border-radius:50%;background:var(--apr);box-shadow:0 0 0 4px rgba(var(--apr-rgb),.25);animation:dg2i 10s linear infinite}
@keyframes dg2i{0%{top:124px;opacity:0}3%{opacity:1}95%{opacity:1}100%{top:100%;opacity:0}}
.dg2-rows{min-width:0;display:flex;flex-direction:column}
.dg2-top{margin:0;box-sizing:border-box;height:124px;display:flex;flex-direction:column;justify-content:center;gap:2px;padding:0 clamp(18px,3vw,36px);background:linear-gradient(#FFFFFF,color-mix(in srgb,var(--blue) 8%,#fff))}
.dg2-top small{font-size:11px;font-weight:600;letter-spacing:.09em;text-transform:uppercase;color:#7A839C}
.dg2-top b{font-size:clamp(26px,3vw,40px);font-weight:600;letter-spacing:-.035em;line-height:1.05;color:#A12B1B}
.dg2-top span{font-size:15px;color:#46506B}
.dg2-l{margin:0;padding:0;list-style:none;flex:1;display:flex;flex-direction:column}
.dg2-l li{position:relative;box-sizing:border-box;flex:1 0 62px;display:grid;grid-template-columns:40px minmax(170px,.9fr) minmax(0,1.5fr);align-items:center;gap:14px;padding:0 clamp(16px,2.6vw,32px);background:color-mix(in srgb,var(--ink) var(--d),var(--blue-1));color:var(--ink);animation:dg2r 10s linear infinite both}
.dg2-l li.s{background:color-mix(in srgb,var(--apr) var(--d),#fff)}
.dg2-l li.k{color:#FFFFFF}
.dg2-l li::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--apr);transform:scaleY(0)}
.dg2-l li i{position:absolute;right:14px;top:6px;font-style:normal;font-size:10px;font-weight:600;letter-spacing:.09em;text-transform:uppercase;opacity:.6}
.dg2-l li em{font-style:normal;font-family:'Geist Mono',monospace;font-size:13px;opacity:.75}
.dg2-l li b{font-size:clamp(15px,1.5vw,18px);font-weight:600;letter-spacing:-.02em;line-height:1.2}
.dg2-l li span{font-size:14px;line-height:1.35;opacity:.85}
@keyframes dg2r{0%{filter:none}2%{filter:brightness(1.12)}10%{filter:none}100%{filter:none}}
.dg2-l li{animation-name:dg2r}
.dg2-l li::before{animation:dg2b 10s linear infinite both;animation-delay:inherit}
@keyframes dg2b{0%{transform:scaleY(0)}1.5%,9%{transform:scaleY(1)}12%,100%{transform:scaleY(0)}}
@media (max-width:900px){
.dg2{grid-template-columns:minmax(0,1fr)}
.dg2-v,.dg2-g{display:none}
.dg2-l li{grid-template-columns:32px minmax(0,1fr);padding-top:12px;padding-bottom:12px}
.dg2-l li span{grid-column:2}
.dg2-l li i{display:none}
}
#proof .pr-ph{height:132px}
#proof .pr-m{gap:8px}
#proof .pr-m small{margin-top:auto;padding-top:6px}
@media (prefers-reduced-motion:reduce){
.kmx *{transition:none!important;animation:none!important}
}
.hov-w{position:relative;z-index:2;flex:0 1 600px;min-width:0;display:flex;justify-content:center}
.hov{display:none;width:100%;justify-content:center}
.k7 .hov.o1{display:flex}
.hov.o1>.v6h-app{flex:none;width:100%}
@media (max-width:900px){
.hov-w{flex-basis:100%}
}
.dg2{grid-template-columns:minmax(0,1fr) 56px minmax(0,1.05fr)}
.dg2-v{min-height:640px;overflow:hidden}
.dg2 .dg2-svg{inset:0 auto auto 50%;width:600px;height:640px;translate:-50% 0}
.dg2-top{height:150px}
.dg2-g{background:linear-gradient(#FFFFFF 0,#FFFFFF 150px,var(--blue-1) 150px,color-mix(in srgb,var(--ink) 10%,var(--blue-1)) 100%)}
.dg2-sk{top:150px}
.dg2-ind{animation-name:dg2i2}
@keyframes dg2i2{0%{top:150px;opacity:0}3%{opacity:1}95%{opacity:1}100%{top:100%;opacity:0}}
.dg2-l li{grid-template-columns:34px minmax(0,1fr);row-gap:2px;padding-top:10px;padding-bottom:10px}
.dg2-l li span{grid-column:2}
.iso{width:100%;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);align-items:center;gap:clamp(16px,3vw,40px)}
.iso-svg{display:block;width:100%;max-width:520px;height:auto;margin:0 auto;overflow:visible}
.iso-lg{display:flex;flex-direction:column;gap:12px}
.iso-k{margin:0;box-sizing:border-box;padding:16px 18px;border-radius:18px;background:#FFFFFF;box-shadow:0 0 0 1px #E1E5EF;display:flex;flex-direction:column;gap:3px;font-size:14.5px;line-height:1.4;color:#46506B}
.iso-k small{display:flex;align-items:center;gap:6px;font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#5B6582}
.iso-k small i{flex:none;width:10px;height:10px;border-radius:3px}
.iso-k.r small i{background:#FFFFFF;box-shadow:inset 0 0 0 2px var(--apr)}
.iso-k.f small i{border-radius:50%}
.iso-k.f small i.m{background:var(--mint)}
.iso-k.f small i.b{background:var(--blue);margin-left:-3px}
.iso-k b{font-size:18px;font-weight:600;letter-spacing:-.02em;line-height:1.2;color:var(--ink)}
.iso-k.o{background:var(--ink);color:var(--blue-3);box-shadow:0 18px 40px rgba(var(--ink-rgb),.18)}
.iso-k.o small{color:var(--blue-4)}
.iso-k.o small i{background:linear-gradient(90deg,var(--mint) 50%,var(--blue) 50%)}
.iso-k.o b{color:#FFFFFF}
@media (max-width:860px){
.iso{grid-template-columns:minmax(0,1fr)}
}
.dg2-v{min-height:662px}
.dg2 .dg2-svg{height:662px}
.dg2-l{flex:none}
.dg2-l li{flex:0 0 64px;height:64px}
.dg2-l li span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.k7 .v6-top{max-width:none;padding:0}
.k7 .v6h{border-radius:0;min-height:clamp(660px,88vh,880px)}
.k7 .v6h-in{max-width:1480px;padding-left:clamp(20px,5vw,80px);padding-right:clamp(20px,5vw,80px)}
.sx .sx-v.v9{display:block}
.sx-fin{width:100%;max-width:1120px;display:flex;flex-direction:column;gap:18px}
.sx-fin>.sx-wrap{margin-top:14px}
.k7 .x-hm-1{flex:1 1 420px;gap:28px}
.k7 .x-hm-2{flex:none}
.k7 .x-hm-3{max-width:520px;font-size:clamp(17px, 1.4vw, 20px);color:var(--blue-2)}
.k7 .x-hm-4{gap:12px 24px}
.k7 .x-hm-5{min-height:52px;padding:0 26px;background:#FFFFFF;color:var(--ink);font-size:16px}
.k7 .x-hm-6{gap:10px;min-height:52px;font-size:16px}
.k7 .x-hm-7{font-size:18px}
.k7 .x-hm-8{width:92%}
.k7 .x-hm-9{width:80%}
.k7 .x-hm-10{width:66%}
.k7 .x-hm-11{background:var(--apr)}
.k7 .x-hm-12{background:var(--blue)}
.k7 .x-hm-13{background:var(--mint)}
.k7 .x-hm-14{left:756px;top:554px}
.k7 .x-hm-15{background:#F4F6FB}
.k7 .x-hm-16{box-sizing:border-box}
.k7 .x-hm-17{gap:22px}
.k7 .x-hm-18{max-width:900px}
.k7 .x-hm-19{max-width:700px;font-size:19px;color:#46506B;text-wrap:balance}
.k7 .x-hm-20{top:0.0%}
.k7 .x-hm-21{top:2.5%}
.k7 .x-hm-22{top:5.0%}
.k7 .x-hm-23{top:7.5%}
.k7 .x-hm-24{top:10.0%}
.k7 .x-hm-25{top:12.5%}
.k7 .x-hm-26{top:15.0%}
.k7 .x-hm-27{top:17.5%}
.k7 .x-hm-28{top:20.0%}
.k7 .x-hm-29{top:22.5%}
.k7 .x-hm-30{top:25.0%}
.k7 .x-hm-31{top:27.5%}
.k7 .x-hm-32{top:30.0%}
.k7 .x-hm-33{top:32.5%}
.k7 .x-hm-34{top:35.0%}
.k7 .x-hm-35{top:37.5%}
.k7 .x-hm-36{top:40.0%}
.k7 .x-hm-37{top:42.5%}
.k7 .x-hm-38{top:45.0%}
.k7 .x-hm-39{top:47.5%}
.k7 .x-hm-40{top:50.0%}
.k7 .x-hm-41{top:52.5%}
.k7 .x-hm-42{top:55.0%}
.k7 .x-hm-43{top:57.5%}
.k7 .x-hm-44{top:60.0%}
.k7 .x-hm-45{top:62.5%}
.k7 .x-hm-46{top:65.0%}
.k7 .x-hm-47{top:67.5%}
.k7 .x-hm-48{top:70.0%}
.k7 .x-hm-49{top:72.5%}
.k7 .x-hm-50{top:75.0%}
.k7 .x-hm-51{top:77.5%}
.k7 .x-hm-52{top:80.0%}
.k7 .x-hm-53{top:82.5%}
.k7 .x-hm-54{top:85.0%}
.k7 .x-hm-55{top:87.5%}
.k7 .x-hm-56{top:90.0%}
.k7 .x-hm-57{top:92.5%}
.k7 .x-hm-58{top:95.0%}
.k7 .x-hm-59{top:97.5%}
.k7 .x-hm-60{top:100.0%}
.k7 .x-hm-61{--d:12%;animation-delay:0.0s}
.k7 .x-hm-62{--d:23%;animation-delay:1.25s}
.k7 .x-hm-63{--d:34%;animation-delay:2.5s}
.k7 .x-hm-64{--d:45%;animation-delay:3.75s}
.k7 .x-hm-65{--d:56%;animation-delay:5.0s}
.k7 .x-hm-66{--d:67%;animation-delay:6.25s}
.k7 .x-hm-67{--d:78%;animation-delay:7.5s}
.k7 .x-hm-68{--d:89%;animation-delay:8.75s}
.k7 .x-hm-69{margin:8px 0 -16px;font-size:13px;letter-spacing:0.08em;color:var(--blue)}
.k7 .x-hm-70{width:112px;grid-template-columns:repeat(7, minmax(0, 1fr))}
.k7 .x-hm-71{animation-delay:-7.0s}
.k7 .x-hm-72{animation-delay:-6.5s}
.k7 .x-hm-73{animation-delay:-6.0s}
.k7 .x-hm-74{animation-delay:-5.5s}
.k7 .x-hm-75{animation-delay:-5.0s}
.k7 .x-hm-76{animation-delay:-4.5s}
.k7 .x-hm-77{animation-delay:-4.0s}
.k7 .x-hm-78{animation-delay:-3.5s}
.k7 .x-hm-79{animation-delay:-3.0s}
.k7 .x-hm-80{animation-delay:-2.5s}
.k7 .x-hm-81{animation-delay:-2.0s}
.k7 .x-hm-82{animation-delay:-1.5s}
.k7 .x-hm-83{animation-delay:-1.0s}
.k7 .x-hm-84{animation-delay:-0.5s}
.k7 .x-hm-85{rotate:-4deg}
.k7 .x-hm-86{rotate:3deg}
.k7 .x-hm-87{rotate:-2deg}
.k7 .x-hm-88{border-radius:14px 14px 14px 4px}
.k7 .x-hm-89{rotate:-3deg}
.k7 .x-hm-90{max-width:1240px;box-sizing:border-box;padding:clamp(72px, 9vw, 136px) clamp(20px, 4vw, 48px) 0}
.k7 .x-hm-91{gap:40px}
.k7 .x-hm-92{max-width:820px}
.k7 .x-hm-93{margin:-16px 0 0;max-width:640px;font-size:19px;color:#46506B}
.k7 .x-hm-94{object-position:58% 30%}
.k7 .x-hm-95{box-sizing:border-box;gap:48px 64px}
.k7 .x-hm-96{flex:1 1 400px;gap:28px}
.k7 .x-hm-97{max-width:460px;color:#46506B}
.k7 .x-hm-98{font-size:16px;line-height:1.25}
.k7 .x-hm-99{gap:2px;padding:12px 14px;border-radius:16px;background:var(--blue-1)}
.k7 .x-hm-100{font-size:11px;letter-spacing:0.08em;color:var(--blue-d)}
.k7 .x-hm-101{font-size:20px;color:#9AA3BA}
.k7 .x-hm-102{gap:2px;padding:12px 14px;border-radius:16px;background:#E4E7EF}
.k7 .x-hm-103{font-size:11px;letter-spacing:0.08em;color:#46506B}
.k7 .x-hm-104{gap:2px;padding:12px 14px;border-radius:16px;background:var(--ink)}
.k7 .x-hm-105{font-size:11px;letter-spacing:0.08em;color:var(--blue-4)}
.k7 .x-hm-106{gap:14px;padding:12px 0;border-top:1px solid #E1E5EF;font-size:17px}
.k7 .x-hm-107{flex:none;width:11px;height:11px;background:var(--ink)}
.k7 .x-hm-108{flex:none;width:96px}
.k7 .x-hm-109{color:#46506B}
.k7 .x-hm-110{flex:none;width:11px;height:11px;background:var(--blue)}
.k7 .x-hm-111{flex:none;width:11px;height:11px;background:var(--apr)}
.k7 .x-hm-112{gap:14px;padding:12px 0;border-top:1px solid #E1E5EF;border-bottom:1px solid #E1E5EF;font-size:17px}
.k7 .x-hm-113{flex:none;width:11px;height:11px;background:var(--mint)}
.k7 .x-hm-114{flex:1.15 1 460px;min-width:0}
.k7 .x-hm-115{width:min(100%, 620px)}
.k7 .x-hm-116{height:auto}
.k7 .x-hm-117{left:53%;top:16%}
.k7 .x-hm-118{left:15%;top:30%}
.k7 .x-hm-119{left:87%;top:36%}
.k7 .x-hm-120{left:86%;top:80%}
.k7 .x-hm-121{background:var(--ink)}
.k7 .x-hm-122{left:47%;transform:translate(-50%, -50%);gap:10px;padding:12px 20px;background:var(--ink);font-size:21px;letter-spacing:-0.03em;box-shadow:0 16px 40px rgba(var(--ink-rgb), 0.3)}
.k7 .x-hm-123{font-size:30px}
.k7 .x-hm-124{width:min(100%, 560px);height:auto;margin-top:-6px}
.k7 .x-hm-125{width:min(100%, 560px);grid-template-columns:repeat(4, minmax(0, 1fr));gap:10px;font-size:14px;line-height:1.25}
.k7 .x-hm-126{padding:12px 6px;border-radius:14px;background:var(--blue-1)}
.k7 .x-hm-127{padding:12px 6px;border-radius:14px;background:var(--apr-1)}
.k7 .x-hm-128{margin:18px 0 0;gap:6px 24px;font-size:14px;color:#46506B}
.k7 .x-hm-129{flex:none;width:9px;height:9px;background:var(--ink)}
.k7 .x-hm-130{color:var(--ink)}
.k7 .x-hm-131{flex:none;width:9px;height:9px;background:var(--blue)}
.k7 .x-hm-132{max-width:1240px;box-sizing:border-box;padding:0 clamp(20px, 4vw, 48px) clamp(72px, 9vw, 120px);gap:28px}
.k7 .x-hm-133{font-size:clamp(24px, 2.8vw, 36px);letter-spacing:-0.03em;line-height:1.1}
.k7 .x-hm-134{font-family:'Instrument Serif', Georgia, serif}
.k7 .x-hm-135{object-position:center 25%}
.k7 .x-hm-136{object-position:center 18%}
.k7 .x-hm-137{object-position:center 40%}
.k7 .x-hm-138{object-position:center 12%}
.k7 .x-hm-139{box-sizing:border-box;gap:56px}
.k7 .x-hm-140{gap:20px 64px}
.k7 .x-hm-141{flex:1 1 520px}
.k7 .x-hm-142{flex:1 1 320px;max-width:440px;color:#46506B}
.k7 .x-hm-143{gap:18px}
.k7 .x-hm-144{color:var(--blue-d)}
.k7 .x-hm-145{min-height:400px}
.k7 .x-hm-146{background:#E3F6EE;color:#0B6B4F}
.k7 .x-hm-147{color:#0B6B4F}
.k7 .x-hm-148{width:33%}
.k7 .x-hm-149{min-height:460px;animation-delay:-8s}
.k7 .x-hm-150{background:var(--apr-1);color:#B4541E}
.k7 .x-hm-151{color:#B4541E}
.k7 .x-hm-152{width:66%;animation-delay:-8s}
.k7 .x-hm-153{min-height:520px;animation-delay:-4s}
.k7 .x-hm-154{background:#FCE4E0;color:#A12B1B}
.k7 .x-hm-155{color:#A12B1B}
.k7 .x-hm-156{color:var(--blue-2)}
.k7 .x-hm-157{background:rgba(255,255,255,0.25)}
.k7 .x-hm-158{background:#FFFFFF;animation-delay:-4s}
.k7 .x-hm-159{margin:6px 0 0;font-size:13px;letter-spacing:0.08em;color:var(--blue)}
.k7 .x-hm-160{animation-delay:-8s}
.k7 .x-hm-161{animation-delay:-4s}
.k7 .x-hm-162{margin:-8px 0 -28px}
.k7 .x-hm-163{gap:12px;padding:10px 18px 10px 10px;background:var(--ink);font-size:15px;box-shadow:0 14px 34px rgba(var(--blue-rgb), 0.25)}
.k7 .x-hm-164{padding:5px 11px;background:var(--blue);font-size:12px;letter-spacing:0.06em}
.k7 .x-hm-165{box-sizing:border-box;padding:clamp(24px, 3.2vw, 44px);border-radius:32px;background:#FFFFFF;gap:28px}
.k7 .x-hm-166{gap:14px 32px}
.k7 .x-hm-167{font-size:clamp(22px, 2.4vw, 30px);letter-spacing:-0.025em}
.k7 .x-hm-168{gap:10px;font-size:14px;color:#46506B}
.k7 .x-hm-169{flex:none;width:34px;height:34px}
.k7 .x-hm-170{font-size:16px;color:var(--ink)}
.k7 .x-hm-171{gap:18px;padding-top:26px;border-top:1px solid #E1E5EF}
.k7 .x-hm-172{font-size:13px;letter-spacing:0.08em;color:var(--blue)}
.k7 .x-hm-173{margin:-6px 0 4px;max-width:760px;font-size:16px;color:#46506B}
.k7 .x-hm-174{grid-template-columns:repeat(auto-fit, minmax(min(210px, 100%), 1fr));gap:20px 28px}
.k7 .x-hm-175{margin-top:6px}
.k7 .x-hm-176{gap:12px 40px;font-size:15px;color:#46506B}
.k7 .x-hm-177{gap:10px}
.k7 .x-hm-178{flex:none;width:16px;height:16px;border-radius:5px;background:var(--apr-2)}
.k7 .x-hm-179{flex:none;width:16px;height:16px;border-radius:5px;background:var(--blue)}
.k7 .x-hm-180{min-height:150px}
.k7 .x-hm-181{font-size:19px;color:#46506B}
.k7 .x-hm-182{flex:1 1 420px;min-width:0;gap:22px}
.k7 .x-hm-183{width:min(100%, 560px);aspect-ratio:1 / 0.95}
.k7 .x-hm-184{left:40%}
.k7 .x-hm-185{left:20%;top:36.5%}
.k7 .x-hm-186{left:7%;top:17%;width:30%;font-size:clamp(22px, 2.6vw, 34px);letter-spacing:-0.03em}
.k7 .x-hm-187{right:7%;top:17%;width:30%;font-size:clamp(22px, 2.6vw, 34px);letter-spacing:-0.03em}
.k7 .x-hm-188{left:30%;top:78%;width:40%;font-size:clamp(22px, 2.6vw, 34px);letter-spacing:-0.03em}
.k7 .x-hm-189{top:45%;transform:translate(-50%, -50%);gap:9px;padding:11px 18px;background:var(--ink);font-size:clamp(17px, 1.8vw, 22px);letter-spacing:-0.03em;box-shadow:0 14px 34px rgba(var(--ink-rgb), 0.28)}
.k7 .x-hm-190{font-size:28px}
.k7 .x-hm-191{flex:1 1 100%;box-sizing:border-box;padding:clamp(28px, 4vw, 52px) clamp(16px, 3vw, 40px);border-radius:32px;background:#F4F6FB;gap:clamp(24px, 3vw, 40px)}
.k7 .x-hm-192{grid-template-columns:repeat(auto-fit, minmax(min(100%, 240px), 1fr));gap:24px 0}
.k7 .x-hm-193{gap:10px;padding:4px clamp(16px, 2.4vw, 32px)}
.k7 .x-hm-194{gap:10px;font-size:15px;letter-spacing:0.06em;color:#46506B}
.k7 .x-hm-195{flex:none;width:12px;height:12px;background:var(--blue)}
.k7 .x-hm-196{font-size:clamp(28px, 3.2vw, 44px);letter-spacing:-0.035em;line-height:1.05}
.k7 .x-hm-197{flex:none;width:12px;height:12px;background:var(--apr)}
.k7 .x-hm-198{flex:none;width:12px;height:12px;background:var(--mint)}
.k7 .x-hm-199{gap:14px 18px;font-size:clamp(32px, 4.2vw, 58px);letter-spacing:-0.04em;line-height:1.05}
.k7 .x-hm-200{max-width:680px;font-size:19px;color:#46506B;text-wrap:balance}
.k7 .x-hm-201{animation-delay:4s}
.k7 .x-hm-202{animation-delay:8s}
.k7 .x-hm-203{animation-delay:12s}
.k7 .x-hm-204{flex:0 1 270px;box-sizing:border-box;padding:clamp(20px, 2.2vw, 28px);border-radius:24px;background:#F4F6FB;gap:12px;font-size:14px;line-height:1.6;color:#46506B}
.k7 .x-hm-205{gap:4px 12px;font-size:12px;letter-spacing:0.06em}
.k7 .x-hm-206{animation-delay:.4s}
.k7 .x-hm-207{animation-delay:1.1s}
.k7 .x-hm-208{animation-delay:1.8s}
.k7 .x-hm-209{animation-delay:2.5s}
.k7 .x-hm-210{animation-delay:3.2s}
.k7 .x-hm-211{width:96%}
.k7 .x-hm-212{width:88%}
.k7 .x-hm-213{width:62%}
.k7 .x-hm-214{width:91%}
.k7 .x-hm-215{margin:auto 0 0;font-size:12px}
.k7 .x-hm-216{flex:1 1 640px;min-width:0;box-sizing:border-box;border-radius:24px;border:1px solid #D5DBEE;box-shadow:0 24px 60px rgba(var(--ink-rgb), 0.10)}
.k7 .x-hm-217{gap:8px 16px;padding:12px 18px;border-bottom:1px solid #E1E5EF;font-size:13px}
.k7 .x-hm-218{padding:5px 10px;background:#F4F6FB}
.k7 .x-hm-219{gap:6px;padding:5px 10px;background:#F4F6FB}
.k7 .x-hm-220{width:9px;height:9px;background:var(--apr-5);transform:rotate(45deg);border-radius:1.5px;outline:4px solid var(--ink)}
.k7 .x-hm-221{padding:6px 12px;border-radius:8px;border:1px solid #C3CBE6}
.k7 .x-hm-222{padding:6px 12px;border-radius:8px;background:var(--blue)}
.k7 .x-hm-223{aspect-ratio:1000 / 560;margin:14px}
.k7 .x-hm-224{left:1.00%;top:53.63%;animation-delay:0.2s}
.k7 .x-hm-225{left:15.00%;top:53.63%;animation-delay:0.7s}
.k7 .x-hm-226{left:29.00%;top:22.68%;animation-delay:1.2s}
.k7 .x-hm-227{left:29.00%;top:57.50%;animation-delay:1.2s}
.k7 .x-hm-228{left:29.00%;top:80.71%;animation-delay:1.2s}
.k7 .x-hm-229{left:43.00%;top:22.68%;animation-delay:1.7s}
.k7 .x-hm-230{left:43.00%;top:57.50%;animation-delay:1.7s}
.k7 .x-hm-231{left:43.00%;top:80.71%;animation-delay:1.7s}
.k7 .x-hm-232{left:57.50%;top:5.27%;animation-delay:2.2s}
.k7 .x-hm-233{left:57.50%;top:22.68%;animation-delay:2.2s}
.k7 .x-hm-234{left:57.50%;top:40.09%;animation-delay:2.2s}
.k7 .x-hm-235{left:57.50%;top:51.70%;animation-delay:2.2s}
.k7 .x-hm-236{left:57.50%;top:63.30%;animation-delay:2.2s}
.k7 .x-hm-237{left:57.50%;top:74.91%;animation-delay:2.2s}
.k7 .x-hm-238{left:57.50%;top:86.52%;animation-delay:2.2s}
.k7 .x-hm-239{left:71.50%;top:5.27%;animation-delay:2.7s}
.k7 .x-hm-240{animation-delay:2.0s}
.k7 .x-hm-241{left:71.50%;top:22.68%;animation-delay:2.7s}
.k7 .x-hm-242{left:71.50%;top:40.09%;animation-delay:2.7s}
.k7 .x-hm-243{left:71.50%;top:51.70%;animation-delay:2.7s}
.k7 .x-hm-244{animation-delay:1.6s}
.k7 .x-hm-245{left:71.50%;top:63.30%;animation-delay:2.7s}
.k7 .x-hm-246{left:71.50%;top:74.91%;animation-delay:2.7s}
.k7 .x-hm-247{left:71.50%;top:86.52%;animation-delay:2.7s}
.k7 .x-hm-248{left:85.80%;top:5.27%;animation-delay:3.2s}
.k7 .x-hm-249{left:85.80%;top:16.88%;animation-delay:3.2s}
.k7 .x-hm-250{animation-delay:1.2s}
.k7 .x-hm-251{left:85.80%;top:28.48%;animation-delay:3.2s}
.k7 .x-hm-252{left:85.80%;top:40.09%;animation-delay:3.2s}
.k7 .x-hm-253{animation-delay:0.9s}
.k7 .x-hm-254{left:85.80%;top:51.70%;animation-delay:3.2s}
.k7 .x-hm-255{left:85.80%;top:63.30%;animation-delay:3.2s}
.k7 .x-hm-256{animation-delay:1.5s}
.k7 .x-hm-257{left:85.80%;top:74.91%;animation-delay:3.2s}
.k7 .x-hm-258{animation-delay:2.9s}
.k7 .x-hm-259{left:85.80%;top:86.52%;animation-delay:3.2s}
.k7 .x-hm-260{gap:10px;padding:8px 14px 8px 8px;background:var(--ink);font-size:13px;animation-delay:.6s}
.k7 .x-hm-261{width:30px;height:30px}
.k7 .x-hm-262{color:var(--blue-4)}
.k7 .x-hm-263{background:#FFFFFF;box-shadow:0 0 0 1px #C3CBE6}
.k7 .x-hm-264{background:var(--blue-1)}
.k7 .x-hm-265{background:var(--mint-0)}
.k7 .x-hm-266{background:var(--apr-1)}
.k7 .x-hm-267{padding:4px 2px 0;font-size:13px;color:#46506B}
.k7 .x-hm-268{box-sizing:border-box;padding:clamp(20px, 2.6vw, 32px);border-radius:24px;background:#FFFFFF;gap:22px}
.k7 .x-hm-269{gap:10px 24px}
.k7 .x-hm-270{font-size:clamp(20px, 2.1vw, 27px);letter-spacing:-0.025em}
.k7 .x-hm-271{padding:7px 13px;background:#E3F6EE;color:#0B6B4F;font-size:13px}
.k7 .x-hm-272{grid-template-columns:repeat(auto-fit, minmax(min(210px, 100%), 1fr));gap:10px}
.k7 .x-hm-273{background:var(--ink);color:var(--blue-3)}
.k7 .x-hm-274{grid-template-columns:repeat(auto-fit, minmax(min(170px, 100%), 1fr));gap:0 12px;border-top:1px solid #E1E5EF}
.k7 .x-hm-275{box-sizing:border-box;border-radius:28px;background:#F4F6FB;box-shadow:0 0 0 1px #D5DBEE, 0 30px 70px rgba(var(--ink-rgb), 0.12)}
.k7 .x-hm-276{gap:8px 16px;padding:14px 22px;background:#FFFFFF;border-bottom:1px solid #E1E5EF;font-size:14px}
.k7 .x-hm-277{padding:5px 12px;background:var(--blue-1);color:var(--blue-d);font-size:13px}
.k7 .x-hm-278{gap:14px;padding:clamp(16px, 2vw, 24px)}
.k7 .x-hm-279{gap:10px 12px}
.k7 .x-hm-280{flex:none;width:40px;height:40px}
.k7 .x-hm-281{padding:10px 15px;border-radius:16px 16px 16px 4px;background:var(--ink);font-size:15px}
.k7 .x-hm-282{font-size:13px}
.k7 .x-hm-283{padding:5px 11px;background:var(--blue-1);color:var(--blue-d)}
.k7 .x-hm-284{gap:6px}
.k7 .x-hm-285{font-size:20px;letter-spacing:-0.02em}
.k7 .x-hm-286{font-size:14px;color:#46506B}
.k7 .x-hm-287{border:2px solid var(--blue);background:var(--blue-1)}
.k7 .x-hm-288{background:#26356B}
.k7 .x-hm-289{padding:3px 9px;border-radius:8px;border:2px solid var(--blue);background:var(--blue-1);color:var(--ink)}
.k7 .x-hm-290{gap:12px}
.k7 .x-hm-291{padding:12px 16px;border-radius:12px;background:var(--blue-1);font-size:17px}
.k7 .x-hm-292{padding:4px 10px;border-radius:8px;font-size:13px}
.k7 .x-hm-293{font-size:16px}
.k7 .x-hm-294{padding:13px 20px;border-radius:12px;background:var(--blue);font-size:15px;box-shadow:0 0 0 5px var(--blue-3)}
.k7 .x-hm-295{box-sizing:border-box;gap:36px}
.k7 .x-hm-296{gap:24px 64px}
.k7 .x-hm-297{flex:1 1 440px;gap:18px}
.k7 .x-hm-298{max-width:480px;color:#46506B}
.k7 .x-hm-299{gap:2px;background:#FFFFFF}
.k7 .x-hm-300{min-width:0}
.k7 .x-hm-301{flex:1 1 380px;max-width:520px}
.k7 .x-hm-302{margin:0 0 2px;font-size:13px;letter-spacing:0.08em;color:#46506B}
.k7 .x-hm-303{animation-delay:3s}
.k7 .x-hm-304{animation-delay:6s}
.k7 .x-hm-305{animation-delay:9s}
.k7 .x-hm-306{gap:10px;padding:10px 16px;background:#FFFFFF;font-size:15px}
.k7 .x-hm-307{flex:0 1 340px}
.k7 .x-hm-308{width:310px;box-sizing:border-box;padding:10px;border-radius:46px;background:var(--ink);box-shadow:0 30px 70px rgba(var(--ink-rgb), 0.28)}
.k7 .x-hm-309{height:580px;border-radius:36px;background:#F4F6FB}
.k7 .x-hm-310{font-size:17px;letter-spacing:0.12em}
.k7 .x-hm-311{right:28px;top:142px}
.k7 .x-hm-312{background:#5B6582}
.k7 .x-hm-313{right:14px;top:14px;padding:4px 10px;background:#FFFFFF;color:var(--ink);font-size:12px}
.k7 .x-hm-314{left:auto;right:11px;margin-right:-22px}
.k7 .x-hm-315{background:var(--blue-1);border-radius:14px 14px 0 0}
.k7 .x-hm-316{width:20px;height:20px;border:6px solid var(--blue);box-sizing:border-box}
.k7 .x-hm-317{left:auto;right:-20px}
.k7 .x-hm-318{width:20px;height:20px;border:2px solid #C3CBE6;box-sizing:border-box}
.k7 .x-hm-319{left:104px;top:104px}
.k7 .x-hm-320{font-size:12px;color:#46506B}
.k7 .x-hm-321{transform:translateX(-50%);bottom:96px}
.k7 .x-hm-322{flex:1 1 380px;max-width:520px;gap:10px}
.k7 .x-hm-323{margin:0 0 6px;font-size:13px;letter-spacing:0.08em;color:#46506B}
.k7 .x-hm-324{margin:14px 0 0;gap:10px;padding:10px 16px;background:#FFFFFF;font-size:15px}
.k7 .x-hm-325{flex:1 1 420px;max-width:560px;box-sizing:border-box;padding:clamp(14px, 1.8vw, 22px);border-radius:32px;background:#FFFFFF;box-shadow:0 30px 70px rgba(var(--ink-rgb), 0.16)}
.k7 .x-hm-326{border-radius:20px;background:#F4F6FB}
.k7 .x-hm-327{left:38.1%;top:51.3%}
.k7 .x-hm-328{left:38.1%;top:22%;transform:translateX(-50%)}
.k7 .x-hm-329{padding:0 20px 18px;font-size:14px}
.k7 .x-hm-330{left:35.2%}
.k7 .x-hm-331{left:35.2%;top:22%;transform:translateX(-50%)}
.k7 .x-hm-332{left:83.3%}
.k7 .x-hm-333{right:6%;top:22%}
.k7 .x-hm-334{left:38.1%;top:51.3%;border-color:var(--mint)}
.k7 .x-hm-335{left:38.1%;top:22%;transform:translateX(-50%);background:var(--mint)}
.k7 .x-hm-336{width:64px;height:44px;border-radius:9px;background:var(--apr-2)}
.k7 .x-hm-337{left:60%;top:55%;width:16px;height:16px;margin:-8px;box-sizing:border-box;border:3px solid var(--apr);background:#FFFFFF}
.k7 .x-hm-338{font-size:18px;color:var(--ink)}
.k7 .x-hm-339{width:64px}
.k7 .x-hm-340{height:8px;border-radius:4px;background:var(--ink)}
.k7 .x-hm-341{height:8px;border-radius:4px;background:#DADDE6}
.k7 .x-hm-342{width:36px;height:36px;border:2px solid #FFFFFF}
.k7 .x-hm-343{width:36px;height:36px;margin-left:-10px;border:2px solid #FFFFFF}
.k7 .x-hm-344{max-width:860px}
.k7 .x-hm-345{max-width:640px;font-size:19px;color:#46506B;text-wrap:balance}
.k7 .x-hm-346{grid-template-columns:minmax(0, 1fr) auto minmax(0, 1fr);gap:14px}
.k7 .x-hm-347{box-sizing:border-box;min-width:0;padding:clamp(18px, 2.2vw, 26px);border-radius:24px;background:#F4F6FB;gap:14px}
.k7 .x-hm-348{font-size:12px;letter-spacing:0.08em;color:#46506B}
.k7 .x-hm-349{grid-template-columns:repeat(3, minmax(0, 1fr))}
.k7 .x-hm-350{padding:7px 4px;border-radius:9px;background:#FFFFFF;box-shadow:0 0 0 1px #D5DBEE;font-size:13px}
.k7 .x-hm-351{height:30px}
.k7 .x-hm-352{gap:10px;padding:14px;border-radius:14px;background:#FFFFFF;color:var(--ink);box-shadow:0 0 0 1px #D5DBEE, 0 12px 28px rgba(var(--ink-rgb), 0.08)}
.k7 .x-hm-353{gap:2px}
.k7 .x-hm-354{font-size:12.5px;color:#46506B}
.k7 .x-hm-355{font-size:15px;color:#46506B;line-height:1.4}
.k7 .x-hm-356{justify-self:center;width:44px;height:44px;background:var(--ink);font-size:22px}
.k7 .x-hm-357{box-sizing:border-box;min-width:0;padding:clamp(18px, 2.2vw, 26px);border-radius:24px;background:var(--blue-1);gap:14px}
.k7 .x-hm-358{font-size:12px;letter-spacing:0.08em;color:var(--blue-d)}
.k7 .x-hm-359{gap:10px;padding:14px;border-radius:14px;background:var(--ink);box-shadow:0 12px 28px rgba(var(--blue-rgb), 0.3)}
.k7 .x-hm-360{font-size:12.5px;opacity:0.8}
.k7 .x-hm-361{max-width:1120px}
.k7 .x-hm-362{margin:0 0 14px}
.k7 .x-hm-363{font-size:24px;letter-spacing:-0.02em}
.k7 .x-hm-364{grid-template-columns:repeat(3, minmax(0, 1fr));margin-bottom:-12px}
.k7 .x-hm-365{justify-self:center;width:20px;height:80px}
.k7 .x-hm-366{box-sizing:border-box;padding:12px clamp(16px, 2vw, 24px) 40px;background:var(--ink)}
.k7 .x-hm-367{gap:12px 28px;padding:6px clamp(4px, 1vw, 12px) 4px}
.k7 .x-hm-368{font-size:clamp(26px, 3vw, 38px);letter-spacing:-0.035em;line-height:1.05}
.k7 .x-hm-369{font-family:'Instrument Serif', Georgia, serif;color:var(--blue-4)}
.k7 .x-hm-370{gap:14px}
.k7 .x-hm-371{box-shadow:inset 0 3px 0 var(--blue-4)}
.k7 .x-hm-372{background:var(--blue-4)}
.k7 .x-hm-373{background:var(--blue-4);color:var(--ink)}
.k7 .x-hm-374{box-shadow:inset 0 3px 0 var(--apr-4)}
.k7 .x-hm-375{background:var(--apr-4)}
.k7 .x-hm-376{background:var(--apr-4);color:var(--ink)}
.k7 .x-hm-377{box-shadow:inset 0 3px 0 var(--mint-3)}
.k7 .x-hm-378{background:var(--mint-3)}
.k7 .x-hm-379{background:var(--mint-3);color:var(--ink)}
.k7 .x-hm-380{box-sizing:border-box;padding:14px clamp(16px, 2vw, 24px) 26px;border-radius:0 0 28px 28px;background-color:var(--blue-3);background-image:radial-gradient(rgba(var(--blue-rgb), 0.2) 1.2px, transparent 1.4px);background-size:14px 14px;gap:14px}
.k7 .x-hm-381{font-size:11px;letter-spacing:0.1em;color:var(--blue-d)}
.k7 .x-hm-382{gap:10px;font-size:15px}
.k7 .x-hm-383{padding:10px 16px;border-radius:12px;background:#FFFFFF}
.k7 .x-hm-384{--a:0.00deg}
.k7 .x-hm-385{height:44px}
.k7 .x-hm-386{--a:25.71deg}
.k7 .x-hm-387{height:42px}
.k7 .x-hm-388{--a:51.43deg}
.k7 .x-hm-389{--a:77.14deg}
.k7 .x-hm-390{height:24px}
.k7 .x-hm-391{--a:102.86deg}
.k7 .x-hm-392{background:#3A5BD9}
.k7 .x-hm-393{--a:128.57deg}
.k7 .x-hm-394{height:26px}
.k7 .x-hm-395{--a:154.29deg}
.k7 .x-hm-396{height:22px}
.k7 .x-hm-397{--a:180.00deg}
.k7 .x-hm-398{--a:205.71deg}
.k7 .x-hm-399{--a:231.43deg}
.k7 .x-hm-400{--a:257.14deg}
.k7 .x-hm-401{--a:282.86deg}
.k7 .x-hm-402{height:36px}
.k7 .x-hm-403{--a:308.57deg}
.k7 .x-hm-404{--a:334.29deg}
.k7 .x-hm-405{font-size:24px}
.k7 .x-hm-406{font-size:clamp(30px, 3.8vw, 52px);line-height:1.05;letter-spacing:-0.035em;text-wrap:balance}
.k7 .x-hm-407{flex:1 1 520px;gap:18px}
.k7 .x-hm-408{font-size:14px;letter-spacing:0.08em;color:var(--blue)}
.k7 .x-hm-409{flex:1 1 320px;max-width:420px;color:#46506B}
.k7 .x-hm-410{box-sizing:border-box;padding:clamp(22px, 3vw, 40px);border-radius:32px;background:#FFFFFF;box-shadow:0 0 0 2px var(--blue), 0 24px 60px rgba(var(--blue-rgb), 0.14);gap:22px}
.k7 .x-hm-411{gap:12px 32px}
.k7 .x-hm-412{flex:none;width:9px;height:9px;background:var(--blue);animation:kblink 1.4s ease-in-out infinite}
.k7 .x-hm-413{background:#E3F6EE}
.k7 .x-hm-414{grid-template-columns:repeat(auto-fit, minmax(min(420px, 100%), 1fr));gap:10px}
.k7 .x-hm-415{background:var(--blue-2)}
.k7 .x-hm-416{background:#E4E7EF}
.k7 .x-hm-417{animation-delay:2s}
.k7 .x-hm-418{background:var(--apr-2)}
.k7 .x-hm-419{animation-delay:2.8s}
.k7 .x-hm-420{box-sizing:border-box;gap:40px}
.k7 .x-hm-421{grid-template-columns:repeat(auto-fit, minmax(min(100%, 440px), 1fr))}
.k7 .x-hm-422{grid-template-columns:repeat(2, minmax(0, 1fr))}
.k7 .x-hm-423{margin:4px 0 0;gap:6px}
.k7 .x-hm-424{padding:6px 11px;background:var(--ink)}
.k7 .x-hm-425{padding:6px 11px;background:#FFFFFF}
.k7 .x-hm-426{flex:1 1 0;padding:16px 10px;border-radius:12px;background:#FFFFFF}
.k7 .x-hm-427{flex:1.2 1 0;gap:6px}
.k7 .x-hm-428{padding:4px 10px;background:#E3F6EE;color:#0B6B4F;font-size:12px}
.k7 .x-hm-429{height:12px}
.k7 .x-hm-430{flex:1 1 0;padding:10px 10px;border-radius:12px;background:var(--ink);gap:2px}
.k7 .x-hm-431{font-size:12px;color:var(--blue-4)}
.k7 .x-hm-432{margin:6px 0 0;gap:6px 16px}
.k7 .x-hm-433{gap:7px}
</style>
<main id="main" class="km-main">
<section class="v6-top" id="top">
<div class="v6h">
<video aria-hidden="true" autoplay="" class="v6h-vid" loop="" muted="" playsinline="" poster="<?php echo $km; ?>/images/home-hero-poster-rev.jpg" preload="metadata" src="<?php echo $km; ?>/videos/home-hero-rev.mp4"></video><span aria-hidden="true" class="v6h-ov"></span>
<div class="v6h-in">
<div class="position-relative z-2 d-flex flex-column x-hm-1">
<p class="v7-eb"><img alt="" class="kmi kdk x-hm-2" decoding="async" height="21" src="<?php echo $km; ?>/svgs/home-top-1-rev.svg" width="22"/>Built for CX teams</p>
<div class="v7-hgrp"><h1 class="k-h1 text-white">Governed knowledge that drives <span class="k-serif">action.</span></h1>
<p class="v7-sub"><span class="v7-hl">One source of truth</span> for every resolution.</p></div>
<p class="m-0 x-hm-3">One approved path to resolution for every channel and every agent, human or AI.</p>
<div class="d-flex flex-wrap align-items-center x-hm-4">
<a class="d-inline-flex align-items-center rounded-pill fw-semibold x-hm-5" href="#start">Book a demo</a>
<a class="d-inline-flex align-items-center fw-semibold text-white x-hm-6" href="#two">
<img alt="" decoding="async" height="34" src="<?php echo $km; ?>/svgs/home-top-2-rev.svg" width="34"/>
Watch the 2-minute story</a>
</div>
</div>
<div class="hov-w"><div class="hov o1"><div class="v6h-app"><div class="hx-app"><div class="hx-bar"><i></i><i></i><i></i><span><span class="kmx plain x-hm-7"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-top-3-rev.svg"/></span></span></div><div class="hx-body"><div class="hx-doc"><p class="hx-meta"><span class="ok">Approved</span><span>Version 12</span><span>Owner: Customer care policy</span></p><h4>Account closure: eligibility and steps</h4><div class="hx-flow"><span>Verify identity</span><em>→</em><span>Check open balance</span><em>→</em><span class="on">Offer retention</span><em>→</em><span>Close and confirm</span></div><span class="sk x-hm-8"></span><span class="sk x-hm-9"></span><span class="sk x-hm-10"></span><p class="hx-trail"><small>Audit trail</small><span><i class="x-hm-11"></i>Drafted by AI</span><span><i class="x-hm-12"></i>Reviewed by owner</span><span><i class="x-hm-13"></i>Signed off by Compliance</span></p></div><div class="hx-live"><small>Live in</small><ul><li><img alt="" class="x-hm-2" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-top-4-rev.svg" width="14"/><span><b>Contact center</b><small>Agent desktop</small></span></li><li><img alt="" class="x-hm-2" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-top-4-rev.svg" width="14"/><span><b>Help center</b><small>Web and app</small></span></li><li><img alt="" class="x-hm-2" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-top-4-rev.svg" width="14"/><span><b>Field</b><small>Branch app</small></span></li><li><img alt="" class="x-hm-2" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-top-4-rev.svg" width="14"/><span><b>AI agents</b><small>Over MCP</small></span></li></ul><p>One version.<br/>Every channel.</p></div></div></div></div></div></div>
<p class="v6-chip position-absolute x-hm-14"><i></i>Approved resolution, live in 4 channels</p></div>
</div>
</section>
<section class="tm" id="customers">
<div class="tm-in">
<div class="tm-hd"><h2>Trusted by the teams <span>customers call first.</span></h2><p>Telecom, banking, retail and health care teams run every channel on one approved resolution.</p></div>
<div aria-label="Knowmax customers" class="tm-lg" role="region"><div class="tm-lgt"><img alt="T-Mobile" height="34" src="<?php echo $km; ?>/images/mono-tmobile-rev.png" width="155"/><img alt="Vodafone" height="37" src="<?php echo $km; ?>/images/mono-vodafone-rev.png" width="139"/><img alt="Tata" height="38" src="<?php echo $km; ?>/images/mono-tata-rev.png" width="137"/><img alt="CIMB Bank" height="28" src="<?php echo $km; ?>/images/mono-cimb-rev.png" width="184"/><img alt="Currys" height="46" src="<?php echo $km; ?>/images/mono-currys-rev.png" width="46"/><img alt="stc" height="46" src="<?php echo $km; ?>/images/mono-stc-rev.png" width="92"/><img alt="etisalat by e&amp;" height="37" src="<?php echo $km; ?>/images/mono-etisalat-rev.png" width="142"/><img alt="Majid Al Futtaim" height="33" src="<?php echo $km; ?>/images/mono-maf-rev.png" width="159"/><img alt="Ooredoo" height="34" src="<?php echo $km; ?>/images/mono-ooredoo-rev.png" width="152"/><img alt="Zepto" height="41" src="<?php echo $km; ?>/images/mono-zepto-rev.png" width="126"/><img alt="Pine Labs" height="30" src="<?php echo $km; ?>/images/mono-pinelabs-rev.png" width="172"/><img alt="Jupiter" height="40" src="<?php echo $km; ?>/images/mono-jupiter-rev.png" width="131"/><img alt="IGT Solutions" height="46" src="<?php echo $km; ?>/images/mono-igt-rev.png" width="69"/><img alt="Premier Health Solutions" height="35" src="<?php echo $km; ?>/images/mono-phs-rev.png" width="147"/><img alt="Dialog" height="46" src="<?php echo $km; ?>/images/mono-dialog-rev.png" width="74"/><img alt="Magenta" height="37" src="<?php echo $km; ?>/images/mono-magenta-rev.png" width="139"/><img alt="" aria-hidden="true" height="34" src="<?php echo $km; ?>/images/mono-tmobile-rev.png" width="155"/><img alt="" aria-hidden="true" height="37" src="<?php echo $km; ?>/images/mono-vodafone-rev.png" width="139"/><img alt="" aria-hidden="true" height="38" src="<?php echo $km; ?>/images/mono-tata-rev.png" width="137"/><img alt="" aria-hidden="true" height="28" src="<?php echo $km; ?>/images/mono-cimb-rev.png" width="184"/><img alt="" aria-hidden="true" height="46" src="<?php echo $km; ?>/images/mono-currys-rev.png" width="46"/><img alt="" aria-hidden="true" height="46" src="<?php echo $km; ?>/images/mono-stc-rev.png" width="92"/><img alt="" aria-hidden="true" height="37" src="<?php echo $km; ?>/images/mono-etisalat-rev.png" width="142"/><img alt="" aria-hidden="true" height="33" src="<?php echo $km; ?>/images/mono-maf-rev.png" width="159"/><img alt="" aria-hidden="true" height="34" src="<?php echo $km; ?>/images/mono-ooredoo-rev.png" width="152"/><img alt="" aria-hidden="true" height="41" src="<?php echo $km; ?>/images/mono-zepto-rev.png" width="126"/><img alt="" aria-hidden="true" height="30" src="<?php echo $km; ?>/images/mono-pinelabs-rev.png" width="172"/><img alt="" aria-hidden="true" height="40" src="<?php echo $km; ?>/images/mono-jupiter-rev.png" width="131"/><img alt="" aria-hidden="true" height="46" src="<?php echo $km; ?>/images/mono-igt-rev.png" width="69"/><img alt="" aria-hidden="true" height="35" src="<?php echo $km; ?>/images/mono-phs-rev.png" width="147"/><img alt="" aria-hidden="true" height="46" src="<?php echo $km; ?>/images/mono-dialog-rev.png" width="74"/><img alt="" aria-hidden="true" height="37" src="<?php echo $km; ?>/images/mono-magenta-rev.png" width="139"/></div></div>
<div aria-label="Customer testimonials" aria-roledescription="carousel" class="tm-car">
<input aria-label="Testimonials, page 1" checked="" class="hx-r" id="tmc1" name="tmc" type="radio"/><input aria-label="Testimonials, page 2" class="hx-r" id="tmc2" name="tmc" type="radio"/><input aria-label="Testimonials, page 3" class="hx-r" id="tmc3" name="tmc" type="radio"/>
<div class="tm-vp"><div class="tm-tr">
<figure class="tm-c ph dp m-0"><img alt="David Reed" class="tm-bg" src="<?php echo $km; ?>/images/david-reed-wide-rev.jpg"/><img alt="Premier Health Solutions" class="tm-dpl" src="<?php echo $km; ?>/images/phs-white-rev.png"/><blockquote class="tm-qt mt-auto">“I can't imagine running a call center without a tool like Knowmax.”</blockquote><figcaption class="tm-who"><p><b>David Reed</b><span>Premier Health Solutions, United States</span></p><span class="tm-mt ms-auto"><b>15+ → 2</b>call errors a day</span></figcaption></figure>
<div class="tm-c lg"><a aria-label="Vodafone customer story" class="tm-ar" href="#customers"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-customers-1-rev.svg" width="14"/></a><img alt="Vodafone" src="<?php echo $km; ?>/images/color-vodafone-rev.png"/></div>
<figure class="tm-c ph m-0"><img alt="" class="tm-bg" src="<?php echo $km; ?>/images/home-testimonial-bg-1-rev.jpg"/><span class="tm-tag">Sample quote</span><blockquote class="tm-qt mt-auto">“Every agent gives the same answer now, and our AI agents follow the same rules.”</blockquote><figcaption class="tm-who"><p><b>Head of Customer Experience</b><span>Global telecom operator</span></p><span class="tm-mt ms-auto"><b>27%</b>lower handle time</span></figcaption></figure>
<div class="tm-c lg"><a aria-label="CIMB customer story" class="tm-ar" href="#customers"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-customers-1-rev.svg" width="14"/></a><img alt="CIMB Bank" src="<?php echo $km; ?>/images/color-cimb-rev.png"/></div>
<figure class="tm-c dk m-0"><span class="tm-tag">Sample quote</span><blockquote class="tm-qt mt-auto">“Policy changes used to take weeks to reach the floor. Now they are live everywhere the day they are approved.”</blockquote><figcaption class="tm-who"><p><b>VP Operations</b><span>Retail bank, Southeast Asia</span></p></figcaption></figure>
<div class="tm-c lg"><a aria-label="stc customer story" class="tm-ar" href="#customers"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-customers-1-rev.svg" width="14"/></a><img alt="stc" src="<?php echo $km; ?>/images/color-stc-rev.png"/></div>
<figure class="tm-c ph m-0"><img alt="" class="tm-bg" src="<?php echo $km; ?>/images/home-testimonial-bg-2-rev.jpg"/><span class="tm-tag">Sample quote</span><blockquote class="tm-qt mt-auto">“New hires take live calls in their first week, guided one step at a time.”</blockquote><figcaption class="tm-who"><p><b>Training lead</b><span>Insurance provider</span></p></figcaption></figure>
<div class="tm-c lg"><a aria-label="Tata customer story" class="tm-ar" href="#customers"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-customers-1-rev.svg" width="14"/></a><img alt="Tata" src="<?php echo $km; ?>/images/color-tata-rev.png"/></div>
</div></div>
<div class="tm-nav"><span aria-hidden="true" class="tm-a s1 off"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-2-rev.svg" width="16"/></span><label aria-label="Previous testimonials" class="tm-a s2" for="tmc1"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-2-rev.svg" width="16"/></label><label aria-label="Previous testimonials" class="tm-a s3" for="tmc2"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-2-rev.svg" width="16"/></label><label aria-label="Next testimonials" class="tm-a s1" for="tmc2"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-3-rev.svg" width="16"/></label><label aria-label="Next testimonials" class="tm-a s2" for="tmc3"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-3-rev.svg" width="16"/></label><span aria-hidden="true" class="tm-a s3 off"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-customers-3-rev.svg" width="16"/></span></div>
</div>
</div>
</section>
<section class="x-hm-15" id="two">
<div class="k-wrap k-stack align-items-center x-hm-16">
<div class="d-flex flex-column align-items-center text-center x-hm-17">
<h2 class="k-h2 x-hm-18">One wrong answer can cost you <span class="k-serif">the customer.</span></h2>
<p class="m-0 x-hm-19">You have invested in CCaaS, CRM and AI. The knowledge underneath is still scattered, ungoverned and out of date, and your customers pay for it.</p>
</div>
<div class="px">
<div class="px-v v3"><div class="dg2"><div class="dg2-v"><img alt="" class="dg2-svg" decoding="async" src="<?php echo $km; ?>/svgs/home-two-1-rev.svg"/></div><div aria-hidden="true" class="dg2-g"><span class="dg2-sk"><u class="m x-hm-20"></u><u class="x-hm-21"></u><u class="x-hm-22"></u><u class="x-hm-23"></u><u class="m x-hm-24"></u><u class="x-hm-25"></u><u class="x-hm-26"></u><u class="x-hm-27"></u><u class="m x-hm-28"></u><u class="x-hm-29"></u><u class="x-hm-30"></u><u class="x-hm-31"></u><u class="m x-hm-32"></u><u class="x-hm-33"></u><u class="x-hm-34"></u><u class="x-hm-35"></u><u class="m x-hm-36"></u><u class="x-hm-37"></u><u class="x-hm-38"></u><u class="x-hm-39"></u><u class="m x-hm-40"></u><u class="x-hm-41"></u><u class="x-hm-42"></u><u class="x-hm-43"></u><u class="m x-hm-44"></u><u class="x-hm-45"></u><u class="x-hm-46"></u><u class="x-hm-47"></u><u class="m x-hm-48"></u><u class="x-hm-49"></u><u class="x-hm-50"></u><u class="x-hm-51"></u><u class="m x-hm-52"></u><u class="x-hm-53"></u><u class="x-hm-54"></u><u class="x-hm-55"></u><u class="m x-hm-56"></u><u class="x-hm-57"></u><u class="x-hm-58"></u><u class="x-hm-59"></u><u class="m x-hm-60"></u></span><span class="dg2-ind"></span></div><div class="dg2-rows"><p class="dg2-top"><small>Above the surface</small><b>Lost customers.</b><span>What shows up in churn and CSAT.</span></p><ol class="dg2-l"><li class="s x-hm-61"><i>Just below the surface</i><em>↓</em><b>Bad experiences</b><span>Long waits, repeat contacts, formal complaints.</span></li><li class="s x-hm-62"><em>↓</em><b>Wrong answers</b><span>Confident, but out of date or inconsistent.</span></li><li class="x-hm-63"><i>Root causes</i><em>01</em><b>Five tools, five versions</b><span>Policies sit in wikis, drives and PDFs. None agree.</span></li><li class="x-hm-64"><em>02</em><b>Every platform keeps its own copy</b><span>CCaaS, CRM and chatbot each hold a copy. Updates are manual.</span></li><li class="k x-hm-65"><em>03</em><b>AI pilots stall at compliance</b><span>Bots answer from ungoverned content, so risk won't let them scale.</span></li><li class="k x-hm-66"><em>04</em><b>No proof of what was said</b><span>No one can show which version an agent or AI used.</span></li><li class="k x-hm-67"><em>05</em><b>Months to make an agent productive</b><span>New hires read and search instead of resolve.</span></li><li class="k x-hm-68"><em>06</em><b>Changes take weeks to land</b><span>Updates wait on content teams and retraining.</span></li></ol></div></div></div>
</div>
<p class="fw-semibold text-uppercase x-hm-69">And now every way a customer gets a resolution depends on it</p>
<div class="v7w"><div class="v7c"><p class="v7c-h"><i aria-hidden="true" class="x-hm-11"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-two-2-rev.svg" width="22"/></i><span>The human agent<small>On the desktop</small></span></p><p class="v7c-r bad"><small>Today</small><span><b>Read and search</b>14 pages, while the customer waits</span><span aria-hidden="true" class="v7c-v"><span class="d-grid gap-1 x-hm-70"><i class="pb-pg x-hm-71"></i><i class="pb-pg x-hm-72"></i><i class="pb-pg x-hm-73"></i><i class="pb-pg x-hm-74"></i><i class="pb-pg x-hm-75"></i><i class="pb-pg x-hm-76"></i><i class="pb-pg x-hm-77"></i><i class="pb-pg x-hm-78"></i><i class="pb-pg x-hm-79"></i><i class="pb-pg x-hm-80"></i><i class="pb-pg x-hm-81"></i><i class="pb-pg x-hm-82"></i><i class="pb-pg x-hm-83"></i><i class="pb-pg x-hm-84"></i></span></span></p><span aria-hidden="true" class="v7c-ar">→</span><p class="v7c-r good"><small>With Knowmax</small><span><b>Guided Assist</b>The next step on screen, nothing to read</span><span aria-hidden="true" class="v7c-v"><span class="v7c-chip"><i></i>Confirm the loss date</span></span></p><p class="v7c-f">She stops reading and starts resolving.</p></div><div class="v7c"><p class="v7c-h"><i aria-hidden="true" class="x-hm-12"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-two-3-rev.svg" width="22"/></i><span>The AI agent<small>In the conversation</small></span></p><p class="v7c-r bad"><small>Today</small><span><b>3 answers</b>that all look true</span><span aria-hidden="true" class="v7c-v"><span class="v7c-bub x-hm-85">60 days</span><span class="v7c-bub x-hm-86">30 days</span><span class="v7c-bub x-hm-87">45 days</span></span></p><span aria-hidden="true" class="v7c-ar">→</span><p class="v7c-r good"><small>With Knowmax</small><span><b>1 approved answer</b>and the steps to act on it</span><span aria-hidden="true" class="v7c-v"><span class="v7c-chip x-hm-88">30 days <img alt="" class="x-hm-2" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-two-4-rev.svg" width="15"/></span></span></p><p class="v7c-f">It stops guessing and starts following your rules.</p></div><div class="v7c"><p class="v7c-h"><i aria-hidden="true" class="x-hm-13"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-two-5-rev.svg" width="20"/></i><span>The customer<small>On their own, in self-service</small></span></p><p class="v7c-r bad"><small>Today</small><span><b>Searches, then gives up</b>Wrong article, no answer, so they call</span><span aria-hidden="true" class="v7c-v"><span class="v7c-bub x-hm-89">No results</span><span class="v7c-bub x-hm-86">Call us</span></span></p><span aria-hidden="true" class="v7c-ar">→</span><p class="v7c-r good"><small>With Knowmax</small><span><b>Resolved in one place</b>An approved resolution, step by step on their own phone</span><span aria-hidden="true" class="v7c-v"><span class="v7c-chip"><i></i>Step 1 of 3: add photos</span></span></p><p class="v7c-f">They solve it themselves, the first time.</p></div></div>
<p class="v7m"><b>And everywhere else a resolution is needed:</b><span>Field teams</span><span>Branches</span><span>Partners</span><span>Voice and chat bots</span></p>
</div>
</section>
<section class="my-0 mx-auto x-hm-90" id="everywhere">
<div class="d-flex flex-column x-hm-91">
<h2 class="k-h2 x-hm-92">Every customer gets the same right resolution, <span class="k-serif">wherever they ask.</span></h2>
<p class="x-hm-93">Ask in chat, at the gate or in the app. The resolution is the same, because it comes from one approved source.</p>
<div class="ev-src"><p class="ev-q"><small>The customer asks</small>"Can I change my flight for free?"</p><p class="ev-one"><img alt="" class="kmi kdk x-hm-2" decoding="async" height="25" src="<?php echo $km; ?>/svgs/home-everywhere-1-rev.svg" width="26"/><span><small>One approved resolution in Knowmax</small>Free changes within 24 hours of booking</span><em>Fare rules v12</em></p></div>
<img alt="" class="ev-wire" decoding="async" src="<?php echo $km; ?>/svgs/home-everywhere-2-rev.svg"/>
<div class="v6g"><figure class="v6c"><img alt="" class="x-hm-94" loading="lazy" src="<?php echo $km; ?>/images/home-everywhere-chat-rev.jpg"/><span aria-hidden="true" class="v6c-sh"></span><figcaption><small>Contact center</small><b>In chat</b></figcaption><p class="v6c-ui"><span class="v6c-k">Agent answer</span><span class="ev-a">Yes, free within 24 hours of booking<em>v12</em></span></p></figure><figure class="v6c"><video aria-hidden="true" autoplay="" class="" loop="" muted="" playsinline="" poster="<?php echo $km; ?>/images/home-hero-poster-rev.jpg" preload="metadata" src="<?php echo $km; ?>/videos/home-hero-rev.mp4"></video><span aria-hidden="true" class="v6c-sh"></span><figcaption><small>Field and branches</small><b>At the gate</b></figcaption><p class="v6c-ui"><span class="v6c-k">Gate staff answer</span><span class="ev-a">Yes, free within 24 hours of booking<em>v12</em></span></p></figure><figure class="v6c"><video aria-hidden="true" autoplay="" class="" loop="" muted="" playsinline="" poster="<?php echo $km; ?>/images/home-everywhere-app-poster-rev.jpg" preload="metadata" src="<?php echo $km; ?>/videos/home-everywhere-app-rev.mp4"></video><span aria-hidden="true" class="v6c-sh"></span><figcaption><small>Self-service and AI agents</small><b>In the app</b></figcaption><p class="v6c-ui"><span class="v6c-k">AI agent answer</span><span class="ev-a">Yes, free within 24 hours of booking<em>v12</em></span></p></figure></div>
<p class="ev-tally"><span><b>3</b>channels</span><span><b>1</b>approved resolution</span><span><b>0</b>conflicting versions</span></p>
</div>
</section>
<section class="k-wrap d-flex flex-wrap align-items-center x-hm-95" id="brain">
<div class="d-flex flex-column x-hm-96">
<h2 class="k-h2">AI gave customer service a voice. <span class="k-serif">Knowledge and context give it a brain.</span></h2>
<p class="m-0 x-hm-97">Knowledge without context answers the wrong customer. Context without knowledge still guesses. Knowmax joins the two.</p>
<div aria-label="Knowledge plus context equals the right answer for this customer" class="d-flex flex-wrap align-items-center gap-2 fw-semibold x-hm-98">
<span class="d-flex flex-column x-hm-99"><small class="text-uppercase x-hm-100">Knowledge</small>What is true</span>
<span aria-hidden="true" class="x-hm-101">+</span>
<span class="d-flex flex-column x-hm-102"><small class="text-uppercase x-hm-103">Context</small>Who is asking</span>
<span aria-hidden="true" class="x-hm-101">=</span>
<span class="d-flex flex-column text-white x-hm-104"><small class="text-uppercase x-hm-105">Knowmax</small>The right resolution</span>
</div>
<div class="d-flex flex-column">
<p class="br-d dc m-0 d-flex align-items-baseline x-hm-106"><i class="rounded-circle x-hm-107"></i><b class="fw-semibold x-hm-108">Context</b><span class="x-hm-109">Who is asking, and where</span></p>
<p class="br-d dm m-0 d-flex align-items-baseline x-hm-106"><i class="rounded-circle x-hm-110"></i><b class="fw-semibold x-hm-108">Memory</b><span class="x-hm-109">What is true</span></p>
<p class="br-d dj m-0 d-flex align-items-baseline x-hm-106"><i class="rounded-circle x-hm-111"></i><b class="fw-semibold x-hm-108">Judgment</b><span class="x-hm-109">What to do next</span></p>
<p class="br-d dl m-0 d-flex align-items-baseline x-hm-112"><i class="rounded-circle x-hm-113"></i><b class="fw-semibold x-hm-108">Learning</b><span class="x-hm-109">Better with every use</span></p>
</div>
</div>
<div class="d-flex flex-column align-items-center x-hm-114">
<div class="br-w position-relative x-hm-115">
<img alt="A brain drawn as a network of nodes in four connected regions: context, memory, judgment and learning" class="d-block w-100 x-hm-116" decoding="async" src="<?php echo $km; ?>/svgs/home-brain-1-rev.svg"/>
<p class="br-l bm m-0 x-hm-117">Memory<small><i class="x-hm-12"></i>Know</small></p>
<p class="br-l bj m-0 x-hm-118">Judgment<small><i class="x-hm-11"></i>Guide</small></p>
<p class="br-l bl2 m-0 x-hm-119">Learning<small><i class="x-hm-13"></i>Learn</small></p>
<p class="br-l bc m-0 x-hm-120">Context<small><i class="x-hm-121"></i>Who, what, where</small></p>
<p class="m-0 position-absolute top-50 d-flex align-items-center rounded-pill text-white fw-semibold x-hm-122"><span class="kmx kdk x-hm-123"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-brain-2-rev.svg"/></span></p>
</div>
<p aria-live="polite" class="br-cap"><span class="c0">Hover a region of the brain to see what it does.</span><span class="cm"><b>Memory.</b> Approved articles, policies and versions: what is true right now.</span><span class="cj"><b>Judgment.</b> Decision flows that choose the next step and the action to take.</span><span class="cl"><b>Learning.</b> Every resolution feeds back gaps, outdated content and training needs.</span><span class="cc"><b>Context.</b> Who is asking, on which channel, with what history.</span></p>
<img alt="" class="d-block x-hm-124" decoding="async" src="<?php echo $km; ?>/svgs/home-brain-3-rev.svg"/>
<div class="d-grid text-center fw-semibold x-hm-125">
<p class="m-0 x-hm-126">AI voice agent</p>
<p class="m-0 x-hm-126">AI chat agent</p>
<p class="m-0 x-hm-127">Human agents</p>
<p class="m-0 x-hm-127">Field teams</p>
</div>
<p class="d-flex flex-wrap justify-content-center x-hm-128"><span class="d-flex align-items-center gap-2"><i class="rounded-circle x-hm-129"></i><span><b class="fw-semibold x-hm-130">Context goes up:</b> customer, intent, channel, history</span></span><span class="d-flex align-items-center gap-2"><i class="rounded-circle x-hm-131"></i><span><b class="fw-semibold x-hm-130">The right resolution comes back,</b> with the next step</span></span></p>
</div>
</section>
<section class="my-0 mx-auto d-flex flex-column x-hm-132" id="proof">
<p class="m-0 fw-semibold x-hm-133">What governed knowledge <span class="fst-italic fw-normal x-hm-134">is worth.</span></p>
<div class="pr-g">
<p class="pr-m"><span class="pr-ph"><img alt="" class="x-hm-135" loading="lazy" src="<?php echo $km; ?>/images/home-proof-1-rev.jpg"/><em>Faster resolution</em></span><b class="text-nowrap">25<span>-</span>50%</b>faster resolution with structured knowledge.<small><span class="pr-tag r">Research</span> KCS v6</small></p>
<p class="pr-m"><span class="pr-ph"><img alt="" class="x-hm-136" loading="lazy" src="<?php echo $km; ?>/images/home-proof-2-rev.jpg"/><em>Self-service that resolves</em></span><b>14<span>%</span></b>of issues are fully resolved in self-service today.<small><span class="pr-tag r">Research</span> Gartner, 2024</small></p>
<p class="pr-m"><span class="pr-ph"><img alt="" class="x-hm-137" loading="lazy" src="<?php echo $km; ?>/images/home-proof-3-rev.jpg"/><em>Right the first time</em></span><b>88<span>%</span></b>first-call resolution when every agent follows one approved step.<small><span class="pr-tag c">Customer</span> Global telecom operator</small></p>
<p class="pr-m"><span class="pr-ph"><img alt="" class="x-hm-138" loading="lazy" src="<?php echo $km; ?>/images/home-proof-4-rev.jpg"/><em>Fewer costly mistakes</em></span><b>15+ <span>to</span> 2</b>call errors a day after moving to governed knowledge.<small><span class="pr-tag c">Customer</span> US health services company</small></p>
</div>
</section>
<section class="x-hm-15" id="auto">
<div class="k-wrap d-flex flex-column x-hm-139">
<div class="d-flex flex-wrap align-items-end x-hm-140">
<h2 class="k-h2 x-hm-141">From assist to autopilot, <span class="k-serif">AI loses the right to guess.</span></h2>
<p class="m-0 x-hm-142"><b class="fw-semibold x-hm-130">Our view:</b> the more an AI does on its own, the more its decisions must be set in advance, by people you trust.</p>
</div>
<div class="d-flex flex-column x-hm-143">
<p class="st-ax m-0"><span>A person checks</span><i aria-hidden="true"><em class="st-dot"></em></i><span class="x-hm-144">AI acts on its own</span></p>
<div class="st-g">
<div class="st-c x-hm-145">
<div class="st-b">
<p class="st-n"><em>1</em>Assist</p>
<p class="st-r"><small>The AI</small>Suggests a reply to the agent</p>
<p class="st-r"><small>Who checks</small><span class="st-w x-hm-146"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-1-rev.svg" width="18"/>A person, before it is sent</span></p>
<p class="st-r"><small>If it guesses</small><span class="x-hm-147">The agent catches it</span></p>
</div>
<div class="st-k"><small>Knowledge has to be</small><b>Helpful</b><span aria-hidden="true"><i class="x-hm-148"></i></span></div>
</div>
<div class="st-c x-hm-149">
<div class="st-b">
<p class="st-n"><em>2</em>Resolve</p>
<p class="st-r"><small>The AI</small>Replies to the customer directly</p>
<p class="st-r"><small>Who checks</small><span class="st-w x-hm-150"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-2-rev.svg" width="18"/>A reviewer, after it is sent</span></p>
<p class="st-r"><small>If it guesses</small><span class="x-hm-151">The customer hears it</span></p>
</div>
<div class="st-k"><small>Knowledge has to be</small><b>Accurate</b><span aria-hidden="true"><i class="x-hm-152"></i></span></div>
</div>
<div class="st-c x-hm-153">
<div class="st-b">
<p class="st-n"><em class="text-white x-hm-12">3</em>Autopilot</p>
<p class="st-r"><small>The AI</small>Decides and acts in your systems</p>
<p class="st-r"><small>Who checks</small><span class="st-w x-hm-154"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-3-rev.svg" width="18"/>No one, in the moment</span></p>
<p class="st-r"><small>If it guesses</small><span class="x-hm-155">A wrong refund, claim or cancellation</span></p>
</div>
<div class="st-k x-hm-12"><small class="x-hm-156">Knowledge has to be</small><b>Deterministic</b><span aria-hidden="true" class="x-hm-157"><i class="w-100 x-hm-158"></i></span></div>
</div>
</div>
<p class="fw-semibold text-uppercase x-hm-159">What Knowmax gives each step</p>
<div class="st-km">
<p class="st-kc"><b>One approved resolution</b>The agent gets the right steps, not ten search results</p>
<p class="st-kc x-hm-160"><b>Every reply on the record</b>Approved facts, with the source and version behind each one</p>
<p class="st-kc x-hm-161"><b>Rules the AI cannot bend</b>Decision flows with the actions and limits built in</p>
</div>
</div>
<div aria-hidden="false" class="d-flex flex-column align-items-center x-hm-162"><img alt="" decoding="async" height="44" src="<?php echo $km; ?>/svgs/home-auto-4-rev.svg" width="12"/><p class="m-0 d-flex align-items-center rounded-pill text-white fw-semibold x-hm-163"><span class="rounded-pill text-uppercase x-hm-164">Step 3, up close</span>Why autopilot cannot run on a copilot</p><img alt="" decoding="async" height="44" src="<?php echo $km; ?>/svgs/home-auto-5-rev.svg" width="12"/></div>
<div class="d-flex flex-column x-hm-165">
<div class="d-flex flex-wrap align-items-center justify-content-between x-hm-166">
<p class="m-0 fw-semibold x-hm-167">Let AI write the words. <span class="fst-italic fw-normal x-hm-134">Let your rules make the call.</span></p>
<p class="m-0 d-flex align-items-center x-hm-168"><img alt="" class="rounded-circle object-fit-cover x-hm-169" src="<?php echo $km; ?>/images/home-avatar-1-rev.jpg"/><span>The same question, searched three times:<b class="d-block fw-semibold x-hm-170">"My basement flooded. Am I covered?"</b></span></p>
</div>
<div class="dx"><p class="dx-rule"><span class="g">Generative <small>writes the words</small></span><span class="d"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-auto-6-rev.svg" width="15"/>Deterministic <small>makes the decision</small></span></p><div class="dx-g"><div class="dx-a"><p class="dx-k">The copilot on its own</p><p class="dx-row"><small class="mono">Ask 1</small><span>"Yes, you are fully covered."</span><i class="v1">Covered</i></p><p class="dx-row"><small class="mono">Ask 2</small><span>"That depends on your deductible."</span><i class="v2">Depends</i></p><p class="dx-row"><small class="mono">Ask 3</small><span>"Flood damage is usually excluded."</span><i class="v3">Excluded</i></p><p class="dx-res"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-7-rev.svg" width="18"/>Three asks, three different decisions.</p></div><div class="dx-b"><p class="dx-k"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-auto-8-rev.svg" width="15"/>Deterministic, with Knowmax</p><p class="dx-row"><small class="mono">Ask 1</small><span>Good news, Megan.</span><i class="ok"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-auto-9-rev.svg" width="15"/>Covered in full</i></p><p class="dx-row"><small class="mono">Ask 2</small><span>I checked your policy.</span><i class="ok"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-auto-9-rev.svg" width="15"/>Covered in full</i></p><p class="dx-row"><small class="mono">Ask 3</small><span>You can relax.</span><i class="ok"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-auto-9-rev.svg" width="15"/>Covered in full</i></p><p class="dx-trace"><small>Decided by your rule</small>Homeowner → Burst pipe → Water add-on active → <b>Covered in full</b></p><p class="dx-res"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-10-rev.svg" width="18"/>The words change. The decision never does.</p></div></div></div>
<div class="cq"><input class="hx-r" id="cq0" name="cq" type="radio"/><input class="hx-r" id="cq1" name="cq" type="radio"/><div class="cq-l"><p class="cq-eb">Already using a copilot?</p><p class="cq-h">Keep it. <span>Knowmax makes it actually work.</span></p><p class="cq-sub">Your copilot is good with language. It does not know your policy, and it cannot act on it. Put Knowmax underneath and it can do both.</p><div aria-label="Show the copilot with or without Knowmax" class="cq-sw" role="radiogroup"><label class="o0" for="cq0">Copilot alone</label><label class="o1" for="cq1"><img alt="" class="kmi nb x-hm-2" decoding="async" height="21" src="<?php echo $km; ?>/svgs/home-top-1-rev.svg" width="22"/>With Knowmax</label></div><ul class="cq-list"><li><b>An approved resolution</b>, not a likely one</li><li><b>Your rules decide</b> coverage, refunds and eligibility</li><li><b>The work gets done</b>: claim opened, adjuster booked</li></ul></div><div class="cq-r"><div class="cq-win"><p class="cq-bar"><i></i><i></i><i></i><span>Your copilot</span></p><div class="cq-body"><span class="cq-u">My basement flooded from a burst pipe. Am I covered?</span><div class="cq-st s0"><span class="cq-ai g">Probably! Most home policies cover water damage.</span><p class="cq-tags"><span class="bad">No source</span><span class="bad">No rule checked</span><span class="bad">No action taken</span></p><p class="cq-out"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-7-rev.svg" width="18"/>The customer calls back tomorrow.</p></div><div class="cq-st s1"><span class="cq-ai k">Yes. Burst-pipe damage is covered in full under your water add-on.</span><p class="cq-tags"><span class="src">Policy v12, rule 4.2</span></p><p class="cq-acts"><span><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-10-rev.svg" width="18"/>Claim opened</span><span><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-10-rev.svg" width="18"/>Adjuster booked</span><span><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-10-rev.svg" width="18"/>Confirmation sent</span></p><p class="cq-out"><img alt="" class="x-hm-2" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-auto-10-rev.svg" width="18"/>Resolved in one conversation.</p></div></div></div><p class="cq-km"><img alt="" class="kmi nb x-hm-2" decoding="async" height="25" src="<?php echo $km; ?>/svgs/home-everywhere-1-rev.svg" width="26"/><span><b>Knowmax underneath</b>Approved knowledge, decision rules, actions</span></p></div></div>
<div class="d-flex flex-column x-hm-171">
<p class="m-0 fw-semibold text-uppercase x-hm-172">Not every reply needs a fixed path. These do.</p>
<p class="x-hm-173">Small talk and tips can stay generative. Money, promises and compliance cannot.</p>
<div class="d-grid x-hm-174">
<p class="gd-how"><img alt="" decoding="async" height="40" src="<?php echo $km; ?>/svgs/home-auto-11-rev.svg" width="40"/><b class="x-hm-175">When money moves</b>Refunds, credits, claims</p>
<p class="gd-how"><img alt="" decoding="async" height="40" src="<?php echo $km; ?>/svgs/home-auto-12-rev.svg" width="40"/><b class="x-hm-175">When a promise is made</b>Eligibility, deadlines, coverage</p>
<p class="gd-how"><img alt="" decoding="async" height="40" src="<?php echo $km; ?>/svgs/home-auto-13-rev.svg" width="40"/><b class="x-hm-175">When a regulator may ask why</b>Disclosures, complaints, consent</p>
<p class="gd-how"><img alt="" decoding="async" height="40" src="<?php echo $km; ?>/svgs/home-auto-14-rev.svg" width="40"/><b class="x-hm-175">When the rule just changed</b>Change it once, followed everywhere</p>
</div>
</div>
<div class="d-flex flex-wrap x-hm-176">
<p class="m-0 d-flex align-items-center x-hm-177"><i class="x-hm-178"></i><span><b class="fw-semibold x-hm-130">Generative:</b> written fresh each time</span></p>
<p class="m-0 d-flex align-items-center x-hm-177"><i class="x-hm-179"></i><span><b class="fw-semibold x-hm-130">Deterministic:</b> same decision, every time</span></p>
</div>
</div>
</div>
</section>
<section class="k-split k-wrap x-hm-16" id="venn">
<div class="d-flex flex-column x-hm-96">
<h2 class="k-h2">Resolutions, next steps and training <span class="k-serif">that finally agree.</span></h2>
<div aria-label="Knowmax core capabilities" class="d-flex flex-column x-hm-177" role="radiogroup">
<label class="kx-pick vn-t t-k"><input id="vk" name="venn" type="radio"/><i class="x-hm-12"></i>Know what is true</label>
<label class="kx-pick vn-t"><input id="vg" name="venn" type="radio"/><i class="x-hm-11"></i>Be guided to the next step</label>
<label class="kx-pick vn-t"><input id="vl" name="venn" type="radio"/><i class="x-hm-13"></i>Learn from every use</label>
</div>
<div class="x-hm-180">
<div class="vn-p p-k"><p class="m-0 x-hm-181">One governed source of truth, federated from every system you already run.</p><p class="m-0 d-flex flex-wrap gap-2"><span>Federation</span><span>Knowledge intelligence</span><span>Cited AI answers</span></p></div>
<div class="vn-p p-g"><p class="m-0 x-hm-181">Flows and visual guides decide the next step, then take it in your systems.</p><p class="m-0 d-flex flex-wrap gap-2"><span>Flows</span><span>Visual guides</span><span>Automation orchestrator</span></p></div>
<div class="vn-p p-l"><p class="m-0 x-hm-181">People train on the same knowledge they use live, so skills never drift from policy.</p><p class="m-0 d-flex flex-wrap gap-2"><span>Learning paths</span><span>Assessments</span><span>AI coaching</span></p></div>
</div>
</div>
<div class="d-flex flex-column align-items-center x-hm-182">
<div class="position-relative x-hm-183">
<label aria-label="Know" class="vn-c c-know start-0 top-0" for="vk"></label>
<label aria-label="Guide" class="vn-c c-guide top-0 x-hm-184" for="vg"></label>
<label aria-label="Learn" class="vn-c c-learn x-hm-185" for="vl"></label>
<p class="m-0 position-absolute text-center fw-semibold pe-none x-hm-186">Know</p>
<p class="m-0 position-absolute text-center fw-semibold pe-none x-hm-187">Guide</p>
<p class="m-0 position-absolute text-center fw-semibold pe-none x-hm-188">Learn</p>
<p class="m-0 position-absolute start-50 d-flex align-items-center rounded-pill text-white fw-semibold pe-none text-nowrap x-hm-189"><span class="kmx kdk x-hm-190"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-brain-2-rev.svg"/></span></p>
</div>
</div>
<div class="mt-3 d-flex flex-column x-hm-191"><div class="d-grid x-hm-192"><p class="m-0 d-flex flex-column x-hm-193"><span class="d-flex align-items-center fw-semibold text-uppercase x-hm-194"><i class="rounded-circle x-hm-195"></i>A knowledge base</span><span class="fw-semibold x-hm-196">stops at Know.</span></p><p class="m-0 d-flex flex-column x-hm-193"><span class="d-flex align-items-center fw-semibold text-uppercase x-hm-194"><i class="rounded-circle x-hm-197"></i>A guidance tool</span><span class="fw-semibold x-hm-196">stops at Guide.</span></p><p class="m-0 d-flex flex-column x-hm-193"><span class="d-flex align-items-center fw-semibold text-uppercase x-hm-194"><i class="rounded-circle x-hm-198"></i>A learning system</span><span class="fw-semibold x-hm-196">stops at Learn.</span></p></div><p class="m-0 d-flex flex-wrap align-items-center justify-content-center text-center fw-semibold x-hm-199"><span class="kmx vw"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-venn-1-rev.svg"/></span><span>is <span class="k-serif">where all three meet.</span></span></p></div>
</section>
<section class="k-wrap d-flex flex-column x-hm-139" id="flows">
<div class="d-flex flex-column align-items-center text-center x-hm-143">
<h2 class="k-h2 x-hm-18">Procedures nobody follows <span class="k-serif">become work that gets done.</span></h2>
<p class="m-0 x-hm-200">This is agentic knowledge. A knowledge base stores the procedure. Knowmax turns it into a guided flow with the actions built in, ready for a person or an AI agent to carry out.</p>
</div>
<div class="d-flex flex-column gap-3" id="sop">
<div class="d-flex flex-wrap x-hm-177">
<p class="sp-st m-0 x-hm-15">1. AI reads the SOP</p>
<p class="sp-st m-0 x-hm-201">2. It builds the flow</p>
<p class="sp-st m-0 x-hm-202">3. Automation is embedded</p>
<p class="sp-st m-0 x-hm-203">4. Sign off and assign</p>
</div>
<div class="d-flex flex-wrap gap-3 align-items-stretch">
<div class="d-flex flex-column x-hm-204">
<p class="m-0 d-flex flex-wrap justify-content-between fw-semibold text-uppercase x-hm-205"><span class="x-hm-130">Water damage claims SOP</span><span>14 pages</span></p>
<p class="m-0"><b class="fw-semibold x-hm-130">4.1 Coverage.</b> <span class="sp-hl x-hm-206">Confirm the policy type and the cause of the damage.</span> Where <span class="sp-hl x-hm-207">the cause is a burst pipe and the water damage add-on is active, the loss is covered in full.</span></p>
<p class="m-0"><b class="fw-semibold x-hm-130">4.2 Exclusions.</b> <span class="sp-hl x-hm-208">Storm surge is excluded and the customer must be referred to the flood program.</span></p>
<p class="m-0"><b class="fw-semibold x-hm-130">4.3 Handling.</b> <span class="sp-hl x-hm-209">Open a claim and book an adjuster within 24 hours.</span> <span class="sp-hl x-hm-210">Send written confirmation.</span></p>
<span class="kx-sk x-hm-211"></span><span class="kx-sk x-hm-212"></span><span class="kx-sk x-hm-213"></span><span class="kx-sk x-hm-214"></span>
<p class="x-hm-215">Page 6 of 14</p>
</div>
<div class="overflow-hidden d-flex flex-column x-hm-216">
<div class="d-flex flex-wrap align-items-center justify-content-between fw-semibold x-hm-217">
<p class="m-0 d-flex align-items-center x-hm-177">Flow builder<span class="fw-medium x-hm-109">Water damage claims, draft v8</span></p>
<p class="m-0 d-flex flex-wrap align-items-center gap-2"><span class="rounded-pill x-hm-218">30 steps</span><span class="d-flex align-items-center rounded-pill x-hm-219"><i class="my-0 mx-1 x-hm-220"></i>9 automations</span><span class="x-hm-221">Test</span><span class="text-white x-hm-222">Publish</span></p>
</div>
<div class="tbc">
<div aria-label="A decision tree with thirty steps being built: policy type, cause of damage, checks and actions, with automations attached to the action steps" class="tb-tree position-relative x-hm-223" role="img">
<img alt="" class="tb-w position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100" decoding="async" src="<?php echo $km; ?>/svgs/home-flows-1-rev.svg"/>
<span class="tb-n ts x-hm-224">Water damage claim</span>
<span class="tb-n tq x-hm-225">Policy type?</span>
<span class="tb-n tn x-hm-226">Homeowner</span>
<span class="tb-n tn x-hm-227">Renter</span>
<span class="tb-n tn x-hm-228">Landlord</span>
<span class="tb-n tq x-hm-229">Cause of damage?</span>
<span class="tb-n tq x-hm-230">Contents or building?</span>
<span class="tb-n tq x-hm-231">Tenant at fault?</span>
<span class="tb-n tn x-hm-232">Burst pipe</span>
<span class="tb-n tn x-hm-233">Appliance leak</span>
<span class="tb-n tn x-hm-234">Storm surge</span>
<span class="tb-n tn x-hm-235">Contents</span>
<span class="tb-n tn x-hm-236">Building</span>
<span class="tb-n tn x-hm-237">Yes</span>
<span class="tb-n tn x-hm-238">No</span>
<span class="tb-n to x-hm-239">Check add-on<i class="tb-z x-hm-240"></i></span>
<span class="tb-n to x-hm-241">Appliance under 10 years?</span>
<span class="tb-n to x-hm-242">Flood exclusion</span>
<span class="tb-n to x-hm-243">Check contents limit<i class="tb-z x-hm-244"></i></span>
<span class="tb-n to x-hm-245">Not on this policy</span>
<span class="tb-n to x-hm-246">Recovery case</span>
<span class="tb-n to x-hm-247">Covered</span>
<span class="tb-n ta x-hm-248">Open claim, book adjuster<i class="tb-z x-hm-207"></i></span>
<span class="tb-n ta x-hm-249">Open claim<i class="tb-z x-hm-250"></i></span>
<span class="tb-n ta x-hm-251">Decline, explain wear</span>
<span class="tb-n ta x-hm-252">Refer to flood program<i class="tb-z x-hm-253"></i></span>
<span class="tb-n ta x-hm-254">Open contents claim<i class="tb-z x-hm-208"></i></span>
<span class="tb-n ta x-hm-255">Refer landlord's insurer<i class="tb-z x-hm-256"></i></span>
<span class="tb-n ta x-hm-257">Notify recovery team<i class="tb-z x-hm-258"></i></span>
<span class="tb-n ta x-hm-259">Open claim<i class="tb-z x-hm-208"></i></span>
<p class="sp-ok m-0 position-absolute end-0 bottom-0 d-flex align-items-center rounded-pill text-white fw-semibold x-hm-260"><img alt="" class="rounded-circle object-fit-cover x-hm-261" src="<?php echo $km; ?>/images/home-avatar-daniel-rev.jpg"/>Approved by Daniel. Live.</p>
</div>
<div class="tb-alt"><p class="text-white x-hm-121"><small class="x-hm-262">Start</small>Water damage claim</p><p class="x-hm-263"><small>Questions</small>Policy type? Cause of damage? Contents or building?</p><p class="x-hm-264"><small>Answers</small>Homeowner, renter, landlord. Burst pipe, appliance leak, storm surge.</p><p class="x-hm-265"><small>Checks</small>Add-on, contents limit, flood exclusion</p><p class="x-hm-266"><small>Actions</small>Open claim, book adjuster, refer or decline</p><p class="fw-medium x-hm-267">30 steps and 9 automations. The full flow shows on a wider screen.</p></div>
</div>
<p class="tb-lg"><span><i class="ts"></i>Start</span><span><i></i>Question</span><span><i class="tn"></i>Answer</span><span><i class="to"></i>Check</span><span><i class="ta"></i>Action</span><span><i class="tz"></i>Automation attached</span></p>
</div>
</div>
<div class="sp-gov d-flex flex-column x-hm-268">
<div class="d-flex flex-wrap align-items-center justify-content-between x-hm-269">
<p class="m-0 fw-semibold x-hm-270">Nothing goes live <span class="fst-italic fw-normal x-hm-134">without your sign-off.</span></p>
<p class="m-0 d-flex align-items-center gap-2 rounded-pill fw-semibold x-hm-271"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-flows-2-rev.svg" width="14"/>Publish review, v8. Approved.</p>
</div>
<div class="d-grid x-hm-272">
<p class="gv-s"><span><i aria-hidden="true" class="d-flex align-items-center justify-content-center x-hm-12"><img alt="" decoding="async" height="17" src="<?php echo $km; ?>/svgs/home-flows-3-rev.svg" width="17"/></i><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-flows-4-rev.svg" width="20"/></span><b>1. Drafted by AI</b>From the 14-page SOP. Every step links to its source line.</p>
<p class="gv-s"><span><img alt="" src="<?php echo $km; ?>/images/home-flows-photo-rev.jpg"/><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-flows-4-rev.svg" width="20"/></span><b>2. Reviewed by the owner</b>Elena, claims lead. Edited 2 steps.</p>
<p class="gv-s"><span><img alt="" src="<?php echo $km; ?>/images/home-avatar-daniel-rev.jpg"/><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-flows-4-rev.svg" width="20"/></span><b>3. Compliance sign-off</b>Daniel, compliance. Approved.</p>
<p class="gv-s x-hm-273"><span><img alt="" class="kmi kdk x-hm-2" decoding="async" height="32" src="<?php echo $km; ?>/svgs/home-flows-5-rev.svg" width="34"/><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-flows-4-rev.svg" width="20"/></span><b class="text-white">4. Assigned and published</b>Live only for the teams, roles and channels it applies to.</p>
</div>
<div class="as-r"><p class="as-h">Assigned to</p><div class="as-l"><p class="as-g"><small>Departments</small><span><u>Claims</u><u>Customer care</u></span></p><p class="as-g"><small>Roles</small><span><u>Tier 1 agents</u><u>Supervisors</u><u>AI agents</u></span></p><p class="as-g"><small>Category</small><span><u>Home insurance</u><u>Water damage</u></span></p><p class="as-g"><small>Regions</small><span><u>US</u><u>EU</u></span></p><p class="as-g"><small>Channels</small><span><u>Voice</u><u>Chat</u><u>Help center</u></span></p></div></div>
<div class="d-grid x-hm-274">
<p class="gv-k"><small>Tested</small>30 of 30 paths passed</p>
<p class="gv-k"><small>Versioned</small>v7 kept for rollback</p>
<p class="gv-k"><small>Audit trail</small>Every change logged</p>
<p class="gv-k"><small>Access</small>Set by role and channel</p>
<p class="gv-k"><small>Automations</small>9, each permission-scoped</p>
<p class="gv-k"><small>Review date</small>Re-certify in 90 days</p>
</div>
</div>
</div>
<div class="d-flex flex-column gap-4">
<p class="m-0 text-center fw-semibold x-hm-167">Then it runs, <span class="fst-italic fw-normal x-hm-134">for a person or an AI agent.</span></p>
<div class="overflow-hidden x-hm-275" id="desk">
<div class="d-flex flex-wrap align-items-center justify-content-between fw-semibold x-hm-276">
<p class="m-0 d-flex align-items-center x-hm-177"><img alt="" class="kmi x-hm-2" decoding="async" height="23" src="<?php echo $km; ?>/svgs/home-flows-6-rev.svg" width="24"/>Water damage claims flow<span class="fw-medium x-hm-109">Approved v8</span></p>
<p class="m-0 rounded-pill x-hm-277">One flow. Two ways to run it.</p>
</div>
<div class="d-flex flex-column x-hm-278">
<p class="m-0 d-flex flex-wrap align-items-center x-hm-279"><img alt="" class="rounded-circle object-fit-cover x-hm-280" src="<?php echo $km; ?>/images/home-avatar-1-rev.jpg"/><span class="text-white fw-medium x-hm-281">My basement flooded last night. Am I covered?</span><span class="ms-auto d-flex flex-wrap align-items-center gap-2 fw-semibold x-hm-282"><span class="x-hm-109">Megan Carter, homeowner policy. Intent from the CCaaS</span><span class="rounded-pill x-hm-283">Water damage claim</span></span></p>
<div aria-label="Steps of the guided flow" class="d-flex flex-wrap x-hm-284" role="radiogroup">
<label class="kx-pick dk-tab"><input name="desk" type="radio" value="1"/>1. Cause</label>
<label class="kx-pick dk-tab x-hm-201"><input name="desk" type="radio" value="2"/>2. Cover</label>
<label class="kx-pick dk-tab x-hm-202"><input name="desk" type="radio" value="3"/>3. Action</label>
<label class="kx-pick dk-tab x-hm-203"><input name="desk" type="radio" value="4"/>4. Done</label>
</div>
<div class="d-grid">
<div class="dk-s k1">
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-11"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-7-rev.svg" width="15"/></i>Human agent<small>On the desktop</small></p><p class="m-0 fw-semibold x-hm-285">What caused the damage?</p><p class="m-0 x-hm-286">Ask: "Where is the water coming from?"</p><span class="dk-o x-hm-287">Burst pipe</span><span class="dk-o">Appliance leak</span><span class="dk-o">Storm surge</span></div>
<div class="dk-c text-white x-hm-121"><p class="dk-w text-white"><i aria-hidden="true" class="x-hm-288"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-flows-8-rev.svg" width="14"/></i>Automation orchestrator<small class="x-hm-262">Shared</small></p><p class="dk-l mono"><b>CCaaS</b>Intent received<i></i></p><p class="dk-l mono"><b>CRM</b>Customer and policy loaded<i></i></p><p class="dk-n x-hm-262">Step 1 of 4. Same step for both.</p></div>
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-12"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-9-rev.svg" width="15"/></i>AI agent<small>In the conversation</small></p><span class="dk-b">Where is the water coming from?</span><span class="dk-b c">A pipe burst in the basement.</span><p class="dk-n">Captured as <span class="fw-semibold x-hm-289">Burst pipe</span></p></div>
</div>
<div class="dk-s k2 x-hm-201">
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-11"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-7-rev.svg" width="15"/></i>Human agent<small>On the desktop</small></p><p class="m-0 fw-semibold x-hm-285">Cover checked for you</p><span class="dk-o d-flex justify-content-between x-hm-290">Homeowner policy<span class="x-hm-147">Active</span></span><span class="dk-o d-flex justify-content-between x-hm-290">Water damage add-on<span class="x-hm-147">Found</span></span><p class="m-0 fw-semibold x-hm-291">Covered in full</p><p class="m-0 x-hm-286">Say: "Good news, this is covered under your policy."</p></div>
<div class="dk-c text-white x-hm-121"><p class="dk-w text-white"><i aria-hidden="true" class="x-hm-288"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-flows-8-rev.svg" width="14"/></i>Automation orchestrator<small class="x-hm-262">Shared</small></p><p class="dk-l mono"><b>CCaaS</b>Intent received<i></i></p><p class="dk-l mono"><b>CRM</b>Customer and policy loaded<i></i></p><p class="dk-l mono"><b>Policy admin</b>Add-ons checked<i></i></p><p class="dk-n x-hm-262">Step 2 of 4. Same decision for both.</p></div>
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-12"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-9-rev.svg" width="15"/></i>AI agent<small>In the conversation</small></p><span class="dk-b">Good news, Megan. This is covered in full under your policy.</span><p class="dk-n">Decision from the flow <span class="au-lock x-hm-292">Covered in full</span></p></div>
</div>
<div class="dk-s k3 x-hm-202">
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-11"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-7-rev.svg" width="15"/></i>Human agent<small>On the desktop</small></p><p class="m-0 fw-semibold x-hm-285">Next best action</p><p class="m-0 x-hm-293">Open the claim and book an adjuster within 24 hours.</p><span class="align-self-start text-white fw-semibold x-hm-294">Run for me</span><p class="dk-n">Three systems, one click.</p></div>
<div class="dk-c text-white x-hm-121"><p class="dk-w text-white"><i aria-hidden="true" class="x-hm-288"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-flows-8-rev.svg" width="14"/></i>Automation orchestrator<small class="x-hm-262">Shared</small></p><p class="dk-l mono"><b>Claims core</b>Open claim<i class="w"></i></p><p class="dk-l mono"><b>Scheduling</b>Book adjuster<i class="w"></i></p><p class="dk-l mono"><b>Messaging</b>Send confirmation<i class="w"></i></p><p class="dk-n x-hm-262">Step 3 of 4. Same actions for both.</p></div>
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-12"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-9-rev.svg" width="15"/></i>AI agent<small>In the conversation</small></p><span class="dk-b">I am opening your claim and booking an adjuster now.</span><p class="dk-n">Runs the same three actions, within its permissions.</p></div>
</div>
<div class="dk-s k4 x-hm-203">
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-11"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-7-rev.svg" width="15"/></i>Human agent<small>On the desktop</small></p><p class="m-0 fw-semibold x-hm-285">Resolved on this call</p><span class="dk-o d-flex justify-content-between x-hm-290">Claim opened<span class="x-hm-147">Done</span></span><span class="dk-o d-flex justify-content-between x-hm-290">Adjuster, tomorrow 9 am<span class="x-hm-147">Booked</span></span><span class="dk-o d-flex justify-content-between x-hm-290">Confirmation by text<span class="x-hm-147">Sent</span></span><p class="dk-n">Case notes were written for her.</p></div>
<div class="dk-c text-white x-hm-121"><p class="dk-w text-white"><i aria-hidden="true" class="x-hm-288"><img alt="" decoding="async" height="14" src="<?php echo $km; ?>/svgs/home-flows-8-rev.svg" width="14"/></i>Automation orchestrator<small class="x-hm-262">Shared</small></p><p class="dk-l mono"><b>Claims core</b>Claim opened<i></i></p><p class="dk-l mono"><b>Scheduling</b>Adjuster booked<i></i></p><p class="dk-l mono"><b>Messaging</b>Confirmation sent<i></i></p><p class="dk-l mono"><b>CRM</b>Case notes written<i></i></p></div>
<div class="dk-c"><p class="dk-w"><i aria-hidden="true" class="x-hm-12"><img alt="" decoding="async" height="15" src="<?php echo $km; ?>/svgs/home-flows-9-rev.svg" width="15"/></i>AI agent<small>In the conversation</small></p><span class="dk-b">Your claim is open. An adjuster will visit tomorrow at 9 am. I have sent the confirmation by text.</span><p class="dk-n">Resolved in the conversation. No handoff.</p></div>
</div>
</div>
</div>
</div>
<p class="pr-chip"><u>Customer result</u><b>27% lower</b>average handle time, global telecom operator</p>
</div>
</section>
<section class="x-hm-266" id="guides">
<div class="k-wrap d-flex flex-column x-hm-295">
<div class="d-flex flex-wrap align-items-end justify-content-between x-hm-296">
<div class="d-flex flex-column x-hm-297">
<h2 class="k-h2">Fewer calls, because customers <span class="k-serif">can see what to do.</span></h2>
<p class="m-0 x-hm-298">Visual guides walk an agent, or the customer on their own phone, through your app or device one picture at a time.</p>
</div>
<div aria-label="Choose a visual guide example" class="d-flex flex-wrap p-1 rounded-pill x-hm-299" role="radiogroup">
<label class="kx-pick gt g1"><input id="gt1" name="gtab" type="radio"/>In an app</label>
<label class="kx-pick gt"><input id="gt2" name="gtab" type="radio"/>On a device</label>
</div>
</div>
<div class="gx">
<div class="x-hm-300">
<div class="gw d-flex" id="guide">
<div class="d-flex flex-column gap-4 x-hm-301">
<div aria-label="Steps in the visual guide" class="d-flex flex-column x-hm-177" role="radiogroup">
<p class="fw-semibold text-uppercase x-hm-302">Lost card: freeze and replace</p>
<label class="kx-pick gd-step"><input name="guide" type="radio" value="1"/><b>1</b>Open Cards and choose the card</label>
<label class="kx-pick gd-step x-hm-303"><input name="guide" type="radio" value="2"/><b>2</b>Switch on Freeze card</label>
<label class="kx-pick gd-step x-hm-304"><input name="guide" type="radio" value="3"/><b>3</b>Report it lost or stolen</label>
<label class="kx-pick gd-step x-hm-305"><input name="guide" type="radio" value="4"/><b>4</b>Confirm where the new card goes</label>
</div>
<p class="m-0 align-self-start d-flex align-items-center rounded-pill fw-semibold x-hm-306"><img alt="" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-guides-1-rev.svg" width="18"/>Sent to the customer's phone during the call</p>
</div>
<div class="d-flex justify-content-center x-hm-307">
<div aria-label="Phone showing a banking app, with the control for the current step highlighted" class="mw-100 x-hm-308" role="img">
<div class="d-grid overflow-hidden x-hm-309">
<div class="gd-s s1">
<p class="ph-h">Cards</p>
<div class="ph-card"><span>Everyday debit</span><span class="x-hm-310">•••• 4821</span><span class="ph-hot"></span></div>
<span class="ph-tip x-hm-311">Tap this card</span>
<div class="ph-list"><p>Freeze card<span class="ph-tog"></span></p><p>Report lost or stolen<span>›</span></p><p>View PIN<span>›</span></p><p>Spending limits<span>›</span></p></div>
<div class="ph-list"><p>Savings card<span class="x-hm-109">•••• 0937</span></p></div>
</div>
<div class="gd-s s2 x-hm-303">
<p class="ph-h">Cards</p>
<div class="ph-card x-hm-312"><span>Everyday debit</span><span class="x-hm-310">•••• 4821</span><span class="position-absolute rounded-pill fw-semibold x-hm-313">Frozen</span></div>
<div class="ph-list"><p>Freeze card<span class="ph-tog on"></span><span class="ph-hot top-50 x-hm-314"></span></p><p>Report lost or stolen<span>›</span></p><p>View PIN<span>›</span></p><p>Spending limits<span>›</span></p></div>
<span class="ph-tip x-hm-311">Payments are now blocked</span>
<div class="ph-list"><p>Savings card<span class="x-hm-109">•••• 0937</span></p></div>
</div>
<div class="gd-s s3 x-hm-304">
<p class="ph-h">What happened?</p>
<p class="m-0 x-hm-286">Everyday debit ending 4821</p>
<div class="ph-list"><p class="x-hm-315">I lost it<span class="rounded-circle x-hm-316"></span><span class="ph-hot x-hm-317"></span></p><p>It was stolen<span class="rounded-circle x-hm-318"></span></p><p>It is damaged<span class="rounded-circle x-hm-318"></span></p></div>
<span class="ph-tip x-hm-319">Choose the reason</span>
<div class="ph-list"><p class="flex-column align-items-start gap-1"><span class="x-hm-320">Last payment</span>Grocery store, yesterday</p><p>I do not recognize this<span>›</span></p></div>
<p class="ph-btn mt-auto">Continue</p>
</div>
<div class="gd-s s4 x-hm-305">
<p class="ph-h">Replacement card</p>
<div class="ph-list"><p class="flex-column align-items-start gap-1"><span class="x-hm-320">Deliver to</span>Home address on file</p><p>Use a different address<span>›</span></p></div>
<div class="ph-list"><p>Arrives in<span class="x-hm-109">3 to 5 working days</span></p><p>Old card<span class="x-hm-109">Cancelled today</span></p><p>Digital card<span class="fw-semibold x-hm-144">Ready now</span></p></div>
<span class="ph-tip start-50 x-hm-321">Confirm to finish</span>
<p class="ph-btn mt-auto">Order replacement<span class="ph-hot"></span></p>
</div>
</div>
</div>
</div>
</div>
<div class="gw" id="guide2">
<div class="d-flex flex-column x-hm-322">
<p class="fw-semibold text-uppercase x-hm-323">Home internet: fix a red light</p>
<label class="kx-pick gd-step"><input name="guide2" type="radio" value="1"/><b>1</b>Check the lights. Internet is red</label>
<label class="kx-pick gd-step x-hm-303"><input name="guide2" type="radio" value="2"/><b>2</b>Unplug and reseat the green fiber cable</label>
<label class="kx-pick gd-step x-hm-304"><input name="guide2" type="radio" value="3"/><b>3</b>Hold the reset pin for ten seconds</label>
<label class="kx-pick gd-step x-hm-305"><input name="guide2" type="radio" value="4"/><b>4</b>Wait for Internet to turn green</label>
<p class="align-self-start d-flex align-items-center rounded-pill fw-semibold x-hm-324"><img alt="" decoding="async" height="18" src="<?php echo $km; ?>/svgs/home-guides-1-rev.svg" width="18"/>Spoken by the AI voice agent, shown on the customer's phone</p>
</div>
<div class="x-hm-325">
<div class="d-grid overflow-hidden x-hm-326">
<div class="gd-s e1 p-0 gap-0"><img alt="Front of a home internet router with five status lights" class="d-block w-100 x-hm-116" decoding="async" src="<?php echo $km; ?>/svgs/home-guides-2-rev.svg"/><span class="ph-hot x-hm-327"></span><span class="ph-tip x-hm-328">Red and blinking</span><p class="m-0 text-center fw-semibold x-hm-329">Front of the router</p></div>
<div class="gd-s e2 p-0 gap-0 x-hm-303"><img alt="Back of the router showing the power, fiber, network and reset ports" class="d-block w-100 x-hm-116" decoding="async" src="<?php echo $km; ?>/svgs/home-guides-3-rev.svg"/><span class="ph-hot top-50 x-hm-330"></span><span class="ph-tip x-hm-331">Pull out, push back until it clicks</span><p class="m-0 text-center fw-semibold x-hm-329">Back of the router</p></div>
<div class="gd-s e3 p-0 gap-0 x-hm-304"><img alt="Back of the router showing the power, fiber, network and reset ports" class="d-block w-100 x-hm-116" decoding="async" src="<?php echo $km; ?>/svgs/home-guides-4-rev.svg"/><span class="ph-hot top-50 x-hm-332"></span><span class="ph-tip x-hm-333">Use a paper clip</span><p class="m-0 text-center fw-semibold x-hm-329">Back of the router</p></div>
<div class="gd-s e4 p-0 gap-0 x-hm-305"><img alt="Front of a home internet router with five status lights" class="d-block w-100 x-hm-116" decoding="async" src="<?php echo $km; ?>/svgs/home-guides-5-rev.svg"/><span class="ph-hot x-hm-334"></span><span class="ph-tip x-hm-335">Solid green: you are online</span><p class="m-0 text-center fw-semibold x-hm-329">Front of the router</p></div>
</div>
</div>
</div>
</div>
<div class="d-flex flex-column x-hm-290">
<p class="gx-c"><span aria-hidden="true" class="d-flex align-items-center x-hm-177"><span class="position-relative x-hm-336"><i class="position-absolute rounded-circle x-hm-337"></i></span><span class="x-hm-338">→</span><span class="d-flex flex-column gap-1 x-hm-339"><i class="x-hm-340"></i><i class="x-hm-341"></i><i class="x-hm-341"></i></span></span><b>Built from your own screens</b>Screenshots or photos in. A step-by-step guide out.</p>
<p class="gx-c"><b>Sent wherever the customer is</b><span class="r"><u>Agent desktop</u><u>Text message</u><u>Chat</u><u>Help center</u></span></p>
<p class="gx-c"><span aria-hidden="true" class="d-flex"><img alt="" class="rounded-circle object-fit-cover x-hm-342" src="<?php echo $km; ?>/images/home-avatar-2-rev.jpg"/><img alt="" class="rounded-circle object-fit-cover x-hm-343" src="<?php echo $km; ?>/images/home-avatar-1-rev.jpg"/><img alt="" class="rounded-circle object-fit-cover x-hm-343" src="<?php echo $km; ?>/images/home-avatar-3-rev.jpg"/></span><b>One guide, three audiences</b>Agents, customers and field teams follow the same pictures.</p>
</div>
</div>
</div>
</section>
<section class="k-wrap d-flex flex-column align-items-center x-hm-139" id="stack">
<div class="d-flex flex-column align-items-center text-center x-hm-17">
<h2 class="k-h2 x-hm-344">Stop rebuilding knowledge for every platform. <span class="k-serif">Build it once, use it everywhere.</span></h2>
<p class="m-0 x-hm-345">Every platform in your stack has a knowledge feature built for itself. Knowmax is built for all of them.</p>
</div>
<div class="sx">
<div class="sx-v v9"><div class="sx-fin"><p class="m-0 text-center fw-semibold x-hm-167">You already keep your context out of any one platform. <span class="fst-italic fw-normal x-hm-134">Your knowledge belongs there too.</span></p>
<div class="an-g d-grid align-items-center x-hm-346">
<div class="d-flex flex-column x-hm-347">
<p class="m-0 fw-semibold text-uppercase x-hm-348">Context, today</p>
<div aria-hidden="true" class="d-flex flex-column">
<div class="d-grid gap-2 x-hm-349"><span class="fw-semibold text-center x-hm-350">CCaaS</span><span class="fw-semibold text-center x-hm-350">CRM</span><span class="fw-semibold text-center x-hm-350">AI agent</span></div>
<img alt="" class="d-block w-100 x-hm-351" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-1-rev.svg"/>
<div class="d-flex align-items-center justify-content-center text-center x-hm-352"><img alt="" class="rounded-circle object-fit-cover x-hm-169" src="<?php echo $km; ?>/images/home-avatar-1-rev.jpg"/><span class="d-flex flex-column x-hm-353"><b class="fw-semibold x-hm-293">Customer data you own</b><span class="x-hm-354">Profiles, policy details, bookings, history</span></span></div>
</div>
<p class="m-0 x-hm-355">Customer context sits in a layer you own, so every platform can use it and none can lock it in.</p>
</div>
<span aria-hidden="true" class="an-eq rounded-circle text-white d-flex align-items-center justify-content-center fw-semibold x-hm-356">=</span>
<div class="d-flex flex-column x-hm-357">
<p class="m-0 fw-semibold text-uppercase x-hm-358">Knowledge, with Knowmax</p>
<div aria-hidden="true" class="d-flex flex-column">
<div class="d-grid gap-2 x-hm-349"><span class="fw-semibold text-center x-hm-350">CCaaS</span><span class="fw-semibold text-center x-hm-350">CRM</span><span class="fw-semibold text-center x-hm-350">AI agent</span></div>
<img alt="" class="d-block w-100 x-hm-351" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-2-rev.svg"/>
<div class="d-flex align-items-center justify-content-center text-white text-center x-hm-359"><img alt="" class="kmi kdk x-hm-2" decoding="async" height="27" src="<?php echo $km; ?>/svgs/home-stack-3-rev.svg" width="28"/><span class="d-flex flex-column x-hm-353"><b class="fw-semibold x-hm-293">Knowledge you own</b><span class="x-hm-360">Policies, procedures, approved answers</span></span></div>
</div>
<p class="m-0 x-hm-355">Your knowledge works the same way: owned by you, used by every platform, governed in one place.</p>
</div>
</div>
<div class="sx-wrap"><div class="iso"><img alt="" class="iso-svg" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-4-rev.svg"/><div class="iso-lg"><p class="iso-k r"><small><i></i>Rented, replaceable</small><b>The CX layer</b><span>CCaaS, CRM and AI agents. Change them when the market moves.</span></p><p class="iso-k f"><small><i class="m"></i><i class="b"></i>Feeds every platform</small><b>Context and knowledge, together</b><span>Context says who is asking. Knowledge says what is true. Every platform gets both.</span></p><p class="iso-k o"><small><i></i>Owned, infrastructure</small><b>Your foundation</b><span>Customer context in your data layer. Knowledge in Knowmax. Nothing is rebuilt when a platform changes.</span></p></div></div></div></div></div>
</div>
<div class="w-100 d-flex flex-column x-hm-361">
<div class="d-flex flex-wrap gap-3">
<div class="fd-k"><p class="d-flex flex-column gap-1 x-hm-362"><b class="fw-semibold x-hm-363">CCaaS</b><span class="x-hm-286">Genesys, Webex and more</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-5-rev.svg" width="20"/><span><small>Built to</small>Route and run conversations</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-6-rev.svg" width="20"/><span><small>Its knowledge feature</small>Articles for its own agent screen</span></p>
<p class="fd-r pb-0"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-7-rev.svg" width="20"/><span><small>Not built to</small>Feed your CRM, your bots or your trainers</span></p></div>
<div class="fd-k"><p class="d-flex flex-column gap-1 x-hm-362"><b class="fw-semibold x-hm-363">CRM</b><span class="x-hm-286">Salesforce, Microsoft Dynamics, SAP</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-5-rev.svg" width="20"/><span><small>Built to</small>Hold customer records and cases</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-6-rev.svg" width="20"/><span><small>Its knowledge feature</small>Articles attached to cases</span></p>
<p class="fd-r pb-0"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-7-rev.svg" width="20"/><span><small>Not built to</small>Guide a live call step by step, or act</span></p></div>
<div class="fd-k"><p class="d-flex flex-column gap-1 x-hm-362"><b class="fw-semibold x-hm-363">Agentic AI platform</b><span class="x-hm-286">Any AI agent, over MCP</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-5-rev.svg" width="20"/><span><small>Built to</small>Reason, converse and take action</span></p>
<p class="fd-r"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-6-rev.svg" width="20"/><span><small>Its knowledge feature</small>Whatever files it was given</span></p>
<p class="fd-r pb-0"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-7-rev.svg" width="20"/><span><small>Not built to</small>Govern, version or correct what it knows</span></p></div>
</div>
<div aria-hidden="true" class="d-grid gap-3 x-hm-364">
<img alt="" class="d-block x-hm-365" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-8-rev.svg"/><img alt="" class="d-block x-hm-365" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-9-rev.svg"/><img alt="" class="d-block x-hm-365" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-10-rev.svg"/>
</div>
<div class="position-relative z-1 text-white d-flex flex-column gap-3 x-hm-366">
<img alt="" class="fd-wave" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-11-rev.svg"/>
<div class="d-flex flex-wrap align-items-center justify-content-between x-hm-367">
<p class="m-0 d-flex align-items-center gap-3 fw-semibold x-hm-368"><span class="kmx kdk"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-brain-2-rev.svg"/></span><span><span class="fst-italic fw-normal x-hm-369">governed knowledge</span></span></p>
</div>
<div class="d-flex flex-wrap x-hm-370">
<p class="fx m-0 x-hm-371"><i class="x-hm-372"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-stack-12-rev.svg" width="22"/></i><span><small class="x-hm-373">To your CCaaS</small><br/>The next best step, live on the call</span></p>
<p class="fx m-0 x-hm-374"><i class="x-hm-375"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-stack-13-rev.svg" width="22"/></i><span><small class="x-hm-376">To your CRM</small><br/>The right flow, pre-filled, notes written back</span></p>
<p class="fx m-0 x-hm-377"><i class="x-hm-378"><img alt="" decoding="async" height="20" src="<?php echo $km; ?>/svgs/home-stack-14-rev.svg" width="20"/></i><span><small class="x-hm-379">To your AI agent</small><br/>A governed answer, a flow to follow, tools to call</span></p>
</div>
</div>
<div class="position-relative z-2 d-flex flex-column x-hm-380">
<img alt="" class="fd-wave" decoding="async" src="<?php echo $km; ?>/svgs/home-stack-15-rev.svg"/>
<p class="m-0 fw-semibold text-uppercase x-hm-381">Where your knowledge already lives</p>
<div class="d-flex flex-wrap fw-semibold x-hm-382">
<span class="x-hm-383">SharePoint</span><span class="x-hm-383">Confluence</span><span class="x-hm-383">Visio flowcharts</span><span class="x-hm-383">PDFs</span><span class="x-hm-383">Shared drives</span>
</div>
</div>
</div>
</section>
<section id="integrations"><div aria-hidden="true" class="wh"><div class="wh-i x-hm-384"><span class="lgo"><img alt="Salesforce" class="x-hm-385" src="<?php echo $km; ?>/images/logo-salesforce-rev.png"/></span></div><div class="wh-i x-hm-386"><span class="lgo"><img alt="Zendesk" class="x-hm-387" src="<?php echo $km; ?>/images/logo-zendesk-rev.png"/></span></div><div class="wh-i x-hm-388"><span class="lgo"><img alt="Webex by Cisco" class="x-hm-351" src="<?php echo $km; ?>/images/logo-webex-rev.png"/></span></div><div class="wh-i x-hm-389"><span class="lgo"><img alt="Freshchat" class="x-hm-390" src="<?php echo $km; ?>/images/logo-freshchat-rev.png"/></span></div><div class="wh-i x-hm-391"><span><i class="x-hm-392">M</i>Microsoft Dynamics 365</span></div><div class="wh-i x-hm-393"><span class="lgo"><img alt="Exotel" class="x-hm-394" src="<?php echo $km; ?>/images/logo-exotel-rev.png"/></span></div><div class="wh-i x-hm-395"><span class="lgo"><img alt="Genesys" class="x-hm-396" src="<?php echo $km; ?>/images/logo-genesys-rev.png"/></span></div><div class="wh-i x-hm-397"><span><i class="x-hm-121">{ }</i>REST API</span></div><div class="wh-i x-hm-398"><span class="lgo"><img alt="Freshdesk" class="x-hm-351" src="<?php echo $km; ?>/images/logo-freshdesk-rev.png"/></span></div><div class="wh-i x-hm-399"><span class="lgo"><img alt="Talkdesk" class="x-hm-396" src="<?php echo $km; ?>/images/logo-talkdesk-rev.png"/></span></div><div class="wh-i x-hm-400"><span><i class="x-hm-13">S</i>SharePoint</span></div><div class="wh-i x-hm-401"><span class="lgo"><img alt="SAP" class="x-hm-402" src="<?php echo $km; ?>/images/logo-sap-rev.png"/></span></div><div class="wh-i x-hm-403"><span class="lgo"><img alt="Chrome extension" class="x-hm-387" src="<?php echo $km; ?>/images/logo-chrome-rev.png"/></span></div><div class="wh-i x-hm-404"><span><i class="x-hm-12">M</i>MCP</span></div></div><div class="wh-t"><p class="wh-core"><span class="kmx kdk x-hm-405"><img alt="Knowmax" decoding="async" src="<?php echo $km; ?>/svgs/home-integrations-1-rev.svg"/></span></p><h2 class="m-0 fw-semibold x-hm-406">Works with the stack you already run, <span class="k-serif">no rip and replace.</span></h2><p>Agents get the resolution on the desktop they already work in. AI agents get it over API and MCP.</p><p class="wh-list"><span>Listed on Genesys AppFoundry</span><span>Listed on Cisco App Hub</span></p><p class="x-hm-282">Salesforce, Zendesk, Webex, Freshchat, Exotel, Genesys, Freshdesk, Talkdesk, SAP, Microsoft Dynamics 365, SharePoint, Chrome, REST API and MCP.</p></div></section>
<section class="x-hm-15" id="intelligence">
<div class="k-wrap k-stack x-hm-16">
<div class="d-flex flex-wrap align-items-end x-hm-140">
<div class="d-flex flex-column x-hm-407">
<p class="m-0 fw-semibold text-uppercase x-hm-408">Knowledge intelligence</p>
<h2 class="k-h2">Knowledge that <span class="k-serif">keeps itself true.</span></h2>
</div>
<p class="m-0 x-hm-409">Every article, flow and guide is checked continuously. Problems are caught and fixed before a customer, an agent or an AI ever repeats them.</p>
</div>
<div class="d-flex flex-column x-hm-410">
<div class="d-flex flex-wrap align-items-center justify-content-between x-hm-411">
<p class="m-0 fw-semibold x-hm-167">Find it. Fix it. Live everywhere.</p>
<p class="m-0 d-flex align-items-center fw-medium x-hm-168"><i aria-hidden="true" class="rounded-circle x-hm-412"></i>Checks every article, flow and guide in your knowledge</p>
</div>
<div class="ki"><p class="ki-s"><i class="x-hm-264"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-intelligence-1-rev.svg" width="22"/></i><span><small>Step 1</small><b>Detect</b>Conflicts, stale content, gaps and duplicates, across every source</span></p><span aria-hidden="true" class="ki-ar">→</span><p class="ki-s"><i class="x-hm-266"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-intelligence-2-rev.svg" width="22"/></i><span><small>Step 2</small><b>Draft the fix</b>AI rewrites every article, flow and guide the change touches</span></p><span aria-hidden="true" class="ki-ar">→</span><p class="ki-s"><i class="x-hm-413"><img alt="" decoding="async" height="22" src="<?php echo $km; ?>/svgs/home-intelligence-3-rev.svg" width="22"/></i><span><small>Step 3</small><b>Approve once</b>Your expert signs off. Every channel and agent gets it at the same time</span></p></div>
<div class="d-grid x-hm-414">
<p class="kx-alert m-0 x-hm-206"><b class="x-hm-415">Conflict</b><span>An article and a flow disagree on the claim deadline</span><u>Review</u></p>
<p class="kx-alert m-0 x-hm-250"><b class="x-hm-416">Stale</b><span>Roaming policy is past its review date</span><u>Assign</u></p>
<p class="kx-alert m-0 x-hm-417"><b class="x-hm-418">Gap</b><span>Searches for heat pump cover return nothing</span><u>Draft ready</u></p>
<p class="kx-alert m-0 x-hm-419"><b class="x-hm-416">Duplicate</b><span>Three versions of the returns policy</span><u>Merge</u></p>
</div>
<p class="pr-chip align-self-start"><u>Customer result</u><b>15+ to 2</b>call errors a day, US health services company</p>
</div>
</div>
</section>
<section class="x-hm-15" id="trust">
<div class="k-wrap d-flex flex-column x-hm-420">
<div class="d-flex flex-wrap align-items-end x-hm-140">
<h2 class="k-h2 x-hm-141">Cleared by security and compliance, <span class="k-serif">wherever you operate.</span></h2>
<p class="m-0 x-hm-409">Independently audited. Deployed where your data has to stay. Run under your own identity and access rules.</p>
</div>
<div class="tr-band">
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>SOC 2 Type II<small>Security controls, audited</small></p>
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>ISO 27001<small>Information security</small></p>
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>ISO 42001<small>AI management</small></p>
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>GDPR<small>EU data protection</small></p>
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>HIPAA<small>US health data</small></p>
<p class="tr-seal"><img alt="" decoding="async" height="68" src="<?php echo $km; ?>/svgs/home-trust-1-rev.svg" width="68"/>EU AI Act<small>Built for its obligations</small></p>
</div>
<div class="d-grid gap-3 x-hm-421">
<div class="tr-c">
<h3>Your data stays where it has to</h3>
<p>Hosted in four regions, or on-premises in your own data center.</p>
<div class="tr-v">
<div class="d-grid gap-2 x-hm-422">
<div class="tr-reg"><b>United States</b><span><i></i><u></u></span><small class="x-hm-320">Stored and processed here</small></div><div class="tr-reg"><b>European Union</b><span><i></i><u></u></span><small class="x-hm-320">Stored and processed here</small></div><div class="tr-reg"><b>Saudi Arabia</b><span><i></i><u></u></span><small class="x-hm-320">Stored and processed here</small></div><div class="tr-reg"><b>India</b><span><i></i><u></u></span><small class="x-hm-320">Stored and processed here</small></div>
</div>
<p class="d-flex flex-wrap fw-semibold x-hm-423"><span class="rounded-pill text-white x-hm-424">On-premises</span><span class="rounded-pill x-hm-425">Private cloud</span><span class="rounded-pill x-hm-425">Encrypted in transit and at rest</span></p>
</div>
</div>
<div class="tr-c">
<h3>Your identity, your access rules</h3>
<p>Single sign-on and role-based permissions, for people and for AI agents.</p>
<div class="tr-v">
<div aria-label="A permission matrix: authors view and edit, reviewers also approve, compliance approves and publishes, human agents and AI agents only view" class="tr-m" role="img">
<small></small><small>View</small><small>Edit</small><small>Approve</small><small>Publish</small>
<b>Author</b><span><i></i></span><span><i></i></span><span><i class="o"></i></span><span><i class="o"></i></span>
<b>Reviewer</b><span><i></i></span><span><i></i></span><span><i></i></span><span><i class="o"></i></span>
<b>Compliance</b><span><i></i></span><span><i class="o"></i></span><span><i></i></span><span><i></i></span>
<b>Human agent</b><span><i></i></span><span><i class="o"></i></span><span><i class="o"></i></span><span><i class="o"></i></span>
<b>AI agent</b><span><i></i></span><span><i class="o"></i></span><span><i class="o"></i></span><span><i class="o"></i></span>
</div>
</div>
</div>
<div class="tr-c">
<h3>Your knowledge trains no one's model</h3>
<p>A zero-training guarantee. Prefer your own custom AI models? Bring your own LLM.</p>
<div class="tr-v">
<div class="d-flex align-items-center gap-2 fw-semibold">
<span class="text-center x-hm-426">Your knowledge</span>
<span class="d-flex flex-column align-items-center x-hm-427"><span class="rounded-pill text-nowrap x-hm-428">Zero training</span><img alt="" class="d-block w-100 x-hm-429" decoding="async" src="<?php echo $km; ?>/svgs/home-trust-2-rev.svg"/></span>
<span class="text-white text-center d-flex flex-column x-hm-430">AI model<small class="fw-medium x-hm-431">Ours or your own</small></span>
</div>
<p class="d-flex flex-wrap fw-semibold x-hm-432"><span class="d-flex align-items-center x-hm-433"><img alt="" class="x-hm-2" decoding="async" height="17" src="<?php echo $km; ?>/svgs/home-trust-3-rev.svg" width="17"/>Not used for training</span><span class="d-flex align-items-center x-hm-433"><img alt="" class="x-hm-2" decoding="async" height="17" src="<?php echo $km; ?>/svgs/home-trust-3-rev.svg" width="17"/>Not retained by the model</span><span class="d-flex align-items-center x-hm-433"><img alt="" decoding="async" height="16" src="<?php echo $km; ?>/svgs/home-trust-4-rev.svg" width="16"/>BYO-LLM supported</span></p>
</div>
</div>
<div class="tr-c">
<h3>Every change on the record</h3>
<p>Who changed what, who approved it, and which version went live.</p>
<div class="tr-v">
<p class="tr-log mono"><b>10:41</b><u>Elena R.</u>Edited Claims policy, section 4</p>
<p class="tr-log mono"><b>10:42</b><u>Daniel K.</u>Approved v4.3 for compliance</p>
<p class="tr-log mono"><b>10:42</b><u>System</u>Published v4.3. v4.2 archived</p>
<p class="tr-log mono"><b>10:44</b><u>AI agent</u>Served v4.3 over MCP</p>
</div>
</div>
</div>
</div>
</section>
<section class="hq" id="faq"><div class="hq-w">
<div class="hq-h"><h2>Questions leaders ask <span>about governed knowledge.</span></h2><p>Short answers on knowledge management, AI &amp; how Knowmax fits.</p></div>
<div class="hq-g"><div class="hq-c"><details class="hq-i" open=""><summary><span>What is knowledge management?</span><i aria-hidden="true"></i></summary><p>Knowledge management is the practice of capturing what an organization knows, keeping it accurate, &amp; delivering it to the people &amp; systems that need it. In customer service, that means one approved answer for every agent, AI agent &amp; self-service channel.</p></details><details class="hq-i"><summary><span>What is a knowledge management system?</span><i aria-hidden="true"></i></summary><p>A knowledge management system is software that stores, governs &amp; delivers knowledge. It holds articles, procedures &amp; training, controls who approves &amp; sees them, &amp; makes them searchable inside the tools teams already use.</p></details><details class="hq-i"><summary><span>What is governed knowledge?</span><i aria-hidden="true"></i></summary><p>Governed knowledge is content with an owner, an approval chain, a version history &amp; a review date. You can show who changed it, who approved it &amp; which version a customer was given.</p></details><details class="hq-i"><summary><span>Why do AI agents need governed knowledge?</span><i aria-hidden="true"></i></summary><p>An AI agent answers from the content it is given. If that content is outdated or conflicting, the AI repeats the error at scale. Governed knowledge gives it approved, current answers &amp; a source to cite.</p></details><details class="hq-i"><summary><span>What does Knowmax do?</span><i aria-hidden="true"></i></summary><p>Knowmax is a knowledge management platform for customer experience. It brings scattered knowledge into one governed source &amp; delivers it as articles, guided flows, visual guides &amp; cited AI answers to agents, AI agents &amp; customers.</p></details><details class="hq-i"><summary><span>What is the difference between a knowledge base &amp; a knowledge management platform?</span><i aria-hidden="true"></i></summary><p>A knowledge base stores articles. A knowledge management platform also governs them, turns procedures into guided flows &amp; visual guides, trains teams on the same content, &amp; feeds every channel &amp; AI agent.</p></details><details class="hq-i"><summary><span>How is Knowmax different from the knowledge base in a CRM?</span><i aria-hidden="true"></i></summary><p>A CRM knowledge base serves the agents inside that CRM. Knowmax sits outside any one platform, so the same knowledge serves your CRM, contact center platform, website, bots &amp; AI agents, &amp; stays in place when those systems change.</p></details></div><div class="hq-c"><details class="hq-i"><summary><span>What are guided flows &amp; visual guides?</span><i aria-hidden="true"></i></summary><p>A guided flow is a decision tree that takes an agent or customer through a process one question at a time. A visual guide shows a task step by step with annotated screens. Both replace long documents during a live contact.</p></details><details class="hq-i"><summary><span>How does knowledge management improve customer experience?</span><i aria-hidden="true"></i></summary><p>Customers get the same correct answer on every channel, more issues are resolved on the first contact, &amp; waits are shorter because agents are not searching. New staff also reach full performance sooner.</p></details><details class="hq-i"><summary><span>Which industries use Knowmax?</span><i aria-hidden="true"></i></summary><p>Knowmax is used in industries with complex, regulated or high-volume service, including banking &amp; financial services, insurance, telecom, healthcare, retail, travel &amp; hospitality, utilities &amp; the public sector.</p></details><details class="hq-i"><summary><span>Does Knowmax work with our CRM, contact center platform &amp; AI agents?</span><i aria-hidden="true"></i></summary><p>Yes. Knowmax connects to CRM &amp; contact center platforms such as Salesforce, Genesys &amp; Zendesk, &amp; exposes the same governed content to chatbots &amp; AI agents through APIs &amp; MCP.</p></details><details class="hq-i"><summary><span>How is knowledge kept accurate &amp; up to date?</span><i aria-hidden="true"></i></summary><p>Each item has an owner, an approval chain &amp; a review date. Content health reports flag what is outdated, unused or failing in search, &amp; every change is recorded.</p></details><details class="hq-i"><summary><span>Is our data secure, &amp; where is it hosted?</span><i aria-hidden="true"></i></summary><p>Knowmax supports single sign-on &amp; role-based access, &amp; is hosted in the region you choose. Your content is not used to train AI models. Certifications &amp; hosting options are covered in the security review.</p></details></div></div>
</div></section>
</main>
<?php get_footer( 'rev' ); ?>
