<?php
include 'header.php';
?>
<style id="about-page-css">
/* =====================================================================
   About Us page - every rule is scoped to ".ab" / "ab-*" so nothing here
   can clash with the theme's style.css or with any other page's CSS.
   1 Base  2 Hero + hub  3 Intro  4 Services  5 Facts  6 Benefits  7 App  8 Promise  9 CTA  10 Motion  11 Responsive
   ===================================================================== */

/* 1 ---------- Base ---------- */
.ab{--o:#ff8a00;--f:#ff3d00;--g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);--cream:#fff3e6;--muted:#5d5650;--ink:#111;--ease:cubic-bezier(.2,.8,.2,1);
  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:1rem;line-height:1.65;color:#202124;background:#fff;text-align:left}
.ab *,.ab *::before,.ab *::after{box-sizing:border-box}
.ab :where(h1,h2,h3){font-family:"Sora",system-ui,sans-serif;font-weight:800;line-height:1.15;letter-spacing:-.025em;margin:0;color:#111}
.ab :where(p){margin:0;color:inherit}
.ab :where(ul,ol){margin:0;padding:0;list-style:none}
.ab :where(li){margin:0;padding:0}
.ab :where(a){color:inherit;text-decoration:none}
.ab svg{display:block;max-width:none}
.ab :focus-visible{outline:3px solid var(--o);outline-offset:3px;border-radius:8px}
.ab-wrap{width:min(1180px,100% - 32px);margin-inline:auto}
.ab-sec{padding-block:clamp(52px,8vw,96px)}
.ab-sec.alt{background:var(--cream)}
.ab-sec h2{font-size:clamp(1.55rem,3.5vw,2.5rem)}
.ab-head{max-width:720px;margin:0 auto clamp(28px,4vw,48px);text-align:center}
.ab-head p{margin-top:14px;color:var(--muted)}
.ab-tag{display:inline-block;margin-bottom:12px;padding:6px 16px;border-radius:999px;border:2px solid #111;background:#fff;box-shadow:3px 3px 0 var(--o);font-weight:800;font-size:.78rem;letter-spacing:.14em;text-transform:uppercase}
.ab-ic{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.ab-ico{width:52px;height:52px;border-radius:16px;background:var(--g);color:#fff;display:grid;place-items:center;flex:none;border:3px solid #fff;box-shadow:0 0 0 2px #111;transition:transform .35s var(--ease)}
.ab-ico .ab-ic{width:23px;height:23px}
.ab-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:999px;font-weight:800;font-size:1rem;border:3px solid #111;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s}
.ab-btn.pri{background:var(--g);color:#fff;box-shadow:4px 4px 0 #111}
.ab-btn.pri:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 #111}
.ab-btn.ghost{background:#fff;color:#111;box-shadow:4px 4px 0 var(--o)}
.ab-btn.ghost:hover{background:#111;color:#fff;transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.ab-btn:active{transform:translate(1px,1px);box-shadow:2px 2px 0 #111}
.ab-btn-row{display:flex;flex-wrap:wrap;gap:14px}

/* 2 ---------- Hero + service hub ---------- */
.ab-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%);border-bottom:3px solid var(--o)}
.ab-hero::before{content:"";position:absolute;width:520px;height:520px;border-radius:50%;background:var(--g);filter:blur(120px);opacity:.22;right:-140px;top:-170px;pointer-events:none}
.ab-hero .ab-wrap{position:relative;z-index:1;display:grid;gap:clamp(34px,6vw,56px);align-items:center;padding-block:clamp(36px,6vw,84px)}
.ab-crumbs{display:flex;flex-wrap:wrap;font-weight:700;font-size:.92rem;color:var(--muted)}
.ab-crumbs li+li::before{content:"/";margin:0 10px;opacity:.45}
.ab-crumbs a{transition:color .2s}
.ab-crumbs a:hover{color:var(--f)}
.ab-crumbs [aria-current]{color:var(--f)}
.ab-hero h1{margin-top:22px;font-size:clamp(2.3rem,6vw,4.2rem);line-height:1.05}
.ab-hero .ab-lead{margin-top:20px;max-width:560px;font-size:clamp(1rem,1.5vw,1.15rem);color:#4a443f}
.ab-hero .ab-btn-row{margin-top:28px}

.ab-stage{position:relative;width:min(380px,100%);margin-inline:auto}
.ab-hub{position:relative;aspect-ratio:1;border-radius:36px;background:linear-gradient(160deg,#2b2b2b,#0d0d0d);border:3px solid #111;box-shadow:8px 8px 0 var(--o);overflow:hidden;transition:transform .4s var(--ease),box-shadow .4s}
.ab-hub:hover{transform:rotate(-1.5deg) translateY(-4px);box-shadow:12px 12px 0 var(--o)}
.ab-hub::before{content:"";position:absolute;inset:50% auto auto 50%;width:78%;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;border:2px dashed rgba(255,138,0,.55)}
.ab-hub::after{content:"";position:absolute;inset:50% auto auto 50%;width:46%;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle,rgba(255,90,0,.45),rgba(255,90,0,0) 70%);animation:abpulse 3s ease-in-out infinite}
.ab-core{position:absolute;left:50%;top:50%;width:26%;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;background:var(--g);border:4px solid #fff;display:grid;place-items:center;color:#fff;font:800 2.2rem "Sora",sans-serif;z-index:2;box-shadow:0 0 0 3px #111}
.ab-node{position:absolute;left:50%;top:50%;width:52px;height:52px;margin:-26px;border-radius:16px;background:#fff;color:#ff5a00;border:3px solid #111;display:grid;place-items:center;z-index:2;transform:rotate(var(--a)) translateY(calc(var(--r,130px) * -1)) rotate(calc(var(--a) * -1));animation:abfloat 5s ease-in-out infinite;animation-delay:var(--d,0s)}
.ab-node .ab-ic{width:22px;height:22px}
.ab-badge{position:absolute;z-index:4;left:-22px;top:-14px;background:#111;color:#fff;border:3px solid #fff;box-shadow:0 0 0 2px #111;border-radius:20px;padding:10px 16px;font:800 .85rem "Sora",sans-serif;transform:rotate(-6deg);transition:transform .35s var(--ease)}
.ab-stage:hover .ab-badge{transform:rotate(0) scale(1.04)}
.ab-badge b{color:var(--o)}

/* 3 ---------- Intro ---------- */
.ab-split{display:grid;gap:clamp(28px,5vw,64px);align-items:start}
.ab-prose{max-width:62ch;color:var(--muted)}
.ab-prose h2{color:#111;margin-bottom:20px}
.ab-points{display:grid;gap:14px}
.ab-point{display:flex;gap:16px;align-items:flex-start;background:#fff;border:2px solid #111;border-radius:18px;padding:18px 20px;transition:transform .3s var(--ease),box-shadow .3s}
.ab-point:hover{transform:translateX(8px);box-shadow:-6px 6px 0 var(--o)}
.ab-point h3{font-size:1.05rem;margin-bottom:4px}
.ab-point p{color:var(--muted);font-size:.95rem}

/* 4 ---------- Services ---------- */
.ab-cards{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr))}
.ab-svc{background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:14px;align-content:start;transition:background .3s,transform .3s var(--ease)}
.ab-svc h3{font-size:1.2rem;transition:color .3s}
.ab-svc p{color:#4a443f;font-size:.96rem;transition:color .3s}
.ab-svc:hover{background:#111;transform:translateY(-6px)}
.ab-svc:hover h3,.ab-svc:hover p{color:#fff}
.ab-svc:hover .ab-ico{box-shadow:0 0 0 2px var(--o);transform:rotate(-8deg) scale(1.08)}

/* 5 ---------- Facts ---------- */
.ab-facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));max-width:980px;margin-inline:auto;background:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 var(--o);overflow:hidden}
.ab-fact{padding:28px 14px;text-align:center;border-right:2px solid #111}
.ab-fact:last-child{border-right:0}
.ab-fact strong{display:block;font:800 clamp(1.7rem,3.4vw,2.4rem)/1.1 "Sora",sans-serif;color:var(--f)}
.ab-fact span{display:block;margin-top:6px;font-weight:700;font-size:.92rem;color:var(--muted)}

/* 6 ---------- Benefits ---------- */
.ab-ben{background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:14px;align-content:start;box-shadow:4px 4px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s}
.ab-ben:hover{transform:translate(-3px,-3px);box-shadow:8px 8px 0 var(--o)}
.ab-ben:hover .ab-ico{transform:rotate(-8deg) scale(1.08)}
.ab-ben h3{font-size:1.2rem}
.ab-ben p{color:#4a443f;font-size:.96rem}

/* 7 ---------- App download ---------- */
.ab-app{display:grid;gap:clamp(28px,5vw,64px);align-items:center}
.ab-phone-wrap{display:flex;justify-content:center}
.ab-phone{position:relative;width:230px;height:430px;border-radius:38px;background:#111;padding:11px;border:3px solid #111;box-shadow:8px 8px 0 var(--o);transform:rotate(-4deg);transition:transform .4s var(--ease)}
.ab-phone:hover{transform:rotate(0)}
.ab-phone::before{content:"";position:absolute;top:16px;left:50%;transform:translateX(-50%);width:64px;height:14px;border-radius:99px;background:#111;z-index:2}
.ab-screen{height:100%;border-radius:28px;background:var(--g);color:#fff;padding:48px 18px 18px;display:flex;flex-direction:column;gap:14px}
.ab-screen h3{color:#fff;font-size:1.25rem}
.ab-screen p{font-size:.85rem;opacity:.95}
.ab-tiles{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:auto}
.ab-tiles span{background:rgba(255,255,255,.95);color:#111;border-radius:14px;padding:12px 8px;font-weight:800;font-size:.78rem;text-align:center;display:grid;gap:6px;justify-items:center}
.ab-tiles .ab-ic{width:22px;height:22px;color:#ff5a00}
.ab-list{display:grid;gap:12px;margin:22px 0 28px}
.ab-list li{display:flex;gap:12px;align-items:center;font-weight:800}
.ab-tk{width:28px;height:28px;border-radius:50%;background:var(--g);display:grid;place-items:center;flex:none}
.ab-tk .ab-ic{width:15px;height:15px;color:#fff;stroke-width:3.2}
.ab-store{display:inline-flex;flex-direction:column;align-items:flex-start;justify-content:center;min-height:56px;padding:8px 24px;border-radius:16px;background:#111;color:#fff;border:3px solid #111;box-shadow:4px 4px 0 var(--o);transition:transform .25s var(--ease),box-shadow .25s}
.ab-store:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.ab-store small{font-size:.7rem;font-weight:600;opacity:.85;line-height:1.2}
.ab-store b{font-size:1.05rem;line-height:1.2}

/* 8 ---------- Promise cards ---------- */
.ab-trio{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr))}
.ab-pro{background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:12px;align-content:start;box-shadow:4px 4px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s}
.ab-pro:hover{transform:translate(-3px,-3px);box-shadow:8px 8px 0 var(--o)}
.ab-pro h3{font-size:1.2rem}
.ab-pro p{color:#4a443f}
.ab-pro a{font-weight:800;color:var(--f);text-decoration:underline;text-underline-offset:3px}

/* 9 ---------- CTA ---------- */
.ab-cta{position:relative;overflow:hidden;background:var(--g);color:#fff;text-align:center;padding-block:clamp(48px,7vw,80px);border-top:3px solid #111}
.ab-cta::before{content:"";position:absolute;left:50%;bottom:-220px;width:760px;height:420px;transform:translateX(-50%);border-radius:50%;background:#fff;filter:blur(110px);opacity:.2;pointer-events:none}
.ab-cta .ab-wrap{position:relative}
.ab-cta h2{color:#fff;font-size:clamp(1.6rem,4.4vw,3rem);max-width:20ch;margin-inline:auto}
.ab-cta p{margin:14px auto 0;max-width:46ch;color:rgba(255,255,255,.94);font-weight:600}
.ab-cta .ab-btn-row{justify-content:center;margin-top:28px}
.ab-cta .ab-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.55)}
.ab-cta .ab-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.55)}
.ab-cta .ab-btn.ghost{background:#fff;border-color:#fff;color:#111;box-shadow:4px 4px 0 rgba(0,0,0,.35)}
.ab-cta .ab-btn.ghost:hover{background:#111;color:#fff;border-color:#111;box-shadow:7px 7px 0 rgba(0,0,0,.35)}

/* 10 ---------- Motion ---------- */
@keyframes abpulse{50%{transform:translate(-50%,-50%) scale(1.18);opacity:.7}}
@keyframes abfloat{50%{margin-top:-33px}}
html.ab-js .ab-rv{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease),transform .7s var(--ease)}
html.ab-js .ab-rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){
  html.ab-js .ab-rv{opacity:1;transform:none;transition:none}
  .ab *,.ab *::before,.ab *::after{animation:none!important;transition:none!important}
}

/* 11 ---------- Responsive ---------- */
@media(min-width:900px){
  .ab-hero .ab-wrap{grid-template-columns:1.1fr .9fr}
  .ab-split.two{grid-template-columns:1fr 1fr}
  .ab-app{grid-template-columns:.9fr 1.1fr}
}
@media(max-width:700px){
  .ab-fact{border-right:0;border-bottom:2px solid #111}
  .ab-fact:last-child{border-bottom:0}
}
@media(max-width:560px){
  .ab-btn{width:100%}
  .ab-badge{left:-6px}
  .ab-node{width:44px;height:44px;margin:-22px;border-radius:13px;--r:105px}
  .ab-core{font-size:1.7rem}
  .ab-svc,.ab-ben,.ab-pro{padding:22px}
  .ab-phone{width:200px;height:380px}
  .ab-store{width:100%}
}
</style>

<!-- ================= SVG ICON SPRITE ================= -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="abi-phone" viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></symbol>
  <symbol id="abi-send" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></symbol>
  <symbol id="abi-finger" viewBox="0 0 24 24"><path d="M12 11v4c0 2-.5 3.500-1.500 5M8 14a4 4 0 018 0c0 3-.8 5-2 6.500M5 14a7 7 0 0114 0c0 2-.4 3.700-1 5M2.500 11A10 10 0 0121.500 11"/></symbol>
  <symbol id="abi-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></symbol>
  <symbol id="abi-doc" viewBox="0 0 24 24"><path d="M6 2h9l5 5v15H6zM14 2v6h6M9 13h6M9 17h6"/></symbol>
  <symbol id="abi-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></symbol>
  <symbol id="abi-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-7 8-7s8 3 8 7"/></symbol>
  <symbol id="abi-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="abi-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.500 1.500a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="abi-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="abi-star" viewBox="0 0 24 24"><path d="M12 2l3 7 7 .6-5.300 4.700 1.700 7.200L12 17.800 6.600 21.500l1.700-7.200L3 9.600 10 9z"/></symbol>
  <symbol id="abi-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 8h8M8 11h8M10 8c3 0 4.500 1 4.500 3s-1.500 3-4.500 3l4.500 3"/></symbol>
</svg>

<main id="main" class="ab">

  <!-- ================= HERO ================= -->
  <section class="ab-hero" aria-labelledby="ab-title">
    <div class="ab-wrap">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="ab-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><span aria-current="page">About Us</span></li>
          </ol>
        </nav>
        <h1 id="ab-title">About Us</h1>
      </div>

      <div class="ab-stage" aria-hidden="true">
        <div class="ab-hub">
          <div class="ab-core">₹</div>
          <span class="ab-node" style="--a:0deg;--d:0s"><svg class="ab-ic"><use href="#abi-phone"/></svg></span>
          <span class="ab-node" style="--a:60deg;--d:-.8s"><svg class="ab-ic"><use href="#abi-send"/></svg></span>
          <span class="ab-node" style="--a:120deg;--d:-1.6s"><svg class="ab-ic"><use href="#abi-finger"/></svg></span>
          <span class="ab-node" style="--a:180deg;--d:-2.4s"><svg class="ab-ic"><use href="#abi-card"/></svg></span>
          <span class="ab-node" style="--a:240deg;--d:-3.2s"><svg class="ab-ic"><use href="#abi-doc"/></svg></span>
          <span class="ab-node" style="--a:300deg;--d:-4s"><svg class="ab-ic"><use href="#abi-shield"/></svg></span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ABOUT US ================= -->
  <section class="ab-sec" aria-labelledby="ab-intro">
    <div class="ab-wrap ab-split two">
      <div class="ab-prose ab-rv">
        <span class="ab-tag">About Us</span>
        <h2 id="ab-intro">Quality, reliability &amp; timely execution</h2>
        <p>Our aim is to develop applications with latest technology that meet best with the customers’ expectation and satisfaction at all levels. We provide complete assurance about the work quality, capital, and timely execution of the projects and services.</p>
      </div>
      <div class="ab-points">
        <div class="ab-point ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-star"/></svg></span><div><h3>Telecom &amp; Fintech Expertise</h3><p>10+ Years Experience in Telecom and Fintech Industry</p></div></div>
        <div class="ab-point ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-check"/></svg></span><div><h3>Software Delivered</h3><p>1000+ Software delivered in Last 10 Years</p></div></div>
        <div class="ab-point ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-clock"/></svg></span><div><h3>24/7 Billing &amp; service</h3><p>24/7 Billing Available for Recharge Bill Payment and Money Transfer Service</p></div></div>
        <div class="ab-point ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-shield"/></svg></span><div><h3>Comprehensive Fintech Solutions</h3><p>All Supporting Services for Fintech and Recharge industry are under 1 roof</p></div></div>
      </div>
    </div>
  </section>

  <!-- ================= SOFTWARE TOOLS ================= -->
  <section class="ab-sec alt" aria-labelledby="ab-svc">
    <div class="ab-wrap">
      <div class="ab-head ab-rv">
        <span class="ab-tag">Get the software</span>
        <h2 id="ab-svc">Most popular software tools</h2>
      </div>
      <div class="ab-cards">
        <article class="ab-svc ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-phone"/></svg></span><h3>Recharge Software</h3><p>Recharge software enables businesses to offer mobile, DTH, utility recharges with secure transactions, automation, multi-operator support, &amp; a user-friendly interface.</p></article>
        <article class="ab-svc ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-user"/></svg></span><h3>Admin Panel</h3><p>An admin panel provides a centralized dashboard for managing users, transactions, settings, and analytics, ensuring efficient control and security, and seamless operations.</p></article>
        <article class="ab-svc ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-card"/></svg></span><h3>B2B Software</h3><p>B2B software streamlines business operations by enabling secure transactions, automation, seamless communication between enterprises, enhancing efficiency and scalability.</p></article>
        <article class="ab-svc ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-send"/></svg></span><h3>Api Resell Software</h3><p>API resell software enables businesses to distribute and manage multiple APIs, offering seamless integration, automated transactions, and a scalable reseller platform.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= FUN FACTS ================= -->
  <section class="ab-sec" aria-labelledby="ab-facts">
    <div class="ab-wrap">
      <div class="ab-head ab-rv">
        <span class="ab-tag">Some fun facts</span>
        <h2 id="ab-facts">We Always Try To Understand Customer’s Expectation</h2>
      </div>
      <div class="ab-facts ab-rv">
        <div class="ab-fact"><strong>150 K+</strong><span>Downloaded</span></div>
        <div class="ab-fact"><strong>10 K+</strong><span>Feedback</span></div>
        <div class="ab-fact"><strong>20 K+</strong><span>Workers</span></div>
        <div class="ab-fact"><strong>10 +</strong><span>Years Of Experience</span></div>
        <div class="ab-fact"><strong>1 K+</strong><span>Software Delivered</span></div>
      </div>
    </div>
  </section>

  <!-- ================= BENEFITS ================= -->
  <section class="ab-sec alt" aria-labelledby="ab-ben">
    <div class="ab-wrap">
      <div class="ab-head ab-rv">
        <span class="ab-tag">Your benefits</span>
        <h2 id="ab-ben">We are here to provide you with the most reliable API services</h2>
      </div>
      <div class="ab-cards" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr))">
        <article class="ab-ben ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-doc"/></svg></span><h3>BBPS</h3><p>The Bharat Bill Payment System enables secure, fast, and unified bill payments for utilities, telecom, and other services through multiple payment channels.</p></article>
        <article class="ab-ben ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-coin"/></svg></span><h3>Payout Api</h3><p>A Payout API enables businesses to automate bulk payments, including vendor payouts, salary disbursements, and refunds, ensuring fast, secure, and reliable transactions.</p></article>
        <article class="ab-ben ab-rv"><span class="ab-ico"><svg class="ab-ic" aria-hidden="true"><use href="#abi-user"/></svg></span><h3>Pan Card Api</h3><p>PAN Card API allows businesses to instantly verify PAN details, ensuring secure, seamless and automated KYC compliance for financial legal processes.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= APP ================= -->
  <section class="ab-sec" aria-labelledby="ab-app">
    <div class="ab-wrap ab-app">
      <div class="ab-phone-wrap ab-rv" aria-hidden="true">
        <div class="ab-phone">
          <div class="ab-screen">
            <h3>Digital Mony Global</h3>
            <div class="ab-tiles">
              <span><svg class="ab-ic"><use href="#abi-phone"/></svg>Recharge</span>
              <span><svg class="ab-ic"><use href="#abi-send"/></svg>Transfer</span>
              <span><svg class="ab-ic"><use href="#abi-finger"/></svg>AePS</span>
              <span><svg class="ab-ic"><use href="#abi-doc"/></svg>Bills</span>
            </div>
          </div>
        </div>
      </div>
      <div class="ab-rv">
        <h2 id="ab-app">Your Gateway to Fintech Services</h2>
        <p style="margin-top:14px;color:var(--muted)">Download our apps for quick, seamless access to all our fintech services anytime, anywhere</p>
        <ul class="ab-list">
          <li><span class="ab-tk"><svg class="ab-ic" aria-hidden="true"><use href="#abi-check"/></svg></span>Access anytime, anywhere</li>
          <li><span class="ab-tk"><svg class="ab-ic" aria-hidden="true"><use href="#abi-check"/></svg></span>Secure and quick services</li>
          <li><span class="ab-tk"><svg class="ab-ic" aria-hidden="true"><use href="#abi-check"/></svg></span>Stay updated in real-time</li>
        </ul>
        <div class="ab-btn-row">
          <!-- EDIT: put your real Play Store / App Store links in href -->
          <a href="#" class="ab-store"><small>Get it on</small><b>Google Play</b></a>
          <a href="#" class="ab-store"><small>Get it on</small><b>App Store</b></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SUPPORT / TRUST / PROMISE ================= -->
  <section class="ab-sec alt">
    <div class="ab-wrap">
      <div class="ab-trio">
        <article class="ab-pro ab-rv"><h3>24X7 Care</h3><p>Need help? You can also talk to us on <a href="tel:+919755162570">+91 97551 62570</a> Our Team is available round the clock to resolve your query.</p></article>
        <article class="ab-pro ab-rv"><h3>Digital Mony Global Trust</h3><p>Digital Mony Global’s brand Personality and transparency are the two cornerstones of its trust building approach.</p></article>
        <article class="ab-pro ab-rv"><h3>Our Promise</h3><p>We promise to deliberately join forces with each customer. we are managed the chance to work with requirements .</p></article>
      </div>
    </div>
  </section>

</main>

<script id="about-page-js">
(function () {
  "use strict";
  var D = document, root = D.documentElement;
  root.classList.add("ab-js");

  /* ---------- reveal on scroll ---------- */
  var items = [].slice.call(D.querySelectorAll(".ab-rv"));
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add("in"); }); }
})();
</script>
<?php
include_once("footer.php");
?>
