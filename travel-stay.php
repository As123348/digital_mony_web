
<?php
include 'header.php';
?>

<style id="ts-page-css">
/* ==========================================================
   TRAVEL & STAY PAGE
   Same Retailer Theme: Orange + White + Cream
   Typography: Manrope + Sora (same as Retailer page)
   All CSS scoped to .ts
========================================================== */

/* 1 ---------- Base ---------- */

.ts{
  --o:#ff8a00;
  --f:#ff3d00;
  --g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);
  --cream:#fff3e6;
  --muted:#5d5650;
  --ease:cubic-bezier(.2,.8,.2,1);

  font-family:"Manrope",system-ui,-apple-system,"Segoe UI",sans-serif;
  font-size:1rem;
  line-height:1.65;
  color:#202124;
  background:#fff;
  text-align:left;
  overflow-x:clip;
}

.ts *,
.ts *::before,
.ts *::after{box-sizing:border-box}

.ts :where(h1,h2,h3,h4){
  font-family:"Sora",system-ui,sans-serif;
  font-weight:800;
  line-height:1.15;
  letter-spacing:-.025em;
  margin:0;
  color:#111;
}

.ts :where(p){margin:0;color:inherit}
.ts :where(ul,ol){margin:0;padding:0;list-style:none}
.ts :where(li){margin:0;padding:0}
.ts :where(a){color:inherit;text-decoration:none}
.ts svg{display:block;max-width:none}

.ts :focus-visible{
  outline:3px solid var(--o);
  outline-offset:3px;
  border-radius:8px;
}

.ts-wrap{
  width:min(1180px,100% - 32px);
  margin-inline:auto;
}

.ts-sec{padding-block:clamp(48px,7vw,88px)}
.ts-sec.alt{background:var(--cream)}

.ts-sec h2{font-size:clamp(1.5rem,3.4vw,2.4rem)}

.ts-sub{
  display:block;
  margin-top:8px;
  font:700 clamp(.98rem,1.7vw,1.2rem)/1.35 "Sora",sans-serif;
  letter-spacing:-.01em;
  color:var(--f);
}

.ts-head{
  max-width:760px;
  margin-bottom:clamp(24px,4vw,40px);
}

.ts-kicker{
  display:inline-flex;
  align-items:center;
  gap:8px;
  background:var(--cream);
  color:var(--f);
  border:1px solid #ffdec0;
  border-radius:50px;
  padding:6px 13px;
  font-weight:800;
  font-size:.78rem;
  letter-spacing:.04em;
}

.ts-kicker::before{
  content:"";
  width:7px;
  height:7px;
  border-radius:50%;
  background:var(--o);
}

.ts-ic{
  width:24px;
  height:24px;
  fill:none;
  stroke:currentColor;
  stroke-width:1.8;
  stroke-linecap:round;
  stroke-linejoin:round;
  flex:none;
}

.ts-ico{
  width:54px;
  height:54px;
  border-radius:17px;
  background:var(--g);
  color:#fff;
  display:grid;
  place-items:center;
  flex:none;
  border:3px solid #fff;
  box-shadow:0 0 0 2px #111;
  transition:transform .4s var(--ease);
}

.ts-ico .ts-ic{width:24px;height:24px}

.ts-btn{
  position:relative;
  overflow:hidden;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  min-height:52px;
  padding:0 28px;
  border-radius:999px;
  font-weight:800;
  font-size:1rem;
  border:3px solid #111;
  cursor:pointer;
  transition:transform .25s var(--ease),box-shadow .25s,background .25s,color .25s;
}

.ts-btn.pri{
  background:var(--g);
  color:#fff;
  box-shadow:4px 4px 0 #111;
}

.ts-btn.pri::after{
  content:"";
  position:absolute;
  top:0;
  bottom:0;
  left:-60%;
  width:40%;
  background:linear-gradient(100deg,transparent,rgba(255,255,255,.55),transparent);
  transform:skewX(-20deg);
  animation:tsShine 3.2s ease-in-out infinite;
}

.ts-btn.pri:hover{
  transform:translate(-2px,-2px);
  box-shadow:7px 7px 0 #111;
}

.ts-btn.ghost{
  background:#fff;
  color:#111;
  box-shadow:4px 4px 0 var(--o);
}

.ts-btn.ghost:hover{
  background:#111;
  color:#fff;
  transform:translate(-2px,-2px);
  box-shadow:7px 7px 0 var(--o);
}

.ts-btn:active{
  transform:translate(1px,1px);
}

.ts-btn-row{
  display:flex;
  flex-wrap:wrap;
  gap:14px;
}

/* 2 ---------- Hero ---------- */

