
<?php include 'header.php'; ?>

<style id="pan-page-css">

/* ==========================================================
   PAN CARD CENTER - Digital Money Global
   Light Theme | Orange Gradient | Responsive
   Scoped CSS
   ========================================================== */

.pan-page{
  --pan-orange:#ff8a00;
  --pan-red:#ff3d00;
  --pan-gradient:linear-gradient(135deg,#ff9a00,#ff5a00 60%,#ff3d00);
  --pan-dark:#171717;
  --pan-text:#4f4b47;
  --pan-light:#fff5eb;
  --pan-border:#eee5dc;

  width:100%;
  max-width:100%;
  overflow:hidden;
  color:var(--pan-dark);
  background:#fff;
  text-align:left;
}

.pan-page *,
.pan-page *::before,
.pan-page *::after{
  box-sizing:border-box;
}

.pan-page img,
.pan-page svg{
  max-width:100%;
}

.pan-page a{
  text-decoration:none;
}

.pan-container{
  width:min(1180px,calc(100% - 36px));
  margin-inline:auto;
}

.pan-section{
  width:100%;
  padding:clamp(48px,6vw,82px) 0;
}

/* ==========================================================
   HERO SECTION
   ========================================================== */

.pan-hero{
  position:relative;
  width:100%;
  overflow:hidden;
  background:linear-gradient(
    145deg,
    #fff 0%,
    #fff5e9 55%,
    #ffe4ca 100%
  );
}

.pan-hero::before,
.pan-hero::after{
  content:"";
  position:absolute;
  border-radius:50%;
  filter:blur(85px);
  pointer-events:none;
}

.pan-hero::before{
  width:420px;
  height:420px;
  right:-120px;
  top:-160px;
  background:#ff9a00;
  opacity:.17;
}

.pan-hero::after{
  width:320px;
  height:320px;
  left:-130px;
  bottom:-160px;
  background:#ff5a00;
  opacity:.12;
}

.pan-hero-grid{
  position:relative;
  z-index:1;
  display:grid;
  grid-template-columns:1.05fr .95fr;
  align-items:center;
  gap:55px;
  padding-block:clamp(45px,6vw,80px);
}

/* Breadcrumb */

.pan-breadcrumb{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  gap:9px;
  margin:0 0 22px;
  padding:0;
  list-style:none;
  color:#766b61;
  font-size:13px;
  font-weight:700;
}

.pan-breadcrumb li{
  display:flex;
  align-items:center;
  gap:9px;
}

.pan-breadcrumb li+li::before{
  content:"/";
  color:#b9a99b;
}

.pan-breadcrumb a{
  color:#65594f;
}

.pan-breadcrumb a:hover{
  color:var(--pan-red);
}

.pan-breadcrumb [aria-current]{
  color:var(--pan-red);
}

/* Hero Content */

.pan-hero-content{
  min-width:0;
  width:100%;
}

.pan-tag{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:8px 15px;
  margin-bottom:18px;
  border:1px solid #ffd1a7;
  border-radius:50px;
  background:#fff;
  color:#e95b00;
  font-size:12px;
  font-weight:800;
  letter-spacing:.7px;
  text-transform:uppercase;
}

.pan-tag::before{
  content:"";
  width:8px;
  height:8px;
  border-radius:50%;
  background:var(--pan-gradient);
}

.pan-hero h1{
  max-width:650px;
  margin:0 0 17px;
  color:#171717;
  font-size:clamp(36px,4.5vw,59px);
  font-weight:850;
  line-height:1.12;
  letter-spacing:-1.5px;
}

.pan-hero h1 span{
  color:#f36a00;
}

.pan-hero-desc{
  max-width:570px;
  margin:0;
  color:#5b534d;
  font-size:16px;
  line-height:1.85;
}

.pan-hero-buttons{
  display:flex;
  flex-wrap:wrap;
  gap:14px;
  margin-top:28px;
}

.pan-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  min-height:49px;
  padding:12px 25px;
  border:2px solid #171717;
  border-radius:50px;
  font-size:14px;
  font-weight:800;
  transition:.3s ease;
  cursor:pointer;
}

.pan-btn-primary{
  color:#fff;
  background:var(--pan-gradient);
  box-shadow:4px 4px 0 #171717;
}

.pan-btn-primary:hover{
  color:#fff;
  transform:translate(-2px,-2px);
  box-shadow:7px 7px 0 #171717;
}

.pan-btn-secondary{
  color:#171717;
  background:#fff;
  box-shadow:4px 4px 0 #ff9a00;
}

.pan-btn-secondary:hover{
  color:#fff;
  background:#171717;
  transform:translateY(-2px);
}

