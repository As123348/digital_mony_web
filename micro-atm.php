
<?php
include 'header.php';
?>
<style id="matm-page-css">
/* =====================================================================
   Micro ATM page — all rules are scoped to ".mx" / "mx-*" so nothing here
   can clash with the theme's style.css (or any other page's CSS).
   1 Base  2 Hero + device  3 Sections  4 Cards & lists  5 Steps  6 FAQ  7 CTA  8 Motion  9 Responsive
   ===================================================================== */

/* 1 ---------- Base ---------- */
.mx{--o:#ff8a00;--f:#ff3d00;--g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);--cream:#fff3e6;--muted:#5d5650;--ink:#111;--line:#f1d9bf;--ease:cubic-bezier(.2,.8,.2,1);
  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:1rem;line-height:1.65;color:#202124;background:#fff;text-align:left}
.mx *,.mx *::before,.mx *::after{box-sizing:border-box}
.mx :where(h1,h2,h3){font-family:"Sora",system-ui,sans-serif;font-weight:800;line-height:1.15;letter-spacing:-.025em;margin:0;color:#111}
.mx :where(p){margin:0;color:inherit}
.mx :where(ul,ol){margin:0;padding:0;list-style:none}
.mx :where(li){margin:0;padding:0}
.mx :where(a){color:inherit;text-decoration:none}
.mx svg{display:block;max-width:none}
.mx button{font-family:inherit}
.mx :focus-visible{outline:3px solid var(--o);outline-offset:3px;border-radius:8px}
.mx-wrap{width:min(1180px,100% - 32px);margin-inline:auto}
.mx-sec{padding-block:clamp(52px,8vw,96px)}
.mx-sec.alt{background:var(--cream)}
.mx-sec h2{font-size:clamp(1.55rem,3.5vw,2.5rem)}
.mx-head{max-width:700px;margin-bottom:clamp(26px,4vw,44px)}
.mx-head p{margin-top:14px;color:var(--muted)}
.mx-ic{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.mx-ico{width:52px;height:52px;border-radius:16px;background:var(--g);color:#fff;display:grid;place-items:center;flex:none;border:3px solid #fff;box-shadow:0 0 0 2px #111;transition:transform .35s var(--ease)}
.mx-ico .mx-ic{width:23px;height:23px}
.mx-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:999px;font-weight:800;font-size:1rem;border:3px solid #111;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s}
.mx-btn.pri{background:var(--g);color:#fff;box-shadow:4px 4px 0 #111}
.mx-btn.pri:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 #111}
.mx-btn.ghost{background:#fff;color:#111;box-shadow:4px 4px 0 var(--o)}
.mx-btn.ghost:hover{background:#111;color:#fff;transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.mx-btn:active{transform:translate(1px,1px);box-shadow:2px 2px 0 #111}
.mx-btn-row{display:flex;flex-wrap:wrap;gap:14px}

/* 2 ---------- Hero + device ---------- */
.mx-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%);border-bottom:3px solid var(--o)}
.mx-hero::before{content:"";position:absolute;width:520px;height:520px;border-radius:50%;background:var(--g);filter:blur(120px);opacity:.22;right:-140px;top:-170px;pointer-events:none}
.mx-hero .mx-wrap{position:relative;z-index:1;display:grid;gap:clamp(34px,6vw,56px);align-items:center;padding-block:clamp(36px,6vw,84px)}
.mx-crumbs{display:flex;flex-wrap:wrap;font-weight:700;font-size:.92rem;color:var(--muted)}
.mx-crumbs li+li::before{content:"/";margin:0 10px;opacity:.45}
.mx-crumbs a{transition:color .2s}
.mx-crumbs a:hover{color:var(--f)}
.mx-crumbs [aria-current]{color:var(--f)}
.mx-hero h1{margin-top:22px;font-size:clamp(2.3rem,6vw,4.2rem);line-height:1.05}
.mx-hero .mx-lead{margin-top:20px;max-width:560px;font-size:clamp(1rem,1.5vw,1.15rem);color:#4a443f}
.mx-pricechip{margin-top:22px;display:inline-flex;align-items:center;gap:12px;background:#fff;border:2px solid #111;border-radius:18px;padding:10px 18px;box-shadow:4px 4px 0 var(--o);font-weight:800;transition:transform .25s var(--ease),box-shadow .25s}
.mx-pricechip:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.mx-pricechip strong{font-family:"Sora",sans-serif;font-size:1.5rem;color:var(--f);line-height:1}
.mx-hero .mx-btn-row{margin-top:28px}

.mx-stage{position:relative;width:min(360px,100%);margin-inline:auto;padding:30px 0 12px}
.mx-badge{position:absolute;z-index:4;left:-26px;top:-2px;background:#111;color:#fff;border:3px solid #fff;box-shadow:0 0 0 2px #111;border-radius:22px;padding:12px 18px 12px 14px;display:flex;align-items:center;gap:10px;transform:rotate(-6deg);transition:transform .35s var(--ease)}
.mx-stage:hover .mx-badge{transform:rotate(0) scale(1.04)}
.mx-badge .r{width:40px;height:40px;border-radius:50%;background:var(--g);display:grid;place-items:center;font:800 1.2rem "Sora",sans-serif}
.mx-badge b{font:800 1.7rem/1 "Sora",sans-serif;color:var(--o)}
.mx-badge i{font-style:normal;font-weight:800;font-size:.72rem;letter-spacing:.08em;display:block;margin-top:3px;color:#fff}
.mx-device{position:relative;z-index:2;background:linear-gradient(160deg,#2b2b2b,#0d0d0d);border:3px solid #111;border-radius:34px;padding:22px 20px 24px;box-shadow:8px 8px 0 var(--o);transition:transform .4s var(--ease),box-shadow .4s}
.mx-device:hover{transform:rotate(-1.5deg) translateY(-4px);box-shadow:12px 12px 0 var(--o)}
.mx-device::before{content:"";display:block;width:54px;height:6px;border-radius:6px;background:#444;margin:0 auto 14px}
.mx-screen{background:linear-gradient(180deg,#d6e6a6,#bcd27e);border:3px solid #000;border-radius:12px;padding:12px 14px;min-height:92px;font-family:"Courier New",ui-monospace,monospace;color:#2a3512;display:grid;align-content:space-between;gap:8px}
.mx-screen .l1{font-weight:700;font-size:.95rem}
.mx-screen .l2{font-weight:700;font-size:1.35rem;text-align:right;min-height:1.6em}
.mx-screen .l2.idle::after{content:"_";animation:mxblink 1s steps(1) infinite}
.mx-keys{display:grid;grid-template-columns:repeat(3,1fr) 44px;gap:10px;margin-top:18px}
.mx-keys button{height:44px;border-radius:12px;border:2px solid #000;background:#3a3a3a;color:#fff;font-weight:800;font-size:1.05rem;cursor:pointer;box-shadow:0 4px 0 #000;transition:transform .12s,box-shadow .12s,background .2s}
.mx-keys button:hover{background:var(--o);color:#000;transform:translateY(-2px);box-shadow:0 6px 0 #000}
.mx-keys button:active{transform:translateY(3px);box-shadow:0 1px 0 #000}
.mx-keys .fn{width:44px}
.mx-keys .fn.pw{background:#222;color:#b36bff}
.mx-keys .fn.cl{background:#ff4d8d;color:#fff}
.mx-keys .fn.bk{background:#ff7a3d;color:#fff}
.mx-keys .fn.ok{background:#ffbf1f;color:#000}
.mx-hint{margin-top:18px;text-align:center;font-weight:700;font-size:.88rem;color:var(--muted)}

/* 3 ---------- Intro + price ---------- */
.mx-split{display:grid;gap:clamp(28px,5vw,64px);align-items:start}
.mx-prose{max-width:68ch}
.mx-prose p+p{margin-top:16px}
.mx-alias{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
.mx-alias span{padding:10px 18px;border-radius:999px;border:2px solid #111;background:#fff;font-weight:800;box-shadow:3px 3px 0 var(--o);transition:transform .25s var(--ease),background .25s,color .25s}
.mx-alias span:hover{transform:translateY(-3px);background:#111;color:#fff}
.mx-box{background:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 var(--o);padding:clamp(22px,3.4vw,34px)}
.mx-box h3{font-size:1.2rem;margin-bottom:16px}
.mx-pricecard{position:relative;overflow:hidden;background:var(--g);color:#fff;border:3px solid #111;border-radius:28px;box-shadow:6px 6px 0 #111;padding:clamp(26px,4vw,44px);transition:transform .35s var(--ease),box-shadow .35s}
.mx-pricecard:hover{transform:translate(-3px,-3px);box-shadow:10px 10px 0 #111}
.mx-pricecard::after{content:"₹";position:absolute;right:-14px;bottom:-56px;font:800 13rem/1 "Sora",sans-serif;opacity:.14}
.mx-pricecard small{display:block;font-weight:800;opacity:.92}
.mx-pricecard strong{display:block;font:800 clamp(3rem,8vw,4.6rem)/1.05 "Sora",sans-serif;margin:8px 0 12px;letter-spacing:-.03em}
.mx-pricecard p{color:#fff;font-weight:600;max-width:42ch;position:relative;z-index:1;margin-top:10px}
.mx-pricecard h3{color:#fff;font-size:clamp(1.15rem,2.2vw,1.5rem);margin-bottom:6px}

/* 4 ---------- Cards & lists ---------- */
.mx-cards{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr))}
.mx-card{position:relative;background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:14px;align-content:start;box-shadow:4px 4px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s}
.mx-card:hover{transform:translate(-3px,-3px);box-shadow:8px 8px 0 var(--o)}
.mx-card:hover .mx-ico{transform:rotate(-8deg) scale(1.08)}
.mx-card h3{font-size:1.2rem}
.mx-card p{color:#4a443f}
.mx-svc{background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:14px;align-content:start;transition:background .3s,color .3s,transform .3s var(--ease)}
.mx-svc h3,.mx-svc p{transition:color .3s}
.mx-svc:hover{background:#111;transform:translateY(-6px)}
.mx-svc:hover h3,.mx-svc:hover p{color:#fff}
.mx-svc:hover .mx-ico{box-shadow:0 0 0 2px var(--o)}
.mx-ticks{display:grid;gap:14px}
.mx-ticks li{display:flex;gap:16px;align-items:flex-start;background:#fff;border:2px solid #111;border-radius:18px;padding:18px 20px;transition:transform .3s var(--ease),box-shadow .3s,border-color .3s}
.mx-ticks li:hover{transform:translateX(8px);box-shadow:-6px 6px 0 var(--o)}
.mx-tk{width:30px;height:30px;border-radius:50%;background:var(--g);display:grid;place-items:center;flex:none;margin-top:1px}
.mx-tk .mx-ic{width:16px;height:16px;color:#fff;stroke-width:3.2}
.mx-sticky h2{margin-bottom:16px}
.mx-sticky p{color:var(--muted)}

/* 5 ---------- Steps ---------- */
.mx-calc{margin-top:24px;display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.mx-calc span{padding:8px 14px;border-radius:14px;border:2px solid #111;background:#fff;font-weight:800;font-family:"Sora",sans-serif;box-shadow:3px 3px 0 var(--o)}
.mx-calc em{font-style:normal;font-weight:800;font-size:1.2rem}
.mx-calc .tot{background:#111;color:#fff;box-shadow:3px 3px 0 var(--f)}
.mx-calc-cap{margin-top:10px;font-weight:700;font-size:.9rem;color:var(--muted)}
.mx-steps{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));counter-reset:mxs}
.mx-step{position:relative;counter-increment:mxs;background:#fff;border:2px solid #111;border-radius:18px;padding:40px 22px 22px;transition:transform .3s var(--ease),box-shadow .3s}
.mx-step::before{content:counter(mxs);position:absolute;left:20px;top:-18px;width:48px;height:48px;border-radius:50%;background:#111;color:#fff;border:3px solid var(--o);display:grid;place-items:center;font:800 1.15rem "Sora",sans-serif;transition:background .3s,transform .35s var(--ease)}
.mx-step:hover{transform:translateY(-6px);box-shadow:0 8px 0 var(--o)}
.mx-step:hover::before{background:var(--g);transform:rotate(360deg) scale(1.08)}
.mx-step:last-child{background:#111;color:#fff;border-color:#111}
.mx-step a{font-weight:800;color:var(--f);text-decoration:underline;text-underline-offset:3px}
.mx-step b{font-weight:800}
.mx-steps-wrap{margin-top:30px}

/* 6 ---------- FAQ ---------- */
.mx-faq{display:grid;gap:12px;max-width:880px}
.mx-faq details{background:#fff;border:2px solid #111;border-radius:18px;overflow:hidden;transition:box-shadow .3s,transform .3s var(--ease)}
.mx-faq details:hover{transform:translateY(-2px);box-shadow:4px 4px 0 var(--o)}
.mx-faq summary{cursor:pointer;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;font-family:"Sora",sans-serif;font-weight:800;font-size:1.05rem}
.mx-faq summary::-webkit-details-marker{display:none}
.mx-faq summary::after{content:"+";flex:none;width:34px;height:34px;border-radius:50%;background:var(--g);color:#fff;display:grid;place-items:center;font-size:1.4rem;line-height:1;transition:transform .3s var(--ease)}
.mx-faq details[open]{box-shadow:4px 4px 0 var(--o)}
.mx-faq details[open] summary::after{transform:rotate(45deg)}
.mx-faq .ans{padding:0 22px 22px;color:#4a443f}

/* 7 ---------- CTA ---------- */
.mx-cta{position:relative;overflow:hidden;background:var(--g);color:#fff;text-align:center;padding-block:clamp(48px,7vw,80px);border-top:3px solid #111}
.mx-cta::before{content:"";position:absolute;left:50%;bottom:-220px;width:760px;height:420px;transform:translateX(-50%);border-radius:50%;background:#fff;filter:blur(110px);opacity:.2;pointer-events:none}
.mx-cta .mx-wrap{position:relative}
.mx-cta h2{color:#fff;font-size:clamp(1.6rem,4.4vw,3rem);max-width:20ch;margin-inline:auto}
.mx-cta p{margin:14px auto 0;max-width:46ch;color:rgba(255,255,255,.94);font-weight:600}
.mx-cta .mx-btn-row{justify-content:center;margin-top:28px}
.mx-cta .mx-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.55)}
.mx-cta .mx-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.55)}
.mx-cta .mx-btn.ghost{background:#fff;border-color:#fff;color:#111;box-shadow:4px 4px 0 rgba(0,0,0,.35)}
.mx-cta .mx-btn.ghost:hover{background:#111;color:#fff;border-color:#111;box-shadow:7px 7px 0 rgba(0,0,0,.35)}

/* 8 ---------- Motion ---------- */
@keyframes mxblink{50%{opacity:0}}
html.mx-js .mx-rv{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease),transform .7s var(--ease)}
html.mx-js .mx-rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){
  html.mx-js .mx-rv{opacity:1;transform:none;transition:none}
  .mx *,.mx *::before,.mx *::after{animation:none!important;transition:none!important}
}

/* 9 ---------- Responsive ---------- */
@media(min-width:900px){
  .mx-hero .mx-wrap{grid-template-columns:1.1fr .9fr}
  .mx-split.two{grid-template-columns:1.05fr .95fr}
  .mx-split.side{grid-template-columns:.8fr 1.2fr}
  .mx-sticky{position:sticky;top:calc(var(--header-h,76px) + 24px)}
}
@media(max-width:560px){
  .mx-badge{left:-8px;padding:10px 14px 10px 10px}
  .mx-badge b{font-size:1.4rem}
  .mx-btn{width:100%}
  .mx-card,.mx-svc{padding:22px}
  .mx-ticks li{padding:16px}
  .mx-faq summary{padding:16px}
  .mx-faq .ans{padding:0 16px 18px}
  .mx-pricecard::after{font-size:9rem}
}
</style>


<!-- ================= SVG ICON SPRITE ================= -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="mxi-thumb" viewBox="0 0 24 24"><path d="M7 11v9H4v-9h3zM7 11l4-8c1.6 0 2.6 1.2 2.1 3L12 10h6.2a2 2 0 012 2.3l-1 6A2 2 0 0117.2 20H7"/></symbol>
  <symbol id="mxi-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></symbol>
  <symbol id="mxi-move" viewBox="0 0 24 24"><path d="M12 2v20M2 12h20M5 9l-3 3 3 3M19 9l3 3-3 3M9 5l3-3 3 3M9 19l3 3 3-3"/></symbol>
  <symbol id="mxi-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
  <symbol id="mxi-cash" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 12h.01M18 12h.01"/></symbol>
  <symbol id="mxi-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/></symbol>
  <symbol id="mxi-doc" viewBox="0 0 24 24"><path d="M6 2h9l5 5v15H6zM14 2v6h6M9 13h6M9 17h6"/></symbol>
  <symbol id="mxi-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="mxi-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
</svg>
<main id="main" class="mx">

  <!-- ================= HERO ================= -->
  <section class="mx-hero" aria-labelledby="mx-title">
    <div class="mx-wrap">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="mx-crumbs">
            <li><a href="index.html#home">Home</a></li>
            <li><a href="index.html#services">Products &amp; Services</a></li>
            <li><span aria-current="page">MicroATM</span></li>
          </ol>
        </nav>
        <h1 id="mx-title">MicroATM</h1>
        <p class="mx-lead">Digital Mony Global’s Mini ATM Service enables customers to withdraw cash using a debit card without having to visit an ATM or in the absence of an ATM in the area. Digital Mony Global micro ATM is available @ 1799/- only.</p>
        <p class="mx-pricechip"><strong>₹1,799/-</strong><span>Micro ATM device price</span></p>
        <div class="mx-btn-row">
          <a href="index.html#partner" class="mx-btn pri">Get your Micro ATM</a>
          <a href="tel:+919755162570" class="mx-btn ghost"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-call"/></svg>+91 97551 62570</a>
        </div>
      </div>

      <div class="mx-stage">
        <div class="mx-badge" aria-hidden="true"><span class="r">₹</span><div><b>1,799/-*</b><i>ONLY</i></div></div>
        <div class="mx-device" role="group" aria-label="Micro ATM keypad demo">
          <div class="mx-screen" aria-live="polite"><span class="l1" id="mxL1">Welcome</span><span class="l2" id="mxL2">Enter amount</span></div>
          <div class="mx-keys" id="mxKeys">
            <button type="button" data-k="1">1</button><button type="button" data-k="2">2</button><button type="button" data-k="3">3</button>
            <button type="button" class="fn pw" data-k="pw" aria-label="Power" tabindex="-1">⏻</button>
            <button type="button" data-k="4">4</button><button type="button" data-k="5">5</button><button type="button" data-k="6">6</button>
            <button type="button" class="fn cl" data-k="cl" aria-label="Clear">✕</button>
            <button type="button" data-k="7">7</button><button type="button" data-k="8">8</button><button type="button" data-k="9">9</button>
            <button type="button" class="fn bk" data-k="bk" aria-label="Backspace">⌫</button>
            <button type="button" data-k="s" tabindex="-1">*</button><button type="button" data-k="0">0</button><button type="button" data-k="h" tabindex="-1">#</button>
            <button type="button" class="fn ok" data-k="ok" aria-label="Enter">↵</button>
          </div>
        </div>
        <p class="mx-hint">Tap the keys: try an amount like 5000</p>
      </div>
    </div>
  </section>

  <!-- ================= INTRO ================= -->
  <section class="mx-sec" aria-labelledby="mx-intro">
    <div class="mx-wrap mx-split two">
      <div class="mx-rv">
        <h2 id="mx-intro" style="margin-bottom:24px">Micro ATM / Mini ATM / MATM Machine</h2>
        <div class="mx-prose">
          <p>A Micro ATM Machine is also known as Mini ATM machine. It is introduced by the fintech industry to serve those people who are living in remote areas and underprivileged areas which are deprived of digital and financial access. It is a small, handheld device that acts like an ATM. It allows you to offer banking services right where you are, without needing a bank branch nearby, and brings banking closer to the community.</p>
          <p>It is basically used by local shop owners to provide their customers with the services that a conventional ATM would provide but with some modifications and more convenience. With Digital Mony Global Micro ATM Machine you can provide cash withdrawal services to your customers without needing the traditional bank branch.</p>
        </div>
      </div>
      <div class="mx-box mx-rv">
        <h3>One device, many names</h3>
        <div class="mx-alias"><span>Micro ATM</span><span>Mini ATM</span><span>MATM Machine</span></div>
      </div>
    </div>
  </section>

  <!-- ================= PRICE ================= -->
  <section class="mx-sec alt" aria-labelledby="mx-price">
    <div class="mx-wrap mx-split two" style="align-items:center">
      <div class="mx-rv">
        <h2 id="mx-price">Micro ATM Machine Price / Mini ATM Machine Price</h2>
      </div>
      <div class="mx-pricecard mx-rv">
        <small>Starting at</small>
        <strong>₹1,799/-</strong>
        <h3>Get your Mini ATM from Digital Mony Global just @1799</h3>
        <p>At Digital Mony Global, we understand the importance of affordability. Our Micro ATM devices are priced competitively for only Rs. 1,799/- to ensure that becoming a Digital Mony Global agent is within reach for small shop owners.</p>
      </div>
    </div>
  </section>

  <!-- ================= FEATURES ================= -->
  <section class="mx-sec" aria-labelledby="mx-feat">
    <div class="mx-wrap">
      <div class="mx-head mx-rv">
        <h2 id="mx-feat">Features of Digital Mony Global Mini ATM machine</h2>
        <p>You might be wondering what sets apart Digital Mony Global Mini ATM from other options. Millions of people choose us because of the following reasons:</p>
      </div>
      <div class="mx-cards">
        <article class="mx-card mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-thumb"/></svg></span><h3>Easy to use</h3><p>Mini ATMs are designed with user-friendly interfaces, making them easy to operate even for those who are having limited technical knowledge or experience.</p></article>
        <article class="mx-card mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-shield"/></svg></span><h3>Safe and quick</h3><p>Mini ATMs are equipped with advanced security features to safeguard transactions and protect customers’ financial information.</p></article>
        <article class="mx-card mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-move"/></svg></span><h3>Portable</h3><p>Mini ATMs can be easily transported to any location that lacks traditional banking infrastructure. So, you can easily provide services to your customers anywhere.</p></article>
        <article class="mx-card mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-pin"/></svg></span><h3>Accessible</h3><p>Mini ATMs are designed to operate in remote and underserved areas, ensuring that banking services are accessible to everyone, regardless of their location.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES ================= -->
  <section class="mx-sec alt" aria-labelledby="mx-svc">
    <div class="mx-wrap">
      <div class="mx-head mx-rv">
        <h2 id="mx-svc">Services Offered by Micro ATM</h2>
        <p>Micro ATMs offer a range of essential banking services, including:</p>
      </div>
      <div class="mx-cards" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr))">
        <article class="mx-svc mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-cash"/></svg></span><h3>Cash Withdrawal</h3><p>By Micro ATM services you can provide instant cash withdrawal services to your customers while earning attractive commissions.</p></article>
        <article class="mx-svc mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-search"/></svg></span><h3>Balance Inquiry</h3><p>You can provide balance enquiry service to your customers using Micro ATMs and providing them with real-time updates on their financial transactions.</p></article>
        <article class="mx-svc mx-rv"><span class="mx-ico"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-doc"/></svg></span><h3>Mini statement</h3><p>You can also help to your customers by providing them mini statements.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= BENEFITS ================= -->
  <section class="mx-sec" aria-labelledby="mx-ben">
    <div class="mx-wrap mx-split side">
      <div class="mx-sticky mx-rv">
        <h2 id="mx-ben">Benefits of Becoming a Digital Mony Global Micro ATM Service Provider</h2>
        <p>Digital Mony Global is committed to offer banking and financial services to every nook of the country, especially to the communities that are underbanked and underserved. To provide banking and financial services to customers, Digital Mony Global needs agents and retailers. Therefore, you may start a micro-ATM company in your neighbourhood with the least amount of money and the highest possible return.</p>
      </div>
      <ul class="mx-ticks">
        <li class="mx-rv"><span class="mx-tk"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-check"/></svg></span><p>On every Micro ATM transaction, you receive an attractive commission that will increase your income.</p></li>
        <li class="mx-rv"><span class="mx-tk"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-check"/></svg></span><p>By Installing Micro ATM at your shop, you are not just selling goods instead you are serving society as a Banker as well, that provides you a special status in the society.</p></li>
        <li class="mx-rv"><span class="mx-tk"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-check"/></svg></span><p>Adding special services at your shops leads to increased footfall of customers.</p></li>
        <li class="mx-rv"><span class="mx-tk"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-check"/></svg></span><p>Digital Mony Global provides you best Micro ATM device at most reasonable Mini ATM price.</p></li>
      </ul>
    </div>
  </section>

  <!-- ================= HOW TO BECOME ================= -->
  <section class="mx-sec alt" aria-labelledby="mx-how">
    <div class="mx-wrap">
      <div class="mx-head mx-rv">
        <h2 id="mx-how">How to Become Digital Mony Global’s Micro ATM Service provider</h2>
        <p>Follow these simple steps to become a Digital Mony Global Mini ATM service provider.</p>
        <div class="mx-calc" aria-label="Rs. 350 registration plus Rs. 1799 device equals Rs. 2149"><span>₹350</span><em>+</em><span>₹1,799</span><em>=</em><span class="tot">₹2,149</span></div>
        <p class="mx-calc-cap" style="margin-top:10px">Registration charges + Mini ATM device charges</p>
      </div>
      <ol class="mx-steps">
        <li class="mx-step mx-rv"><p>Visit the Digital Mony Global’s website registration page <a href="index.html#partner">Registration</a> or</p></li>
        <li class="mx-step mx-rv"><p>You can download the Digital Mony Global agent app: <a href="#">Agent App</a></p></li>
        <li class="mx-step mx-rv"><p>Choose your Mini ATM plan and register yourself with making payment of just <b>Rs. 2149</b> (Rs.350 registration charges + Rs.1799 Mini ATM device charges)</p></li>
        <li class="mx-step mx-rv"><p>Complete your KYC &amp; physical verification after payment.</p></li>
        <li class="mx-step mx-rv"><p>Once your KYC is completed, you’ll receive your unique agent ID, which you can use to access a range of banking services.</p></li>
        <li class="mx-step mx-rv"><p>Enjoy the convenience of Digital Mony Global Mini ATM device for hassle-free transactions anytime, anywhere.</p></li>
      </ol>
    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="mx-sec" aria-labelledby="mx-faq">
    <div class="mx-wrap">
      <div class="mx-head mx-rv"><h2 id="mx-faq">Frequently Asked Questions</h2></div>
      <div class="mx-faq mx-rv">
        <details open><summary>What is Micro ATM in banking?</summary><div class="ans"><p>A Micro ATM or Mini ATM machine is a compact and portable device designed to bring essential banking services closer to people, particularly in areas where traditional banking infrastructure is limited. A Mini ATM operates as a unique “Bank-in-a-Box”, allowing customers to withdraw cash and know their balance.</p></div></details>
        <details><summary>Which company is best for Mini ATM?</summary><div class="ans"><p>Digital Mony Global offers best Micro ATM service. Best part of Digital Mony Global Micro ATMs is best commission on cash withdrawal, portable device, easy to use.</p></div></details>
        <details><summary>What is the maximum withdrawal limit in Mini ATM?</summary><div class="ans"><p>Customers can withdraw up to Rs.10,000 per transaction using Mini ATM services. According to the latest update, customers can make two transactions per day with a minimum gap of half an hour between transactions. However, the transaction limits vary for each bank customer.</p></div></details>
      </div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="mx-cta" aria-labelledby="mx-cta-t">
    <div class="mx-wrap">
      <h2 id="mx-cta-t">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and offer Micro ATM services from your own counter.</p>
      <div class="mx-btn-row">
        <a href="index.html#partner" class="mx-btn pri">Enroll now</a>
        <a href="tel:+919755162570" class="mx-btn ghost"><svg class="mx-ic" aria-hidden="true"><use href="#mxi-call"/></svg>Call now</a>
      </div>
    </div>
  </section>

</main>


<script id="matm-page-js">
(function () {
  "use strict";
  var D = document, root = D.documentElement, body = D.body;
  var $ = function (s, c) { return (c || D).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || D).querySelectorAll(s)); };
  root.classList.add("mx-js");

  /* ---------- header behaviour (skipped if js/dmt.js already handles it) ---------- */
  if (!window.__dmtInit) {
    window.__dmtInit = true;
    var hdr = $("#hdr"), prog = $("#progress"), topBtn = $("#to-top");
    var onScroll = function () {
      var y = window.pageYOffset, h = root.scrollHeight - window.innerHeight;
      if (prog) prog.style.width = (h > 0 ? y / h * 100 : 0) + "%";
      if (hdr) hdr.classList.toggle("shrink", y > 40);
      if (topBtn) topBtn.classList.toggle("show", y > 500);
    };
    window.addEventListener("scroll", onScroll, { passive: true }); onScroll();
    if (topBtn) topBtn.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

    var burger = $("#burger"), mm = $("#mobile-menu"), acc = mm && $(".m-acc", mm);
    var setMenu = function (o) {
      mm.classList.toggle("open", o); burger.classList.toggle("on", o);
      burger.setAttribute("aria-expanded", o ? "true" : "false"); body.classList.toggle("lock", o);
    };
    var setAcc = function (o) { acc.classList.toggle("open", o); acc.setAttribute("aria-expanded", o ? "true" : "false"); };
    if (burger && mm) {
      /* capture phase: reads the state BEFORE any other script's handler runs, applies after they finish */
      D.addEventListener("click", function (e) {
        var t = e.target, next;
        if (burger.contains(t)) { next = !mm.classList.contains("open"); setTimeout(function () { setMenu(next); }, 0); }
        else if (acc && acc.contains(t)) { next = !acc.classList.contains("open"); setTimeout(function () { setAcc(next); }, 0); }
        else if (mm.classList.contains("open") && (!mm.contains(t) || (t.closest && t.closest("a")))) { setTimeout(function () { setMenu(false); }, 0); }
      }, true);
      window.addEventListener("resize", function () { if (window.innerWidth >= 1024) setMenu(false); });
      D.addEventListener("keydown", function (e) { if (e.key === "Escape") setMenu(false); });
    }
    var dd = $(".has-drop");
    if (dd) {
      $(".nav-link", dd).addEventListener("click", function (e) {
        if (!window.matchMedia("(hover:hover)").matches && !dd.classList.contains("open")) { e.preventDefault(); dd.classList.add("open"); }
      });
      D.addEventListener("click", function (e) { if (!dd.contains(e.target)) dd.classList.remove("open"); });
    }
    var yr = $("#yr"); if (yr) yr.textContent = new Date().getFullYear();
  }

  /* ---------- reveal on scroll ---------- */
  var items = $$(".mx-rv");
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add("in"); }); }

  /* ---------- tiny Micro ATM keypad demo ---------- */
  var keys = $("#mxKeys"), l1 = $("#mxL1"), l2 = $("#mxL2");
  if (keys && l1 && l2) {
    var amt = "", busy = false, t1, t2;
    var fmt = function (n) { return "₹ " + Number(n).toLocaleString("en-IN"); };
    var idle = function () { l1.textContent = "Welcome"; l2.textContent = amt ? fmt(amt) : "Enter amount"; l2.classList.toggle("idle", !amt); };
    idle();
    keys.addEventListener("click", function (e) {
      var b = e.target.closest("button"); if (!b || busy) return;
      var k = b.getAttribute("data-k");
      if (/^[0-9]$/.test(k)) { if (amt.length < 5 && !(amt === "" && k === "0")) amt += k; idle(); }
      else if (k === "bk") { amt = amt.slice(0, -1); idle(); }
      else if (k === "cl") { amt = ""; idle(); }
      else if (k === "ok") {
        if (!amt) return;
        busy = true; l2.classList.remove("idle");
        if (Number(amt) > 10000) {
          l1.textContent = "Limit exceeded"; l2.textContent = "Max ₹10,000";
          t1 = setTimeout(function () { amt = ""; busy = false; idle(); }, 1800);
        } else {
          l1.textContent = "Processing..."; l2.textContent = fmt(amt);
          t1 = setTimeout(function () { l1.textContent = "Collect cash"; l2.textContent = "Done ✓"; }, 1100);
          t2 = setTimeout(function () { amt = ""; busy = false; idle(); }, 2800);
        }
      }
    });
  }
})();
</script>
<?php
include_once("footer.php");
?>