.ts-hero{
  position:relative;
  overflow:hidden;
  background:linear-gradient(145deg,#fff 0%,#fff3e6 58%,#ffe2c7 100%);
}

.ts-blob{
  position:absolute;
  border-radius:50%;
  filter:blur(90px);
  pointer-events:none;
  background:var(--g);
}

.ts-blob.b1{
  width:460px;
  height:460px;
  right:-120px;
  top:-150px;
  opacity:.20;
  animation:tsDrift 11s ease-in-out infinite alternate;
}

.ts-blob.b2{
  width:340px;
  height:340px;
  left:-110px;
  bottom:-140px;
  opacity:.13;
  animation:tsDrift 14s ease-in-out infinite alternate-reverse;
}

.ts-hero .ts-wrap{
  position:relative;
  z-index:1;
  display:grid;
  grid-template-columns:1.05fr .95fr;
  gap:clamp(28px,5vw,56px);
  align-items:center;
  padding-block:clamp(36px,6vw,80px);
}

.ts-crumbs{
  display:flex;
  flex-wrap:wrap;
  font-weight:700;
  font-size:.92rem;
  color:var(--muted);
}

.ts-crumbs li+li::before{
  content:"/";
  margin:0 10px;
  opacity:.45;
}

.ts-crumbs a:hover,
.ts-crumbs [aria-current]{
  color:var(--f);
}

.ts-hero h1{
  margin-top:22px;
  font-size:clamp(2.4rem,6.4vw,4.6rem);
  line-height:1.04;
}

.ts-lead{
  margin-top:20px!important;
  max-width:560px;
  font-size:clamp(1.02rem,1.6vw,1.2rem);
  color:#4a443f;
}

.ts-hero .ts-btn-row{margin-top:28px}

.ts-hero .ts-in{
  animation:tsUp .8s var(--ease) both;
  animation-delay:var(--d,0s);
}

/* Hero illustration */

.ts-visual{
  position:relative;
  width:min(440px,100%);
  aspect-ratio:1;
  margin-inline:auto;
  display:grid;
  place-items:center;
}

.ts-visual::before{
  content:"";
  position:absolute;
  inset:9%;
  border-radius:50%;
  background:rgba(255,138,0,.08);
  border:2px dashed rgba(255,138,0,.35);
  animation:tsPulse 4s ease-in-out infinite;
}

.ts-visual::after{
  content:"";
  position:absolute;
  inset:20%;
  border-radius:50%;
  background:rgba(255,243,230,.9);
}

.ts-travel-art{
  position:relative;
  z-index:2;
  width:76%;
  height:76%;
  display:grid;
  place-items:center;
}

.ts-travel-art svg{
  width:100%;
  height:100%;
}

.ts-flight{
  position:absolute;
  z-index:3;
  right:7%;
  top:9%;
  color:var(--f);
  animation:tsFlight 7s ease-in-out infinite;
}

.ts-flight .ts-ic{
  width:40px;
  height:40px;
}

.ts-float{
  position:absolute;
  z-index:4;
  display:flex;
  align-items:center;
  gap:8px;
  padding:10px 15px;
  background:#fff;
  border:1px solid #f0dfce;
  border-radius:13px;
  box-shadow:0 8px 25px rgba(50,40,30,.08);
  font-weight:800;
  font-size:.8rem;
  color:#222;
  animation:tsBob 4s ease-in-out infinite;
}

.ts-float svg{
  width:20px;
  height:20px;
  stroke:var(--f);
  fill:none;
  stroke-width:1.8;
}

.ts-float.one{left:-2%;top:22%}
.ts-float.two{right:-4%;top:47%;animation-delay:1s}
.ts-float.three{left:10%;bottom:10%;animation-delay:1.7s}

/* 3 ---------- Travel service bar ---------- */

.ts-strip{
  background:var(--g);
  color:#fff;
  border-block:3px solid #111;
}

.ts-strip .ts-wrap{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  justify-content:space-between;
  gap:14px 28px;
  padding-block:18px;
}

.ts-strip span{
  display:inline-flex;
  align-items:center;
  gap:9px;
  font-weight:800;
  font-size:.92rem;
  color:#fff;
}

.ts-strip i{
  width:7px;
  height:7px;
  border-radius:50%;
  background:#fff;
}

/* 4 ---------- Intro ---------- */

.ts-intro{
  display:grid;
  grid-template-columns:1.2fr .8fr;
  gap:clamp(26px,5vw,56px);
  align-items:center;
}

.ts-prose{
  max-width:75ch;
  font-size:1rem;
  line-height:1.75;
}

.ts-prose p+p{margin-top:16px}

.ts-prose strong{color:#111}

.ts-intro-art{
  position:relative;
  overflow:hidden;
  background:linear-gradient(145deg,#fff3e6,#fff);
  border:2px solid #111;
  border-radius:25px;
  padding:clamp(24px,4vw,36px);
  box-shadow:6px 6px 0 var(--o);
  transition:transform .35s var(--ease),box-shadow .35s;
}

.ts-intro-art:hover{
  transform:translate(-3px,-3px);
  box-shadow:10px 10px 0 var(--o);
}

.ts-intro-art::after{
  content:"✈";
  position:absolute;
  right:-10px;
  bottom:-45px;
  font-size:130px;
  opacity:.07;
  transform:rotate(-15deg);
}

.ts-intro-art h3{
  font-size:clamp(1.3rem,2.6vw,1.8rem);
  margin-top:18px;
}

.ts-intro-art p{
  color:var(--muted);
  margin-top:12px;
}

.ts-art-tags{
  display:flex;
  flex-wrap:wrap;
  gap:9px;
  margin-top:22px;
  position:relative;
  z-index:1;
}

.ts-art-tags span{
  background:#fff;
  border:1.5px solid #111;
  border-radius:50px;
  padding:6px 12px;
  font-size:.78rem;
  font-weight:800;
}

/* 5 ---------- Benefit cards ---------- */

.ts-benefits{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:18px;
  margin-top:38px;
}

.ts-benefit{
  background:#fff;
  border:2px solid #111;
  border-radius:20px;
  padding:24px;
  box-shadow:4px 4px 0 var(--o);
  transition:transform .3s var(--ease),box-shadow .3s;
}

.ts-benefit:hover{
  transform:translate(-3px,-3px);
  box-shadow:8px 8px 0 var(--o);
}

.ts-benefit h3{
  font-size:1.05rem;
  margin-top:16px;
  margin-bottom:8px;
}

.ts-benefit p{
  color:#4a443f;
  font-size:.92rem;
}

/* 6 ---------- Commission ---------- */

.ts-commission{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:24px;
}

.ts-commission-card{
  position:relative;
  overflow:hidden;
  padding:clamp(25px,4vw,38px);
  border:3px solid #111;
  border-radius:25px;
  background:var(--g);
  color:#fff;
  box-shadow:6px 6px 0 #111;
  transition:transform .3s var(--ease),box-shadow .3s;
}

.ts-commission-card:hover{
  transform:translate(-3px,-3px);
  box-shadow:10px 10px 0 #111;
}

.ts-commission-card::after{
  content:"₹";
  position:absolute;
  right:-10px;
  bottom:-65px;
  font:800 12rem/1 "Sora",sans-serif;
  opacity:.12;
}

.ts-commission-card h3{
  color:#fff;
  font-size:clamp(1.2rem,2vw,1.5rem);
}

.ts-commission-card p{
  color:rgba(255,255,255,.9);
  margin-top:10px;
  position:relative;
  z-index:1;
}

.ts-price{
  display:flex;
  align-items:flex-start;
  gap:25px;
  flex-wrap:wrap;
  margin-top:25px;
  position:relative;
  z-index:1;
}

.ts-price strong{
  display:block;
  font:800 clamp(2.5rem,5vw,3.5rem)/1.1 "Sora",sans-serif;
  color:#fff;
}

.ts-price span{
  display:block;
  font-size:.82rem;
  font-weight:800;
  color:#fff;
  margin-top:6px;
}

/* 7 ---------- Travel solutions ---------- */

.ts-solutions{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:22px;
}

.ts-solution{
  position:relative;
  overflow:hidden;
  display:grid;
  grid-template-columns:auto 1fr;
  gap:18px;
  align-content:start;
  background:#fff;
  border:2px solid #111;
  border-radius:22px;
  padding:clamp(22px,3vw,32px);
  box-shadow:5px 5px 0 var(--o);
  transition:transform .3s var(--ease),box-shadow .3s;
}

.ts-solution::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  height:5px;
  width:100%;
  background:var(--g);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .5s var(--ease);
}

.ts-solution:hover{
  transform:translate(-3px,-3px);
  box-shadow:9px 9px 0 var(--o);
}

.ts-solution:hover::before{transform:scaleX(1)}

.ts-solution:hover .ts-ico{
  transform:rotate(-10deg) scale(1.1);
}

.ts-solution h3{
  font-size:clamp(1.15rem,2vw,1.4rem);
  margin-bottom:12px;
}

.ts-solution p{
  color:#4a443f;
  font-size:.95rem;
  line-height:1.7;
}

.ts-solution p+p{margin-top:13px}

.ts-solution strong{color:#111}

/* 8 ---------- Online travel agents ---------- */

.ts-online{
  display:grid;
  grid-template-columns:.85fr 1.15fr;
  gap:clamp(28px,5vw,55px);
  align-items:center;
}

.ts-online-art{
  position:relative;
  min-height:320px;
  border-radius:28px;
  background:linear-gradient(145deg,#fff3e6,#fff);
  border:2px solid #111;
  box-shadow:6px 6px 0 var(--o);
  display:grid;
  place-items:center;
  overflow:hidden;
}

.ts-online-art::before{
  content:"";
  position:absolute;
  width:240px;
  height:240px;
  border:2px dashed rgba(255,138,0,.55);
  border-radius:50%;
}

.ts-online-art::after{
  content:"";
  position:absolute;
  width:175px;
  height:175px;
  background:rgba(255,138,0,.1);
  border-radius:50%;
}

.ts-online-art svg{
  position:relative;
  z-index:1;
  width:130px;
  height:130px;
}

.ts-online-content h2{
  font-size:clamp(1.5rem,3.4vw,2.4rem);
  margin:15px 0 20px;
}

.ts-online-content p{
  font-size:1rem;
  line-height:1.75;
  color:#4a443f;
  margin-bottom:16px;
}

.ts-online-note{
  padding:20px;
  background:var(--cream);
  border-left:5px solid var(--o);
  border-radius:0 15px 15px 0;
  font-weight:800;
  color:#222;
  margin:20px 0;
}

/* 9 ---------- Why choose us ---------- */

.ts-why-grid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:16px;
}

.ts-why{
  background:#fff;
  border:2px solid #111;
  border-radius:19px;
  padding:22px 17px;
  box-shadow:4px 4px 0 var(--o);
  transition:transform .3s var(--ease),box-shadow .3s;
}

.ts-why:hover{
  transform:translate(-3px,-3px);
  box-shadow:8px 8px 0 var(--o);
}

.ts-why .ts-ico{margin-bottom:18px}

.ts-why h3{
  font-size:1rem;
  margin-bottom:9px;
}

.ts-why p{
  font-size:.85rem;
  color:#4a443f;
  line-height:1.65;
}

/* 10 ---------- CTA ---------- */

.ts-cta{
  position:relative;
  overflow:hidden;
  background:linear-gradient(120deg,#ff9a00,#ff5a00,#ff3d00,#ff7a00);
  background-size:240% 240%;
  animation:tsGradient 9s ease-in-out infinite;
  color:#fff;
  text-align:center;
  padding-block:clamp(48px,7vw,80px);
  border-top:3px solid #111;
}

.ts-cta::before{
  content:"";
  position:absolute;
  left:50%;
  bottom:-220px;
  width:760px;
  height:420px;
  transform:translateX(-50%);
  border-radius:50%;
  background:#fff;
  filter:blur(110px);
  opacity:.2;
  pointer-events:none;
}

.ts-cta .ts-wrap{position:relative}

.ts-cta h2{
  color:#fff;
  font-size:clamp(1.6rem,4.4vw,3rem);
  max-width:24ch;
  margin-inline:auto;
}

.ts-cta p{
  margin:14px auto 0;
  max-width:46ch;
  color:rgba(255,255,255,.94);
  font-weight:600;
}

.ts-cta .ts-btn-row{
  justify-content:center;
  margin-top:28px;
}

.ts-cta .ts-btn.pri{
  background:#111;
  border-color:#fff;
  box-shadow:4px 4px 0 rgba(255,255,255,.55);
  animation:tsPop 2.4s ease-in-out infinite;
}

.ts-cta .ts-btn.pri:hover{
  box-shadow:7px 7px 0 rgba(255,255,255,.55);
  animation:none;
}

.ts-cta .ts-btn.ghost{
  background:#fff;
  border-color:#fff;
  color:#111;
  box-shadow:4px 4px 0 rgba(0,0,0,.35);
}

/* 11 ---------- Animations ---------- */

@keyframes tsUp{
  from{opacity:0;transform:translateY(26px)}
}

@keyframes tsBob{
  0%,100%{transform:translateY(0)}
  50%{transform:translateY(-8px)}
}

@keyframes tsPulse{
  0%,100%{transform:scale(1);opacity:.9}
  50%{transform:scale(1.04);opacity:.4}
}

@keyframes tsDrift{
  to{transform:translate(-40px,30px) scale(1.12)}
}

@keyframes tsFlight{
  0%,100%{transform:translate(0,0) rotate(-8deg)}
  50%{transform:translate(-15px,10px) rotate(5deg)}
}

@keyframes tsShine{
  0%{left:-60%}
  55%,100%{left:130%}
}

@keyframes tsGradient{
  0%,100%{background-position:0 50%}
  50%{background-position:100% 50%}
}

@keyframes tsPop{
  0%,100%{transform:scale(1)}
  50%{transform:scale(1.05)}
}

html.ts-js .ts-rv:not(.in){
  opacity:0;
  transform:translateY(24px);
}

html.ts-js .ts-rv.in{
  animation:tsUp .75s var(--ease) backwards;
  animation-delay:var(--d,0s);
}

@media(prefers-reduced-motion:reduce){
  html.ts-js .ts-rv:not(.in){
    opacity:1;
    transform:none;
  }

  .ts *,
  .ts *::before,
  .ts *::after{
    animation:none!important;
    transition:none!important;
  }
}

/* 12 ---------- Responsive ---------- */

@media(min-width:900px){
  .ts-hero .ts-wrap{grid-template-columns:1.05fr .95fr}
}

@media(max-width:1000px){
  .ts-benefits{grid-template-columns:repeat(2,1fr)}
  .ts-why-grid{grid-template-columns:repeat(3,1fr)}
}

@media(max-width:899px){
  .ts-hero .ts-wrap{
    grid-template-columns:1fr;
    text-align:center;
  }

  .ts-crumbs{justify-content:center}
  .ts-lead{margin-inline:auto!important}
  .ts-hero .ts-btn-row{justify-content:center}

  .ts-visual{width:min(420px,100%)}

  .ts-intro,
  .ts-online{
    grid-template-columns:1fr;
  }

  .ts-intro-art{max-width:600px}
}

@media(max-width:700px){
  .ts-solutions{grid-template-columns:1fr}
  .ts-commission{grid-template-columns:1fr}
  .ts-strip .ts-wrap{justify-content:center}
}

@media(max-width:560px){
  .ts-btn{width:100%}

  .ts-hero h1{
    font-size:clamp(2.2rem,10vw,3rem);
  }

  .ts-visual{
    width:min(340px,100%);
  }

  .ts-float{
    font-size:.68rem;
    padding:8px 10px;
  }

  .ts-benefits{grid-template-columns:1fr 1fr}

  .ts-benefit{padding:18px}

  .ts-solution{
    grid-template-columns:1fr;
    padding:22px;
  }

  .ts-why-grid{grid-template-columns:1fr 1fr}

  .ts-commission-card{padding:23px}

  .ts-price{gap:18px}

  .ts-strip .ts-wrap{
    justify-content:center;
    gap:12px 18px;
  }

  .ts-strip span{font-size:.78rem}

  .ts-hero .ts-btn-row{
    flex-direction:column;
  }

  .ts-cta .ts-btn-row{
    flex-direction:column;
  }

  .ts-cta .ts-btn{width:100%}
}
</style>


<!-- ================= SVG ICON SPRITE ================= -->

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">

  <symbol id="ts-train" viewBox="0 0 24 24">
    <rect x="5" y="2" width="14" height="17" rx="3"/>
    <path d="M5 11h14M8 6h.01M16 6h.01M8 15h.01M16 15h.01M8 22l2-3m6 3-2-3"/>
  </symbol>

  <symbol id="ts-plane" viewBox="0 0 24 24">
    <path d="M2 16l20-8-7-5-3 7-6 2-4 4z"/>
    <path d="M12 10l-2 11 4-5"/>
  </symbol>

  <symbol id="ts-bus" viewBox="0 0 24 24">
    <path d="M5 17h14a2 2 0 002-2V6a3 3 0 00-3-3H6a3 3 0 00-3 3v9a2 2 0 002 2z"/>
    <path d="M3 11h18M7 7h.01M17 7h.01M7 17v3m10-3v3"/>
    <circle cx="7" cy="16" r="1"/>
    <circle cx="17" cy="16" r="1"/>
  </symbol>

  <symbol id="ts-hotel" viewBox="0 0 24 24">
    <path d="M3 21V5a2 2 0 012-2h14a2 2 0 012 2v16M2 21h20"/>
    <path d="M8 7h2m4 0h2M8 11h2m4 0h2M10 21v-5h4v5"/>
  </symbol>

  <symbol id="ts-ferry" viewBox="0 0 24 24">
    <path d="M3 16l2-7h14l2 7-9 4-9-4z"/>
    <path d="M9 9V4h6v5M2 21c2 0 2-1 4-1s2 1 4 1 2-1 4-1 2 1 4 1 2-1 4-1"/>
  </symbol>

  <symbol id="ts-wallet" viewBox="0 0 24 24">
    <rect x="2" y="5" width="20" height="15" rx="3"/>
    <path d="M2 9h20M16 14h2"/>
  </symbol>

  <symbol id="ts-check" viewBox="0 0 24 24">
    <path d="M5 12l5 5 9-10"/>
  </symbol>

  <symbol id="ts-ticket" viewBox="0 0 24 24">
    <path d="M3 7V5a2 2 0 012-2h14a2 2 0 012 2v2a3 3 0 000 6v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2a3 3 0 000-6z"/>
    <path d="M13 5v2m0 4v2m0 4v2"/>
  </symbol>

  <symbol id="ts-search" viewBox="0 0 24 24">
    <circle cx="10.5" cy="10.5" r="7"/>
    <path d="M16 16l5 5"/>
  </symbol>

  <symbol id="ts-globe" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="10"/>
    <path d="M2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20"/>
  </symbol>

  <symbol id="ts-shield" viewBox="0 0 24 24">
    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
    <path d="M9 12l2 2 4-4"/>
  </symbol>

  <symbol id="ts-headset" viewBox="0 0 24 24">
    <path d="M3 13v-2a9 9 0 0118 0v2"/>
    <rect x="3" y="12" width="4" height="7" rx="2"/>
    <rect x="17" y="12" width="4" height="7" rx="2"/>
    <path d="M21 18c0 3-3 4-7 4"/>
  </symbol>

  <symbol id="ts-call" viewBox="0 0 24 24">
    <path d="M22 16.9v3a2 2 0 01-2.2 2A19.8 19.8 0 013.1 5.2 2 2 0 015.1 3h3a2 2 0 012 1.7l.4 2.8a2 2 0 01-.6 1.7L8 11a16 16 0 005 5l1.8-1.9a2 2 0 011.7-.6l2.8.4a2 2 0 011.7 2z"/>
  </symbol>

  <symbol id="ts-calendar" viewBox="0 0 24 24">
    <rect x="3" y="5" width="18" height="16" rx="2"/>
    <path d="M16 3v4M8 3v4M3 10h18"/>
  </symbol>

</svg>


<main class="ts" id="main">

  <!-- ================= HERO ================= -->

  <section class="ts-hero" aria-labelledby="ts-title">

    <span class="ts-blob b1" aria-hidden="true"></span>
    <span class="ts-blob b2" aria-hidden="true"></span>

    <div class="ts-wrap">

      <div>

        <nav aria-label="Breadcrumb" class="ts-in">
          <ol class="ts-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><a href="products-services.php">Products &amp; Services</a></li>
            <li><span aria-current="page">Travel &amp; Stay</span></li>
          </ol>
        </nav>

        <span class="ts-kicker ts-in" style="--d:.05s">
          Travel Booking Services
        </span>

        <h1 class="ts-in" id="ts-title" style="--d:.1s">
          Travel &amp; Stay
        </h1>

        <p class="ts-lead ts-in" style="--d:.2s">
          With FindiBANKIT, you can become an Authorised IRCTC AGENT
          for just Rs. 1199 for 1 year and earn commission up to Rs. 20
          on Non-AC ticket booking and Rs. 40 on AC ticket booking.
        </p>

        <div class="ts-btn-row ts-in" style="--d:.3s">

          <a href="index.php#partner" class="ts-btn pri">
            Enroll Now
          </a>

          <a href="tel:+919755162570" class="ts-btn ghost">
            <svg class="ts-ic"><use href="#ts-call"/></svg>
            Call Now
          </a>

        </div>

      </div>


      <!-- Travel illustration -->

      <div class="ts-visual ts-in" style="--d:.25s" aria-hidden="true">

        <div class="ts-flight">
          <svg class="ts-ic"><use href="#ts-plane"/></svg>
        </div>

        <div class="ts-travel-art">

          <svg viewBox="0 0 420 360" fill="none">

            <!-- Clouds -->
            <path d="M45 100C45 81 60 68 79 68C86 41 110 25 137 32C153 9 192 11 205 39C233 35 251 57 247 79H75C58 79 45 88 45 100Z"
              fill="#FFE3C2"/>

            <path d="M260 100C260 83 274 72 291 72C300 48 327 41 346 55C364 43 388 53 391 75C409 76 416 89 411 102H279Z"
              fill="#FFEEDB"/>

            <!-- Ground -->
            <path d="M35 285C95 259 143 270 208 265C284 260 345 264 397 282V325H35V285Z"
              fill="#FFE5CB"/>

            <!-- Suitcase back -->
            <rect x="85" y="170" width="90" height="130" rx="12"
              fill="#FF8A00" stroke="#FFFFFF" stroke-width="5"/>

            <path d="M111 170V154C111 147 117 142 124 142H137C144 142 150 147 150 154V170"
              stroke="#FF8A00" stroke-width="9"/>

            <path d="M112 190V281M151 190V281"
              stroke="#FFD18D" stroke-width="5"/>

            <circle cx="107" cy="304" r="8" fill="#222"/>
            <circle cx="154" cy="304" r="8" fill="#222"/>

            <!-- Front suitcase -->
            <rect x="177" y="205" width="105" height="95" rx="11"
              fill="#F65A22" stroke="#FFFFFF" stroke-width="5"/>

            <path d="M208 205V190C208 183 214 178 221 178H238C245 178 251 183 251 190V205"
              stroke="#F65A22" stroke-width="9"/>

            <path d="M204 222V281M251 222V281"
              stroke="#FFB17C" stroke-width="5"/>

            <circle cx="201" cy="304" r="8" fill="#222"/>
            <circle cx="257" cy="304" r="8" fill="#222"/>

            <!-- Passport -->
            <rect x="292" y="202" width="56" height="76" rx="7"
              fill="#222" transform="rotate(9 292 202)"/>

            <circle cx="322" cy="239" r="14" stroke="#FFB15C" stroke-width="2"/>
            <path d="M309 239H335M322 225C315 234 315 245 322 253M322 225C329 234 329 245 322 253"
              stroke="#FFB15C" stroke-width="1.5"/>

            <!-- Small ticket -->
            <path d="M275 130H340V143C332 148 332 158 340 163V176H275V163C283 158 283 148 275 143V130Z"
              fill="#FFFFFF" stroke="#FF8A00" stroke-width="3"/>

            <path d="M292 143H324M292 153H318M292 163H311"
              stroke="#FF8A00" stroke-width="3" stroke-linecap="round"/>

            <!-- Decorative dots -->
            <circle cx="75" cy="145" r="8" fill="#FFB34D"/>
            <circle cx="365" cy="193" r="7" fill="#FF8A00"/>
            <circle cx="240" cy="65" r="6" fill="#FF8A00"/>

          </svg>

        </div>

        <div class="ts-float one">
          <svg><use href="#ts-train"/></svg>
          Train Tickets
        </div>

        <div class="ts-float two">
          <svg><use href="#ts-hotel"/></svg>
          Hotel Booking
        </div>

        <div class="ts-float three">
          <svg><use href="#ts-plane"/></svg>
          Flight Tickets
        </div>

      </div>

    </div>

  </section>


  <!-- ================= SERVICE STRIP ================= -->

  <div class="ts-strip">

    <div class="ts-wrap">

      <span><i></i> RAIL TICKETS</span>
      <span><i></i> AIR TICKETS</span>
      <span><i></i> BUS TICKETS</span>
      <span><i></i> HOTEL BOOKINGS</span>
      <span><i></i> FERRY BOOKINGS</span>

    </div>

  </div>


  <!-- ================= INTRO ================= -->

  <section class="ts-sec">

    <div class="ts-wrap">

      <div class="ts-intro">

        <div class="ts-rv">

          <span class="ts-kicker">One Platform. Multiple Income Streams.</span>

          <h2 style="margin-top:17px">
            Travel &amp; Stay Services
            <span class="ts-sub">RAIL | AIR | BUS | HOTELS</span>
          </h2>

          <div class="ts-prose" style="margin-top:24px">

            <p>
              <strong><u>Turn Travel Bookings into a Profitable Business with FindiBANKIT</u></strong>
            </p>

            <p>
              What if every train ticket, flight booking, or hotel reservation
              you made could earn you money?
            </p>

            <p>
              Say goodbye to juggling multiple systems. With FindiBANKIT,
              you get a <strong>Fully automated, all-in-one travel booking
              solution</strong> that lets you:
            </p>

            <p>
              Travel is no longer just a service; it's your next
              business opportunity.
            </p>

            <p>
              We take pride in operating our business in a professional
              and responsible manner. Our travel agents are inspired and
              guided by our basics that allow us to satisfy a large number
              of customers. We have created a niche in the travel market
              that gives us an important position between our suppliers
              and customers. We believe that travel is an experience in itself.
              Therefore, it must be easy and hassle-free.
            </p>

            <p>
              We always strive to make travel a unique experience, and our
              fully automated travel solution is exactly what you need.
              Delivery days and deadlines are important when dealing with
              travellers. Our goal is to provide the perfect solution for
              our ever-changing needs. Our glorious number of clients and
              their testimonials can prove it about us.
            </p>

          </div>

        </div>


        <div class="ts-intro-art ts-rv" style="--d:.1s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-ticket"/></svg>
          </span>

          <h3>Complete Travel Booking Solution</h3>

          <p>
            Manage different travel bookings through one platform
            and create additional business opportunities.
          </p>

          <div class="ts-art-tags">
            <span>Rail</span>
            <span>Air</span>
            <span>Bus</span>
            <span>Hotels</span>
            <span>Ferry</span>
          </div>

        </div>

      </div>


      <!-- Four benefits -->

      <div class="ts-benefits">

        <article class="ts-benefit ts-rv">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-ticket"/></svg>
          </span>

          <h3>Instant Bookings</h3>

          <p>
            Book Rail, Flight, Bus &amp; Hotel tickets instantly.
          </p>

        </article>


        <article class="ts-benefit ts-rv" style="--d:.08s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-wallet"/></svg>
          </span>

          <h3>Single Wallet System</h3>

          <p>
            Access a single wallet system for seamless transactions.
          </p>

        </article>


        <article class="ts-benefit ts-rv" style="--d:.16s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-check"/></svg>
          </span>

          <h3>User-friendly Interface</h3>

          <p>
            Serve customers faster with a user-friendly interface.
          </p>

        </article>


        <article class="ts-benefit ts-rv" style="--d:.24s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-wallet"/></svg>
          </span>

          <h3>Instant Commission</h3>

          <p>
            Earn instant commissions on every booking.
          </p>

        </article>

      </div>

    </div>

  </section>


  <!-- ================= FINDIBANKIT SOLUTIONS ================= -->

  <section class="ts-sec alt" aria-labelledby="ts-solutions">

    <div class="ts-wrap">

      <div class="ts-head ts-rv">

        <span class="ts-kicker">Our Travel Solutions</span>

        <h2 id="ts-solutions" style="margin-top:15px">
          FindiBANKIT Travel and Stay Solutions
        </h2>

        <p>
          Explore our range of booking services and business opportunities
          for travel agents.
        </p>

      </div>


      <div class="ts-solutions">

        <!-- Train -->

        <article class="ts-solution ts-rv">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-train"/></svg>
          </span>

          <div>

            <h3>Train/IRCTC Ticket Booking Agent</h3>

            <p>
              Our agents reserve a train ticket for the customers or traveller,
              provide a medium for becoming an IRCTC authorized train
              ticketing agent, and get an instant commission on the sale
              of any ticket. All training and explanations will be provided
              to the new IRCTC ticket agent who offers best-in-class
              customer service.
            </p>

            <p>
              Become an <strong>authorised rail ticket booking agent at just
              Rs. 1199 for 1 year</strong> and start earning immediately.
            </p>

            <p>
              Earn <strong>Rs. 20 on Non-AC ticket bookings and Rs. 40 on AC
              ticket bookings</strong>, creating a steady and scalable
              income stream.
            </p>

            <p>
              We provide a user-friendly and quick interface for our online
              travel booking agents to book tickets for their customers
              through a single wallet system. The wallet can be recharged
              by using multiple options like Credit Card, Prepaid Card
              or Net Banking.
            </p>

          </div>

        </article>


        <!-- Flight -->

        <article class="ts-solution ts-rv" style="--d:.08s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-plane"/></svg>
          </span>

          <div>

            <h3>Flight/Air Ticket Booking Agent</h3>

            <p>
              We offer domestic and international ticketing solutions
              with all available combinations and airlines. This service
              offers the best routing options with an easy-to-reserve
              interface. This is a complete trip management solution
              with a single interface. Agents can instantly book and
              confirm tickets and earn attractive flight booking commission.
            </p>

          </div>

        </article>


        <!-- Bus -->

        <article class="ts-solution ts-rv">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-bus"/></svg>
          </span>

          <div>

            <h3>Bus Ticket Booking Agent</h3>

            <p>
              There are times when there is no availability of train tickets.
              In those cases, our bus ticket solutions are the best
              alternative for our customers. To provide this service,
              we have a link with top operator and tours. We provide an
              interface through which we enable the search and reservation
              of tickets online. The agent can book and confirm tickets
              instantly using this interface and get attractive margins
              on each reserved ticket.
            </p>

          </div>

        </article>


        <!-- Hotel -->

        <article class="ts-solution ts-rv" style="--d:.08s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-hotel"/></svg>
          </span>

          <div>

            <h3>Hotel Booking Agent</h3>

            <p>
              We have a huge database of hotels across cities. We cater to
              all budget and star categories and offer instant booking and
              confirmation in a single interface. The USP of this service
              is that we guaranteed room availability at highly discounted
              prices which are a great value to our customers.
            </p>

          </div>

        </article>


        <!-- Ferry -->

        <article class="ts-solution ts-rv">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-ferry"/></svg>
          </span>

          <div>

            <h3>Transit/Ferry Bookings</h3>

            <p>
              Our ferry ticket booking service enables users to book ferry
              tickets online in a simple and secure manner. Customers can
              select routes, travel dates, and passenger details, and
              complete bookings through a smooth digital process.
              The service provides instant booking confirmation and
              e-tickets, helping users save time and avoid manual
              ticket counters.
            </p>

          </div>

        </article>

      </div>

    </div>

  </section>


  <!-- ================= ONLINE TRAVEL AGENTS ================= -->

  <section class="ts-sec">

    <div class="ts-wrap ts-online">

      <div class="ts-online-art ts-rv" aria-hidden="true">

        <svg viewBox="0 0 150 150" fill="none">

          <circle cx="75" cy="75" r="57" stroke="#FF8A00" stroke-width="3"/>

          <path d="M18 75h114M75 18a85 85 0 010 114M75 18a85 85 0 000 114"
            stroke="#FF8A00" stroke-width="2"/>

          <path d="M33 43h84M33 107h84"
            stroke="#FFB15C" stroke-width="2"/>

          <path d="M75 35v80"
            stroke="#FFB15C" stroke-width="2"/>

          <path d="M45 61l30-16 30 16-30 16-30-16z"
            fill="#FF8A00" stroke="#111" stroke-width="2"/>

          <path d="M58 82h34v23H58z"
            fill="#fff" stroke="#111" stroke-width="2"/>

          <path d="M66 91h18M66 98h12"
            stroke="#FF5A00" stroke-width="2" stroke-linecap="round"/>

        </svg>

      </div>


      <div class="ts-online-content ts-rv" style="--d:.12s">

        <span class="ts-kicker">Explore the World</span>

        <h2>Online Travel Agents</h2>

        <p>
          FindiBANKIT’s online travel agents excel in curating unforgettable
          journeys. With access to a wide range of travel options and advanced
          technology, we handle every aspect of travel planning. From booking
          flights and accommodations to arranging transfers, our agents
          ensure seamless experiences. With a deep passion for travel and
          a commitment to exceptional service, FindiBANKIT online travel
          agents are your trusted partners in creating cherished memories
          on your adventures.
        </p>

        <div class="ts-online-note">
          The online hotel booking agents can earn instant commissions
          on every room booked.
        </div>

        <p>
          Our quick online booking site puts detailed information about
          the hotel at your disposal. Our amazing service is intended for
          various destinations around the world to make your customer’s
          travel and stay comfortable.
        </p>

      </div>

    </div>

  </section>


  <!-- ================= WHY CHOOSE US ================= -->

  <section class="ts-sec alt">

    <div class="ts-wrap">

      <div class="ts-head ts-rv">

        <span class="ts-kicker">Why Choose Us</span>

        <h2 style="margin-top:15px">
          Why choose FindiBANKIT Travel and Stay
        </h2>

      </div>


      <div class="ts-why-grid">

        <article class="ts-why ts-rv">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-check"/></svg>
          </span>

          <h3>Best Guaranteed Rate</h3>

          <p>
            Guaranteed the lowest rate online. Save now!
          </p>

        </article>


        <article class="ts-why ts-rv" style="--d:.08s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-calendar"/></svg>
          </span>

          <h3>Last minute booking</h3>

          <p>
            Best rate of last minute booking. Book Now!
          </p>

        </article>


        <article class="ts-why ts-rv" style="--d:.16s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-globe"/></svg>
          </span>

          <h3>Search and reserve worldwide</h3>

          <p>
            Search over 20,000 destinations worldwide.
          </p>

        </article>


        <article class="ts-why ts-rv" style="--d:.24s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-shield"/></svg>
          </span>

          <h3>Trusted booking resources</h3>

          <p>
            We respect your privacy and believe in Security
            Transaction System.
          </p>

        </article>


        <article class="ts-why ts-rv" style="--d:.32s">

          <span class="ts-ico">
            <svg class="ts-ic"><use href="#ts-headset"/></svg>
          </span>

          <h3>We are on your side</h3>

          <p>
            Before and during your trip, we are ready to answer any
            questions you may have regarding our services.
          </p>

        </article>

      </div>

    </div>

  </section>


  <!-- ================= FINAL CTA ================= -->

  <section class="ts-cta">

    <div class="ts-wrap">

      <h2>
        Become a Retailer and earn up to Rs. 1 Lakh per month.
      </h2>

      <p>
        Join FindiBANKIT and make travel bookings a new business
        opportunity. Start earning with our travel and stay services.
      </p>

      <div class="ts-btn-row">

        <a href="index.php#partner" class="ts-btn pri">
          ENROLL NOW
        </a>

        <a href="tel:+919755162570" class="ts-btn ghost">
          <svg class="ts-ic"><use href="#ts-call"/></svg>
          CALL NOW
        </a>

      </div>

    </div>

  </section>

</main>


<!-- ================= PAGE JAVASCRIPT ================= -->

<script id="ts-page-js">
(function(){

  "use strict";

  var D = document;
  var root = D.documentElement;
  var page = D.querySelector(".ts");

  if(!page) return;

  root.classList.add("ts-js");

  var reduce = window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion:reduce)").matches;

  /* Scroll reveal */

  var items = [].slice.call(page.querySelectorAll(".ts-rv"));

  var show = function(el){
    el.classList.add("in");
  };

  if("IntersectionObserver" in window && !reduce){

    var observer = new IntersectionObserver(function(entries){

      entries.forEach(function(entry){

        if(!entry.isIntersecting) return;

        show(entry.target);
        observer.unobserve(entry.target);

      });

    },{
      threshold:.12,
      rootMargin:"0px 0px -40px 0px"
    });

    items.forEach(function(el){
      observer.observe(el);
    });

  }else{

    items.forEach(show);

  }

  /* Hero illustration pointer movement */

  var visual = page.querySelector(".ts-visual");

  if(
    visual &&
    !reduce &&
    window.matchMedia("(hover:hover) and (pointer:fine)").matches
  ){

    visual.addEventListener("mousemove",function(e){

      var r = visual.getBoundingClientRect();

      var x = (e.clientX-r.left)/r.width-.5;
      var y = (e.clientY-r.top)/r.height-.5;

      visual.style.transform =
        "perspective(900px) rotateY("+(x*7)+"deg) rotateX("+(-y*7)+"deg)";

    });

    visual.addEventListener("mouseleave",function(){
      visual.style.transform = "";
    });

  }

})();
</script>

<?php include 'footer.php'; ?>