.pan-btn svg{
  width:19px;
  height:19px;
  fill:none;
  stroke:currentColor;
  stroke-width:2;
  stroke-linecap:round;
  stroke-linejoin:round;
}

/* Hero Illustration */

.pan-visual{
  position:relative;
  width:100%;
  max-width:480px;
  aspect-ratio:1.12;
  margin-inline:auto;
  display:grid;
  place-items:center;
}

.pan-visual-circle{
  position:absolute;
  width:82%;
  height:82%;
  border:2px dashed rgba(255,138,0,.45);
  border-radius:50%;
  background:radial-gradient(circle,#fff 0%,#fff1e1 70%,transparent 72%);
  animation:panPulse 5s ease-in-out infinite;
}

.pan-card{
  position:relative;
  z-index:2;
  width:68%;
  padding:25px 22px;
  border:2px solid #171717;
  border-radius:22px;
  background:#fff;
  box-shadow:8px 8px 0 #ff8a00;
  transform:rotate(-4deg);
  transition:.35s ease;
}

.pan-visual:hover .pan-card{
  transform:rotate(0) scale(1.04);
}

.pan-card-top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}

.pan-card-logo{
  width:43px;
  height:43px;
  display:grid;
  place-items:center;
  border-radius:12px;
  color:#fff;
  background:var(--pan-gradient);
  font-size:20px;
  font-weight:900;
}

.pan-card-label{
  color:#a19a94;
  font-size:10px;
  font-weight:800;
  letter-spacing:1px;
}

.pan-card-profile{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:16px;
}

.pan-profile-icon{
  width:57px;
  height:62px;
  display:grid;
  place-items:center;
  flex:none;
  border-radius:9px;
  background:#fff0df;
  color:#e96a00;
}

.pan-profile-icon svg{
  width:36px;
  height:36px;
  fill:none;
  stroke:currentColor;
  stroke-width:1.6;
}

.pan-profile-lines{
  flex:1;
  min-width:0;
}

.pan-profile-lines i{
  display:block;
  height:7px;
  margin:8px 0;
  border-radius:10px;
  background:#e9e2db;
}

.pan-profile-lines i:first-child{
  width:90%;
}

.pan-profile-lines i:nth-child(2){
  width:70%;
}

.pan-profile-lines i:nth-child(3){
  width:52%;
}

.pan-number{
  padding:11px 12px;
  border-radius:8px;
  background:#fff2e5;
  color:#d85b00;
  text-align:center;
  font-size:18px;
  font-weight:900;
  letter-spacing:3px;
}

.pan-card-footer{
  display:flex;
  align-items:center;
  justify-content:space-between;
  margin-top:15px;
  color:#756b62;
  font-size:10px;
  font-weight:800;
}

.pan-card-footer span:last-child{
  color:#f06a00;
  font-size:12px;
}

.pan-float{
  position:absolute;
  z-index:3;
  display:flex;
  align-items:center;
  gap:9px;
  padding:12px 15px;
  border:2px solid #171717;
  border-radius:13px;
  background:#fff;
  box-shadow:4px 4px 0 #ff9a00;
  color:#292521;
  font-size:13px;
  font-weight:800;
  animation:panFloat 4s ease-in-out infinite;
}

.pan-float span{
  color:#f06a00;
  font-size:21px;
}

.pan-float.one{
  top:9%;
  left:0;
}

.pan-float.two{
  top:27%;
  right:-2%;
  animation-delay:.6s;
}

.pan-float.three{
  bottom:12%;
  left:0;
  animation-delay:1.2s;
}

.pan-float.four{
  bottom:5%;
  right:3%;
  animation-delay:1.8s;
}

@keyframes panFloat{
  0%,100%{transform:translateY(0)}
  50%{transform:translateY(-9px)}
}

@keyframes panPulse{
  0%,100%{transform:scale(1);opacity:.9}
  50%{transform:scale(1.04);opacity:.55}
}

/* ==========================================================
   INTRODUCTION SECTION
   ========================================================== */

.pan-intro{
  background:#fff;
}

.pan-section-heading{
  max-width:760px;
  margin:0 auto 38px;
  text-align:center;
}

.pan-eyebrow{
  display:inline-flex;
  align-items:center;
  gap:9px;
  margin-bottom:12px;
  color:#ed6800;
  font-size:12px;
  font-weight:850;
  letter-spacing:1.2px;
  text-transform:uppercase;
}

.pan-eyebrow::before,
.pan-eyebrow::after{
  content:"";
  width:23px;
  height:2px;
  border-radius:5px;
  background:var(--pan-gradient);
}

.pan-section-heading h2{
  margin:0 0 13px;
  color:#171717;
  font-size:clamp(27px,3.2vw,39px);
  font-weight:850;
  line-height:1.2;
}

