<?php
include("header.php");
?>
<style id="ins-page-css">
/* =====================================================================
   Insurance page — every rule is scoped to ".ins" / "ins-*" (no clash with global CSS).
   Tokens live on .ins itself. 1 Base  2 Hero  3 About  4 POSP  5 Policies  6 Partners & portfolio  7 Packages  8 Importance  9 CTA  10 Motion  11 Responsive
   ===================================================================== */

/* 1 ---------- Base ---------- */
.ins{--o:#ff8a00;--f:#ff3d00;--g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);--cream:#fff3e6;--muted:#5d5650;--ease:cubic-bezier(.2,.8,.2,1);
  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:1rem;line-height:1.7;color:#202124;background:#fff;text-align:left;overflow-x:clip}
.ins *,.ins *::before,.ins *::after{box-sizing:border-box}
.ins :where(h1,h2,h3,h4){font-family:"Sora",system-ui,sans-serif;font-weight:800;line-height:1.18;letter-spacing:-.025em;margin:0;color:#111}
.ins :where(p){margin:0;color:inherit}
.ins :where(ul,ol){margin:0;padding:0;list-style:none}
.ins :where(li){margin:0;padding:0}
.ins :where(a){color:inherit;text-decoration:none}
.ins :where(b,strong){font-weight:800;color:#111}
.ins svg{display:block;max-width:none}
.ins :focus-visible{outline:3px solid var(--o);outline-offset:3px;border-radius:8px}
.ins-wrap{width:min(1180px,100% - 32px);margin-inline:auto}
.ins-sec{padding-block:clamp(48px,7vw,88px);scroll-margin-top:calc(var(--header-h,76px) + 70px)}
.ins-sec.alt{background:var(--cream)}
.ins-sec h2{font-size:clamp(1.5rem,3.4vw,2.4rem)}
.ins-head{max-width:780px;margin-bottom:clamp(24px,4vw,40px)}
.ins-head p{margin-top:12px;color:#4a443f}
.ins-ic{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.ins-ico{width:54px;height:54px;border-radius:17px;background:var(--g);color:#fff;display:grid;place-items:center;flex:none;border:3px solid #fff;box-shadow:0 0 0 2px #111;transition:transform .4s var(--ease)}
.ins-ico .ins-ic{width:24px;height:24px}
.ins-btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:999px;font-weight:800;font-size:1rem;border:3px solid #111;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s}
.ins-btn.pri{background:var(--g);color:#fff;box-shadow:4px 4px 0 #111}
.ins-btn.pri::after{content:"";position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.55),transparent);transform:skewX(-20deg);animation:insshine 3.4s ease-in-out infinite}
.ins-btn.pri:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 #111}
.ins-btn.ghost{background:#fff;color:#111;box-shadow:4px 4px 0 var(--o)}
.ins-btn.ghost:hover{background:#111;color:#fff;transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.ins-btn.sm{min-height:44px;padding:0 20px;font-size:.92rem}
.ins-btn:active{transform:translate(1px,1px);box-shadow:2px 2px 0 #111}
.ins-btn-row{display:flex;flex-wrap:wrap;gap:14px}
.ins-tk{width:30px;height:30px;border-radius:50%;background:var(--g);display:grid;place-items:center;flex:none;margin-top:1px}
.ins-tk .ins-ic{width:16px;height:16px;color:#fff;stroke-width:3.2}
.ins-uh{display:block;font:800 clamp(1.15rem,2.2vw,1.6rem)/1.25 "Sora",sans-serif;letter-spacing:-.02em;text-decoration:underline;text-decoration-color:var(--o);text-decoration-thickness:4px;text-underline-offset:7px;color:#111}
.ins-h3{font:800 clamp(1.1rem,1.9vw,1.4rem)/1.25 "Sora",sans-serif;letter-spacing:-.02em;color:#111}

/* 2 ---------- Hero ---------- */
.ins-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%);border-bottom:3px solid var(--o)}
.ins-blob{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;background:var(--g)}
.ins-blob.b1{width:460px;height:460px;right:-120px;top:-150px;opacity:.26;animation:insdrift 11s ease-in-out infinite alternate}
.ins-blob.b2{width:320px;height:320px;left:-100px;bottom:-130px;opacity:.15;animation:insdrift 14s ease-in-out infinite alternate-reverse}
.ins-hero .ins-wrap{position:relative;z-index:1;display:grid;gap:clamp(28px,5vw,56px);align-items:center;padding-block:clamp(36px,6vw,80px)}
.ins-crumbs{display:flex;flex-wrap:wrap;font-weight:700;font-size:.92rem;color:var(--muted)}
.ins-crumbs li+li::before{content:"/";margin:0 10px;opacity:.45}
.ins-crumbs a{transition:color .2s}
.ins-crumbs a:hover{color:var(--f)}
.ins-crumbs [aria-current]{color:var(--f)}
.ins-hero h1{margin-top:22px;font-size:clamp(2.4rem,6.4vw,4.6rem);line-height:1.04}
.ins-lead{margin-top:20px;max-width:600px;font-size:clamp(1.02rem,1.6vw,1.2rem);color:#4a443f}
.ins-hero .ins-btn-row{margin-top:28px}
.ins-hero .ins-in{animation:insup .8s var(--ease) both;animation-delay:var(--d,0s)}
.ins-pills{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
.ins-pills span{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;border:2px solid #111;background:#fff;box-shadow:3px 3px 0 var(--o);font-weight:700;font-size:.9rem;transition:transform .25s var(--ease),background .25s,color .25s}
.ins-pills span:hover{transform:translateY(-3px);background:#111;color:#fff}
.ins-pills .ins-ic{width:16px;height:16px;color:var(--f)}

.ins-blocks{position:relative;width:min(420px,100%);margin-inline:auto;padding-top:78px}
.ins-umb{position:absolute;left:50%;top:0;width:110px;height:110px;margin-left:-55px;z-index:3;display:grid;place-items:center;border-radius:50%;background:var(--g);color:#fff;border:3px solid #111;box-shadow:5px 5px 0 #111;animation:insbob 4s ease-in-out infinite}
.ins-umb::before{content:"";position:absolute;inset:-14px;border-radius:50%;border:2px dashed var(--o);animation:inspulse 3s ease-in-out infinite}
.ins-umb .ins-ic{width:52px;height:52px;stroke-width:1.8}
.ins-tiles{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.ins-tile{display:grid;gap:10px;justify-items:center;text-align:center;background:#fff;border:3px solid #111;border-radius:24px;padding:42px 14px 24px;box-shadow:5px 5px 0 var(--o);font:800 1.05rem "Sora",sans-serif;transition:transform .35s var(--ease),box-shadow .35s,background .35s,color .35s}
.ins-tile:nth-child(3),.ins-tile:nth-child(4){padding-top:24px}
.ins-tile small{display:block;font:700 .78rem "Manrope",sans-serif;color:var(--muted);transition:color .3s}
.ins-tile:hover{transform:translate(-3px,-3px) rotate(-1.4deg);box-shadow:9px 9px 0 var(--o);background:#111;color:#fff}
.ins-tile:hover small{color:rgba(255,255,255,.7)}
.ins-tile:hover .ins-ico{transform:scale(1.12) rotate(-8deg)}

/* 3 ---------- About ---------- */
.ins-about{display:grid;gap:clamp(24px,5vw,56px);align-items:start}
.ins-lic{position:relative;overflow:hidden;background:#111;color:#fff;border-radius:26px;box-shadow:6px 6px 0 var(--f);padding:clamp(22px,3.4vw,34px);display:grid;gap:14px;transition:transform .35s var(--ease),box-shadow .35s}
.ins-lic:hover{transform:translate(-3px,-3px);box-shadow:10px 10px 0 var(--f)}
.ins-lic::after{content:"";position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.18),transparent);transform:skewX(-20deg);animation:insshine 4.2s ease-in-out infinite}
.ins-lic p{color:rgba(255,255,255,.88);font-size:1.05rem;line-height:1.65}
.ins-lic b{color:var(--o)}
.ins-lic .ins-ico{box-shadow:0 0 0 2px var(--o)}
.ins-prose{max-width:72ch}
.ins-prose p+p{margin-top:16px}
.ins-define{margin-top:clamp(28px,4vw,44px);display:grid;gap:18px 30px;align-items:center;background:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 var(--o);padding:clamp(24px,4vw,40px);transition:transform .3s var(--ease),box-shadow .3s}
.ins-define:hover{transform:translate(-2px,-2px);box-shadow:9px 9px 0 var(--o)}
.ins-define .ins-ico{width:72px;height:72px;border-radius:22px}
.ins-define .ins-ico .ins-ic{width:34px;height:34px}
.ins-define h3{font-size:clamp(1.3rem,2.6vw,1.9rem);margin-bottom:10px}

/* 4 ---------- POSP ---------- */
.ins-posp{display:grid;gap:clamp(24px,5vw,56px);align-items:start}
.ins-price{position:relative;overflow:hidden;background:var(--g);color:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 #111;padding:clamp(24px,4vw,38px);transition:transform .35s var(--ease),box-shadow .35s}
.ins-price:hover{transform:translate(-3px,-3px) rotate(-.6deg);box-shadow:10px 10px 0 #111}
.ins-price::after{content:"₹";position:absolute;right:-16px;bottom:-60px;font:800 13rem/1 "Sora",sans-serif;opacity:.13}
.ins-price small{display:block;font-weight:800}
.ins-price strong{display:block;font:800 clamp(3.2rem,9vw,5rem)/1.05 "Sora",sans-serif;letter-spacing:-.03em;margin:6px 0 10px;color:#fff}
.ins-price p{position:relative;z-index:1;font-weight:700;color:#fff}
.ins-steps3{display:grid;gap:14px;margin-top:clamp(24px,4vw,36px);grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr))}
.ins-step3{background:#fff;border:2px solid #111;border-radius:18px;padding:16px 18px;display:flex;gap:14px;align-items:center;font-weight:700;transition:transform .3s var(--ease),box-shadow .3s}
.ins-step3:hover{transform:translateY(-5px);box-shadow:0 7px 0 var(--o)}

/* 5 ---------- Exclusive policies ---------- */
.ins-duo{display:grid;gap:clamp(18px,3vw,28px)}
.ins-duo.top{align-items:start}
.ins-card{position:relative;overflow:hidden;background:#fff;border:2px solid #111;border-radius:24px;padding:clamp(22px,3.2vw,36px);box-shadow:5px 5px 0 var(--o);display:grid;gap:14px;align-content:start;transition:transform .3s var(--ease),box-shadow .3s}
.ins-card::before{content:"";position:absolute;left:0;top:0;height:5px;width:100%;background:var(--g);transform:scaleX(0);transform-origin:left;transition:transform .5s var(--ease)}
.ins-card:hover{transform:translate(-3px,-3px);box-shadow:9px 9px 0 var(--o)}
.ins-card:hover::before{transform:scaleX(1)}
.ins-card:hover .ins-ico{transform:rotate(-10deg) scale(1.1)}
.ins-card p{color:#3f3a36}
.ins-card.inv{background:#111;border-color:#111;box-shadow:5px 5px 0 var(--f)}
.ins-card.inv .ins-h3,.ins-card.inv b{color:#fff}
.ins-card.inv p{color:rgba(255,255,255,.86)}
.ins-card.inv:hover{box-shadow:9px 9px 0 var(--f)}
.ins-pay{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ins-pay div{background:var(--cream);border:2px solid #111;border-radius:16px;padding:12px 14px;transition:transform .3s var(--ease),background .3s,color .3s}
.ins-pay div:hover{transform:translateY(-4px);background:#111;color:#fff}
.ins-pay strong{display:block;font:800 1.45rem/1.1 "Sora",sans-serif;color:var(--f)}
.ins-pay div:hover strong{color:var(--o)}
.ins-pay span{font-weight:700;font-size:.85rem}
.ins-more{display:flex;flex-wrap:wrap;align-items:center;gap:10px 16px;font-weight:700}

/* 6 ---------- Partners & portfolio ---------- */
.ins-sub{margin-bottom:clamp(30px,5vw,56px)}
.ins-num{display:inline-flex;align-items:center;gap:12px;font:800 clamp(1.3rem,2.6vw,1.9rem)/1.2 "Sora",sans-serif;letter-spacing:-.02em}
.ins-num i{font-style:normal;width:46px;height:46px;border-radius:50%;background:#111;color:#fff;border:3px solid var(--o);display:grid;place-items:center;font-size:1.1rem;flex:none}
.ins-trio{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr))}
.ins-quad{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,400px),1fr))}
.ins-card h3{font:800 clamp(1.1rem,1.9vw,1.35rem)/1.25 "Sora",sans-serif;letter-spacing:-.02em;color:#111}
.ins-split{margin-top:clamp(28px,4vw,44px);display:grid;gap:clamp(18px,3vw,28px)}

/* 7 ---------- Special packages ---------- */
.ins-ladder{display:grid;gap:10px;margin-top:6px}
.ins-rung{display:grid;grid-template-columns:auto 1fr auto;gap:14px;align-items:center;background:#fff;border:2px solid #111;border-radius:16px;padding:10px 16px;transition:transform .3s var(--ease),box-shadow .3s}
.ins-rung:hover{transform:translateX(8px);box-shadow:-6px 6px 0 var(--o)}
.ins-rung b{font:800 1rem "Sora",sans-serif;color:var(--f);min-width:112px}
.ins-rung .ins-bar{height:12px;border-radius:12px;background:#f2e3d0;overflow:hidden}
.ins-rung .ins-bar i{display:block;height:100%;width:var(--w);background:var(--g);border-radius:12px;transform-origin:left;animation:insgrow 1.3s var(--ease) both}
.ins-rung span{font-weight:800;font-size:.95rem;white-space:nowrap}
.ins-feat{margin-top:6px}
.ins-feat h4{font:800 1.05rem "Sora",sans-serif;margin-bottom:12px}
.ins-feat ul{display:grid;gap:10px}
.ins-feat li{display:flex;gap:12px;align-items:center;font-weight:700}

/* 8 ---------- Importance ---------- */
.ins-why{display:grid;gap:18px;counter-reset:inw}
.ins-whyitem{position:relative;counter-increment:inw;background:#fff;border:2px solid #111;border-radius:24px;padding:clamp(24px,3.4vw,38px) clamp(22px,3.4vw,38px) clamp(24px,3.4vw,38px) clamp(22px,3.4vw,38px);box-shadow:5px 5px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s,background .3s}
.ins-whyitem:hover{transform:translate(-3px,-3px);box-shadow:9px 9px 0 var(--o);background:var(--cream)}
.ins-whyitem h3{display:flex;align-items:center;gap:14px;font:800 clamp(1.15rem,2.1vw,1.5rem)/1.25 "Sora",sans-serif;letter-spacing:-.02em;margin-bottom:12px}
.ins-whyitem h3 i{font-style:normal;width:44px;height:44px;border-radius:50%;background:var(--g);color:#fff;border:3px solid #111;display:grid;place-items:center;font-size:1.05rem;flex:none;transition:transform .5s var(--ease)}
.ins-whyitem:hover h3 i{transform:rotate(360deg) scale(1.08)}
.ins-whyitem p{color:#3f3a36}

/* 9 ---------- Sticky chip nav ---------- */
.ins-nav{position:sticky;top:var(--header-h,76px);z-index:5;background:rgba(255,255,255,.93);backdrop-filter:blur(8px);border-block:2px solid #111}
.ins-nav ul{display:flex;gap:10px;overflow-x:auto;padding:12px 16px;scrollbar-width:none;width:min(1180px,100%);margin-inline:auto}
.ins-nav ul::-webkit-scrollbar{display:none}
.ins-nav a{display:inline-flex;align-items:center;white-space:nowrap;padding:8px 16px;border-radius:999px;border:2px solid #111;font-weight:800;font-size:.9rem;background:#fff;transition:background .25s,color .25s,transform .25s var(--ease)}
.ins-nav a:hover{transform:translateY(-2px);background:var(--cream)}
.ins-nav a.on{background:#111;color:#fff}

/* 10 ---------- CTA ---------- */
.ins-cta{position:relative;overflow:hidden;background:linear-gradient(120deg,#ff9a00,#ff5a00,#ff3d00,#ff7a00);background-size:240% 240%;animation:insgrad 9s ease-in-out infinite;color:#fff;text-align:center;padding-block:clamp(48px,7vw,80px);border-top:3px solid #111}
.ins-cta::before{content:"";position:absolute;left:50%;bottom:-220px;width:760px;height:420px;transform:translateX(-50%);border-radius:50%;background:#fff;filter:blur(110px);opacity:.2;pointer-events:none}
.ins-cta .ins-wrap{position:relative}
.ins-cta h2{color:#fff;font-size:clamp(1.6rem,4.4vw,3rem);max-width:20ch;margin-inline:auto}
.ins-cta p{margin:14px auto 0;max-width:46ch;color:rgba(255,255,255,.94);font-weight:600}
.ins-cta .ins-btn-row{justify-content:center;margin-top:28px}
.ins-cta .ins-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.55);animation:inspop 2.4s ease-in-out infinite}
.ins-cta .ins-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.55);animation:none}
.ins-cta .ins-btn.ghost{background:#fff;border-color:#fff;color:#111;box-shadow:4px 4px 0 rgba(0,0,0,.35)}
.ins-cta .ins-btn.ghost:hover{background:#111;color:#fff;border-color:#111;box-shadow:7px 7px 0 rgba(0,0,0,.35)}

/* 11 ---------- Motion ---------- */
@keyframes insup{from{opacity:0;transform:translateY(26px)}}
@keyframes insbob{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
@keyframes inspulse{0%,100%{transform:scale(1);opacity:.9}50%{transform:scale(1.1);opacity:.35}}
@keyframes insdrift{to{transform:translate(-40px,30px) scale(1.12)}}
@keyframes insshine{0%{left:-60%}55%,100%{left:130%}}
@keyframes insgrad{0%,100%{background-position:0 50%}50%{background-position:100% 50%}}
@keyframes inspop{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
@keyframes insgrow{from{transform:scaleX(0)}}
/* scroll reveal = keyframes with NO end-fill, so hover transforms on the same element keep working */
html.ins-js .ins-rv:not(.in){opacity:0;transform:translateY(24px)}
html.ins-js .ins-rv.in{animation:insup .75s var(--ease) backwards;animation-delay:var(--d,0s)}
@media(prefers-reduced-motion:reduce){
  html.ins-js .ins-rv:not(.in){opacity:1;transform:none}
  .ins *,.ins *::before,.ins *::after{animation:none!important;transition:none!important}
}

/* 12 ---------- Responsive ---------- */
@media(min-width:900px){
  .ins-hero .ins-wrap{grid-template-columns:1.05fr .95fr}
  .ins-about{grid-template-columns:1.3fr .7fr}
  .ins-define{grid-template-columns:auto 1fr}
  .ins-posp{grid-template-columns:1.3fr .7fr}
  .ins-duo{grid-template-columns:1fr 1fr}
  .ins-split{grid-template-columns:1fr 1fr}
}
@media(max-width:560px){
  .ins-btn{width:100%}
  .ins-btn.sm{width:auto}
  .ins-card,.ins-whyitem{padding:20px}
  .ins-pay{grid-template-columns:1fr}
  .ins-rung{grid-template-columns:1fr auto;gap:6px 12px}
  .ins-rung .ins-bar{grid-column:1/-1;order:3}
  .ins-umb{width:92px;height:92px;margin-left:-46px}
  .ins-umb .ins-ic{width:42px;height:42px}
  .ins-blocks{padding-top:68px}
  .ins-tile{padding:36px 10px 20px}
}
</style>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="insi-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="insi-rupee" viewBox="0 0 24 24"><path d="M7 5h10M7 9.5h10M10 5c5 0 6 6 0 6H7l7 8"/></symbol>
  <symbol id="insi-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></symbol>
  <symbol id="insi-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="insi-umbrella" viewBox="0 0 24 24"><path d="M12 3a9 9 0 019 9H3a9 9 0 019-9zM12 12v6a2 2 0 004 0"/></symbol>
  <symbol id="insi-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6"/></symbol>
  <symbol id="insi-car" viewBox="0 0 24 24"><path d="M3 17h18M3 13l2-6a2 2 0 012-1h10a2 2 0 012 1l2 6v4H3zM7 17v2M17 17v2M7.5 13.5h.01M16.5 13.5h.01"/></symbol>
  <symbol id="insi-heart" viewBox="0 0 24 24"><path d="M12 21s-8-5.5-8-11a4.5 4.5 0 018-2.5A4.5 4.5 0 0120 10c0 5.5-8 11-8 11z"/></symbol>
  <symbol id="insi-award" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></symbol>
  <symbol id="insi-hospital" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 8v8M8 12h8"/></symbol>
  <symbol id="insi-bed" viewBox="0 0 24 24"><path d="M3 18V6M3 14h18v4M21 14v-3a3 3 0 00-3-3h-7v6M7 11h.01"/></symbol>
  <symbol id="insi-layers" viewBox="0 0 24 24"><path d="M12 2l10 5-10 5L2 7zM2 17l10 5 10-5M2 12l10 5 10-5"/></symbol>
  <symbol id="insi-book" viewBox="0 0 24 24"><path d="M4 4h11a3 3 0 013 3v13H7a3 3 0 01-3-3zM4 17a3 3 0 013-3h11"/></symbol>
  <symbol id="insi-useradd" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M16 11l2 2 4-4"/></symbol>
</svg>

<main id="main" class="ins">

  <!-- ================= HERO ================= -->
  <section class="ins-hero" aria-labelledby="ins-title">
    <span class="ins-blob b1" aria-hidden="true"></span><span class="ins-blob b2" aria-hidden="true"></span>
    <div class="ins-wrap">
      <div>
        <nav class="ins-in" aria-label="Breadcrumb">
          <ol class="ins-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#services">Products &amp; Services</a></li>
            <li><span aria-current="page">Insurance</span></li>
          </ol>
        </nav>
        <h1 class="ins-in" id="ins-title" style="--d:.1s">Insurance</h1>
        <p class="ins-lead ins-in" style="--d:.2s">With Digital Mony Global bring financial security to your neighbourhood by offering essential insurance services with trusted and affordable plans from leading insurance companies. Enjoy simple claims and strong support, making protection easy for all.</p>
        <div class="ins-pills ins-in" style="--d:.3s" aria-hidden="true">
          <span><svg class="ins-ic"><use href="#insi-rupee"/></svg>Plans from just Rs. 2</span>
          <span><svg class="ins-ic"><use href="#insi-shield"/></svg>Trusted insurers</span>
          <span><svg class="ins-ic"><use href="#insi-check"/></svg>Simple claims</span>
        </div>
        <div class="ins-btn-row ins-in" style="--d:.4s">
          <a href="index.php#partner" class="ins-btn pri">Become a POSP agent</a>
          <a href="tel:+919755162570" class="ins-btn ghost"><svg class="ins-ic" aria-hidden="true"><use href="#insi-call"/></svg>+91 97551 62570</a>
        </div>
      </div>

      <div class="ins-blocks ins-in" style="--d:.25s" aria-hidden="true">
        <div class="ins-umb"><svg class="ins-ic"><use href="#insi-umbrella"/></svg></div>
        <div class="ins-tiles">
          <div class="ins-tile"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-home"/></svg></span>Home<small>Property cover</small></div>
          <div class="ins-tile"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-car"/></svg></span>Vehicle<small>2 &amp; 4-wheeler</small></div>
          <div class="ins-tile"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-heart"/></svg></span>Health<small>Hospital cash</small></div>
          <div class="ins-tile"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-shield"/></svg></span>Accident<small>Personal cover</small></div>
        </div>
      </div>
    </div>
  </section>

  <nav class="ins-nav" aria-label="On this page">
    <ul>
      <li><a href="#ins-about">About</a></li>
      <li><a href="#ins-posp">POSP Agent</a></li>
      <li><a href="#ins-policies">Exclusive Policies</a></li>
      <li><a href="#ins-partners">Partnerships &amp; Portfolio</a></li>
      <li><a href="#ins-packages">Special Packages</a></li>
      <li><a href="#ins-importance">Why Insurance Matters</a></li>
    </ul>
  </nav>

  <!-- ================= ABOUT ================= -->
  <section class="ins-sec" id="ins-about" aria-labelledby="ins-intro">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-intro">Join Digital Mony Global Today And Start Making A Difference Where It Matters Most!</h2></div>
      <div class="ins-about">
        <div class="ins-prose ins-rv">
          <p>For those who wish to provide a safeguard to their customers, Digital Mony Global offers well-curated insurance plans by leading insurance companies like <b>SBI General Insurance, LIC</b> and Aditya Birla Health Insurance to make their customers financially protected against life’s uncertainties. Our goal is to ensure that our agents provide services to their customers.</p>
          <p>Digital Mony Global is committed to offering a wide range of affordable insurance products that cater specific needs and budgets of our end customers assisted by our dedicated POSP agents.</p>
        </div>
        <!-- TODO: replace the placeholder below with your own IRDAI registration number before going live -->
        <div class="ins-lic ins-rv" style="--d:.12s">
          <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-award"/></svg></span>
          <p>Digital Mony Global is an <b>IRDAI Licenced</b> corporate insurance agent bearing registration no. <b>[IRDAI Reg. No.]</b></p>
        </div>
      </div>

      <div class="ins-define ins-rv">
        <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-shield"/></svg></span>
        <div>
          <h3>What is Insurance?</h3>
          <p>Insurance is a financial safeguard designed to protect against unexpected events. It acts as a shield against financial losses arising from various risks, such as accidents, health issues, property damage, and more. By paying a small regular premium, one can secure significant financial support when it is most needed.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= POSP ================= -->
  <section class="ins-sec alt" id="ins-posp" aria-labelledby="ins-posp-t">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-posp-t">Becoming a Digital Mony Global POSP Agent</h2></div>
      <div class="ins-posp">
        <div class="ins-prose ins-rv">
          <p>At Digital Mony Global, we carefully appoint Point of Salespersons (POSP) after a thorough selection process. After multiple training sessions and a proper certification process, our agents are qualified to serve some limited insurance services. This ensures that well-trained agents are providing you with the best-fitted insurance services for everyone.</p>
          <p>Our POSP agents get benefits from attractive commissions and have access to exclusive insurance products designed to meet the diverse needs of our end customers. Additionally, our POSP agents provide services in an assisted manner. They guide customers about insurance options during transactions, making them aware of various insurance options along with their features and benefits. This personalized approach ensures that our end customers can make informed decisions about their insurance needs.</p>
          <p>At Digital Mony Global our foremost goal is to provide Insurance at the lowest premium. Digital Mony Global insurance products start from just Rs. 2 only.</p>
        </div>
        <div class="ins-price ins-rv" style="--d:.12s">
          <small>Insurance products start from just</small>
          <strong>Rs. <span class="ins-count" data-to="2">2</span></strong>
          <p>only</p>
        </div>
      </div>
      <div class="ins-steps3" aria-hidden="true">
        <div class="ins-step3 ins-rv"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-book"/></svg></span>Training sessions</div>
        <div class="ins-step3 ins-rv"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-award"/></svg></span>Proper certification</div>
        <div class="ins-step3 ins-rv"><span class="ins-ico"><svg class="ins-ic"><use href="#insi-useradd"/></svg></span>Assisted customer service</div>
      </div>
    </div>
  </section>

  <!-- ================= EXCLUSIVE POLICIES ================= -->
  <section class="ins-sec" id="ins-policies" aria-labelledby="ins-pol">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-pol">Currently available Insurance policies exclusively for Digital Mony Global partners</h2></div>
      <div class="ins-duo">
        <article class="ins-card ins-rv">
          <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-hospital"/></svg></span>
          <h3>SBI General Insurance Hospital Cash Policy</h3>
          <p>Digital Mony Global agents can now offer their customers the <b>SBI General Insurance Hospital Cash Policy</b>, which provides financial support during hospitalization. Under this policy, customers will receive the cash payout of <b>Rs. 2000 per day</b> for regular hospitalization and <b>Rs. 4000 per day</b> for ICU admissions. This exclusive plan is available only on the Digital Mony Global portal and app for Digital Mony Global partners.</p>
          <div class="ins-pay" aria-hidden="true"><div><strong>Rs. 2000</strong><span>per day, regular hospitalization</span></div><div><strong>Rs. 4000</strong><span>per day, ICU admissions</span></div></div>
          <p class="ins-more"><span><b>For more details</b>, visit:</span> <a class="ins-btn pri sm" href="#">View policy page</a></p>
        </article>
        <article class="ins-card inv ins-rv" style="--d:.12s">
          <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-shield"/></svg></span>
          <h3>Aditya Birla Accidental Insurance Policy</h3>
          <p>Digital Mony Global agents can also help their customers stay financially secure with the <b>Aditya Birla Accidental Insurance Policy</b>, offering coverage of up to <b>Rs. 5,00,000.</b> This policy provides financial protection in case of accidental injuries or unfortunate events, ensuring peace of mind for policyholders and their families.</p>
          <div class="ins-pay" aria-hidden="true" style="grid-template-columns:1fr"><div><strong>Up to Rs. 5,00,000</strong><span>accidental cover</span></div></div>
          <p class="ins-more"><span>For more details, visit:</span> <a class="ins-btn pri sm" href="#">View policy page</a></p>
        </article>
      </div>
    </div>
  </section>

  <!-- ================= PARTNERSHIP + PORTFOLIO ================= -->
  <section class="ins-sec alt" id="ins-partners" aria-labelledby="ins-part">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-part">Why Starting Insurance Partnership with Digital Mony Global?</h2></div>

      <div class="ins-sub">
        <div class="ins-head ins-rv" style="margin-bottom:24px"><span class="ins-num"><i>1</i>Expert Partnerships</span>
          <p>We understand the importance of having the right insurance plan. That’s why we’ve collaborated with leading insurance providers like SBI General, LIC, Aditya Birla and many others to offer a diverse range of insurance products:</p></div>
        <div class="ins-trio">
          <article class="ins-card ins-rv"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-shield"/></svg></span><p><b>SBI General Insurance</b>: Known for their reliability and excellent customer service, SBI General Insurance offers a wide range of products to protect you against various risks.</p></article>
          <article class="ins-card ins-rv" style="--d:.1s"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-heart"/></svg></span><p><b>Life Insurance Corporation of India (LIC)</b>: LIC is a trusted name in life insurance, offering a variety of plans to suit different needs and ensure financial security for your loved ones.</p></article>
          <article class="ins-card ins-rv" style="--d:.2s"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-hospital"/></svg></span><p><b>Aditya Birla Health Insurance</b>: A renowned name in the Health Insurance service sector, Aditya Birla provides comprehensive insurance solutions that cater to diverse customer requirements.</p></article>
        </div>
      </div>

      <div class="ins-sub">
        <div class="ins-head ins-rv" style="margin-bottom:24px"><span class="ins-num"><i>2</i>Our Diverse Insurance Portfolio</span>
          <p>Digital Mony Global offers a comprehensive range of insurance plans to cater to various needs. Here’s a glimpse of what we provide:</p></div>
        <div class="ins-quad">
          <article class="ins-card ins-rv"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-shield"/></svg></span><p><b>Accidental Insurance:</b> Accidents can happen unexpectedly which may result in loss of life or disability, we provide very low cost Personal Accident Insurance policy. In case of any accidental death or disability to the life assured, policy Sum Assured paid to the nominee of the life assured.</p></article>
          <article class="ins-card ins-rv" style="--d:.1s"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-heart"/></svg></span><p><b>Health Insurance:</b> With healthcare costs on the rise, having health insurance is crucial. Offering these health insurance plans ensures your clients have coverage for hospitalization expenses, medical treatments, and other healthcare needs, giving them peace of mind knowing that their health is protected.</p></article>
          <article class="ins-card ins-rv"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-car"/></svg></span><p><b>2-wheeler and 4-wheeler Insurance:</b> Protect your customers’ vehicles with comprehensive two-wheeler and four-wheeler insurance plans. These policies cover damages caused by accidents, theft, or natural disasters, ensuring they can repair or replace their vehicle without financial strain.</p></article>
          <article class="ins-card ins-rv" style="--d:.1s"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-bed"/></svg></span><p><b>Hospital Cash Plan:</b> The Hospi-cash plan is designed to provide you hospital cash benefits to help you manage non-medical expenses during hospitalization. With Hospi-cash, your customers will receive a fixed amount of cash for each day he or she is hospitalized, ensuring he/she can cover incidental expenses such as travel, food, and accommodation. Your customers will be entitled to fixed daily cash benefits during hospitalization.</p></article>
        </div>
      </div>

      <div class="ins-split">
        <article class="ins-card ins-rv"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-rupee"/></svg></span><h3>Services with affordable premium</h3><p>We provide Insurance services starting with the lowest premium amounts, which include specially curated plans for those who cannot afford high-premium insurance. This allows our agents to serve customers who need affordable insurance solutions without compromising on coverage and benefits.</p></article>
        <article class="ins-card inv ins-rv" style="--d:.12s"><span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-layers"/></svg></span><h3>Single Portal Access</h3><p>Our agents (POSP) do not need to log in to another specific portal to serve their customers with Insurance services. They can offer comprehensive insurance services seamlessly, enhancing efficiency and customer satisfaction with a single portal only.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= SPECIAL PACKAGES ================= -->
  <section class="ins-sec" id="ins-packages" aria-labelledby="ins-pack">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-pack"><span class="ins-uh" style="font-size:inherit">Special Packages for Affordable Coverage</span></h2></div>
      <div class="ins-duo top">
        <article class="ins-card ins-rv">
          <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-shield"/></svg></span>
          <h3>Embedded Accidental Insurance</h3>
          <p>We have introduced a special embedded accidental insurance plan designed to provide financial protection to customers through our agents. This plan offers a sum assured of Rs. 10,000 for a very affordable premium of just Rs. 2 per month. It is a budget-friendly option that ensures significant coverage in case of an accident. Customers can also choose from other plans based on their coverage needs. For a premium of Rs. 3 per month, the coverage increases to Rs. 25,000, while Rs. 5 per month provides Rs. 50,000 coverage. A premium of Rs. 10 per month offers coverage of Rs. 1,00,000. Additionally, there is an annual plan available for Rs. 75, which also provides coverage of Rs. 1,00,000. This range of options makes it easy for customers to find a plan that suits their financial protection requirements.</p>
          <div class="ins-ladder" aria-hidden="true">
            <div class="ins-rung"><b>Rs. 2 / month</b><span class="ins-bar"><i style="--w:10%"></i></span><span>Rs. 10,000</span></div>
            <div class="ins-rung"><b>Rs. 3 / month</b><span class="ins-bar"><i style="--w:25%"></i></span><span>Rs. 25,000</span></div>
            <div class="ins-rung"><b>Rs. 5 / month</b><span class="ins-bar"><i style="--w:50%"></i></span><span>Rs. 50,000</span></div>
            <div class="ins-rung"><b>Rs. 10 / month</b><span class="ins-bar"><i style="--w:100%"></i></span><span>Rs. 1,00,000</span></div>
            <div class="ins-rung"><b>Rs. 75 / year</b><span class="ins-bar"><i style="--w:100%"></i></span><span>Rs. 1,00,000</span></div>
          </div>
          <div class="ins-feat">
            <h4>Features and Benefits:</h4>
            <ul>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Low premium of Rs. 2 per month</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Embedded with Digital Mony Global services, hence no extra process.</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Sum assured up to Rs. 10,000</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Quick and easy claims process</li>
            </ul>
          </div>
        </article>

        <article class="ins-card inv ins-rv" style="--d:.12s">
          <span class="ins-ico"><svg class="ins-ic" aria-hidden="true"><use href="#insi-umbrella"/></svg></span>
          <h3>Personal Accidental Insurance</h3>
          <p>Digital Mony Global presents Aditya Birla Active Personal Accident Secure Policy for their end customers with the coverage of rupees Rs. 5,00,000 on just a premium of Rs. 300 per annum, without any age barriers, and for those who are looking for an even lesser premium Digital Mony Global has launched a special plan of coverage Rs. 1,00,000 with just premium of Rs. 75 for 1 year. It includes accidental death, permanent total disability, and permanent partial disability.</p>
          <div class="ins-pay" aria-hidden="true"><div><strong>Rs. 5,00,000</strong><span>cover for Rs. 300 per annum</span></div><div><strong>Rs. 1,00,000</strong><span>cover for Rs. 75 for 1 year</span></div></div>
          <div class="ins-feat">
            <h4>Features and Benefits:</h4>
            <ul>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Affordable premium</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>No age limit</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Financial security</li>
              <li><span class="ins-tk"><svg class="ins-ic" aria-hidden="true"><use href="#insi-check"/></svg></span>Quick and easy claims process</li>
            </ul>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ================= WHY INSURANCE MATTERS ================= -->
  <section class="ins-sec alt" id="ins-importance" aria-labelledby="ins-imp">
    <div class="ins-wrap">
      <div class="ins-head ins-rv"><h2 id="ins-imp"><span class="ins-uh" style="font-size:inherit">Why Insurance is Important and Valuable</span></h2></div>
      <div class="ins-why">
        <article class="ins-whyitem ins-rv"><h3><i>1</i>Providing Financial Security</h3><p>As a Digital Mony Global agent, your job is to help people stay financially safe during difficult times. Life can be unpredictable—accidents, illnesses, or other emergencies can happen anytime. When such situations arise, your customers won’t have to use up all their savings or borrow money to manage expenses. You provide them with insurance that acts like a protective shield. This coverage ensures they have money available when they need it the most, giving them a financial cushion to fall back on.</p></article>
        <article class="ins-whyitem ins-rv"><h3><i>2</i>Offering Peace of Mind</h3><p>Insurance isn’t just about money; it’s about emotional security too. When people have the right insurance, they feel more relaxed knowing they’re prepared for unexpected events. For example, if someone falls sick or faces property damage, they won’t have to worry constantly about how to pay for it. As their Digital Mony Global agent, you give them confidence that they are financially covered. This allows them to focus on their daily life without unnecessary stress about the future.</p></article>
        <article class="ins-whyitem ins-rv"><h3><i>3</i>Protecting Valuable Assets</h3><p>People work hard to buy things like homes, cars, and valuable items. These are important investments in their lives. However, accidents or natural disasters can cause damage or loss to these possessions. Insurance helps protect these valuable assets by covering repair or replacement costs. For example, if a car gets damaged in an accident, the right insurance can pay for the repairs. As a Digital Mony Global agent, you guide customers to choose the right insurance plans to protect their hard-earned possessions, ensuring they don’t bear the full financial loss alone.</p></article>
        <article class="ins-whyitem ins-rv"><h3><i>4</i>Ensuring Legal Compliance</h3><p>Certain types of insurance, like vehicle insurance, are not just helpful—they’re legally required. This means the law mandates people to have them to avoid fines or penalties. For example, driving a car without valid insurance can result in heavy fines or legal trouble. As a Digital Mony Global agent, you help customers understand these legal requirements and offer the necessary insurance products. This ensures they stay compliant with the law and avoid any legal issues in the future.</p></article>
        <article class="ins-whyitem ins-rv"><h3><i>5</i>Providing Investment Opportunities</h3><p>Some insurance plans do more than just offer protection—they also help customers grow their money. These policies combine financial security with investment benefits. For example, life insurance plans can sometimes offer a return on investment, helping people save for future goals like their child’s education or retirement. As a Digital Mony Global agent, you assist customers in choosing the right policies that match their financial goals, ensuring both safety and financial growth.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="ins-cta" aria-labelledby="ins-cta-t">
    <div class="ins-wrap">
      <h2 id="ins-cta-t">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and start offering affordable insurance to your customers.</p>
      <div class="ins-btn-row">
        <a href="index.php#partner" class="ins-btn pri">Enroll now</a>
        <a href="tel:+919755162570" class="ins-btn ghost"><svg class="ins-ic" aria-hidden="true"><use href="#insi-call"/></svg>Call now</a>
      </div>
    </div>
  </section>

</main>

<script id="ins-page-js">
(function () {
  "use strict";
  var D = document, root = D.documentElement;
  var $$ = function (s) { return [].slice.call(D.querySelectorAll(s)); };
  root.classList.add("ins-js");
  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion:reduce)").matches;

  /* scroll reveal with automatic stagger for items that appear together */
  var items = $$(".ins-rv");
  if ("IntersectionObserver" in window && !reduce) {
    var batch = 0, timer = null;
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        if (!e.target.style.getPropertyValue("--d")) e.target.style.setProperty("--d", (batch++ * 0.08) + "s");
        e.target.classList.add("in"); io.unobserve(e.target);
      });
      clearTimeout(timer); timer = setTimeout(function () { batch = 0; }, 120);
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add("in"); }); }

  /* count-up for the "Rs. 2" card */
  var counters = $$(".ins-count");
  var run = function (el) {
    var to = +el.getAttribute("data-to") || 0, t0 = null;
    var step = function (t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / 1100, 1);
      el.textContent = Math.max(1, Math.round(to * (1 - Math.pow(1 - p, 3))));
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  if (reduce || !("IntersectionObserver" in window)) counters.forEach(function (c) { c.textContent = c.getAttribute("data-to"); });
  else {
    var co = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { run(e.target); co.unobserve(e.target); } });
    }, { threshold: .6 });
    counters.forEach(function (c) { co.observe(c); });
  }

  /* section chips: smooth scroll + highlight the section being read */
  var links = $$(".ins-nav a"), map = {};
  links.forEach(function (a) {
    map[a.getAttribute("href").slice(1)] = a;
    a.addEventListener("click", function (e) {
      var t = D.getElementById(a.getAttribute("href").slice(1)); if (!t) return;
      e.preventDefault(); t.scrollIntoView({ behavior: reduce ? "auto" : "smooth", block: "start" });
    });
  });
  if ("IntersectionObserver" in window && links.length) {
    var spy = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        links.forEach(function (l) { l.classList.remove("on"); });
        var a = map[e.target.id];
        if (a) { a.classList.add("on"); var bar = a.closest("ul"); if (bar && bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: a.offsetLeft - 16, behavior: reduce ? "auto" : "smooth" }); }
      });
    }, { rootMargin: "-35% 0px -55% 0px" });
    Object.keys(map).forEach(function (id) { var el = D.getElementById(id); if (el) spy.observe(el); });
  }
})();
</script>
<?php
include("footer.php");
?>