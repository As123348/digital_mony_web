<?php
include 'header.php';
?>
<style id="rt-page-css">
/* =====================================================================
   Retailer page — every rule is scoped to ".rt" / "rt-*" (no clash with global CSS).
   Tokens live on .rt itself. 1 Base  2 Hero + orbit  3 Strip + marquee  4 Intro  5 Cards  6 Commission  7 CTA  8 Motion  9 Responsive
   ===================================================================== */

/* 1 ---------- Base ---------- */
.rt{--o:#ff8a00;--f:#ff3d00;--g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);--cream:#fff3e6;--muted:#5d5650;--ease:cubic-bezier(.2,.8,.2,1);
  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:1rem;line-height:1.65;color:#202124;background:#fff;text-align:left;overflow-x:clip}
.rt *,.rt *::before,.rt *::after{box-sizing:border-box}
.rt :where(h1,h2,h3){font-family:"Sora",system-ui,sans-serif;font-weight:800;line-height:1.15;letter-spacing:-.025em;margin:0;color:#111}
.rt :where(p){margin:0;color:inherit}
.rt :where(ul,ol){margin:0;padding:0;list-style:none}
.rt :where(li){margin:0;padding:0}
.rt :where(a){color:inherit;text-decoration:none}
.rt svg{display:block;max-width:none}
.rt :focus-visible{outline:3px solid var(--o);outline-offset:3px;border-radius:8px}
.rt-wrap{width:min(1180px,100% - 32px);margin-inline:auto}
.rt-sec{padding-block:clamp(48px,7vw,88px)}
.rt-sec.alt{background:var(--cream)}
.rt-sec h2{font-size:clamp(1.5rem,3.4vw,2.4rem)}
.rt-sub{display:block;margin-top:8px;font:700 clamp(.98rem,1.7vw,1.2rem)/1.35 "Sora",sans-serif;letter-spacing:-.01em;color:var(--f)}
.rt-head{max-width:760px;margin-bottom:clamp(24px,4vw,40px)}
.rt-ic{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.rt-ico{width:54px;height:54px;border-radius:17px;background:var(--g);color:#fff;display:grid;place-items:center;flex:none;border:3px solid #fff;box-shadow:0 0 0 2px #111;transition:transform .4s var(--ease)}
.rt-ico .rt-ic{width:24px;height:24px}
.rt-btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:999px;font-weight:800;font-size:1rem;border:3px solid #111;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s}
.rt-btn.pri{background:var(--g);color:#fff;box-shadow:4px 4px 0 #111}
.rt-btn.pri::after{content:"";position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.55),transparent);transform:skewX(-20deg);animation:rtshine 3.2s ease-in-out infinite}
.rt-btn.pri:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 #111}
.rt-btn.ghost{background:#fff;color:#111;box-shadow:4px 4px 0 var(--o)}
.rt-btn.ghost:hover{background:#111;color:#fff;transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.rt-btn:active{transform:translate(1px,1px);box-shadow:2px 2px 0 #111}
.rt-btn-row{display:flex;flex-wrap:wrap;gap:14px}

/* 2 ---------- Hero + orbit ---------- */
.rt-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%)}
.rt-blob{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none;background:var(--g)}
.rt-blob.b1{width:460px;height:460px;right:-120px;top:-150px;opacity:.28;animation:rtdrift 11s ease-in-out infinite alternate}
.rt-blob.b2{width:340px;height:340px;left:-110px;bottom:-140px;opacity:.16;animation:rtdrift 14s ease-in-out infinite alternate-reverse}
.rt-hero .rt-wrap{position:relative;z-index:1;display:grid;gap:clamp(28px,5vw,56px);align-items:center;padding-block:clamp(36px,6vw,80px)}
.rt-crumbs{display:flex;flex-wrap:wrap;font-weight:700;font-size:.92rem;color:var(--muted)}
.rt-crumbs li+li::before{content:"/";margin:0 10px;opacity:.45}
.rt-crumbs a{transition:color .2s}
.rt-crumbs a:hover{color:var(--f)}
.rt-crumbs [aria-current]{color:var(--f)}
.rt-hero h1{margin-top:22px;font-size:clamp(2.4rem,6.4vw,4.6rem);line-height:1.04}
.rt-lead{margin-top:20px;max-width:560px;font-size:clamp(1.02rem,1.6vw,1.2rem);color:#4a443f}
.rt-hero .rt-btn-row{margin-top:28px}
/* hero entrance (on wrappers only, so button hover transforms are untouched) */
.rt-hero .rt-in{animation:rtup .8s var(--ease) both;animation-delay:var(--d,0s)}

.rt-orbit{--s:min(420px,calc(100vw - 32px));position:relative;width:var(--s);aspect-ratio:1;margin-inline:auto}
.rt-orbit::before,.rt-orbit::after{content:"";position:absolute;border-radius:50%;border:2px dashed rgba(17,17,17,.22)}
.rt-orbit::before{inset:11%}
.rt-orbit::after{inset:0;border-color:rgba(255,138,0,.5);animation:rtpulse 4s ease-in-out infinite}
.rt-core{position:absolute;left:50%;top:50%;width:46%;transform:translate(-50%,-50%);background:#fff;border:3px solid #111;border-radius:26px;box-shadow:6px 6px 0 var(--o);padding:16px 14px;text-align:center;z-index:2;transition:transform .4s var(--ease),box-shadow .4s}
.rt-core:hover{transform:translate(-50%,-52%) scale(1.04);box-shadow:9px 9px 0 var(--o)}
.rt-core .rt-ico{margin:0 auto 8px;animation:rtbob 3s ease-in-out infinite}
.rt-core small{display:block;font-weight:700;font-size:.78rem;color:var(--muted)}
.rt-core b{display:block;font:800 clamp(1.5rem,4.4vw,2rem)/1.1 "Sora",sans-serif;color:var(--f)}
.rt-ring{position:absolute;inset:0;animation:rtspin 34s linear infinite}
.rt-orbit:hover .rt-ring,.rt-orbit:hover .rt-node>span{animation-play-state:paused}
.rt-node{position:absolute;left:50%;top:50%;width:0;height:0;transform:rotate(var(--a)) translateY(calc(var(--s) / -2 + 34px))}
.rt-node>span{position:absolute;left:-38px;top:-38px;width:76px;display:grid;justify-items:center;gap:4px;transform:rotate(calc(var(--a) * -1));animation:rtunspin 34s linear infinite}
.rt-node i{width:60px;height:60px;border-radius:50%;background:#fff;border:3px solid #111;display:grid;place-items:center;color:var(--f);box-shadow:3px 3px 0 var(--o);transition:transform .3s var(--ease),background .3s,color .3s}
.rt-node:hover i{transform:scale(1.18);background:var(--g);color:#fff}
.rt-node .rt-ic{width:24px;height:24px}
.rt-node em{font-style:normal;font-weight:800;font-size:.68rem;line-height:1.1;text-align:center;background:#fff;border-radius:8px;padding:2px 6px;border:1.5px solid #111;white-space:nowrap}

/* 3 ---------- Strip + marquee ---------- */
.rt-strip{background:var(--g);color:#fff;border-block:3px solid #111}
.rt-strip .rt-wrap{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px 28px;padding-block:18px}
.rt-strip p{font:800 clamp(1.05rem,2.2vw,1.45rem)/1.25 "Sora",sans-serif;letter-spacing:-.01em;color:#fff}
.rt-strip .rt-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.5)}
.rt-strip .rt-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.5)}
.rt-marquee{overflow:hidden;background:#111;color:#fff;padding-block:14px;border-bottom:3px solid var(--o)}
.rt-track{display:flex;width:max-content;animation:rtmarq 26s linear infinite}
.rt-marquee:hover .rt-track{animation-play-state:paused}
.rt-track span{display:inline-flex;align-items:center;gap:14px;padding-inline:22px;font:800 1.05rem "Sora",sans-serif;white-space:nowrap}
.rt-track span::after{content:"";width:9px;height:9px;border-radius:50%;background:var(--o)}

/* 4 ---------- Intro ---------- */
.rt-intro{display:grid;gap:clamp(26px,5vw,56px);align-items:start}
.rt-intro h2{margin-bottom:22px}
.rt-prose{max-width:70ch;font-size:clamp(1.02rem,1.5vw,1.14rem);line-height:1.75}
.rt-prose p+p{margin-top:16px}
.rt-price{position:relative;overflow:hidden;background:var(--g);color:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 #111;padding:clamp(24px,4vw,38px);transition:transform .35s var(--ease),box-shadow .35s}
.rt-price:hover{transform:translate(-3px,-3px) rotate(-.6deg);box-shadow:10px 10px 0 #111}
.rt-price::after{content:"₹";position:absolute;right:-16px;bottom:-60px;font:800 13rem/1 "Sora",sans-serif;opacity:.13}
.rt-price small{display:block;font-weight:800;opacity:.95}
.rt-price strong{display:block;font:800 clamp(3.2rem,9vw,5rem)/1.05 "Sora",sans-serif;letter-spacing:-.03em;margin:6px 0 10px}
.rt-price p{position:relative;z-index:1;font-weight:700;color:#fff}
.rt-reg{margin-top:clamp(26px,4vw,40px);display:grid;gap:clamp(20px,4vw,40px);align-items:center;background:#fff;border:2px solid #111;border-radius:24px;padding:clamp(22px,3.4vw,36px);box-shadow:5px 5px 0 var(--o);transition:box-shadow .3s,transform .3s var(--ease)}
.rt-reg:hover{transform:translate(-2px,-2px);box-shadow:8px 8px 0 var(--o)}
.rt-reg p{color:#4a443f}
.rt-idcard{position:relative;overflow:hidden;width:min(300px,100%);margin-inline:auto;background:#111;color:#fff;border-radius:20px;padding:20px;box-shadow:5px 5px 0 var(--f);transform:rotate(-3deg);transition:transform .4s var(--ease)}
.rt-reg:hover .rt-idcard{transform:rotate(0) scale(1.03)}
.rt-idcard::after{content:"";position:absolute;top:0;bottom:0;left:-60%;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.28),transparent);transform:skewX(-20deg);animation:rtshine 4s ease-in-out infinite}
.rt-idcard .rt-idrow{display:flex;align-items:center;gap:12px}
.rt-idcard .rt-ico{width:46px;height:46px;border-radius:14px}
.rt-idcard b{display:block;font:800 1.05rem "Sora",sans-serif}
.rt-idcard small{opacity:.75;font-weight:700}
.rt-idcard .rt-idbar{height:8px;border-radius:8px;background:#333;margin:16px 0 10px;overflow:hidden}
.rt-idcard .rt-idbar i{display:block;height:100%;width:100%;background:var(--g);transform-origin:left;animation:rtfill 3.4s var(--ease) infinite}
.rt-idcard .rt-idok{display:flex;align-items:center;gap:8px;font-weight:800;font-size:.9rem;color:#6ff0a3}

/* 5 ---------- Cards ---------- */
.rt-duo{display:grid;gap:clamp(18px,3vw,28px)}
.rt-trio{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr))}
.rt-card{position:relative;overflow:hidden;background:#fff;border:2px solid #111;border-radius:22px;padding:clamp(22px,3vw,32px);display:grid;gap:14px;align-content:start;box-shadow:5px 5px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s}
.rt-card::before{content:"";position:absolute;left:0;top:0;height:5px;width:100%;background:var(--g);transform:scaleX(0);transform-origin:left;transition:transform .5s var(--ease)}
.rt-card:hover{transform:translate(-3px,-3px);box-shadow:9px 9px 0 var(--o)}
.rt-card:hover::before{transform:scaleX(1)}
.rt-card:hover .rt-ico{transform:rotate(-10deg) scale(1.1)}
.rt-card h3{font-size:clamp(1.15rem,2vw,1.4rem)}
.rt-card p{color:#4a443f}
.rt-card.big{padding:clamp(26px,4vw,40px)}
.rt-card.big h3{font-size:clamp(1.3rem,2.6vw,1.8rem)}
.rt-card.inv{background:#111;border-color:#111;box-shadow:5px 5px 0 var(--f)}
.rt-card.inv h3{color:#fff}
.rt-card.inv p{color:rgba(255,255,255,.82)}
.rt-card.inv:hover{box-shadow:9px 9px 0 var(--f)}
.rt-tag{display:inline-flex;align-self:start;padding:5px 12px;border-radius:999px;background:var(--cream);border:2px solid #111;font-weight:800;font-size:.78rem}

/* 6 ---------- Commission & loyalty ---------- */
.rt-earn{display:grid;gap:clamp(18px,3vw,28px)}
.rt-earn .rt-card{padding:clamp(26px,4vw,40px)}
.rt-earn .hot{background:var(--g);border-color:#111;box-shadow:6px 6px 0 #111;color:#fff}
.rt-earn .hot h3{color:#fff}
.rt-earn .hot p{color:#fff;font-weight:600}
.rt-earn .hot .rt-ico{background:#111;box-shadow:0 0 0 2px #fff}
.rt-earn .hot:hover{box-shadow:10px 10px 0 #111}
.rt-coins{position:absolute;right:20px;top:18px;display:flex;gap:8px}
.rt-coins i{width:26px;height:26px;border-radius:50%;background:#fff;color:var(--f);font:800 .8rem/26px "Sora",sans-serif;text-align:center;font-style:normal;animation:rtbob 2.4s ease-in-out infinite}
.rt-coins i:nth-child(2){animation-delay:.3s}
.rt-coins i:nth-child(3){animation-delay:.6s}

/* business opportunities */
.rt-opp{display:grid;gap:clamp(26px,5vw,56px);align-items:start}
.rt-opp aside{background:#fff;border:3px solid #111;border-radius:26px;box-shadow:6px 6px 0 var(--o);padding:26px;display:grid;gap:14px}
.rt-opp aside h3{font-size:1.2rem}
.rt-offers{display:flex;flex-wrap:wrap;gap:10px}
.rt-offers span{padding:9px 16px;border-radius:999px;border:2px solid #111;font-weight:800;font-size:.92rem;background:var(--cream);transition:transform .25s var(--ease),background .25s,color .25s}
.rt-offers span:hover{background:#111;color:#fff;transform:translateY(-3px) rotate(-2deg)}

/* 7 ---------- CTA ---------- */
.rt-cta{position:relative;overflow:hidden;background:linear-gradient(120deg,#ff9a00,#ff5a00,#ff3d00,#ff7a00);background-size:240% 240%;animation:rtgrad 9s ease-in-out infinite;color:#fff;text-align:center;padding-block:clamp(48px,7vw,80px);border-top:3px solid #111}
.rt-cta::before{content:"";position:absolute;left:50%;bottom:-220px;width:760px;height:420px;transform:translateX(-50%);border-radius:50%;background:#fff;filter:blur(110px);opacity:.2;pointer-events:none}
.rt-cta .rt-wrap{position:relative}
.rt-cta h2{color:#fff;font-size:clamp(1.6rem,4.4vw,3rem);max-width:20ch;margin-inline:auto}
.rt-cta p{margin:14px auto 0;max-width:46ch;color:rgba(255,255,255,.94);font-weight:600}
.rt-cta .rt-btn-row{justify-content:center;margin-top:28px}
.rt-cta .rt-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.55);animation:rtpop 2.4s ease-in-out infinite}
.rt-cta .rt-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.55);animation:none}
.rt-cta .rt-btn.ghost{background:#fff;border-color:#fff;color:#111;box-shadow:4px 4px 0 rgba(0,0,0,.35)}
.rt-cta .rt-btn.ghost:hover{background:#111;color:#fff;border-color:#111;box-shadow:7px 7px 0 rgba(0,0,0,.35)}

/* 8 ---------- Motion ---------- */
@keyframes rtup{from{opacity:0;transform:translateY(26px)}}
@keyframes rtspin{to{transform:rotate(360deg)}}
@keyframes rtunspin{to{transform:rotate(calc(var(--a) * -1 - 360deg))}}
@keyframes rtpulse{0%,100%{transform:scale(1);opacity:.9}50%{transform:scale(1.04);opacity:.4}}
@keyframes rtbob{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes rtdrift{to{transform:translate(-40px,30px) scale(1.12)}}
@keyframes rtshine{0%{left:-60%}55%,100%{left:130%}}
@keyframes rtmarq{to{transform:translateX(-50%)}}
@keyframes rtfill{0%{transform:scaleX(0)}60%,100%{transform:scaleX(1)}}
@keyframes rtgrad{0%,100%{background-position:0 50%}50%{background-position:100% 50%}}
@keyframes rtpop{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
/* scroll reveal = keyframes with NO end-fill (hover transforms keep working); delay set per item by JS */
html.rt-js .rt-rv:not(.in){opacity:0;transform:translateY(24px)}
html.rt-js .rt-rv.in{animation:rtup .75s var(--ease) backwards;animation-delay:var(--d,0s)}
@media(prefers-reduced-motion:reduce){
  html.rt-js .rt-rv:not(.in){opacity:1;transform:none}
  .rt *,.rt *::before,.rt *::after{animation:none!important;transition:none!important}
  .rt-track{overflow-x:auto}
}

/* 9 ---------- Responsive ---------- */
@media(min-width:900px){
  .rt-hero .rt-wrap{grid-template-columns:1.05fr .95fr}
  .rt-orbit{--s:min(420px,40vw)}
  .rt-intro{grid-template-columns:1.25fr .75fr}
  .rt-duo{grid-template-columns:1fr 1fr}
  .rt-earn{grid-template-columns:1fr 1fr}
  .rt-reg{grid-template-columns:1.3fr .7fr}
  .rt-opp{grid-template-columns:1.3fr .7fr}
  .rt-opp aside{position:sticky;top:calc(var(--header-h,76px) + 24px)}
}
@media(max-width:560px){
  .rt-btn{width:100%}
  .rt-orbit{--s:min(330px,calc(100vw - 32px))}
  .rt-node{transform:rotate(var(--a)) translateY(calc(var(--s) / -2 + 30px))}
  .rt-node i{width:50px;height:50px}
  .rt-node>span{left:-34px;top:-34px;width:68px}
  .rt-node em{font-size:.6rem}
  .rt-core{width:50%;padding:12px 8px}
  .rt-core .rt-ico{width:44px;height:44px}
  .rt-strip .rt-btn{width:100%}
  .rt-coins{display:none}
  .rt-card,.rt-card.big{padding:22px}
}
</style>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="rti-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="rti-remit" viewBox="0 0 24 24"><path d="M3 8h14M13 4l4 4-4 4M21 16H7M11 12l-4 4 4 4"/></symbol>
  <symbol id="rti-finger" viewBox="0 0 24 24"><path d="M12 11c0 3-.5 5.5-1.5 8M8 8.5A5 5 0 0117 11c0 2 0 4-.5 6M5.5 11A6.5 6.5 0 0112 4.5M9 13c0 2-.3 3.6-1 5M15 14c-.2 1.7-.5 3-1 4.2"/></symbol>
  <symbol id="rti-cash" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 12h.01M18 12h.01"/></symbol>
  <symbol id="rti-phone" viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></symbol>
  <symbol id="rti-bill" viewBox="0 0 24 24"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/></symbol>
  <symbol id="rti-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></symbol>
  <symbol id="rti-store" viewBox="0 0 24 24"><path d="M3 9l2-5h14l2 5M3 9h18M3 9v11h18V9M9 20v-6h6v6"/></symbol>
  <symbol id="rti-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="rti-tv" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="13" rx="2"/><path d="M8 21h8M9 2l3 3 3-3"/></symbol>
  <symbol id="rti-wifi" viewBox="0 0 24 24"><path d="M2 9a15 15 0 0120 0M5 12.5a10 10 0 0114 0M8.5 16a5 5 0 017 0M12 19.5h.01"/></symbol>
  <symbol id="rti-trend" viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></symbol>
  <symbol id="rti-gift" viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M5 12v9h14v-9M12 8c-2-4-6-3-5 0 .5 1.5 3 1 5 0zM12 8c2-4 6-3 5 0-.5 1.5-3 1-5 0z"/></symbol>
</svg>

<main id="main" class="rt">

  <!-- ================= HERO ================= -->
  <section class="rt-hero" aria-labelledby="rt-title">
    <span class="rt-blob b1" aria-hidden="true"></span><span class="rt-blob b2" aria-hidden="true"></span>
    <div class="rt-wrap">
      <div>
        <nav class="rt-in" aria-label="Breadcrumb">
          <ol class="rt-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><span aria-current="page">Retailer</span></li>
          </ol>
        </nav>
        <h1 class="rt-in" id="rt-title" style="--d:.1s">Retailer</h1>
        <p class="rt-lead rt-in" style="--d:.2s">Become Our Partner &amp; Start Your Money Transfer, AePS, Micro ATM, Recharge, Bill Payments Business and Earn Extra Income.</p>
        <div class="rt-btn-row rt-in" style="--d:.3s">
          <a href="index.php#partner" class="rt-btn pri">Enroll now</a>
          <a href="tel:+919755162570" class="rt-btn ghost"><svg class="rt-ic" aria-hidden="true"><use href="#rti-call"/></svg>+91 97551 62570</a>
        </div>
      </div>

      <div class="rt-orbit rt-in" style="--d:.25s" aria-hidden="true">
        <div class="rt-ring">
          <div class="rt-node" style="--a:0deg"><span><i><svg class="rt-ic"><use href="#rti-remit"/></svg></i><em>Money Transfer</em></span></div>
          <div class="rt-node" style="--a:60deg"><span><i><svg class="rt-ic"><use href="#rti-finger"/></svg></i><em>AePS</em></span></div>
          <div class="rt-node" style="--a:120deg"><span><i><svg class="rt-ic"><use href="#rti-cash"/></svg></i><em>Micro ATM</em></span></div>
          <div class="rt-node" style="--a:180deg"><span><i><svg class="rt-ic"><use href="#rti-phone"/></svg></i><em>Recharge</em></span></div>
          <div class="rt-node" style="--a:240deg"><span><i><svg class="rt-ic"><use href="#rti-bill"/></svg></i><em>Bill Payments</em></span></div>
          <div class="rt-node" style="--a:300deg"><span><i><svg class="rt-ic"><use href="#rti-card"/></svg></i><em>Prepaid Cards</em></span></div>
        </div>
        <div class="rt-core"><span class="rt-ico"><svg class="rt-ic"><use href="#rti-store"/></svg></span><small>Retailer ID</small><b>₹999</b></div>
      </div>
    </div>
  </section>

  <!-- <div class="rt-strip">
    <div class="rt-wrap">
      <p>Become a Digital Mony Global Partner Today!</p>
      <a href="index.php#partner" class="rt-btn pri">Enroll now</a>
    </div>
  </div>
  <div class="rt-marquee" aria-hidden="true">
    <div class="rt-track">
      <span>Money Transfer</span><span>AePS</span><span>Micro ATM</span><span>Recharge</span><span>Bill Payments</span><span>Prepaid Cards</span>
      <span>Money Transfer</span><span>AePS</span><span>Micro ATM</span><span>Recharge</span><span>Bill Payments</span><span>Prepaid Cards</span>
    </div>
  </div> -->

  <!-- ================= INTRO ================= -->
  <section class="rt-sec" aria-labelledby="rt-intro">
    <div class="rt-wrap">
      <div class="rt-intro">
        <div class="rt-rv">
          <h2 id="rt-intro">Get Digital Mony Global Retailer Id &amp; Start Your Business @ 999</h2>
          <div class="rt-prose">
            <p>The retail industry is evolving rapidly, driven by advancements in technology and changing consumer preferences. As digital payment solutions gain prominence, retailers can expand their offerings and cater to the growing demand for convenient and secure transactions. This comprehensive guide explores the world of retailer identification, registration, and the services they can provide in the digital payment landscape, from AEPS and DMT services to recharge, utility bill payments and prepaid cards.</p>
          </div>
        </div>
        <div class="rt-price rt-rv" style="--d:.1s">
          <small>Retailer Id at just</small>
          <strong>₹<span class="rt-count" data-to="999">999</span></strong>
          <p>Start your business @ 999</p>
        </div>
      </div>

      <div class="rt-reg rt-rv">
        <div>
          <h3 style="font-size:clamp(1.3rem,2.6vw,1.8rem)">Retailer Identification and Registration<span class="rt-sub">Opening Doors to Digital Payment Services</span></h3>
          <p style="margin-top:16px">Retailer identification and registration are the initial steps for businesses looking to become part of the digital payment ecosystem. By partnering with established payment service providers, retailers gain access to a wide range of services that they can offer to their customers, expanding their business offerings and revenue streams.</p>
        </div>
        <div class="rt-idcard" aria-hidden="true">
          <div class="rt-idrow"><span class="rt-ico"><svg class="rt-ic"><use href="#rti-store"/></svg></span><div><b>Retailer ID</b><small>Digital Mony Global</small></div></div>
          <div class="rt-idbar"><i></i></div>
          <div class="rt-idok"><svg class="rt-ic" style="width:18px;height:18px"><use href="#rti-check"/></svg>Registered partner</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= AEPS + DMT ================= -->
  <section class="rt-sec alt" aria-label="AEPS and DMT retailer services">
    <div class="rt-wrap rt-duo">
      <article class="rt-card big rt-rv">
        <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-finger"/></svg></span>
        <h3>AEPS Retailer Services<span class="rt-sub">Enabling Aadhaar-based Banking Services</span></h3>
        <p>AEPS (Aadhaar Enabled Payment System) retailer services empower retailers to offer banking services to customers through the Aadhaar authentication platform. With AEPS, retailers can provide services such as cash withdrawal, balance inquiry, and funds transfer using customers’ Aadhaar-linked bank accounts. This brings banking services to the fingertips of individuals in remote areas and promotes financial inclusion.</p>
      </article>
      <article class="rt-card big inv rt-rv" style="--d:.12s">
        <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-remit"/></svg></span>
        <h3>DMT Retailer Services<span class="rt-sub">Facilitating Domestic Money Transfers</span></h3>
        <p>DMT (Domestic Money Transfer) retailer services allow retailers to facilitate secure and convenient domestic money transfers on behalf of their customers. By partnering with payment service providers, retailers can offer services like money remittance, instant fund transfers, and person-to-person payments. These services cater to the needs of individuals who require quick and reliable money transfer options.</p>
      </article>
    </div>
  </section>

  <!-- ================= RECHARGE ================= -->
  <section class="rt-sec" aria-labelledby="rt-rech">
    <div class="rt-wrap">
      <div class="rt-head rt-rv"><h2 id="rt-rech">Recharge Retailer Services<span class="rt-sub">Meeting Communication Needs</span></h2></div>
      <div class="rt-trio">
        <article class="rt-card rt-rv"><span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-phone"/></svg></span><h3>Mobile Recharge Retailer</h3><p>As a mobile recharge retailer, businesses can provide customers with the convenience of recharging their prepaid mobile phone accounts. This service allows users to top up their mobile credits easily, ensuring uninterrupted communication.</p></article>
        <article class="rt-card rt-rv" style="--d:.1s"><span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-tv"/></svg></span><h3>DTH Recharge Retailer</h3><p>DTH (Direct-to-Home) recharge retailers offer customers the ability to recharge their DTH service accounts. By partnering with DTH service providers, retailers can facilitate the seamless and hassle-free recharge of satellite television subscriptions.</p></article>
        <article class="rt-card rt-rv" style="--d:.2s"><span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-wifi"/></svg></span><h3>Data Recharge Retailer</h3><p>Data recharge retailers cater to the increasing demand for mobile data services. By offering data recharge options, retailers enable customers to purchase data packs for their mobile internet needs, ensuring connectivity and access to online services.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= UTILITY + PREPAID ================= -->
  <section class="rt-sec alt" aria-label="Utility bill payment and prepaid card retailer services">
    <div class="rt-wrap rt-duo">
      <article class="rt-card big rt-rv">
        <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-bill"/></svg></span>
        <h3>Utility Bill Payment Retailer<span class="rt-sub">Simplifying Bill Payments</span></h3>
        <p>Retailers can offer utility bill payment services, allowing customers to conveniently settle their electricity, water, gas, and other utility bills. By providing a one-stop solution for bill payments, retailers enhance customer convenience and save them time and effort.</p>
      </article>
      <article class="rt-card big rt-rv" style="--d:.12s">
        <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-card"/></svg></span>
        <h3>Prepaid Card Retailer<span class="rt-sub">Offering Convenience and Flexibility</span></h3>
        <p>Prepaid cards are gaining popularity as a convenient and secure payment option. As a prepaid card retailer, businesses can sell and distribute prepaid cards, offering customers the flexibility to make purchases, pay bills, and manage their finances without the need for a traditional bank account.</p>
      </article>
    </div>
  </section>

  <!-- ================= COMMISSION + LOYALTY ================= -->
  <section class="rt-sec" aria-labelledby="rt-earn">
    <div class="rt-wrap">
      <div class="rt-head rt-rv"><h2 id="rt-earn">Retailer Commission Structure and Loyalty Programs<span class="rt-sub">Earning and Retaining Customers</span></h2></div>
      <div class="rt-earn">
        <article class="rt-card hot rt-rv">
          <div class="rt-coins" aria-hidden="true"><i>₹</i><i>₹</i><i>₹</i></div>
          <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-trend"/></svg></span>
          <h3>Retailer Commission Structure</h3>
          <p>Payment service providers often offer a commission structure to retailers, allowing them to earn a percentage of the transaction value for the services they facilitate. This commission structure provides retailers with a financial incentive to actively promote and offer digital payment services to their customers.</p>
        </article>
        <article class="rt-card rt-rv" style="--d:.12s">
          <span class="rt-ico"><svg class="rt-ic" aria-hidden="true"><use href="#rti-gift"/></svg></span>
          <h3>Retailer Loyalty Programs</h3>
          <p>To encourage retailer engagement and customer retention, some payment service providers offer retailer loyalty programs. These programs reward retailers for their consistent usage of the payment services, offering them benefits such as bonus commissions, exclusive promotions, and access to additional business opportunities.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ================= BUSINESS OPPORTUNITIES ================= -->
  <section class="rt-sec alt" aria-labelledby="rt-opp">
    <div class="rt-wrap rt-opp">
      <div class="rt-rv">
        <h2 id="rt-opp" style="margin-bottom:22px">Retailer Business Opportunities with Digital Mony Global<span class="rt-sub">Empowering Retailers</span></h2>
        <div class="rt-prose">
          <p>Digital Mony Global is a prominent player in the digital payment landscape, providing a wide range of services for retailers. By partnering with Digital Mony Global, retailers can unlock numerous business opportunities, including offering banking services, facilitating domestic money transfers, providing recharge options, enabling utility bill payments, and more. With Digital Mony Global’s support and expertise, retailers can expand their service portfolio, attract more customers, and drive business growth.</p>
          <p>Becoming a retailer in the digital payment landscape opens doors to a multitude of business opportunities. By identifying and registering as a retailer, businesses can offer a diverse range of services, including AEPS and DMT services, recharge options, utility bill payments, and prepaid card sales. The retailer commission structure and loyalty programs incentivize active participation and customer engagement, promoting business growth and customer retention. With the support of established payment service providers like Digital Mony Global, retailers can leverage these opportunities, enhance their business prospects, and contribute to the digital payment revolution.</p>
        </div>
      </div>
      <aside class="rt-rv" style="--d:.12s">
        <h3>What you can offer</h3>
        <div class="rt-offers"><span>AEPS</span><span>DMT</span><span>Mobile Recharge</span><span>DTH Recharge</span><span>Data Recharge</span><span>Utility Bill Payments</span><span>Prepaid Cards</span></div>
        <a href="index.php#partner" class="rt-btn pri">Enroll now</a>
      </aside>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="rt-cta" aria-labelledby="rt-cta-t">
    <div class="rt-wrap">
      <h2 id="rt-cta-t">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and start offering digital payment services from your own counter.</p>
      <div class="rt-btn-row">
        <a href="index.php#partner" class="rt-btn pri">Enroll now</a>
        <a href="tel:+919755162570" class="rt-btn ghost"><svg class="rt-ic" aria-hidden="true"><use href="#rti-call"/></svg>Call now</a>
      </div>
    </div>
  </section>

</main>

<script id="rt-page-js">
(function () {
  "use strict";
  var D = document, root = D.documentElement;
  root.classList.add("rt-js");
  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion:reduce)").matches;

  /* scroll reveal with automatic stagger for siblings that appear together */
  var items = [].slice.call(D.querySelectorAll(".rt-rv"));
  var show = function (el) { el.classList.add("in"); };
  if ("IntersectionObserver" in window && !reduce) {
    var batch = 0, timer = null;
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        if (!e.target.style.getPropertyValue("--d")) e.target.style.setProperty("--d", (batch++ * 0.08) + "s");
        show(e.target); io.unobserve(e.target);
      });
      clearTimeout(timer); timer = setTimeout(function () { batch = 0; }, 120);
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(show); }

  /* count-up when the price card scrolls into view */
  var counters = [].slice.call(D.querySelectorAll(".rt-count"));
  var run = function (el) {
    var to = +el.getAttribute("data-to") || 0, t0 = null, dur = 1400;
    var step = function (t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(to * e);
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  if (reduce || !("IntersectionObserver" in window)) { counters.forEach(function (c) { c.textContent = c.getAttribute("data-to"); }); }
  else {
    counters.forEach(function (c) { c.textContent = "0"; });
    var co = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { run(e.target); co.unobserve(e.target); } });
    }, { threshold: .6 });
    counters.forEach(function (c) { co.observe(c); });
  }

  /* gentle pointer tilt on the hero orbit (mouse devices only) */
  var orbit = D.querySelector(".rt-orbit");
  if (orbit && !reduce && window.matchMedia("(hover:hover) and (pointer:fine)").matches) {
    var host = orbit.parentNode;
    host.addEventListener("mousemove", function (e) {
      var r = orbit.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      orbit.style.transform = "perspective(900px) rotateY(" + (x * 10) + "deg) rotateX(" + (-y * 10) + "deg)";
    });
    host.addEventListener("mouseleave", function () { orbit.style.transform = ""; });
  }
})();
</script>
<?php include 'footer.php'; ?>