.pan-section-heading p{
  margin:0;
  color:var(--pan-text);
  font-size:15px;
  line-height:1.8;
}

.pan-intro-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:25px;
  align-items:stretch;
}

.pan-info-card{
  padding:30px;
  border:1px solid var(--pan-border);
  border-radius:18px;
  background:#fff;
  box-shadow:0 8px 28px rgba(30,20,10,.045);
  transition:.3s ease;
}

.pan-info-card:hover{
  transform:translateY(-4px);
  border-color:#ffc38e;
  box-shadow:0 12px 30px rgba(255,138,0,.09);
}

.pan-info-icon{
  width:53px;
  height:53px;
  display:grid;
  place-items:center;
  margin-bottom:19px;
  border-radius:15px;
  color:#ed6800;
  background:#fff0df;
}

.pan-info-icon svg{
  width:27px;
  height:27px;
  fill:none;
  stroke:currentColor;
  stroke-width:1.8;
  stroke-linecap:round;
  stroke-linejoin:round;
}

.pan-info-card h3{
  margin:0 0 12px;
  color:#1b1b1b;
  font-size:21px;
  font-weight:800;
  line-height:1.35;
}

.pan-info-card p{
  margin:0 0 12px;
  color:#5e5751;
  font-size:14px;
  line-height:1.85;
}

.pan-info-card p:last-child{
  margin-bottom:0;
}

/* Highlight strip */

