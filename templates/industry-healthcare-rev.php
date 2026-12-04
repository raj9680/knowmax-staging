<?php
/**
 * Template Name: Industry Healthcare Rev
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
<style id="industry-healthcare-rev-css">
/* Industry heading rules (moved from common-rev.css) */
.k-head{flex-direction:column;flex-wrap:nowrap;align-items:flex-start;justify-content:flex-start;gap:16px}
.k-head>:first-child{flex:none}
.k-head>p{flex:none;max-width:680px;font-size:19px;line-height:1.5}
.h3x.ph .k-h1{color:#FFFFFF}
.pfx-h .k-serif{display:block;color:var(--apr-4)}
.tk2-t .k-btn{margin-top:8px}
.k-head.st{flex-direction:column;align-items:flex-start;justify-content:flex-start;gap:16px}
.k-head.st>:first-child{flex:none;display:block}
.k-head.st>p{flex:none;max-width:640px;font-size:19px}
.kx-pick{position:relative;cursor:pointer}
.kx-pick input{position:absolute;opacity:0;pointer-events:none}
.k7 img:not([src$=".svg"])[src*="stock-"]{filter:saturate(.88) contrast(1.03) brightness(1.01)}
.qa{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 48px;align-items:start}
.qa-c{display:flex;flex-direction:column;min-width:0}
.qa-i{border-top:1px solid var(--line)}
.qa-c .qa-i:last-child{border-bottom:1px solid var(--line)}
.qa-i summary{list-style:none;cursor:pointer;display:flex;align-items:flex-start;justify-content:space-between;gap:20px;padding:20px 0;font-size:18px;font-weight:600;letter-spacing:-.015em;line-height:1.3;color:var(--ink);transition:color .25s}
.qa-i summary::-webkit-details-marker{display:none}
.qa-i summary:hover{color:var(--blue)}
.qa-i summary i{flex:none;position:relative;width:26px;height:26px;margin-top:-1px;border-radius:50%;background:var(--wash);box-shadow:inset 0 0 0 1px var(--line-2);transition:background-color .25s,transform .3s var(--ease)}
.qa-i summary i::before,.qa-i summary i::after{content:"";position:absolute;left:50%;top:50%;width:10px;height:1.800px;margin:-.900px 0 0 -5px;border-radius:2px;background:var(--ink);transition:transform .3s var(--ease),opacity .3s}
.qa-i summary i::after{transform:rotate(90deg)}
.qa-i[open] summary i{background:var(--ink)}
.qa-i[open] summary i::before,.qa-i[open] summary i::after{background:#FFFFFF}
.qa-i[open] summary i::after{transform:rotate(0deg);opacity:0}
.qa-i p{margin:-4px 0 0;padding:0 46px 22px 0;font-size:16px;line-height:1.55;color:var(--body)}
@media (max-width:860px){
.qa{grid-template-columns:minmax(0,1fr)}
.qa-c+.qa-c .qa-i:first-child{border-top:0}
}
.s-sub{margin:0;font-size:clamp(24px,2.3vw,34px);font-weight:600;letter-spacing:-.03em;line-height:1.15;text-wrap:balance}
.s-cta{display:flex;flex-wrap:wrap;align-items:center;gap:12px 24px}
.s-hgrp{display:flex;flex-direction:column;gap:14px}
.s-col{display:flex;flex-direction:column;gap:24px}
.h3x{position:relative;overflow:clip;background:radial-gradient(50% 70% at 100% 0%,color-mix(in srgb,var(--mint) 22%,#fff),rgba(255,255,255,0) 70%),radial-gradient(50% 60% at 0% 0%,color-mix(in srgb,var(--blue) 14%,#fff),rgba(255,255,255,0) 70%),#FFFFFF}
.h3x::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(var(--ink-rgb),.05) 1px,transparent 1px);background-size:100% 34px;-webkit-mask-image:linear-gradient(90deg,transparent 35%,#000 80%);mask-image:linear-gradient(90deg,transparent 35%,#000 80%)}
.h3x-in{position:relative;max-width:1240px;margin:0 auto;box-sizing:border-box;padding:clamp(40px,5vw,72px) clamp(20px,4vw,48px) clamp(56px,6vw,88px);display:flex;flex-wrap:wrap;align-items:center;gap:48px 56px}
.h3x-in>.s-col{flex:1 1 460px;gap:28px}
.h3x.ph{background:none;max-width:1360px;margin:0 auto;box-sizing:border-box;padding:8px clamp(12px,2vw,24px) 0;overflow:visible}
.h3x.ph::before{display:none}
.h3x-card{position:relative;overflow:hidden;border-radius:36px;background:var(--ink)}
.h3x-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.h3x-ov{position:absolute;inset:0;background:linear-gradient(90deg,rgba(var(--ink-rgb),.95) 0%,rgba(var(--ink-rgb),.86) 40%,rgba(var(--ink-rgb),.62) 100%)}
.h3x.ph .s-sub{color:#FFFFFF}
.mxg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
@media (max-width:1000px){
.mxg{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:560px){
.mxg{grid-template-columns:minmax(0,1fr)}
}
.mx{box-sizing:border-box;min-width:0;padding:24px;border-radius:24px;background:var(--wash);display:flex;flex-direction:column;gap:10px;animation:mxp 18s var(--ease) infinite both;animation-delay:calc(var(--i) * 3s)}
@keyframes mxp{0%,17%,100%{box-shadow:none}2%,14%{box-shadow:0 0 0 2px var(--mint)}}
.mx-n{margin:0;display:flex;align-items:baseline;gap:8px;flex-wrap:wrap}
.mx-n b{font-size:clamp(30px,3vw,40px);font-weight:600;letter-spacing:-.04em;color:#0B6B4F;line-height:1}
.mx-n span{font-size:15px;color:var(--body)}
.mx h3{margin:0;font-size:19px;font-weight:600;letter-spacing:-.02em}
.mx-h{margin:0;padding:12px 14px;border-radius:14px;background:#FFFFFF;font-size:14px;line-height:1.45;display:flex;gap:10px}
.mx-h i{flex:none;margin-top:6px;width:8px;height:8px;border-radius:50%;background:var(--mint)}
.mx em{margin-top:auto;font-style:normal;font-size:12.5px;font-weight:600;color:var(--blue-d)}
.fsx{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
@media (max-width:860px){
.fsx{grid-template-columns:minmax(0,1fr)}
}
.fsx p{margin:0;box-sizing:border-box;padding:22px;border-radius:22px;background:var(--ink);color:#FFFFFF;display:flex;flex-direction:column;gap:6px}
.fsx b{font-size:clamp(34px,3.4vw,46px);font-weight:600;letter-spacing:-.04em;line-height:1;color:var(--apr-4)}
.fsx span{font-size:15px;line-height:1.4;color:var(--blue-2)}
.mxg.four{grid-template-columns:repeat(4,minmax(0,1fr))}
@media (max-width:1100px){
.mxg.four{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:560px){
.mxg.four{grid-template-columns:minmax(0,1fr)}
}
.ks{min-width:0}
.ks img:not([src$=".svg"]){display:block;width:100%;height:auto;border-radius:28px}
.k3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media (max-width:900px){
.k3{grid-template-columns:minmax(0,1fr)}
}
.k3>div{min-width:0;display:flex;flex-direction:column;gap:8px}
.k3 .ks{margin-bottom:8px}
.k3 b{font-size:19px;font-weight:600;letter-spacing:-.02em;line-height:1.25}
.k3 span{font-size:15px;line-height:1.45;color:var(--body)}
.h3x.calm .h3x-in{min-height:clamp(420px,46vw,540px)}
.h3x.calm .s-col{gap:32px;max-width:720px}
.pg-l{display:flex;flex-direction:column;gap:8px}
.pg-s{display:flex;align-items:center;gap:12px;padding:13px 16px;border-radius:14px;background:#FFFFFF;font-size:16px;font-weight:500;transition:box-shadow .25s,transform .3s var(--ease)}
.pg-s:hover{transform:translateX(4px)}
.pg-s b{flex:none;width:26px;height:26px;border-radius:50%;background:var(--wash);font-size:12.5px;font-weight:600;display:flex;align-items:center;justify-content:center}
.pg-s:has(input:checked){box-shadow:0 0 0 2px var(--apr)}
.pg-s:has(input:checked) b{background:var(--ink);color:#FFFFFF}
.pg-h{margin:0;font-size:13.5px;color:var(--body)}
.pg{display:flex;flex-direction:column;align-items:center;gap:16px}
.pg-ph{box-sizing:border-box;width:min(100%,300px);padding:18px 16px 22px;border-radius:36px;background:var(--ink);box-shadow:0 30px 60px rgba(var(--ink-rgb),.25);display:flex;flex-direction:column;gap:10px}
.pg-t{margin:0 0 4px;display:flex;flex-direction:column;gap:8px;color:#FFFFFF;font-size:19px;font-weight:600}
.pg-card{padding:14px;border-radius:16px;background:linear-gradient(135deg,var(--blue),var(--blue-d));color:#FFFFFF;display:flex;flex-direction:column;gap:10px;position:relative}
.pg-card small{font-size:12px;font-weight:600}
.pg-card b{font-family:'Geist Mono',monospace;font-size:13px;font-weight:400;letter-spacing:.06em}
.pg-card em{position:absolute;right:12px;top:12px;font-style:normal;padding:2px 8px;border-radius:999px;background:var(--mint);color:var(--ink);font-size:10.5px;font-weight:600}
.pg-r{display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-radius:13px;background:#FFFFFF;font-size:14px;font-weight:600;transition:box-shadow .25s,transform .3s var(--ease)}
.pg-dot{width:8px;height:8px;border-right:2px solid var(--muted);border-top:2px solid var(--muted);transform:rotate(45deg)}
.pg-sw{width:34px;height:20px;border-radius:999px;background:#DADDE6;position:relative;transition:background .3s}
.pg-sw::after{content:"";position:absolute;left:2px;top:2px;width:16px;height:16px;border-radius:50%;background:#FFFFFF;transition:transform .3s var(--ease)}
.pg-c{display:none;margin:0;max-width:300px;text-align:center;font-size:15px;line-height:1.4;color:var(--ink)}
.pg-c b{display:block;font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#C2410C}
#guide:has(.s1 input:checked) .r1,#guide:has(.s2 input:checked) .r2,#guide:has(.s3 input:checked) .r3,#guide:has(.s4 input:checked) .r4{box-shadow:0 0 0 3px var(--apr);transform:scale(1.03)}
#guide:has(.s1 input:checked) .c1,#guide:has(.s2 input:checked) .c2,#guide:has(.s3 input:checked) .c3,#guide:has(.s4 input:checked) .c4{display:block}
#guide:has(.s3 input:checked) .pg-sw,#guide:has(.s4 input:checked) .pg-sw{background:var(--apr)}
#guide:has(.s3 input:checked) .pg-sw::after,#guide:has(.s4 input:checked) .pg-sw::after{transform:translateX(14px)}
#guide:has(.s4 input:checked) .pg-card em{background:var(--apr-4)}
#problem .fsx{margin-top:0}
.pfx{max-width:1240px;margin:0 auto;box-sizing:border-box;padding:32px clamp(20px,4vw,48px)}
.pfx-in{position:relative;overflow:hidden;box-sizing:border-box;padding:clamp(24px,3vw,32px) clamp(24px,3vw,40px);border-radius:32px;background:radial-gradient(60% 120% at 100% 0%,rgba(var(--blue-rgb),.38),rgba(var(--blue-rgb),0) 70%),var(--ink);color:#FFFFFF;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.5fr);gap:24px 40px;align-items:center}
.pfx-t{display:flex;flex-direction:column;align-items:flex-start;gap:14px}
.pfx-h{margin:0;font-size:clamp(28px,2.9vw,40px);font-weight:600;letter-spacing:-.035em;line-height:1.08}
.pfx-in{grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)}
@media (max-width:980px){
.pfx-in{grid-template-columns:minmax(0,1fr)}
}
.tk2{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);border-radius:32px;overflow:hidden;background:#FFFFFF;box-shadow:0 0 0 1px var(--line),0 24px 60px rgba(var(--ink-rgb),.06)}
.tk2-t{box-sizing:border-box;padding:clamp(28px,4vw,56px);display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:20px}
.tk2-i{display:block;width:100%;height:100%;min-height:300px;object-fit:cover;object-position:55% 30%}
@media (max-width:900px){
.tk2{grid-template-columns:minmax(0,1fr)}
.tk2-i{min-height:0;height:240px;order:-1}
}
.fsx.four{grid-template-columns:repeat(4,minmax(0,1fr))}
@media (max-width:1040px){
.fsx.four{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:560px){
.fsx.four{grid-template-columns:minmax(0,1fr)}
}
.chv{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.chv>div{box-sizing:border-box;padding:20px;border-radius:24px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line);display:grid;grid-template-columns:112px minmax(0,1fr);gap:22px;align-items:center}
.chv-i{width:112px;height:112px;border-radius:20px;background:var(--apr-1);display:flex;align-items:center;justify-content:center}
.chv-i img[src$=".svg"]{width:84px;height:84px;overflow:visible}
.chv p{margin:0;display:flex;flex-direction:column;gap:6px}
.chv b{font-size:20px;font-weight:600;letter-spacing:-.02em;line-height:1.2}
.chv p span{font-size:15px;line-height:1.45;color:var(--body)}
@media (max-width:900px){
.chv{grid-template-columns:minmax(0,1fr)}
}
@media (max-width:480px){
.chv>div{grid-template-columns:72px minmax(0,1fr);gap:14px;padding:16px}
.chv-i{width:72px;height:72px;border-radius:14px}
.chv-i img[src$=".svg"]{width:54px;height:54px}
.chv b{font-size:18px}
}
.chv.bw>div{grid-template-columns:76px minmax(0,1fr);gap:24px;padding:28px;align-items:flex-start}
.chv.bw .chv-i{width:76px;height:76px;border-radius:18px;background:var(--ink)}
.chv.bw .chv-i img[src$=".svg"]{width:42px;height:42px;fill:none;stroke:#FFFFFF;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
.chv.bw b{font-size:21px}
.chv.bw p{gap:8px}
.chv.bw p span{font-size:15.5px}
@media (max-width:480px){
.chv.bw>div{grid-template-columns:56px minmax(0,1fr);gap:16px;padding:20px}
.chv.bw .chv-i{width:56px;height:56px;border-radius:14px}
.chv.bw .chv-i img[src$=".svg"]{width:30px;height:30px}
}
#pf .pfx-in{grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);padding:clamp(28px,3.4vw,48px);gap:32px 48px}
#pf .pfx-t{gap:20px}
.pfx-tabs{display:inline-flex;flex-wrap:wrap;gap:4px;padding:4px;border-radius:999px;background:rgba(255,255,255,.1);box-shadow:inset 0 0 0 1px rgba(255,255,255,.14)}
.pfx-tabs .kx-pick{min-height:44px;box-sizing:border-box;display:inline-flex;align-items:center;padding:0 22px;border-radius:999px;font-size:15.5px;font-weight:600;color:var(--blue-3);transition:background-color .25s,color .25s}
.pfx-tabs .kx-pick:has(input:checked),#pf:not(:has(.pfx-tabs input:checked)) .pfx-tabs .t-k{background:#FFFFFF;color:var(--ink)}
.pfx-d{min-height:104px}
.pfx-d p{display:none;margin:0;flex-direction:column;gap:6px;max-width:520px;font-size:16.5px;line-height:1.5;color:var(--blue-2)}
.pfx-d b{font-size:21px;font-weight:600;letter-spacing:-.02em;color:#FFFFFF}
#pf:not(:has(.pfx-tabs input:checked)) .d-k,#pf:has(#pfk:checked) .d-k,#pf:has(#pfg:checked) .d-g,#pf:has(#pfl:checked) .d-l{display:flex}
.pfx-vn{position:relative;justify-self:center;width:min(100%,380px);aspect-ratio:400/380}
.pfx-or{position:absolute;inset:0;width:100%;height:100%;overflow:visible}
.pv{position:absolute;width:52%;aspect-ratio:1/1;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;mix-blend-mode:screen;opacity:.38;transition:opacity .35s,transform .5s var(--ease)}
.pv b{font-size:clamp(17px,1.6vw,21px);font-weight:600;letter-spacing:-.02em;color:#FFFFFF}
.v-k{background:var(--blue)}
.v-g{background:var(--apr)}
.v-l{background:var(--mint)}
.v-k b{transform:translate(-22%,-18%)}
.v-g b{transform:translate(22%,-18%)}
.v-l b{transform:translateY(26%)}
.pv:hover{opacity:.7}
#pf:not(:has(.pfx-tabs input:checked)) .v-k,#pf:has(#pfk:checked) .v-k,#pf:has(#pfg:checked) .v-g,#pf:has(#pfl:checked) .v-l{opacity:1;transform:scale(1.06)}
.pfx-c{position:absolute;left:50%;top:47%;transform:translate(-50%,-50%);padding:8px 14px;border-radius:999px;background:#FFFFFF;color:var(--ink);font-size:13.5px;font-weight:600;white-space:nowrap;box-shadow:0 10px 26px rgba(0,0,0,.3);pointer-events:none}
@media (max-width:980px){
#pf .pfx-in{grid-template-columns:minmax(0,1fr)}
.pfx-vn{width:min(100%,300px)}
}
.mx-h{flex:1}
.mxg.four .mx-n{flex-direction:column;align-items:flex-start;gap:6px;flex-wrap:nowrap}
.mxg.four .mx-n b{white-space:nowrap;font-size:clamp(28px,2.7vw,38px)}
.fl-w{align-items:center}
.fl-l{display:flex;flex-direction:column;gap:8px}
.fl-s{display:flex;align-items:center;gap:14px;padding:14px 18px;border-radius:16px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line);transition:box-shadow .25s,transform .3s var(--ease)}
.fl-s:hover{transform:translateX(4px)}
.fl-s>i{flex:none;width:12px;height:12px;border-radius:50%;box-shadow:inset 0 0 0 2px var(--line-2);transition:background .25s,box-shadow .25s}
.fl-s>span{display:flex;flex-direction:column;gap:2px;font-size:14.500px;color:var(--body)}
.fl-s b{font-size:17px;font-weight:600;color:var(--ink)}
.fl-s:has(input:checked),#flows:not(:has(.fl-l input:checked)) .fl-s:nth-child(2){box-shadow:0 0 0 2px var(--blue)}
.fl-s:has(input:checked)>i,#flows:not(:has(.fl-l input:checked)) .fl-s:nth-child(2)>i{background:var(--blue);box-shadow:none}
.fl{min-width:0}
.fl-b{box-sizing:border-box;padding:24px;border-radius:32px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line),0 24px 60px rgba(var(--ink-rgb),.08);display:flex;flex-direction:column;gap:18px}
.fl-g{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:26px 10px}
.fl-n{position:relative;margin:0;box-sizing:border-box;padding:12px 14px;border-radius:14px;background:var(--wash);box-shadow:inset 0 0 0 1px var(--line);font-size:14px;font-weight:600;line-height:1.3;color:var(--ink);display:flex;flex-direction:column;gap:3px;text-align:center;align-items:center;opacity:.45;transition:opacity .3s,background .3s,color .3s,box-shadow .3s}
.fl-n small{font-family:'Geist Mono',monospace;font-size:10.500px;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.fl-n em{position:absolute;top:-23px;left:50%;transform:translateX(-50%);font-style:normal;font-size:11px;font-weight:600;color:var(--blue);white-space:nowrap}
.fl-n:not(.st)::before{content:"";position:absolute;left:50%;top:-24px;height:22px;border-left:1.500px dashed var(--line-2)}
.fl-n.fl-n:has(em)::before{top:-7px;height:6px}
.fl-n.q small{color:var(--blue)}
.fl-n.end small{color:#0B6B4F}
#flows:not(:has(.fl-l input:checked)) .fl-n.on2,#flows:has(#fl1:checked) .fl-n.on1,#flows:has(#fl2:checked) .fl-n.on2,#flows:has(#fl3:checked) .fl-n.on3{opacity:1;background:#FFFFFF;box-shadow:inset 0 0 0 1.500px var(--ink),0 8px 20px rgba(var(--ink-rgb),.08)}
#flows:not(:has(.fl-l input:checked)) .fl-n.end.on2,#flows:has(#fl1:checked) .fl-n.end.on1,#flows:has(#fl2:checked) .fl-n.end.on2,#flows:has(#fl3:checked) .fl-n.end.on3{background:var(--ink);color:#FFFFFF;box-shadow:none}
#flows:not(:has(.fl-l input:checked)) .fl-n.end.on2 small,#flows:has(#fl1:checked) .fl-n.end.on1 small,#flows:has(#fl2:checked) .fl-n.end.on2 small,#flows:has(#fl3:checked) .fl-n.end.on3 small{color:var(--mint)}
#flows:not(:has(.fl-l input:checked)) .fl-n.on2::before,#flows:has(#fl1:checked) .fl-n.on1::before,#flows:has(#fl2:checked) .fl-n.on2::before,#flows:has(#fl3:checked) .fl-n.on3::before{border-left:2px solid var(--blue)}
.fl-a{display:grid}
.fl-p{grid-area:1/1;margin:0;box-sizing:border-box;padding:16px 18px;border-radius:16px;background:var(--apr-1,#FFF1E8);display:flex;flex-direction:column;gap:6px;font-size:15.500px;line-height:1.45;color:var(--ink);opacity:0;transform:translateY(6px);transition:opacity .35s,transform .35s var(--ease)}
.fl-p small{font-size:11px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#9A4316}
.fl-p span{font-size:13px;font-weight:600;color:#0B6B4F}
#flows:not(:has(.fl-l input:checked)) .p2,#flows:has(#fl1:checked) .p1,#flows:has(#fl2:checked) .p2,#flows:has(#fl3:checked) .p3{opacity:1;transform:none}
@media (max-width:560px){
.fl-b{padding:14px;border-radius:24px}
.fl-g{gap:24px 6px}
.fl-n{padding:9px 6px;font-size:12px}
.fl-n small{font-size:9px}
.fl-n em{font-size:10px}
}
.kbl{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.kbl-c{display:flex;flex-direction:column;gap:8px;min-width:0}
.kbl-c>b{margin-top:14px;font-size:21px;font-weight:600;letter-spacing:-.02em;line-height:1.2}
.kbl-c>span{font-size:16px;line-height:1.5;color:var(--body);max-width:520px}
.kbl-p{flex:1;box-sizing:border-box;min-height:380px;padding:clamp(18px,3vw,36px);border-radius:32px;display:flex;flex-direction:column;justify-content:center;gap:12px}
.kbl-p.kb{background:var(--blue-1)}
.kbl-p.ln{background:var(--mint-0)}
.kbl-q{margin:0;display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:16px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line-2),0 10px 26px rgba(var(--ink-rgb),.08);font-size:15.500px;font-weight:500}
.kbl-q img[src$=".svg"]{flex:none;width:20px;height:20px;fill:none;stroke:var(--blue);stroke-width:1.800;stroke-linecap:round}
.kbl-q span{min-width:0;overflow:hidden;white-space:nowrap;border-right:2px solid var(--blue);animation:kblt 9s steps(40,end) infinite}
@keyframes kblt{0%{max-width:0}28%,100%{max-width:100%}}
.kbl-l{padding:14px;border-radius:16px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line-2),0 10px 26px rgba(var(--ink-rgb),.08);display:flex;flex-direction:column;gap:4px}
.kbl-l small,.kbl-u small{font-family:'Geist Mono',monospace;font-size:10.500px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.kbl-l small{padding:2px 8px 6px}
.kbl-r{margin:0;display:grid;grid-template-columns:30px minmax(0,1fr) auto;align-items:center;gap:12px;padding:10px 8px;border-radius:12px}
.kbl-r:first-of-type{background:var(--wash)}
.kbl-r i{width:30px;height:30px;border-radius:9px;background:var(--blue-1);box-shadow:inset 0 0 0 1px var(--blue-3)}
.kbl-r i.k2{background:var(--blue-1)}
.kbl-r i.k1{background:var(--apr-1);box-shadow:inset 0 0 0 1px var(--apr-4)}
.kbl-r i.k3{background:#FFF8DC;box-shadow:inset 0 0 0 1px #F0DC8A}
.kbl-r span{display:flex;flex-direction:column;gap:1px;min-width:0;font-size:12.500px;color:var(--body)}
.kbl-r b{font-size:14.500px;font-weight:600;color:var(--ink);line-height:1.3}
.kbl-r em{font-style:normal;padding:3px 9px;border-radius:999px;background:#E3F6EE;color:#0B6B4F;font-size:11.500px;font-weight:600}
.kbl-u{padding:20px;border-radius:16px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line-2),0 10px 26px rgba(var(--ink-rgb),.08);display:flex;flex-direction:column;gap:10px}
.kbl-u b{font-size:19px;font-weight:600;letter-spacing:-.02em;line-height:1.25}
.kbl-u span{font-size:13.500px;color:var(--body)}
.kbl-b{margin:4px 0 0;height:8px;border-radius:999px;background:var(--wash);overflow:hidden}
.kbl-b i{display:block;height:100%;width:var(--w);border-radius:999px;background:var(--mint);transform-origin:left;animation:kblb 9s var(--ease) infinite}
@keyframes kblb{0%{transform:scaleX(.3)}30%,100%{transform:scaleX(1)}}
.kbl-k{margin:0;display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:14px;background:#FFFFFF;box-shadow:0 0 0 1px var(--line-2);font-size:14.500px;font-weight:600;color:#0B6B4F}
.kbl-k img[src$=".svg"]{flex:none;width:20px;height:20px;fill:none;stroke:#0B6B4F;stroke-width:1.800;stroke-linecap:round;stroke-linejoin:round}
@media (max-width:860px){
.kbl{grid-template-columns:minmax(0,1fr)}
.kbl-p{min-height:0}
}
@media (max-width:520px){
.kbl-r{grid-template-columns:minmax(0,1fr) auto}
.kbl-r i{display:none}
}
.pg-ph{position:relative;width:min(100%,318px);min-height:636px;padding:14px 16px 10px;border:9px solid #141C36;border-radius:52px;background:#F4F6FB;box-shadow:0 0 0 1.500px #3A4468,0 0 0 3px #0B1533,0 40px 80px rgba(var(--ink-rgb),.3),inset 0 0 0 1px rgba(255,255,255,.6);gap:10px}
.pg-ph::before{content:"";position:absolute;right:-13px;top:150px;width:3px;height:72px;border-radius:0 3px 3px 0;background:#141C36}
.pg-ph::after{content:"";position:absolute;left:-13px;top:120px;width:3px;height:34px;border-radius:3px 0 0 3px;background:#141C36;box-shadow:0 52px 0 #141C36,0 96px 0 #141C36}
.pg-st{margin:0 0 6px;padding:0 10px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;height:30px;color:var(--ink)}
.pg-st b{font-size:14.500px;font-weight:600;letter-spacing:-.01em}
.pg-is{width:92px;height:27px;border-radius:999px;background:#0B1533;box-shadow:inset 0 0 0 1px #1B2440}
.pg-st span{justify-self:end;display:flex;align-items:center;gap:5px}
.pg-st img[src$=".svg"]{height:11px;width:auto;fill:var(--ink)}
.pg-st img[src$=".svg"].wf{fill:none;stroke:var(--ink);stroke-width:1.700;stroke-linecap:round}
.pg-st img[src$=".svg"].bt{height:12px}
.pg-t{flex-direction:row;align-items:center;gap:10px;margin:2px 2px 6px;color:var(--ink);font-size:21px;letter-spacing:-.02em}
.pg-bk{flex:none;width:9px;height:9px;margin-left:4px;border-left:2.200px solid var(--ink);border-bottom:2.200px solid var(--ink);transform:rotate(45deg)}
.pg-av{flex:none;margin-left:auto;width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--blue-3),var(--blue-1));box-shadow:inset 0 0 0 1px var(--blue-4)}
.pg-card{padding:16px;border-radius:20px;gap:14px;box-shadow:0 14px 28px rgba(var(--blue-rgb),.28)}
.pg-card small{font-size:12.500px;opacity:.85}
.pg-card b{font-family:Geist,system-ui,sans-serif;font-size:17px;font-weight:600;letter-spacing:-.01em}
.pg-card em{right:14px;top:14px;padding:3px 10px;font-size:11px}
.pg-r{padding:15px 16px;border-radius:16px;font-size:15px;box-shadow:0 0 0 1px var(--line)}
.pg-tb{margin:auto -6px 0;padding:12px 14px 4px;display:flex;justify-content:space-around;border-top:1px solid var(--line)}
.pg-tb img[src$=".svg"]{width:22px;height:22px;fill:none;stroke:var(--muted);stroke-width:1.700;stroke-linecap:round;stroke-linejoin:round}
.pg-tb img[src$=".svg"].on{stroke:var(--blue)}
.pg-hm{align-self:center;width:112px;height:4.500px;border-radius:999px;background:var(--ink);opacity:.85;margin-top:4px}
#guide:has(.s1 input:checked) .r1,#guide:has(.s2 input:checked) .r2,#guide:has(.s3 input:checked) .r3,#guide:has(.s4 input:checked) .r4{box-shadow:0 0 0 2.500px var(--apr),0 10px 22px rgba(var(--apr-rgb),.3);transform:scale(1.02)}
.pg-c{max-width:320px}
.k7 .x-hc-1{--w:95%}
.k7 .x-hc-2{grid-column:1 / 5}
.k7 .x-hc-3{grid-column:1 / 3}
.k7 .x-hc-4{grid-column:3 / 5}
.k7 .x-hc-5{grid-column:3 / 4}
.k7 .x-hc-6{grid-column:4 / 5}
.k7 .x-hc-7{--sc:var(--apr)}
.k7 .x-hc-8{--i:0}
.k7 .x-hc-9{--i:1}
.k7 .x-hc-10{--i:2}
.k7 .x-hc-11{--i:3}
.k7 .x-hc-12{left:6%;top:4%}
.k7 .x-hc-13{left:42%;top:4%}
.k7 .x-hc-14{left:24%;top:38%}
</style>
<main id="main" class="km-main">
<section id="top" class="h3x ph calm"><div class="h3x-card"><img class="h3x-bg" src="<?php echo $km; ?>/images/stock-ind-hc-rev.jpg" alt="" aria-hidden="true"/><span class="h3x-ov" aria-hidden="true"></span><div class="h3x-in">
<div class="s-col">
<div class="s-hgrp"><h1 class="k-h1">A wrong answer here <span class="k-serif">delays someone's care.</span></h1>
<p class="s-sub"><span class="k-hl">One approved answer</span> on benefits, billing &amp; access.</p></div>
<div class="s-cta"><a href="#start" class="k-btn white">Book a demo</a></div>
</div>
</div></div></section>
<section id="problem"><div class="k-wrap k-stack">
<div class="k-head"><div><h2 class="k-h2">Healthcare service fails <span class="k-serif">on complexity, not on care.</span></h2></div><p>A prior authorization needs the right codes, clinical notes &amp; plan criteria. A billing dispute crosses the provider, the payer &amp; the patient. Patients &amp; members get lost between them, &amp; so do the staff who serve them.</p></div>
<div class="fsx four"><p><b>58%</b><span>of insured U.S. adults had at least one problem using their health coverage in the past year</span></p><p><b>33%</b><span>of patients across 16 countries say their health got worse because of delays in seeing a doctor</span></p><p><b>53%</b><span>of U.S. patients have to repeat their information when they contact a provider</span></p><p><b>75%+</b><span>of healthcare professionals across 16 countries lose clinical time because patient data is incomplete or inaccessible</span></p></div>
</div></section>
<section id="close" class="k-band"><div class="k-wrap k-stack">
<div class="k-head st"><h2 class="k-h2">Six CX challenges <span class="k-serif">every payer &amp; provider faces.</span></h2><p>Rules differ on every plan, privacy limits what can be said, &amp; a delay has a human cost.</p></div>
<div class="chv bw"><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-2-rev.svg"/></span><p><b>Benefits differ on every plan</b><span>Deductibles, networks &amp; covered services vary by plan &amp; year. Staff need the exact plan document, not a general answer.</span></p></div><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-1-rev.svg"/></span><p><b>Prior authorization has strict steps</b><span>One missing document or code restarts the process &amp; delays treatment.</span></p></div><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-4-rev.svg"/></span><p><b>Billing questions cross three parties</b><span>Provider, payer &amp; patient each hold part of the answer, so callers are passed around.</span></p></div><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-3-rev.svg"/></span><p><b>Enrollment season multiplies volume</b><span>Open enrollment brings a surge of complex questions handled by seasonal staff.</span></p></div><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-5-rev.svg"/></span><p><b>Privacy rules limit what can be said</b><span>HIPAA verification &amp; disclosure rules must be followed on every contact, by people &amp; by AI assistants.</span></p></div><div><span class="chv-i" aria-hidden="true"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-close-6-rev.svg"/></span><p><b>Staff turnover resets knowledge</b><span>Access &amp; member services teams change often, &amp; each new hire must learn plans, systems &amp; rules again.</span></p></div></div>
</div></section>
<section id="work"><div class="k-wrap k-stack">
<div class="k-head"><div><h2 class="k-h2">The rare question answered. <span class="k-serif">Every change learned.</span></h2></div><p>The knowledge base finds the approved answer for the unusual case. Learning makes sure every team knows when that answer changes.</p></div>
<div class="kbl">
<div class="kbl-c"><div class="kbl-p kb" aria-hidden="true"><p class="kbl-q"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/insurance-work-1-rev.svg"/><span>is an out-of-network MRI covered with prior authorization</span></p><div class="kbl-l"><small>Best matches</small><p class="kbl-r"><i class="k1"></i><span><b>Imaging: prior authorization rules by plan</b>Article · PPO Silver · 2026</span><em>Approved</em></p><p class="kbl-r"><i class="k2"></i><span><b>Out-of-network exception request</b>Guided flow · 6 steps · Utilization</span><em>Approved</em></p><p class="kbl-r"><i class="k3"></i><span><b>What a member pays for imaging</b>FAQ · Updated 2 days ago</span><em>Approved</em></p></div></div><b>The unusual case, answered from approved content</b><span>Search takes the question as it is asked &amp; returns the approved article, flow &amp; FAQ for that exact situation.</span></div>
<div class="kbl-c"><div class="kbl-p ln" aria-hidden="true"><div class="kbl-u"><small>Update · Read confirmation required</small><b>Telehealth copay changed for 2027 plans</b><p class="kbl-b"><i class="x-hc-1"></i></p><span>Read by 268 of 281 staff</span></div><p class="kbl-k"><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/insurance-work-2-rev.svg"/>3-question check passed by 95%</p></div><b>Every change reaches every team</b><span>Updates go out with read confirmation &amp; a short check, so nobody works from last month's rule.</span></div>
</div>
</div></section>
<section id="flows" class="k-band"><div class="k-wrap k-split fl-w">
<div class="s-col">
<h2 class="k-h2">One authorization procedure. <span class="k-serif">Every agent on the same path.</span></h2>
<p class="k-lead">Guided flows turn a prior authorization call into one question at a time. The agent answers, the flow picks the next step, &amp; the member ends the call knowing what happens next.</p>
<div class="fl-l" role="radiogroup" aria-label="Situations">
<label class="kx-pick fl-s"><input type="radio" name="fl" id="fl1"/><i></i><span><b>No request on file</b>The provider has not sent one</span></label><label class="kx-pick fl-s"><input type="radio" name="fl" id="fl2"/><i></i><span><b>Request is pending review</b>Clinical notes are missing</span></label><label class="kx-pick fl-s"><input type="radio" name="fl" id="fl3"/><i></i><span><b>Request was denied</b>The member wants to appeal</span></label>
</div>
<p class="pg-h">Pick a situation to see the path the flow takes</p>
</div>
<div class="fl" aria-hidden="true"><div class="fl-b">
<div class="fl-g">
<p class="fl-n st on1 on2 on3 x-hc-2"><small>Start</small>Member asks about authorization for an MRI</p>
<p class="fl-n q on1 on2 on3 x-hc-2"><small>Question</small>Is a request on file?</p>
<p class="fl-n on1 x-hc-3"><em>No</em><small>Action</small>Verify identity &amp; plan</p>
<p class="fl-n q on2 on3 x-hc-4"><em>Yes</em><small>Question</small>What is the status of the request?</p>
<p class="fl-n end on1 x-hc-3"><small>Outcome</small>Send the request form to the provider, set a follow-up</p>
<p class="fl-n end on2 x-hc-5"><em>Pending</em><small>Outcome</small>List the missing notes, notify the provider</p>
<p class="fl-n end on3 x-hc-6"><em>Denied</em><small>Outcome</small>Explain the reason, open an appeal</p>
</div>
<div class="fl-a">
<p class="fl-p p1"><small>Say to the member</small>"Your provider has not sent the request yet. I am sending them the form now &amp; will check back in two days."<span>Required: verify identity before sharing plan details</span></p><p class="fl-p p2"><small>Say to the member</small>"Your request is waiting on clinical notes. I have told your provider's office which ones are needed."<span>Required: do not give a clinical opinion</span></p><p class="fl-p p3"><small>Say to the member</small>"The request was denied because the facility is out of network. You have the right to appeal &amp; I can start that now."<span>Required: read the appeal rights as written</span></p>
</div>
</div></div>
</div></section>
<section id="guide" class="k-band apr"><div class="k-wrap k-split">
<div class="s-col x-hc-7">
<h2 class="k-h2">Show patients the steps. <span class="k-serif">Do not read them out.</span></h2>
<p class="k-lead">Picture guides turn a how-to into a step-by-step playbook that a patient follows on their own phone, or a staff member walks through with them.</p>
<div class="pg-l" role="radiogroup" aria-label="Guide steps">
<label class="kx-pick pg-s s1"><input type="radio" name="pg"/><b>1</b>Sign in to the patient portal</label><label class="kx-pick pg-s s2"><input type="radio" name="pg"/><b>2</b>Tap Appointments</label><label class="kx-pick pg-s s3"><input type="radio" name="pg" checked=""/><b>3</b>Choose a time &amp; switch on reminders</label><label class="kx-pick pg-s s4"><input type="radio" name="pg"/><b>4</b>Confirm. The visit is booked</label>
</div>
<p class="pg-h">Pick a step to see it on the phone</p>
</div>
<div class="pg" aria-hidden="true"><div class="pg-ph">
<p class="pg-st"><b>9:41</b><i class="pg-is" aria-hidden="true"></i><span><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-1-rev.svg"/><img alt="" class="wf" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-2-rev.svg"/><img alt="" class="bt" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-3-rev.svg"/></span></p><p class="pg-t"><i class="pg-bk"></i>Appointments<i class="pg-av"></i></p>
<div class="pg-card"><small>Primary care</small><b>Follow-up visit</b><em>Available</em></div>
<div class="pg-r r1"><span>Sign in</span><i class="pg-dot"></i></div>
<div class="pg-r r2"><span>Appointments</span><i class="pg-dot"></i></div>
<div class="pg-r r3"><span>Text reminders</span><i class="pg-sw"></i></div>
<div class="pg-r r4"><span>Confirm visit</span><i class="pg-dot"></i></div>
<p class="pg-tb" aria-hidden="true"><img alt="" class="on" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-4-rev.svg"/><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-5-rev.svg"/><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-6-rev.svg"/><img alt="" decoding="async" src="<?php echo $km; ?>/svgs/industry-guide-7-rev.svg"/></p><i class="pg-hm" aria-hidden="true"></i></div>
<p class="pg-c c1"><b>Step 1 of 4</b>Sign in to the portal the usual way.</p>
<p class="pg-c c2"><b>Step 2 of 4</b>Tap Appointments, then pick the visit type.</p>
<p class="pg-c c3"><b>Step 3 of 4</b>Choose a time &amp; switch on text reminders.</p>
<p class="pg-c c4"><b>Step 4 of 4</b>Confirm. You will get the details by text.</p>
</div>
</div></section>
<section id="measure"><div class="k-wrap k-stack">
<div class="k-head"><div><h2 class="k-h2">What changes, <span class="k-serif">in numbers.</span></h2></div><p>When knowledge is managed &amp; driven well, these are the improvements organizations report, &amp; where each one comes from.</p></div>
<div class="mxg four"><div class="mx x-hc-8"><p class="mx-n"><b>Up to 50%</b><span>increase</span></p><h3>First contact resolution</h3><p class="mx-h"><i></i>Benefit &amp; authorization flows take each call to its outcome, so the member does not call back.</p><em>Guided flows</em></div><div class="mx x-hc-9"><p class="mx-n"><b>Up to 50%</b><span>faster</span></p><h3>Time to resolution</h3><p class="mx-h"><i></i>The exact plan rule opens beside the conversation instead of being searched for.</p><em>Knowledge base · AI answers</em></div><div class="mx x-hc-10"><p class="mx-n"><b>Up to 70%</b><span>faster</span></p><h3>Time to proficiency</h3><p class="mx-h"><i></i>New &amp; seasonal staff learn &amp; practice on the same procedures they use live.</p><em>Learning · AI Coach</em></div><div class="mx x-hc-11"><p class="mx-n"><b>Up to 50%</b><span>of cases</span></p><h3>Deflected to self-service</h3><p class="mx-h"><i></i>The same approved answers &amp; picture guides reach the portal &amp; app.</p><em>Picture guides · AI agents</em></div></div>
</div></section>
<section id="talk" class="k-band"><div class="k-wrap">
<div class="tk2"><div class="tk2-t"><h2 class="k-h2">Payer, provider or pharmacy. <span class="k-serif">Bring us your hardest call.</span></h2>
<p class="k-lead">Every plan &amp; service line has its own rules, forms &amp; exceptions. Tell us the one that worries you most &amp; we will show it as a governed flow.</p>
<a href="#start" class="k-btn ink">Start the conversation</a></div>
<img class="tk2-i" src="<?php echo $km; ?>/images/stock-colleagues-rev.jpg" alt="Two colleagues talk through a case" loading="lazy"/></div>
</div></section>
<div class="pfx" id="pf"><div class="pfx-in"><div class="pfx-t"><h2 class="pfx-h">One governed source for <span class="k-serif">human &amp; AI agents.</span></h2><div role="radiogroup" aria-label="What the platform does" class="pfx-tabs"><label class="kx-pick t-k"><input type="radio" name="pf" id="pfk"/>Know</label><label class="kx-pick"><input type="radio" name="pf" id="pfg"/>Guide</label><label class="kx-pick"><input type="radio" name="pf" id="pfl"/>Learn</label></div><div class="pfx-d"><p class="d-k"><b>The exact plan rule, found in seconds.</b>Benefit summaries, authorization criteria, billing policies &amp; scripts, governed in one place, versioned for audit &amp; cited in every AI answer.</p><p class="d-g"><b>Every benefit &amp; billing call led to its outcome.</b>Guided flows for eligibility, prior authorization &amp; appeals, &amp; picture guides for portal tasks, with identity checks built into each step.</p><p class="d-l"><b>Teams ready for every plan year.</b>Plan changes reach every access &amp; member services agent with read confirmation, &amp; seasonal staff practice on the same procedures used live.</p></div><a href="#" class="k-btn white sm">See the platform overview →</a></div><div class="pfx-vn" aria-hidden="true"><img alt="" class="pfx-or" decoding="async" src="<?php echo $km; ?>/svgs/industry-misc-1-rev.svg"/><label for="pfk" class="pv v-k x-hc-12"><b>Know</b></label><label for="pfg" class="pv v-g x-hc-13"><b>Guide</b></label><label for="pfl" class="pv v-l x-hc-14"><b>Learn</b></label><span class="pfx-c">Resolution</span></div></div></div>
<section id="faq"><div class="k-wrap k-stack">
<div class="k-head"><div><h2 class="k-h2">Questions healthcare leaders ask <span class="k-serif">before they choose.</span></h2></div><p>What operations, compliance &amp; IT raise in evaluations, in brief.</p></div>
<div class="qa"><div class="qa-c"><details class="qa-i" open=""><summary><span>What is knowledge management in healthcare contact centers?</span><i aria-hidden="true"></i></summary><p>It is the practice of keeping benefit summaries, authorization criteria, billing policies &amp; scripts in one governed source, so access &amp; member services teams give patients &amp; members the same approved answer.</p></details><details class="qa-i"><summary><span>What is patient access in healthcare?</span><i aria-hidden="true"></i></summary><p>Patient access covers the steps that get a patient into care: scheduling, registration, insurance verification, authorization &amp; financial counseling. It is usually the first contact a patient has with a provider.</p></details><details class="qa-i"><summary><span>How do healthcare contact centers stay HIPAA compliant?</span><i aria-hidden="true"></i></summary><p>They verify identity before sharing information, limit what each role can see, &amp; follow approved scripts. Knowmax supports this with identity steps built into flows, role-based access &amp; a record of content used. Compliance remains the organization's responsibility.</p></details><details class="qa-i"><summary><span>What is prior authorization, &amp; why does it drive so many calls?</span><i aria-hidden="true"></i></summary><p>Prior authorization is a health plan's approval required before certain services are covered. It drives calls because criteria differ by plan, requests stall on missing documents, &amp; patients are unsure who has to act next.</p></details><details class="qa-i"><summary><span>How can health plans reduce member services call volume?</span><i aria-hidden="true"></i></summary><p>Answer the common questions clearly in the portal &amp; app, guide members through tasks with pictures, &amp; resolve the complex calls fully the first time so members do not need to call back.</p></details><details class="qa-i"><summary><span>How do healthcare call centers handle insurance verification questions?</span><i aria-hidden="true"></i></summary><p>Staff follow an eligibility flow that confirms identity, checks the plan &amp; network, &amp; explains what is covered &amp; what the patient will owe, using the plan's own approved wording.</p></details><details class="qa-i"><summary><span>Can AI assistants answer patient questions safely?</span><i aria-hidden="true"></i></summary><p>They can for administrative questions when they answer only from approved content, show sources, verify identity before sharing personal details, &amp; hand clinical questions to qualified staff.</p></details></div><div class="qa-c"><details class="qa-i"><summary><span>How do you train seasonal staff for open enrollment?</span><i aria-hidden="true"></i></summary><p>Train them on the live plan content for the new year, let them practice enrollment conversations, &amp; give them guided flows on the job so they answer correctly from the first week.</p></details><details class="qa-i"><summary><span>How do we prove what a patient or member was told?</span><i aria-hidden="true"></i></summary><p>Content opened during a contact is recorded against the case, &amp; each flow ends with a summary of the steps taken &amp; the outcome.</p></details><details class="qa-i"><summary><span>Can compliance approve content before it goes live?</span><i aria-hidden="true"></i></summary><p>Yes. Approval chains are set by department &amp; content type, &amp; nothing is published until the chain is complete.</p></details><details class="qa-i"><summary><span>How is AI kept inside approved content?</span><i aria-hidden="true"></i></summary><p>AI answers are drawn only from published content the user is permitted to see. Each answer shows its sources, &amp; the AI says so when there is no approved answer.</p></details><details class="qa-i"><summary><span>Where is our data hosted?</span><i aria-hidden="true"></i></summary><p>In the region you choose, including the United States. Hosting options &amp; certifications are covered in the security review.</p></details><details class="qa-i"><summary><span>Does Knowmax integrate with our CRM &amp; contact center platform?</span><i aria-hidden="true"></i></summary><p>Yes. Knowmax connects to CRM &amp; contact center platforms such as Salesforce, Genesys &amp; Zendesk, so approved knowledge opens inside the agent desktop. APIs &amp; MCP make the same content available to chatbots &amp; AI agents.</p></details></div></div>
</div></section>
</main>
<?php get_footer( 'rev' ); ?>
