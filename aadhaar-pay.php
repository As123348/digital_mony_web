<?php include 'header.php'; ?>
<style id="ap-page-css">
/* =====================================================================
   Aadhaar Pay page — every rule is scoped to ".ap" / "ap-*" so it cannot clash
   with your global CSS. Tokens are defined on .ap itself (no dependency on :root).
   1 Base  2 Hero + scan demo  3 Intro  4 Lists & cards  5 Steps  6 Rows  7 CTA  8 Motion  9 Responsive
   ===================================================================== */

/* 1 ---------- Base ---------- */
.ap{--o:#ff8a00;--f:#ff3d00;--g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);--cream:#fff3e6;--muted:#5d5650;--ease:cubic-bezier(.2,.8,.2,1);
  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;font-size:1rem;line-height:1.65;color:#202124;background:#fff;text-align:left}
.ap *,.ap *::before,.ap *::after{box-sizing:border-box}
.ap :where(h1,h2,h3){font-family:"Sora",system-ui,sans-serif;font-weight:800;line-height:1.15;letter-spacing:-.025em;margin:0;color:#111}
.ap :where(p){margin:0;color:inherit}
.ap :where(ul,ol){margin:0;padding:0;list-style:none}
.ap :where(li){margin:0;padding:0}
.ap :where(a){color:inherit;text-decoration:none}
.ap svg{display:block;max-width:none}
.ap button{font-family:inherit}
.ap :focus-visible{outline:3px solid var(--o);outline-offset:3px;border-radius:8px}
.ap-wrap{width:min(1180px,100% - 32px);margin-inline:auto}
.ap-sec{padding-block:clamp(48px,7vw,88px)}
.ap-sec.alt{background:var(--cream)}
.ap-sec h2{font-size:clamp(1.5rem,3.4vw,2.4rem)}
.ap-head{max-width:720px;margin-bottom:clamp(24px,4vw,40px)}
.ap-head p{margin-top:12px;color:var(--muted)}
.ap-ic{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.ap-ico{width:52px;height:52px;border-radius:16px;background:var(--g);color:#fff;display:grid;place-items:center;flex:none;border:3px solid #fff;box-shadow:0 0 0 2px #111;transition:transform .35s var(--ease)}
.ap-ico .ap-ic{width:23px;height:23px}
.ap-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:999px;font-weight:800;font-size:1rem;border:3px solid #111;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s}
.ap-btn.pri{background:var(--g);color:#fff;box-shadow:4px 4px 0 #111}
.ap-btn.pri:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 #111}
.ap-btn.ghost{background:#fff;color:#111;box-shadow:4px 4px 0 var(--o)}
.ap-btn.ghost:hover{background:#111;color:#fff;transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}
.ap-btn:active{transform:translate(1px,1px);box-shadow:2px 2px 0 #111}
.ap-btn-row{display:flex;flex-wrap:wrap;gap:14px}
.ap-tk{width:30px;height:30px;border-radius:50%;background:var(--g);display:grid;place-items:center;flex:none;margin-top:1px}
.ap-tk .ap-ic{width:16px;height:16px;color:#fff;stroke-width:3.2}

/* 2 ---------- Hero + scan demo ---------- */
.ap-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%);border-bottom:3px solid var(--o)}
.ap-hero::before{content:"";position:absolute;width:520px;height:520px;border-radius:50%;background:var(--g);filter:blur(120px);opacity:.22;right:-140px;top:-170px;pointer-events:none}
.ap-hero .ap-wrap{position:relative;z-index:1;display:grid;gap:clamp(34px,6vw,56px);align-items:center;padding-block:clamp(36px,6vw,84px)}
.ap-crumbs{display:flex;flex-wrap:wrap;font-weight:700;font-size:.92rem;color:var(--muted)}
.ap-crumbs li+li::before{content:"/";margin:0 10px;opacity:.45}
.ap-crumbs a{transition:color .2s}
.ap-crumbs a:hover{color:var(--f)}
.ap-crumbs [aria-current]{color:var(--f)}
.ap-hero h1{margin-top:22px;font-size:clamp(2.3rem,6vw,4.2rem);line-height:1.05}
.ap-lead{margin-top:20px;max-width:560px;font-size:clamp(1.02rem,1.6vw,1.2rem);color:#4a443f}
.ap-hero .ap-btn-row{margin-top:28px}
.ap-pills{display:flex;flex-wrap:wrap;gap:10px;margin-top:26px}
.ap-pills span{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;border:2px solid #111;background:#fff;box-shadow:3px 3px 0 var(--o);font-weight:700;font-size:.9rem;transition:transform .25s var(--ease),background .25s,color .25s}
.ap-pills span:hover{transform:translateY(-3px);background:#111;color:#fff}
.ap-pills .ap-ic{width:16px;height:16px;color:var(--f)}

.ap-demo{position:relative;width:min(380px,100%);margin-inline:auto;background:#fff;border:3px solid #111;border-radius:30px;box-shadow:8px 8px 0 var(--o);padding:22px 22px 24px;transition:transform .4s var(--ease),box-shadow .4s}
.ap-demo:hover{transform:translateY(-4px);box-shadow:12px 12px 0 var(--o)}
.ap-demo-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.ap-demo-top b{font:800 1.2rem "Sora",sans-serif}
.ap-demo-top span{font:800 1.2rem "Sora",sans-serif;color:var(--f)}
.ap-demo-top small{display:block;color:var(--muted);font-weight:700;font-size:.78rem}
.ap-scanbtn{position:relative;display:block;width:150px;height:150px;margin:20px auto 12px;border-radius:50%;border:3px solid #111;background:var(--cream);color:#111;cursor:pointer;overflow:hidden;transition:transform .3s var(--ease),background .3s,color .3s,box-shadow .3s;box-shadow:0 0 0 8px rgba(255,138,0,.18)}
.ap-scanbtn:hover{transform:scale(1.05);background:var(--g);color:#fff;box-shadow:0 0 0 12px rgba(255,138,0,.28)}
.ap-scanbtn .ap-ic{position:absolute;left:50%;top:50%;width:76px;height:76px;margin:-38px 0 0 -38px;stroke-width:1.7}
.ap-scanbtn::after{content:"";position:absolute;left:12%;right:12%;top:12%;height:4px;border-radius:4px;background:#111;box-shadow:0 0 14px var(--o);opacity:0}
.ap-demo[data-s="scan"] .ap-scanbtn{background:var(--g);color:#fff}
.ap-demo[data-s="scan"] .ap-scanbtn::after{opacity:1;background:#fff;animation:apscan 1.4s ease-in-out infinite}
.ap-demo[data-s="ok"] .ap-scanbtn{background:#1fb35a;color:#fff;border-color:#0e7a3a}
.ap-status{text-align:center;font-weight:800;min-height:1.7em;font-size:.98rem}
.ap-demo[data-s="ok"] .ap-status{color:#14733c}
.ap-flow{display:grid;gap:8px;margin-top:14px}
.ap-flow li{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:14px;background:var(--cream);font-weight:700;font-size:.9rem;opacity:.5;transition:opacity .35s,background .35s}
.ap-flow li i{width:20px;height:20px;border-radius:50%;border:2px solid #111;display:grid;place-items:center;flex:none;font-style:normal;font-size:.7rem;transition:background .3s,color .3s}
.ap-flow li.on{opacity:1;background:#fff;box-shadow:inset 0 0 0 2px #111}
.ap-flow li.on i{background:#1fb35a;border-color:#1fb35a;color:#fff}
.ap-demo-hint{margin-top:14px;text-align:center;font-weight:700;font-size:.85rem;color:var(--muted)}

/* 3 ---------- Intro ---------- */
.ap-lead-box{max-width:900px;margin-bottom:clamp(24px,4vw,40px);font-size:clamp(1.05rem,1.8vw,1.28rem);line-height:1.7;color:#2f2a27}
.ap-lead-box b{font-weight:800;color:var(--f)}
.ap-story{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))}
.ap-story.four{grid-template-columns:repeat(auto-fit,minmax(min(100%,440px),1fr))}
.ap-card{position:relative;background:#fff;border:2px solid #111;border-radius:18px;padding:26px;display:grid;gap:14px;align-content:start;box-shadow:4px 4px 0 var(--o);transition:transform .3s var(--ease),box-shadow .3s}
.ap-card:hover{transform:translate(-3px,-3px);box-shadow:8px 8px 0 var(--o)}
.ap-card:hover .ap-ico{transform:rotate(-8deg) scale(1.08)}
.ap-card h3{font-size:1.2rem}
.ap-card p{color:#4a443f}

/* 4 ---------- Lists & cards ---------- */
.ap-grid3{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr))}
.ap-tile{display:flex;gap:14px;align-items:flex-start;background:#fff;border:2px solid #111;border-radius:18px;padding:18px 20px;transition:transform .3s var(--ease),box-shadow .3s,background .3s,color .3s}
.ap-tile:hover{transform:translateY(-5px);box-shadow:0 7px 0 var(--o)}
.ap-chips{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr))}
.ap-chip{display:flex;gap:12px;align-items:center;background:#fff;border:2px solid #111;border-radius:999px;padding:12px 20px 12px 14px;font-weight:700;line-height:1.35;transition:transform .3s var(--ease),background .3s,color .3s,box-shadow .3s}
.ap-chip:hover{background:#111;color:#fff;transform:translateX(6px);box-shadow:-5px 5px 0 var(--o)}
.ap-chip .ap-tk{width:26px;height:26px}
.ap-duo{display:grid;gap:clamp(18px,3vw,28px)}
.ap-svc{position:relative;overflow:hidden;border:3px solid #111;border-radius:28px;padding:clamp(26px,4vw,40px);display:grid;gap:16px;align-content:start;transition:transform .35s var(--ease),box-shadow .35s}
.ap-svc.a{background:#fff;box-shadow:6px 6px 0 var(--o)}
.ap-svc.b{background:var(--g);color:#fff;box-shadow:6px 6px 0 #111}
.ap-svc.b h3{color:#fff}
.ap-svc.b .ap-ico{background:#111;box-shadow:0 0 0 2px #fff}
.ap-svc:hover{transform:translate(-3px,-3px)}
.ap-svc.a:hover{box-shadow:10px 10px 0 var(--o)}
.ap-svc.b:hover{box-shadow:10px 10px 0 #111}
.ap-svc h3{font-size:clamp(1.3rem,2.6vw,1.8rem)}
.ap-svc::after{content:"";position:absolute;right:-40px;bottom:-40px;width:150px;height:150px;border-radius:50%;background:currentColor;opacity:.06}

/* 5 ---------- Steps ---------- */
.ap-steps{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));counter-reset:aps}
.ap-step{position:relative;counter-increment:aps;background:#fff;border:2px solid #111;border-radius:18px;padding:40px 20px 20px;font-weight:700;transition:transform .3s var(--ease),box-shadow .3s}
.ap-step::before{content:counter(aps);position:absolute;left:18px;top:-18px;width:46px;height:46px;border-radius:50%;background:#111;color:#fff;border:3px solid var(--o);display:grid;place-items:center;font:800 1.1rem "Sora",sans-serif;transition:background .3s,transform .35s var(--ease)}
.ap-step:hover{transform:translateY(-6px);box-shadow:0 8px 0 var(--o)}
.ap-step:hover::before{background:var(--g);transform:rotate(360deg) scale(1.08)}
.ap-step:last-child{background:#111;color:#fff;border-color:#111}
.ap-steps-wrap{margin-top:30px}
.ap-note{margin-top:28px;display:flex;gap:16px;align-items:center;background:#fff;border:2px solid #111;border-radius:18px;padding:18px 22px;box-shadow:4px 4px 0 var(--o);font-weight:700;transition:transform .3s var(--ease),box-shadow .3s}
.ap-note:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--o)}

/* 6 ---------- Feature rows ---------- */
.ap-rows{display:grid;gap:14px}
.ap-row{display:grid;gap:12px 28px;align-items:start;background:#fff;border:2px solid #111;border-radius:18px;padding:22px 24px;transition:transform .3s var(--ease),box-shadow .3s,background .3s}
.ap-row:hover{transform:translateX(8px);box-shadow:-7px 7px 0 var(--o);background:var(--cream)}
.ap-row h3{display:flex;align-items:center;gap:14px;font-size:1.25rem}
.ap-row p{color:#4a443f}
.ap-row .ap-ico{width:46px;height:46px}

/* 7 ---------- CTA ---------- */
.ap-cta{position:relative;overflow:hidden;background:var(--g);color:#fff;text-align:center;padding-block:clamp(48px,7vw,80px);border-top:3px solid #111}
.ap-cta::before{content:"";position:absolute;left:50%;bottom:-220px;width:760px;height:420px;transform:translateX(-50%);border-radius:50%;background:#fff;filter:blur(110px);opacity:.2;pointer-events:none}
.ap-cta .ap-wrap{position:relative}
.ap-cta h2{color:#fff;font-size:clamp(1.6rem,4.4vw,3rem);max-width:20ch;margin-inline:auto}
.ap-cta p{margin:14px auto 0;max-width:46ch;color:rgba(255,255,255,.94);font-weight:600}
.ap-cta .ap-btn-row{justify-content:center;margin-top:28px}
.ap-cta .ap-btn.pri{background:#111;border-color:#fff;box-shadow:4px 4px 0 rgba(255,255,255,.55)}
.ap-cta .ap-btn.pri:hover{box-shadow:7px 7px 0 rgba(255,255,255,.55)}
.ap-cta .ap-btn.ghost{background:#fff;border-color:#fff;color:#111;box-shadow:4px 4px 0 rgba(0,0,0,.35)}
.ap-cta .ap-btn.ghost:hover{background:#111;color:#fff;border-color:#111;box-shadow:7px 7px 0 rgba(0,0,0,.35)}

/* 8 ---------- Motion ---------- */
@keyframes apscan{0%,100%{top:12%}50%{top:84%}}
/* reveal = keyframe animation with NO end-fill, so hover transforms/shadows on the same element still work */
html.ap-js .ap-rv:not(.in){opacity:0;transform:translateY(22px)}
html.ap-js .ap-rv.in{animation:apin .7s var(--ease) backwards}
@keyframes apin{from{opacity:0;transform:translateY(22px)}}
@media(prefers-reduced-motion:reduce){
  html.ap-js .ap-rv:not(.in){opacity:1;transform:none}
  .ap *,.ap *::before,.ap *::after{animation:none!important;transition:none!important}
}

/* 9 ---------- Responsive ---------- */
@media(min-width:900px){
  .ap-hero .ap-wrap{grid-template-columns:1.1fr .9fr}
  .ap-duo{grid-template-columns:1fr 1fr}
  .ap-row{grid-template-columns:minmax(240px,.8fr) 1.6fr;align-items:center}
}
@media(max-width:560px){
  .ap-btn{width:100%}
  .ap-card,.ap-svc{padding:22px}
  .ap-row{padding:18px}
  .ap-chip{border-radius:22px}
  .ap-scanbtn{width:132px;height:132px}
  .ap-note{flex-direction:column;align-items:flex-start;gap:10px}
}
</style>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="api-finger" viewBox="0 0 24 24"><path d="M12 11c0 3-.5 5.5-1.5 8M8 8.5A5 5 0 0117 11c0 2 0 4-.5 6M5.5 11A6.5 6.5 0 0112 4.5M9 13c0 2-.3 3.6-1 5M15 14c-.2 1.7-.5 3-1 4.2"/></symbol>
  <symbol id="api-id" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5 16c.5-1.8 5.5-1.8 6 0M14 10h5M14 14h4"/></symbol>
  <symbol id="api-store" viewBox="0 0 24 24"><path d="M3 9l2-5h14l2 5M3 9h18M3 9v11h18V9M9 20v-6h6v6"/></symbol>
  <symbol id="api-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></symbol>
  <symbol id="api-bank" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol>
  <symbol id="api-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="api-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="api-phone" viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2M3 3l18 18"/></symbol>
  <symbol id="api-zap" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></symbol>
  <symbol id="api-rupee" viewBox="0 0 24 24"><path d="M7 5h10M7 9.5h10M10 5c5 0 6 6 0 6H7l7 8"/></symbol>
  <symbol id="api-remit" viewBox="0 0 24 24"><path d="M3 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="api-thumb" viewBox="0 0 24 24"><path d="M7 11v9H4v-9h3zM7 11l4-8c1.6 0 2.6 1.2 2.1 3L12 10h6.2a2 2 0 012 2.3l-1 6A2 2 0 0117.2 20H7"/></symbol>
  <symbol id="api-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3M12 15v2"/></symbol>
  <symbol id="api-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></symbol>
  <symbol id="api-link" viewBox="0 0 24 24"><path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1"/></symbol>
</svg>

<main id="main" class="ap">

  <!-- ================= HERO ================= -->
  <section class="ap-hero" aria-labelledby="ap-title">
    <div class="ap-wrap">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="ap-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#services">Products &amp; Services</a></li>
            <li><span aria-current="page">Aadhaar Pay</span></li>
          </ol>
        </nav>
        <h1 id="ap-title">Aadhaar Pay</h1>
        <p class="ap-lead">Now Accept Payment from your Customers using Biometric Device and Boost your Business.</p>
        <div class="ap-pills" aria-hidden="true">
          <span><svg class="ap-ic"><use href="#api-finger"/></svg>Biometric verified</span>
          <span><svg class="ap-ic"><use href="#api-phone"/></svg>No smartphone needed</span>
          <span><svg class="ap-ic"><use href="#api-zap"/></svg>Instant settlement</span>
        </div>
        <div class="ap-btn-row">
          <a href="index.php#partner" class="ap-btn pri">Become a merchant</a>
          <a href="tel:+919755162570" class="ap-btn ghost"><svg class="ap-ic" aria-hidden="true"><use href="#api-call"/></svg>+91 97551 62570</a>
        </div>
      </div>

      <div class="ap-demo" id="apDemo" data-s="idle">
        <div class="ap-demo-top"><div><b>Aadhaar Pay</b><small>Merchant collection</small></div><span>₹ 500</span></div>
        <button type="button" class="ap-scanbtn" id="apScan" aria-label="Try the fingerprint payment demo"><svg class="ap-ic" aria-hidden="true"><use href="#api-finger"/></svg></button>
        <p class="ap-status" id="apStatus" aria-live="polite">Place finger on scanner</p>
        <ul class="ap-flow" aria-hidden="true">
          <li id="apF1"><i>✓</i>Aadhaar number entered</li>
          <li id="apF2"><i>✓</i>Biometric verified</li>
          <li id="apF3"><i>✓</i>Credited to merchant account</li>
        </ul>
        <p class="ap-demo-hint">Tap the scanner to see how it works</p>
      </div>
    </div>
  </section>

  <!-- ================= INTRO ================= -->
  <section class="ap-sec" aria-labelledby="ap-intro">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-intro">Aadhaar Payment Service From App &amp; Portal</h2></div>
      <p class="ap-lead-box ap-rv">In the era of digital advancements, <b>Digital Mony Global</b> has emerged as a leading provider of Aadhaar Pay services, offering secure and convenient solutions for digital payments. With the aim of simplifying transactions and ensuring a seamless payment experience, Digital Mony Global has introduced Aadhaar Pay, a reliable and user-friendly platform. Aadhaar Pay uses Aadhaar cards, unique identification numbers issued by the Indian government. It enables individuals to make cashless transactions, eliminating the need for traditional payment methods like debit or credit cards. Aadhaar Pay is designed to cater to the needs of those seeking a streamlined approach to digital payments.</p>
      <div class="ap-story four">
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-id"/></svg></span><p>Aadhaar Pay is the easiest method of accepting payments from your customers through Aadhaar linked bank account. AEPS payment method allows retailers to accept cashless payments without debit or credit cards, which is suitable for taking payments from customers who do not have access to these basic financial necessities.</p></article>
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-store"/></svg></span><p>To withdraw money through Digital Mony Global Aadhaar Payment App the shopkeeper just needs a biometric device and the customer’s presence at the shop. Aadhaar Pay allows merchants to collect payment through a customer’s Aadhaar Number and Biometric Authentication. The Aadhaar linked bank account is thus debited and the amount is credited to the merchant account instantly.</p></article>
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-shield"/></svg></span><p>Digital Mony Global AePS Payment App incorporates a secured payment method provided by the National Payments Corporation of India (NPCI) that can allow non-tech savvy and the underserved Aadhaar linked bank account holders to settle their payments through cashless mode without a debit or credit card and without even a smartphone.</p></article>
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-bank"/></svg></span><p>Digital Mony Global is an Aadhaar payment service provider that facilitates an Aadhaar Pay Merchant App for its banking correspondents and retail partners to take payments from customers easily. It also provides customers an option to send money to any ICICI Bank Account. Using AePS service the customers can send money instantly to any ICICI bank from their Aadhaar linked account with biometric verification.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= MAJOR FEATURES ================= -->
  <section class="ap-sec alt" aria-labelledby="ap-major">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-major">Major Features</h2></div>
      <ul class="ap-grid3">
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Aadhaar Pay allows merchants to collect cashless payments from customers easily.</p></li>
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Customers don’t need to carry a smartphone.</p></li>
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Payment is processed with just Aadhaar Linked Bank Account and customer’s presence in the shop.</p></li>
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Instant settlement of payment account to the merchant account</p></li>
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Payments are done securely via Aadhaar Payment Bank</p></li>
        <li class="ap-tile ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span><p>Only Biometric Verification is required to process the payment.</p></li>
      </ul>
    </div>
  </section>

  <!-- ================= BENEFITS TO CUSTOMERS ================= -->
  <section class="ap-sec" aria-labelledby="ap-cust">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-cust">Benefits to Customers</h2></div>
      <ul class="ap-chips">
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>Digital Mony Global’s Aadhaar Pay App allows customers to make payments without debit or credit cards.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>Easy cashless payment option from Aadhaar linked bank account.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>No prerequisite knowledge required.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>No need to own a smartphone.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>Secure Payment Option</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>Customer verified payments through biometrics.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>No need to apply for debit or credit card.</li>
        <li class="ap-chip ap-rv"><span class="ap-tk"><svg class="ap-ic" aria-hidden="true"><use href="#api-check"/></svg></span>Transfer Money instantly to any ICICI Bank account using AePS service.</li>
      </ul>
    </div>
  </section>

  <!-- ================= SERVICES OFFERED ================= -->
  <section class="ap-sec alt" aria-labelledby="ap-svc">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-svc">Services Offered</h2></div>
      <div class="ap-duo">
        <article class="ap-svc a ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-finger"/></svg></span><h3>Aadhaar Payment Services</h3></article>
        <article class="ap-svc b ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-remit"/></svg></span><h3>Money Remittance to ICICI Bank Accounts</h3></article>
      </div>
    </div>
  </section>

  <!-- ================= HOW TO USE ================= -->
  <section class="ap-sec" aria-labelledby="ap-how">
    <div class="ap-wrap">
      <div class="ap-head ap-rv">
        <h2 id="ap-how">How to use Aadhaar Pay Service?</h2>
        <p>The process to accept payment through Aadhaar is very easy:</p>
      </div>
      <ol class="ap-steps ap-steps-wrap">
        <li class="ap-step ap-rv">In the AePS Service segment, choose Aadhaar Pay.</li>
        <li class="ap-step ap-rv">Add the Aadhaar Linked Bank Name and Aadhaar Number.</li>
        <li class="ap-step ap-rv">Enter the amount that needs to be collected.</li>
        <li class="ap-step ap-rv">Choose the Biometric Device that’s available.</li>
        <li class="ap-step ap-rv">And capture the biometric details to process the payment.</li>
      </ol>
      <p class="ap-note ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-finger"/></svg></span>Aadhaar Fingerprint Scanner is the most used biometric device used to verify fingerprints to accept payments through Aadhaar.</p>
    </div>
  </section>

  <!-- ================= BENEFITS OF AADHAAR PAY ================= -->
  <section class="ap-sec alt" aria-labelledby="ap-ben">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-ben">Benefits of Aadhaar Pay</h2></div>
      <div class="ap-story">
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-thumb"/></svg></span><h3>Convenience</h3><p>Digital Mony Global’s Aadhaar Pay service allows users to make payments using their Aadhaar card and a registered mobile number. It eliminates the need to carry multiple cards or remember complex PINs, ensuring a hassle-free and convenient payment experience.</p></article>
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-lock"/></svg></span><h3>Enhanced Security</h3><p>Aadhaar Pay prioritizes security by utilizing advanced biometric authentication methods such as fingerprint and iris scanning. These robust security features significantly reduce the risk of fraud or unauthorized access, ensuring that transactions remain secure.</p></article>
        <article class="ap-card ap-rv"><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-users"/></svg></span><h3>Financial Inclusion</h3><p>Digital Mony Global’s Aadhaar Pay promotes financial inclusion by enabling individuals without access to traditional banking services to make digital payments. By embracing Aadhaar Pay, users contribute to the vision of a cashless economy and empower the underbanked population.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= FEATURES OF AADHAAR PAY ================= -->
  <section class="ap-sec" aria-labelledby="ap-feat">
    <div class="ap-wrap">
      <div class="ap-head ap-rv"><h2 id="ap-feat">Features of Aadhaar Pay</h2></div>
      <div class="ap-rows">
        <article class="ap-row ap-rv"><h3><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-link"/></svg></span>Seamless Integration</h3><p>Digital Mony Global’s Aadhaar Pay service seamlessly integrates with various merchant payment apps and platforms, ensuring compatibility across a wide range of businesses. This seamless integration facilitates smooth transactions, offering a convenient and efficient payment process.</p></article>
        <article class="ap-row ap-rv"><h3><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-zap"/></svg></span>Real-Time Transactions</h3><p>With Aadhaar Pay, users can enjoy the benefits of real-time transactions, eliminating the need for physical currency or card swiping. The instant payment feature enhances efficiency, benefitting both customers and businesses.</p></article>
        <article class="ap-row ap-rv"><h3><span class="ap-ico"><svg class="ap-ic" aria-hidden="true"><use href="#api-rupee"/></svg></span>Cost-Effective</h3><p>Aadhaar Pay offers cost-effective transactions, enabling businesses to reduce operational expenses associated with cash handling and card processing fees. This affordability makes Aadhaar Pay an attractive option for businesses of all sizes.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="ap-cta" aria-labelledby="ap-cta-t">
    <div class="ap-wrap">
      <h2 id="ap-cta-t">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and start accepting Aadhaar Pay at your counter.</p>
      <div class="ap-btn-row">
        <a href="index.php#partner" class="ap-btn pri">Enroll now</a>
        <a href="tel:+919755162570" class="ap-btn ghost"><svg class="ap-ic" aria-hidden="true"><use href="#api-call"/></svg>Call now</a>
      </div>
    </div>
  </section>

</main>

<script id="ap-page-js">
(function () {
  "use strict";
  var D = document, root = D.documentElement;
  var $ = function (s) { return D.querySelector(s); };
  root.classList.add("ap-js");

  /* reveal on scroll */
  var items = [].slice.call(D.querySelectorAll(".ap-rv"));
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
    }, { threshold: .12, rootMargin: "0px 0px -40px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else { items.forEach(function (el) { el.classList.add("in"); }); }

  /* fingerprint payment demo */
  var demo = $("#apDemo"), btn = $("#apScan"), st = $("#apStatus"), f1 = $("#apF1"), f2 = $("#apF2"), f3 = $("#apF3");
  if (!demo || !btn) return;
  var busy = false, timers = [];
  var later = function (fn, ms) { timers.push(setTimeout(fn, ms)); };
  var reset = function () {
    timers.forEach(clearTimeout); timers = [];
    demo.setAttribute("data-s", "idle"); st.textContent = "Place finger on scanner";
    [f1, f2, f3].forEach(function (li) { li.classList.remove("on"); });
    busy = false;
  };
  var run = function () {
    if (busy) return; busy = true;
    demo.setAttribute("data-s", "scan"); st.textContent = "Scanning fingerprint...";
    f1.classList.add("on");
    later(function () { f2.classList.add("on"); st.textContent = "Biometric verified"; }, 1500);
    later(function () { demo.setAttribute("data-s", "ok"); f3.classList.add("on"); st.textContent = "₹500 credited to merchant account"; }, 2300);
    later(reset, 5200);
  };
  btn.addEventListener("click", run);
  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion:reduce)").matches;
  if (!reduce) later(run, 1200); /* one automatic run so visitors see what it does */
})();
</script>
<?php 
include 'footer.php';
 ?>