.pan-highlight{
  display:flex;
  align-items:center;
  gap:20px;
  margin-top:28px;
  padding:24px 28px;
  border:1px solid #ffd6b2;
  border-radius:15px;
  background:linear-gradient(110deg,#fff7ed,#fff);
}

.pan-highlight-icon{
  width:52px;
  height:52px;
  flex:none;
  display:grid;
  place-items:center;
  border-radius:15px;
  background:var(--pan-gradient);
  color:#fff;
  font-size:26px;
  font-weight:900;
}

.pan-highlight h3{
  margin:0 0 5px;
  font-size:18px;
  font-weight:850;
}

.pan-highlight p{
  margin:0;
  color:#645950;
  font-size:14px;
  line-height:1.7;
}

/* ==========================================================
   ePAN SECTION
   ========================================================== */

.pan-epan{
  background:#fff6ed;
}

.pan-epan-box{
  display:grid;
  grid-template-columns:.8fr 1.2fr;
  align-items:center;
  gap:40px;
  padding:clamp(25px,4vw,45px);
  border:1px solid #ffd8b8;
  border-radius:22px;
  background:#fff;
  box-shadow:0 10px 35px rgba(50,30,10,.04);
}

.pan-epan-visual{
  position:relative;
  min-height:225px;
  display:grid;
  place-items:center;
}

.pan-epan-document{
  width:175px;
  padding:23px 18px;
  border:2px solid #171717;
  border-radius:16px;
  background:#fff8f0;
  box-shadow:7px 7px 0 #ff8a00;
  transform:rotate(-5deg);
}

.pan-epan-document span{
  display:block;
  margin-bottom:15px;
  color:#ed6800;
  font-size:29px;
  font-weight:900;
}

.pan-epan-document i{
  display:block;
  height:7px;
  margin:9px 0;
  border-radius:8px;
  background:#e8d9cb;
}

.pan-epan-document i:nth-child(3){
  width:75%;
}

.pan-epan-document i:nth-child(4){
  width:55%;
}

.pan-epan-content h2{
  margin:0 0 13px;
  color:#171717;
  font-size:clamp(25px,3vw,34px);
  font-weight:850;
  line-height:1.25;
}

.pan-epan-content p{
  margin:0 0 12px;
  color:#5e5751;
  font-size:15px;
  line-height:1.8;
}

/* ==========================================================
   APPLICATION PROCESS
   ========================================================== */

.pan-process{
  background:#fff;
}

.pan-steps{
  position:relative;
  max-width:950px;
  margin:0 auto;
  display:grid;
  gap:17px;
}

.pan-step{
  position:relative;
  display:grid;
  grid-template-columns:65px 1fr;
  align-items:start;
  gap:20px;
  padding:23px 25px;
  border:1px solid #eee5dc;
  border-radius:15px;
  background:#fff;
  box-shadow:0 5px 20px rgba(30,20,10,.035);
  transition:.3s ease;
}

.pan-step:hover{
  border-color:#ffc38e;
  transform:translateX(4px);
  box-shadow:0 8px 25px rgba(255,138,0,.08);
}

.pan-step-number{
  width:54px;
  height:54px;
  display:grid;
  place-items:center;
  border-radius:16px;
  background:var(--pan-gradient);
  color:#fff;
  font-size:19px;
  font-weight:900;
  box-shadow:3px 3px 0 #171717;
}

.pan-step-content h3{
  margin:3px 0 8px;
  color:#202020;
  font-size:17px;
  font-weight:850;
}

.pan-step-content p{
  margin:0;
  color:#625b55;
  font-size:14px;
  line-height:1.8;
}

/* ==========================================================
   BENEFITS SECTION
   ========================================================== */

.pan-benefits{
  background:#fff6ed;
}

.pan-benefit-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.pan-benefit{
  padding:25px 22px;
  border:1px solid #f0e5da;
  border-radius:16px;
  background:#fff;
  transition:.3s ease;
}

.pan-benefit:hover{
  transform:translateY(-5px);
  border-color:#ffc38e;
  box-shadow:0 12px 28px rgba(255,138,0,.08);
}

.pan-benefit-icon{
  width:49px;
  height:49px;
  display:grid;
  place-items:center;
  margin-bottom:17px;
  border-radius:14px;
  background:#fff0df;
  color:#ef6900;
}

.pan-benefit-icon svg{
  width:25px;
  height:25px;
  fill:none;
  stroke:currentColor;
  stroke-width:1.8;
  stroke-linecap:round;
  stroke-linejoin:round;
}

.pan-benefit h3{
  margin:0 0 8px;
  color:#222;
  font-size:16px;
  font-weight:850;
}

.pan-benefit p{
  margin:0;
  color:#655d56;
  font-size:13px;
  line-height:1.75;
}

/* ==========================================================
   FAQ SECTION
   ========================================================== */

.pan-faq{
  background:#fff;
}

.pan-faq-list{
  max-width:900px;
  margin:0 auto;
  display:grid;
  gap:12px;
}

.pan-faq-item{
  overflow:hidden;
  border:1px solid #eee5dc;
  border-radius:12px;
  background:#fff;
  transition:.3s ease;
}

.pan-faq-item:hover,
.pan-faq-item.active{
  border-color:#ffbd83;
  box-shadow:0 6px 20px rgba(255,138,0,.07);
}

.pan-faq-question{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:15px;
  width:100%;
  padding:19px 20px;
  border:0;
  background:#fff;
  color:#252525;
  text-align:left;
  font:inherit;
  font-size:15px;
  font-weight:800;
  cursor:pointer;
}

.pan-faq-question:hover{
  color:#e96600;
}

.pan-faq-plus{
  width:29px;
  height:29px;
  flex:none;
  display:grid;
  place-items:center;
  border-radius:50%;
  background:#fff0df;
  color:#ed6800;
  font-size:21px;
  transition:.3s;
}

.pan-faq-item.active .pan-faq-plus{
  color:#fff;
  background:var(--pan-gradient);
  transform:rotate(45deg);
}

.pan-faq-answer{
  display:grid;
  grid-template-rows:0fr;
  transition:grid-template-rows .35s ease;
}

.pan-faq-item.active .pan-faq-answer{
  grid-template-rows:1fr;
}

.pan-faq-answer-inner{
  overflow:hidden;
  min-height:0;
}

.pan-faq-answer-content{
  padding:0 20px 20px;
  color:#5e5751;
  font-size:14px;
  line-height:1.85;
}

.pan-faq-answer-content p{
  margin:0 0 10px;
}

.pan-faq-answer-content ol,
.pan-faq-answer-content ul{
  margin:8px 0;
  padding-left:22px;
}

.pan-faq-answer-content li{
  margin:6px 0;
}

/* ==========================================================
   BOTTOM CTA
   ========================================================== */

.pan-cta{
  position:relative;
  overflow:hidden;
  padding:55px 0;
  color:#fff;
  text-align:center;
  background:var(--pan-gradient);
}

.pan-cta-content{
  position:relative;
  z-index:1;
  max-width:750px;
  margin:auto;
}

.pan-cta h2{
  margin:0 0 12px;
  color:#fff;
  font-size:clamp(26px,3vw,36px);
  font-weight:850;
}

.pan-cta p{
  margin:0 0 23px;
  color:#fff;
  font-size:15px;
  line-height:1.8;
}

.pan-cta .pan-btn{
  color:#e85c00;
  border-color:#fff;
  background:#fff;
  box-shadow:4px 4px 0 #171717;
}

.pan-cta .pan-btn:hover{
  color:#fff;
  background:#171717;
  border-color:#171717;
}

/* ==========================================================
   RESPONSIVE
   ========================================================== */

@media(max-width:950px){

  .pan-hero-grid{
    gap:25px;
  }

  .pan-benefit-grid{
    grid-template-columns:repeat(2,1fr);
  }

}

@media(max-width:767px){

  .pan-container{
    width:calc(100% - 30px);
  }

  .pan-hero-grid{
    grid-template-columns:1fr;
    gap:25px;
    padding-block:40px;
  }

  .pan-hero-content{
    order:1;
  }

  .pan-visual{
    order:2;
    width:min(100%,370px);
    margin:0 auto;
  }

  .pan-hero h1{
    font-size:clamp(34px,8vw,43px);
  }

  .pan-hero-desc{
    font-size:15px;
  }

  .pan-hero-buttons{
    gap:12px;
  }

  .pan-intro-grid{
    grid-template-columns:1fr;
    gap:16px;
  }

  .pan-info-card{
    padding:24px;
  }

  .pan-epan-box{
    grid-template-columns:1fr;
    gap:15px;
  }

  .pan-epan-visual{
    min-height:190px;
  }

  .pan-benefit-grid{
    grid-template-columns:1fr 1fr;
    gap:13px;
  }

  .pan-benefit{
    padding:20px 16px;
  }

  .pan-step{
    grid-template-columns:50px 1fr;
    gap:14px;
    padding:18px;
  }

  .pan-step-number{
    width:45px;
    height:45px;
    border-radius:13px;
    font-size:17px;
  }

  .pan-section{
    padding-block:48px;
  }

}

@media(max-width:480px){

  .pan-container{
    width:calc(100% - 26px);
  }

  .pan-hero-grid{
    padding-block:32px;
  }

  .pan-breadcrumb{
    font-size:11px;
    gap:6px;
  }

  .pan-breadcrumb li{
    gap:6px;
  }

  .pan-hero h1{
    font-size:34px;
    letter-spacing:-1px;
  }

  .pan-hero-desc{
    font-size:14px;
    line-height:1.75;
  }

  .pan-hero-buttons{
    flex-direction:column;
    align-items:stretch;
  }

  .pan-btn{
    width:100%;
  }

  .pan-visual{
    max-width:340px;
  }

  .pan-card{
    padding:18px 14px;
  }

  .pan-number{
    font-size:15px;
    letter-spacing:2px;
  }

  .pan-float{
    padding:8px 10px;
    font-size:10px;
    gap:5px;
  }

  .pan-float span{
    font-size:17px;
  }

  .pan-section-heading h2{
    font-size:27px;
  }

  .pan-info-card{
    padding:21px;
  }

  .pan-highlight{
    align-items:flex-start;
    gap:13px;
    padding:18px;
  }

  .pan-highlight-icon{
    width:43px;
    height:43px;
  }

  .pan-benefit-grid{
    grid-template-columns:1fr;
  }

  .pan-benefit{
    display:flex;
    align-items:flex-start;
    gap:14px;
    padding:17px;
  }

  .pan-benefit-icon{
    flex:none;
    margin:0;
  }

  .pan-step{
    grid-template-columns:42px 1fr;
    gap:12px;
    padding:16px 13px;
  }

  .pan-step-number{
    width:39px;
    height:39px;
    font-size:15px;
  }

  .pan-step-content h3{
    font-size:15px;
  }

  .pan-step-content p{
    font-size:13px;
  }

  .pan-faq-question{
    padding:16px 13px;
    font-size:13px;
  }

  .pan-faq-answer-content{
    padding:0 14px 17px;
    font-size:13px;
  }

  .pan-cta{
    padding:40px 0;
  }

}

@media(prefers-reduced-motion:reduce){

  .pan-page *,
  .pan-page *::before,
  .pan-page *::after{
    animation:none!important;
    transition:none!important;
    scroll-behavior:auto!important;
  }

}

</style>


<main class="pan-page" id="main-content">

<!-- ======================================================
     HERO
     ====================================================== -->

<section class="pan-hero">

  <div class="pan-container pan-hero-grid">

    <div class="pan-hero-content">

      <nav aria-label="Breadcrumb">

        <ol class="pan-breadcrumb">
          <li><a href="index.php">Home</a></li>
          <li><a href="products-services.php">Products &amp; Services</a></li>
          <li><span aria-current="page">PAN Card Center</span></li>
        </ol>

      </nav>

      <span class="pan-tag">Business Opportunity</span>

      <h1>
        PAN Card <span>Center</span>
      </h1>

      <p class="pan-hero-desc">
        Great opportunity to become an authorized PAN Card agent
        with Digital Money Global and earn attractive commission on every
        eligible PAN Card application. Start offering convenient
        PAN card services to customers in your area.
      </p>

      <div class="pan-hero-buttons">

        <a href="#pan-registration" class="pan-btn pan-btn-primary">
          Become an Agent
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 12h14M13 5l7 7-7 7"/>
          </svg>
        </a>

        <a href="tel:+919755162570" class="pan-btn pan-btn-secondary">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>
          </svg>
          Enquire Now
        </a>

      </div>

    </div>


    <!-- PAN CARD ILLUSTRATION -->

    <div class="pan-visual" aria-hidden="true">

      <div class="pan-visual-circle"></div>

      <div class="pan-card">

        <div class="pan-card-top">
          <div class="pan-card-logo">P</div>
          <span class="pan-card-label">PAN CARD</span>
        </div>

        <div class="pan-card-profile">

          <div class="pan-profile-icon">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="8" r="4"/>
              <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
            </svg>
          </div>

          <div class="pan-profile-lines">
            <i></i>
            <i></i>
            <i></i>
          </div>

        </div>

        <div class="pan-number">ABCDE1234F</div>

        <div class="pan-card-footer">
          <span>PERMANENT ACCOUNT NUMBER</span>
          <span>✓ VERIFIED</span>
        </div>

      </div>

      <div class="pan-float one">
        <span>✓</span> Easy Application
      </div>

      <div class="pan-float two">
        <span>₹</span> Earn Commission
      </div>

      <div class="pan-float three">
        <span>⚡</span> Digital Process
      </div>

      <div class="pan-float four">
        <span>✓</span> Agent Support
      </div>

    </div>

  </div>

</section>


<!-- ======================================================
     BECOME AN AGENT
     ====================================================== -->

<section class="pan-section pan-intro" id="pan-registration">

  <div class="pan-container">

    <div class="pan-section-heading">

      <span class="pan-eyebrow">PAN CARD BUSINESS</span>

      <h2>Become an Authorized PAN Card Center Agent</h2>

      <p>
        Start your own PAN Card service center with Digital Money Global.
        Help individuals and businesses with PAN applications
        through a convenient digital platform.
      </p>

    </div>


    <div class="pan-intro-grid">

      <div class="pan-info-card">

        <div class="pan-info-icon">
          <svg viewBox="0 0 24 24">
            <path d="M4 20h16M6 20V7l6-4 6 4v13M9 11h.01M15 11h.01M9 15h6"/>
          </svg>
        </div>

        <h3>Digital Money Global PAN Card Service Center</h3>

        <p>
          Digital Money Global makes it easier for individuals and businesses
          to start offering PAN card services in their local areas.
          Agents can assist customers with PAN card applications
          and related procedures through the available service workflow.
        </p>

        <p>
          Earlier, agents could apply for UTI PAN Card services through
          Digital Money Global and receive agent IDs to process applications.
          PAN application processing channels may change as per the
          currently enabled service arrangement.
        </p>

      </div>


      <div class="pan-info-card">

        <div class="pan-info-icon">
          <svg viewBox="0 0 24 24">
            <circle cx="9" cy="8" r="4"/>
            <path d="M2 21c0-4 3-7 7-7s7 3 7 7M17 11l2 2 4-5"/>
          </svg>
        </div>

        <h3>Serve More Customers</h3>

        <p>
          As a PAN Card Agent, you can help individuals, companies,
          trusts, societies, Associations of Persons (AOPs) and
          Bodies of Individuals (BOIs) with their PAN card applications.
        </p>

        <p>
          Many customers need assistance understanding application
          forms, documents and submission procedures. You can simplify
          the process by providing reliable support and guidance.
        </p>

      </div>

    </div>


    <div class="pan-highlight">

      <div class="pan-highlight-icon">✓</div>

      <div>
        <h3>Start Your PAN Card Center Business</h3>

        <p>
          With a digital platform, easy registration and a guided
          application process, you can offer PAN card assistance
          to customers in your neighbourhood.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- ======================================================
     EPAN SECTION
     ====================================================== -->

<section class="pan-section pan-epan">

  <div class="pan-container">

    <div class="pan-epan-box">

      <div class="pan-epan-visual">

        <div class="pan-epan-document">
          <span>ePAN</span>
          <i></i>
          <i></i>
          <i></i>
          <i></i>
        </div>

      </div>

      <div class="pan-epan-content">

        <span class="pan-eyebrow">DIGITAL PAN SOLUTION</span>

        <h2>Introducing e-PAN: A Simple Digital PAN Solution</h2>

        <p>
          e-PAN is an electronically issued PAN document that offers
          a convenient digital alternative to receiving a physical
          PAN card. Applicants can choose the applicable physical
          PAN card or e-PAN option as available in the application process.
        </p>

        <p>
          The application form provides the relevant selection for
          the physical PAN card and e-PAN option, subject to the
          applicable service rules and charges.
        </p>

      </div>

    </div>

  </div>

</section>


<!-- ======================================================
     APPLICATION PROCESS
     ====================================================== -->

<section class="pan-section pan-process">

  <div class="pan-container">

    <div class="pan-section-heading">

      <span class="pan-eyebrow">APPLICATION GUIDE</span>

      <h2>Process for New PAN Card Application</h2>

      <p>
        Follow these steps to assist customers with their new
        PAN card applications through the applicable service portal.
      </p>

    </div>


    <div class="pan-steps">


      <div class="pan-step">

        <div class="pan-step-number">01</div>

        <div class="pan-step-content">

          <h3>Collect Application Details</h3>

          <p>
            Assist the applicant in filling out the PAN application
            form through the currently enabled service portal.
            Ensure that all required personal details are entered correctly.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">02</div>

        <div class="pan-step-content">

          <h3>Verify the Application Form</h3>

          <p>
            Carefully review the application form before submission.
            Check the applicant's name, date of birth, address and
            other details for accuracy.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">03</div>

        <div class="pan-step-content">

          <h3>Prepare Photograph and Signature</h3>

          <p>
            Help the applicant provide the photograph and signature
            in the prescribed format, wherever required by the
            application process.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">04</div>

        <div class="pan-step-content">

          <h3>Collect Supporting Documents</h3>

          <p>
            Collect the prescribed proof of identity, address and
            date of birth. Aadhaar or other supporting documents
            should be used as permitted by the applicable guidelines.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">05</div>

        <div class="pan-step-content">

          <h3>Upload Documents and Complete Payment</h3>

          <p>
            Upload the required photograph, signature and supporting
            documents through the authorized portal. Complete the
            applicable payment and retain the acknowledgement details.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">06</div>

        <div class="pan-step-content">

          <h3>Submit Physical Documents if Required</h3>

          <p>
            If the selected application process requires physical
            documents, submit them through the prescribed channel
            or authorized distributor.
          </p>

        </div>

      </div>


      <div class="pan-step">

        <div class="pan-step-number">07</div>

        <div class="pan-step-content">

          <h3>Track the Application Status</h3>

          <p>
            Use the application acknowledgement or coupon number
            to track the application status through the relevant
            official PAN service portal.
          </p>

        </div>

      </div>


    </div>

  </div>

</section>


<!-- ======================================================
     BENEFITS
     ====================================================== -->

<section class="pan-section pan-benefits">

  <div class="pan-container">

    <div class="pan-section-heading">

      <span class="pan-eyebrow">WHY CHOOSE US</span>

      <h2>Benefits of Digital Money Global PAN Service Agency</h2>

      <p>
        Build a convenient customer service point and expand
        your business opportunities with PAN card services.
      </p>

    </div>


    <div class="pan-benefit-grid">


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 3l2.5 5 5.5.8-4 3.9.9 5.5-4.9-2.6-4.9 2.6.9-5.5-4-3.9 5.5-.8z"/>
          </svg>
        </div>

        <div>
          <h3>Helpful Support Staff</h3>
          <p>Assistance to help you understand the service process and customer requirements.</p>
        </div>

      </div>


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <path d="M5 12l4 4L19 6"/>
            <circle cx="12" cy="12" r="10"/>
          </svg>
        </div>

        <div>
          <h3>Hassle-Free Process</h3>
          <p>A guided digital process designed to make customer applications easier.</p>
        </div>

      </div>


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/>
            <path d="M9 12l2 2 4-4"/>
          </svg>
        </div>

        <div>
          <h3>Transparent Procedures</h3>
          <p>Follow prescribed application procedures and handle customer documents responsibly.</p>
        </div>

      </div>


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
          </svg>
        </div>

        <div>
          <h3>Time-Sensitive Service</h3>
          <p>Help customers complete application formalities without unnecessary delays.</p>
        </div>

      </div>


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <path d="M3 10l9-7 9 7"/>
            <path d="M5 9v11h14V9M9 20v-7h6v7"/>
          </svg>
        </div>

        <div>
          <h3>Wider Customer Reach</h3>
          <p>Provide PAN card assistance to customers in local and remote areas.</p>
        </div>

      </div>


      <div class="pan-benefit">

        <div class="pan-benefit-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
          </svg>
        </div>

        <div>
          <h3>Earn Commission</h3>
          <p>Earn applicable commission on eligible PAN card applications as per service terms.</p>
        </div>

      </div>


    </div>

  </div>

</section>


<!-- ======================================================
     PAN CARD FAQ
     ====================================================== -->

<section class="pan-section pan-faq" id="pan-faq">

  <div class="pan-container">

    <div class="pan-section-heading">

      <span class="pan-eyebrow">HELP &amp; SUPPORT</span>

      <h2>PAN Card Frequently Asked Questions</h2>

      <p>
        Find answers to common questions about PAN applications,
        e-PAN, downloading and correction procedures.
      </p>

    </div>


    <div class="pan-faq-list">


      <!-- FAQ 1 -->

      <article class="pan-faq-item active">

        <button class="pan-faq-question" type="button" aria-expanded="true">

          <span>How can I check my PAN card status?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                You can check your PAN card application status through
                the relevant official UTIITSL or Protean (formerly NSDL)
                portal, depending on where your application was submitted.
              </p>

              <p>
                Enter your application coupon number or acknowledgement
                number and follow the instructions displayed on the portal.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 2 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>How do I apply for UTI e-PAN?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                To apply for e-PAN through UTIITSL, visit the official
                UTIITSL portal and select the relevant PAN application
                service. Fill in the required details, complete the
                prescribed authentication and submit the application
                with the applicable payment, if required.
              </p>

              <p>
                e-PAN issuance is subject to eligibility, verification
                and the applicable service guidelines.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 3 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>How can I download my UTI PAN card?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>Follow these steps to download your e-PAN:</p>

              <ol>
                <li>Visit the official UTIITSL website.</li>
                <li>Open the PAN Card Services section.</li>
                <li>Select the applicable PAN download or e-PAN option.</li>
                <li>Enter your PAN number or other required details.</li>
                <li>Complete the verification process.</li>
                <li>Submit the details and download your e-PAN, if available.</li>
              </ol>

              <p>
                Follow the instructions on the official portal for
                the latest download process.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 4 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>How can I make corrections to my UTI PAN card details?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                You can request corrections to your PAN details through
                the official PAN correction facility of UTIITSL or
                Protean, depending on the service provider handling
                your PAN record.
              </p>

              <p>
                Select the correction or change request option, enter
                the correct information, upload the required supporting
                documents and submit the application.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 5 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>Who can apply for a PAN card?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                Individuals, companies, trusts, societies, Associations
                of Persons (AOPs), Bodies of Individuals (BOIs) and
                other eligible entities can apply for a PAN, subject
                to the applicable rules.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 6 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>What documents are required for a PAN card application?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                The required documents depend on the applicant category
                and type of PAN application. Generally, applicants may
                need prescribed proof of identity, address and date
                of birth, along with a photograph and signature where
                applicable.
              </p>

              <p>
                Always follow the document checklist displayed on
                the official application portal.
              </p>

            </div>
          </div>
        </div>

      </article>


      <!-- FAQ 7 -->

      <article class="pan-faq-item">

        <button class="pan-faq-question" type="button" aria-expanded="false">

          <span>Can I become a PAN Card Agent with Digital Money Global?</span>

          <span class="pan-faq-plus">+</span>

        </button>

        <div class="pan-faq-answer">
          <div class="pan-faq-answer-inner">
            <div class="pan-faq-answer-content">

              <p>
                You can enquire with Digital Money Global about the current
                PAN Card Agent onboarding process, eligibility,
                registration requirements and applicable service terms.
              </p>

            </div>
          </div>
        </div>

      </article>


    </div>

  </div>

</section>


<!-- ======================================================
     CTA
     ====================================================== -->

<section class="pan-cta">

  <div class="pan-container">

    <div class="pan-cta-content">

      <h2>Start Your PAN Card Center Today</h2>

      <p>
        Expand your service business with Digital Money Global.
        Enquire now to learn about PAN Card Agent registration
        and the current onboarding process.
      </p>

      <a href="tel:+919755162570" class="pan-btn">
        Enquire Now
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M5 12h14M13 5l7 7-7 7"/>
        </svg>
      </a>

    </div>

  </div>

</section>

</main>


<!-- ======================================================
     FAQ JAVASCRIPT
     ====================================================== -->

<script id="pan-page-js">

(function(){

  "use strict";

  const root = document.querySelector(".pan-page");

  if(!root) return;

  const faqItems = root.querySelectorAll(".pan-faq-item");

  faqItems.forEach(function(item){

    const button = item.querySelector(".pan-faq-question");

    if(!button) return;

    button.addEventListener("click",function(){

      const isOpen = item.classList.contains("active");

      faqItems.forEach(function(other){

        other.classList.remove("active");

        const otherButton = other.querySelector(".pan-faq-question");

        if(otherButton){
          otherButton.setAttribute("aria-expanded","false");
        }

      });

      if(!isOpen){

        item.classList.add("active");

        button.setAttribute("aria-expanded","true");

      }

    });

  });

})();

</script>

<?php include 'footer.php'; ?>
