
<?php include 'header.php'; ?>

<style>
/* =====================================================
   PREPAID RECHARGES PAGE
   Digital Money Global | Light Theme
   Fully Responsive | Scoped CSS
===================================================== */

/* ================= HERO ANIMATIONS ================= */

/* Main phone floating animation */
.prepaid-page .pr-phone{
  animation: prPhoneFloat 4s ease-in-out infinite;
  will-change: transform;
}

/* Left floating card */
.prepaid-page .pr-float-one{
  animation: prFloatLeft 3.5s ease-in-out infinite;
  will-change: transform;
}

/* Right floating card */
.prepaid-page .pr-float-two{
  animation: prFloatRight 4s ease-in-out infinite;
  will-change: transform;
}

/* Service icons subtle animation */
.prepaid-page .pr-service-icon{
  animation: prIconPulse 2.5s ease-in-out infinite;
}

.prepaid-page .pr-service-item:nth-child(2) .pr-service-icon{
  animation-delay:.3s;
}

.prepaid-page .pr-service-item:nth-child(3) .pr-service-icon{
  animation-delay:.6s;
}

.prepaid-page .pr-service-item:nth-child(4) .pr-service-icon{
  animation-delay:.9s;
}

/* Keyframes */
@keyframes prPhoneFloat{
  0%,100%{
    transform:translateY(0) rotate(3deg);
  }
  50%{
    transform:translateY(-13px) rotate(1deg);
  }
}

@keyframes prFloatLeft{
  0%,100%{
    transform:translateY(0);
  }
  50%{
    transform:translateY(-10px);
  }
}

@keyframes prFloatRight{
  0%,100%{
    transform:translateY(0);
  }
  50%{
    transform:translateY(10px);
  }
}

@keyframes prIconPulse{
  0%,100%{
    transform:scale(1);
  }
  50%{
    transform:scale(1.08);
  }
}

/* Accessibility: reduce motion */
@media(prefers-reduced-motion:reduce){
  .prepaid-page .pr-phone,
  .prepaid-page .pr-float-one,
  .prepaid-page .pr-float-two,
  .prepaid-page .pr-service-icon{
    animation:none!important;
  }
}

.prepaid-page{
  --orange:#ff8a00;
  --orange2:#ff5a00;
  --orange3:#ff3d00;
  --dark:#171717;
  --muted:#666;
  --light:#fff8f0;
  --border:#f0e5d9;
  color:var(--dark);
  overflow:hidden;
  background:#fff;
}

.prepaid-page *{
  box-sizing:border-box;
}

.prepaid-page .container{
  width:min(1180px, calc(100% - 40px));
  margin:auto;
}

/* ================= HERO ================= */

.prepaid-page .pr-hero{
  position:relative;
  overflow:hidden;
  padding:85px 0 78px;
  background:linear-gradient(120deg,#fffaf4 0%,#fff1df 55%,#fff8f0 100%);
}

.prepaid-page .pr-hero:before{
  content:"";
  position:absolute;
  width:440px;
  height:440px;
  right:-140px;
  top:-180px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(255,138,0,.17),transparent 70%);
}

.prepaid-page .pr-hero:after{
  content:"";
  position:absolute;
  width:280px;
  height:280px;
  left:-120px;
  bottom:-160px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(255,90,0,.12),transparent 70%);
}

.prepaid-page .pr-hero-grid{
  position:relative;
  z-index:1;
  display:grid;
  grid-template-columns:1.1fr .9fr;
  align-items:center;
  gap:55px;
}

.prepaid-page .pr-breadcrumb{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  gap:9px;
  margin-bottom:23px;
  color:#777;
  font-size:13px;
}

.prepaid-page .pr-breadcrumb a{
  color:#555;
  text-decoration:none;
  transition:.3s;
}

.prepaid-page .pr-breadcrumb a:hover{
  color:var(--orange2);
}

.prepaid-page .pr-breadcrumb span{
  color:var(--orange2);
}

.prepaid-page .pr-tag{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:8px 15px;
  border:1px solid rgba(255,138,0,.25);
  border-radius:30px;
  color:#d96c00;
  background:#fff;
  font-size:12px;
  font-weight:700;
  letter-spacing:.5px;
  margin-bottom:18px;
}

.prepaid-page .pr-tag i{
  width:7px;
  height:7px;
  border-radius:50%;
  background:var(--orange);
}

.prepaid-page .pr-hero h1{
  max-width:650px;
  margin:0 0 20px;
  color:#181818;
  font-size:clamp(34px,4.5vw,55px);
  line-height:1.13;
  font-weight:800;
  letter-spacing:-1.5px;
}

.prepaid-page .pr-hero h1 span{
  color:var(--orange2);
}

.prepaid-page .pr-hero-content>p{
  max-width:590px;
  margin:0 0 28px;
  color:#666;
  font-size:16px;
  line-height:1.85;
}

.prepaid-page .pr-buttons{
  display:flex;
  flex-wrap:wrap;
  gap:13px;
}

.prepaid-page .pr-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  min-height:49px;
  padding:13px 23px;
  border:1px solid var(--orange2);
  border-radius:7px;
  background:linear-gradient(120deg,var(--orange),var(--orange2));
  color:#fff!important;
  font-size:14px;
  font-weight:700;
  text-decoration:none!important;
  transition:.3s;
}

.prepaid-page .pr-btn:hover{
  transform:translateY(-3px);
  box-shadow:0 9px 22px rgba(255,100,0,.22);
}

.prepaid-page .pr-btn-outline{
  background:#fff;
  color:#222!important;
  border-color:#222;
}

.prepaid-page .pr-btn-outline:hover{
  background:#222;
  color:#fff!important;
  box-shadow:none;
}

/* HERO VISUAL */

.prepaid-page .pr-hero-visual{
  position:relative;
  min-width:0;
  display:flex;
  justify-content:center;
  align-items:center;
}

.prepaid-page .pr-phone{
  position:relative;
  width:270px;
  max-width:100%;
  padding:14px;
  border:8px solid #252525;
  border-radius:34px;
  background:#fff;
  box-shadow:0 25px 65px rgba(0,0,0,.15);
  transform:rotate(3deg);
}

.prepaid-page .pr-phone-top{
  width:75px;
  height:6px;
  border-radius:10px;
  background:#252525;
  margin:0 auto 22px;
}

.prepaid-page .pr-phone-heading{
  text-align:center;
  margin-bottom:18px;
}

.prepaid-page .pr-phone-heading strong{
  display:block;
  font-size:19px;
  color:#222;
}

.prepaid-page .pr-phone-heading small{
  color:#888;
  font-size:11px;
}

.prepaid-page .pr-recharge-box{
  padding:15px;
  border-radius:13px;
  background:#fff5e9;
  margin-bottom:15px;
}

.prepaid-page .pr-recharge-box small{
  display:block;
  color:#888;
  font-size:10px;
  margin-bottom:7px;
}

.prepaid-page .pr-recharge-box strong{
  font-size:21px;
  color:#222;
}

.prepaid-page .pr-service-list{
  display:grid;
  grid-template-columns:repeat(2,1fr);
  gap:10px;
}

.prepaid-page .pr-service-item{
  padding:13px 5px;
  text-align:center;
  border:1px solid #f0ece7;
  border-radius:11px;
  background:#fff;
}

.prepaid-page .pr-service-icon{
  display:flex;
  align-items:center;
  justify-content:center;
  width:37px;
  height:37px;
  margin:0 auto 8px;
  border-radius:11px;
  color:#fff;
  background:linear-gradient(135deg,var(--orange),var(--orange2));
  font-size:17px;
  font-weight:800;
}

.prepaid-page .pr-service-item span{
  display:block;
  color:#444;
  font-size:11px;
  font-weight:700;
}

.prepaid-page .pr-phone-bottom{
  margin-top:16px;
  padding:11px;
  border-radius:9px;
  text-align:center;
  background:linear-gradient(120deg,var(--orange),var(--orange2));
  color:#fff;
  font-size:12px;
  font-weight:700;
}

.prepaid-page .pr-float{
  position:absolute;
  padding:13px 17px;
  border:1px solid #f1e7dc;
  border-radius:12px;
  background:#fff;
  box-shadow:0 12px 30px rgba(0,0,0,.09);
  font-size:12px;
  font-weight:700;
  color:#333;
}

.prepaid-page .pr-float-one{
  left:-5px;
  top:18%;
}

.prepaid-page .pr-float-two{
  right:-5px;
  bottom:17%;
}

.prepaid-page .pr-float b{
  color:#e97800;
  font-size:17px;
  display:block;
}

/* ================= COMMON SECTION ================= */

.prepaid-page .pr-section{
  padding:78px 0;
}

.prepaid-page .pr-section-soft{
  background:#fffaf5;
}

.prepaid-page .pr-heading{
  max-width:760px;
  margin:0 auto 42px;
  text-align:center;
}

.prepaid-page .pr-eyebrow{
  display:inline-block;
  margin-bottom:12px;
  color:var(--orange2);
  font-size:12px;
  font-weight:800;
  text-transform:uppercase;
  letter-spacing:1.5px;
}

.prepaid-page .pr-heading h2{
  margin:0 0 14px;
  color:#191919;
  font-size:clamp(26px,3.2vw,38px);
  line-height:1.25;
  font-weight:800;
}

.prepaid-page .pr-heading h2 span{
  color:var(--orange2);
}

.prepaid-page .pr-heading p{
  margin:0;
  color:#707070;
  font-size:15px;
  line-height:1.8;
}

/* INTRO */

.prepaid-page .pr-intro-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:45px;
  align-items:center;
}

.prepaid-page .pr-intro-content h2{
  margin:0 0 17px;
  font-size:34px;
  line-height:1.25;
  font-weight:800;
}

.prepaid-page .pr-intro-content h2 span{
  color:var(--orange2);
}

.prepaid-page .pr-intro-content p{
  color:#666;
  font-size:15px;
  line-height:1.9;
  margin:0 0 15px;
}

.prepaid-page .pr-intro-visual{
  position:relative;
  padding:35px;
  border-radius:22px;
  background:linear-gradient(135deg,#fff0df,#fffaf4);
}

.prepaid-page .pr-intro-card{
  padding:26px;
  border:1px solid #f4e4d2;
  border-radius:16px;
  background:#fff;
  box-shadow:0 15px 35px rgba(0,0,0,.05);
}

.prepaid-page .pr-intro-card h3{
  margin:0 0 10px;
  font-size:23px;
}

.prepaid-page .pr-intro-card p{
  color:#777;
  font-size:14px;
  line-height:1.7;
  margin:0 0 18px;
}

.prepaid-page .pr-feature-line{
  display:flex;
  align-items:center;
  gap:12px;
  padding:12px 0;
  border-top:1px solid #f1ece7;
  color:#444;
  font-size:14px;
  font-weight:600;
}

.prepaid-page .pr-check{
  display:flex;
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  width:24px;
  height:24px;
  border-radius:50%;
  color:#fff;
  background:var(--orange2);
  font-size:13px;
}

/* SERVICE CARDS */

.prepaid-page .pr-service-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:22px;
}

.prepaid-page .pr-card{
  height:100%;
  padding:28px 25px;
  border:1px solid #eee6de;
  border-radius:15px;
  background:#fff;
  transition:.3s;
}

.prepaid-page .pr-card:hover{
  transform:translateY(-6px);
  border-color:#ffbd7b;
  box-shadow:0 15px 35px rgba(0,0,0,.07);
}

.prepaid-page .pr-card-icon{
  display:flex;
  align-items:center;
  justify-content:center;
  width:54px;
  height:54px;
  margin-bottom:20px;
  border-radius:14px;
  background:#fff0df;
  color:var(--orange2);
  font-size:23px;
  font-weight:800;
}

.prepaid-page .pr-card h3{
  margin:0 0 12px;
  color:#222;
  font-size:19px;
  line-height:1.4;
}

.prepaid-page .pr-card p{
  margin:0;
  color:#707070;
  font-size:14px;
  line-height:1.8;
}

/* TWO FEATURE SECTIONS */

.prepaid-page .pr-feature-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:22px;
}

.prepaid-page .pr-feature-box{
  position:relative;
  padding:32px;
  border:1px solid #f0e4d7;
  border-radius:17px;
  background:#fff;
  overflow:hidden;
}

.prepaid-page .pr-feature-box:after{
  content:"";
  position:absolute;
  width:120px;
  height:120px;
  right:-50px;
  bottom:-50px;
  border-radius:50%;
  background:#fff2e3;
}

.prepaid-page .pr-feature-box h3{
  position:relative;
  z-index:1;
  margin:0 0 14px;
  font-size:22px;
}

.prepaid-page .pr-feature-box p{
  position:relative;
  z-index:1;
  margin:0;
  color:#6c6c6c;
  font-size:14px;
  line-height:1.85;
}

/* BENEFITS */

.prepaid-page .pr-benefits-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:18px;
}

.prepaid-page .pr-benefit{
  display:flex;
  gap:15px;
  padding:23px;
  border:1px solid #eee7df;
  border-radius:13px;
  background:#fff;
  transition:.3s;
}

.prepaid-page .pr-benefit:hover{
  border-color:#ffbd7b;
  box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.prepaid-page .pr-benefit .pr-card-icon{
  width:43px;
  height:43px;
  flex-shrink:0;
  margin:0;
  border-radius:11px;
  font-size:19px;
}

.prepaid-page .pr-benefit h3{
  margin:0 0 8px;
  font-size:16px;
}

.prepaid-page .pr-benefit p{
  margin:0;
  color:#777;
  font-size:13px;
  line-height:1.7;
}

/* FRANCHISE */

.prepaid-page .pr-franchise{
  position:relative;
  padding:55px;
  border-radius:20px;
  overflow:hidden;
  background:linear-gradient(120deg,#ff9800,#ff5a00);
  color:#fff;
}

.prepaid-page .pr-franchise:after{
  content:"";
  position:absolute;
  width:300px;
  height:300px;
  right:-90px;
  top:-140px;
  border:50px solid rgba(255,255,255,.1);
  border-radius:50%;
}

.prepaid-page .pr-franchise-content{
  position:relative;
  z-index:1;
  max-width:750px;
}

.prepaid-page .pr-franchise h2{
  margin:0 0 15px;
  font-size:clamp(27px,3vw,37px);
  line-height:1.25;
}

.prepaid-page .pr-franchise p{
  margin:0 0 24px;
  color:rgba(255,255,255,.92);
  font-size:15px;
  line-height:1.85;
}

.prepaid-page .pr-franchise .pr-btn{
  border-color:#fff;
  background:#fff;
  color:#e76b00!important;
}

.prepaid-page .pr-franchise .pr-btn:hover{
  background:#222;
  border-color:#222;
  color:#fff!important;
}

/* HOW TO START */

.prepaid-page .pr-steps{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.prepaid-page .pr-step{
  padding:25px;
  border:1px solid #eee6de;
  border-radius:14px;
  background:#fff;
}

.prepaid-page .pr-step-number{
  display:flex;
  align-items:center;
  justify-content:center;
  width:42px;
  height:42px;
  margin-bottom:17px;
  border-radius:12px;
  background:linear-gradient(135deg,var(--orange),var(--orange2));
  color:#fff;
  font-size:17px;
  font-weight:800;
}

.prepaid-page .pr-step h3{
  margin:0 0 10px;
  font-size:17px;
}

.prepaid-page .pr-step p{
  margin:0;
  color:#777;
  font-size:14px;
  line-height:1.75;
}

/* FINAL CTA */

.prepaid-page .pr-final-cta{
  padding:65px 0;
  background:#fff8f0;
  text-align:center;
}

.prepaid-page .pr-final-cta h2{
  max-width:760px;
  margin:0 auto 15px;
  font-size:clamp(27px,3.3vw,39px);
  line-height:1.25;
}

.prepaid-page .pr-final-cta h2 span{
  color:var(--orange2);
}

.prepaid-page .pr-final-cta p{
  max-width:700px;
  margin:0 auto 25px;
  color:#707070;
  font-size:15px;
  line-height:1.8;
}

/* ================= RESPONSIVE ================= */

@media(max-width:991px){
  .prepaid-page .pr-hero-grid{
    gap:30px;
  }

  .prepaid-page .pr-phone{
    width:240px;
  }

  .prepaid-page .pr-float-one{
    left:-12px;
  }

  .prepaid-page .pr-float-two{
    right:-12px;
  }

  .prepaid-page .pr-service-grid,
  .prepaid-page .pr-benefits-grid{
    grid-template-columns:repeat(2,1fr);
  }

  .prepaid-page .pr-steps{
    grid-template-columns:repeat(2,1fr);
  }
}

@media(max-width:767px){
  .prepaid-page .container{
    width:min(100% - 30px,540px);
  }

  .prepaid-page .pr-hero{
    padding:55px 0 50px;
  }

  .prepaid-page .pr-hero-grid{
    grid-template-columns:1fr;
    gap:45px;
  }

  .prepaid-page .pr-hero-content{
    text-align:left;
  }

  .prepaid-page .pr-hero h1{
    font-size:36px;
    letter-spacing:-.8px;
  }

  .prepaid-page .pr-hero-content>p{
    font-size:14px;
  }

  .prepaid-page .pr-hero-visual{
    max-width:360px;
    width:100%;
    margin:auto;
  }

  .prepaid-page .pr-phone{
    width:235px;
  }

  .prepaid-page .pr-float{
    padding:10px 12px;
    font-size:10px;
  }

  .prepaid-page .pr-section{
    padding:55px 0;
  }

  .prepaid-page .pr-heading{
    margin-bottom:30px;
  }

  .prepaid-page .pr-heading h2{
    font-size:27px;
  }

  .prepaid-page .pr-intro-grid,
  .prepaid-page .pr-feature-grid{
    grid-template-columns:1fr;
    gap:25px;
  }

  .prepaid-page .pr-intro-content h2{
    font-size:28px;
  }

  .prepaid-page .pr-intro-visual{
    padding:20px;
  }

  .prepaid-page .pr-service-grid,
  .prepaid-page .pr-benefits-grid{
    grid-template-columns:1fr;
    gap:15px;
  }

  .prepaid-page .pr-card{
    padding:23px;
  }

  .prepaid-page .pr-feature-box{
    padding:25px;
  }

  .prepaid-page .pr-franchise{
    padding:35px 25px;
  }

  .prepaid-page .pr-steps{
    grid-template-columns:1fr;
    gap:14px;
  }

  .prepaid-page .pr-final-cta{
    padding:50px 0;
  }
}

@media(max-width:380px){
  .prepaid-page .pr-hero h1{
    font-size:31px;
  }

  .prepaid-page .pr-buttons{
    flex-direction:column;
  }

  .prepaid-page .pr-buttons .pr-btn{
    width:100%;
  }

  .prepaid-page .pr-phone{
    width:215px;
  }
}
</style>

<main class="prepaid-page">

  <!-- ================= HERO ================= -->

  <section class="pr-hero">
    <div class="container">
      <div class="pr-hero-grid">

        <div class="pr-hero-content">

          <div class="pr-breadcrumb">
            <a href="index.php">Home</a>
            <span>›</span>
            <a href="products-services.php">Products &amp; Services</a>
            <span>›</span>
            <span>Prepaid Recharges</span>
          </div>

          <div class="pr-tag">
            <i></i>
            SMART DIGITAL RECHARGE SOLUTIONS
          </div>

          <h1>
            Prepaid Recharges
            <span>Made Simple</span>
          </h1>

          <p>
            Expand your business with Digital Money Global's prepaid
            recharge services. Offer mobile, DTH and data card recharges
            through one convenient digital platform and serve more customers.
          </p>

          <div class="pr-buttons">
            <a href="#recharge-services" class="pr-btn">
              Explore Services <span>→</span>
            </a>
            <a href="#start-business" class="pr-btn pr-btn-outline">
              Start Your Business
            </a>
          </div>

        </div>

        <div class="pr-hero-visual">

          <div class="pr-float pr-float-one">
            <b>24/7</b>
            Digital Convenience
          </div>

          <div class="pr-phone">
            <div class="pr-phone-top"></div>

            <div class="pr-phone-heading">
              <strong>Recharge Hub</strong>
              <small>All your recharges in one place</small>
            </div>

            <div class="pr-recharge-box">
              <small>Recharge Services</small>
              <strong>Quick &amp; Easy</strong>
            </div>

            <div class="pr-service-list">
              <div class="pr-service-item">
                <div class="pr-service-icon">M</div>
                <span>Mobile</span>
              </div>
              <div class="pr-service-item">
                <div class="pr-service-icon">D</div>
                <span>DTH</span>
              </div>
              <div class="pr-service-item">
                <div class="pr-service-icon">4G</div>
                <span>Data Card</span>
              </div>
              <div class="pr-service-item">
                <div class="pr-service-icon">₹</div>
                <span>Payments</span>
              </div>
            </div>

            <div class="pr-phone-bottom">
              One Platform. Multiple Services.
            </div>
          </div>

          <div class="pr-float pr-float-two">
            <b>All-in-One</b>
            Recharge Platform
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- ================= INTRO ================= -->

  <section class="pr-section">
    <div class="container">
      <div class="pr-intro-grid">

        <div class="pr-intro-content">
          <span class="pr-eyebrow">Grow With Digital Money Global</span>

          <h2>
            Your Business Partner for
            <span>Prepaid Recharges</span>
          </h2>

          <p>
            Looking to expand your business and enter the growing mobile
            recharge market? Digital Money Global provides digital recharge
            solutions designed to help retailers offer convenient services
            to their customers.
          </p>

          <p>
            From prepaid mobile and DTH recharges to data card services,
            our platform brings multiple recharge options together.
            Simplify everyday transactions and create more opportunities
            to grow your local business.
          </p>

          <a href="#start-business" class="pr-btn">
            Explore Business Opportunities →
          </a>
        </div>

        <div class="pr-intro-visual">
          <div class="pr-intro-card">
            <h3>One Platform, Multiple Recharges</h3>
            <p>
              Make everyday recharge services more accessible through
              a convenient digital platform.
            </p>

            <div class="pr-feature-line">
              <span class="pr-check">✓</span>
              Prepaid Mobile Recharge
            </div>

            <div class="pr-feature-line">
              <span class="pr-check">✓</span>
              DTH Recharge Services
            </div>

            <div class="pr-feature-line">
              <span class="pr-check">✓</span>
              Data Card Recharge
            </div>

            <div class="pr-feature-line">
              <span class="pr-check">✓</span>
              Multiple Digital Services
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= RECHARGE SERVICES ================= -->

  <section class="pr-section pr-section-soft" id="recharge-services">
    <div class="container">

      <div class="pr-heading">
        <span class="pr-eyebrow">Our Recharge Solutions</span>
        <h2>
          Multi Recharge App for
          <span>Your Business</span>
        </h2>
        <p>
          Offer essential recharge services to your customers through
          a simple and convenient digital platform.
        </p>
      </div>

      <div class="pr-service-grid">

        <div class="pr-card">
          <div class="pr-card-icon">M</div>
          <h3>Mobile Recharge</h3>
          <p>
            Help customers recharge their prepaid mobile connections
            conveniently. Provide a quick and accessible recharge
            experience from your local shop.
          </p>
        </div>

        <div class="pr-card">
          <div class="pr-card-icon">D</div>
          <h3>DTH Recharge</h3>
          <p>
            Make television recharge services available at your store.
            Help customers recharge their DTH connections through
            a convenient digital process.
          </p>
        </div>

        <div class="pr-card">
          <div class="pr-card-icon">4G</div>
          <h3>Data Card Recharge</h3>
          <p>
            Extend your service offerings with data card recharge
            facilities and help customers access their preferred
            data services conveniently.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= APP & COMMISSION ================= -->

  <section class="pr-section">
    <div class="container">

      <div class="pr-heading">
        <span class="pr-eyebrow">Business Opportunities</span>
        <h2>
          A Smarter Way to Run Your
          <span>Recharge Business</span>
        </h2>
        <p>
          Bring recharge services together and create a convenient
          experience for your customers.
        </p>
      </div>

      <div class="pr-feature-grid">

        <div class="pr-feature-box">
          <div class="pr-card-icon">01</div>
          <h3>Recharge Retailer App</h3>
          <p>
            Digital Money Global offers a convenient recharge platform
            designed to simplify everyday transactions. Retailers can
            access supported prepaid services, including mobile, DTH
            and data card recharges, from one place. Make recharge
            services easier to offer and more accessible to customers.
          </p>
        </div>

        <div class="pr-feature-box">
          <div class="pr-card-icon">02</div>
          <h3>Multi Recharge App with Commission</h3>
          <p>
            Manage multiple recharge services through one platform.
            Serve customers with different recharge requirements and
            explore earning opportunities on eligible transactions.
            Applicable commissions and terms depend on the service
            and prevailing business arrangements.
          </p>
        </div>

        <div class="pr-feature-box">
          <div class="pr-card-icon">03</div>
          <h3>Transparent Commission Structure</h3>
          <p>
            Build your recharge business with a clear understanding
            of applicable transaction commissions. Digital Money Global
            aims to support retailers with transparent business
            information and a reliable service experience.
          </p>
        </div>

        <div class="pr-feature-box">
          <div class="pr-card-icon">04</div>
          <h3>All-in-One Recharge Distributor</h3>
          <p>
            Expand beyond mobile recharges with additional digital
            services such as domestic money transfers, Aadhaar-enabled
            payment services, travel bookings and other supported
            business solutions.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= RETAILER BENEFITS ================= -->

  <section class="pr-section pr-section-soft">
    <div class="container">

      <div class="pr-heading">
        <span class="pr-eyebrow">Benefits for Retailers</span>
        <h2>
          Why Local Shop Owners Should
          <span>Offer Recharge Services</span>
        </h2>
        <p>
          Add essential digital services to your shop and create
          more opportunities to connect with customers.
        </p>
      </div>

      <div class="pr-benefits-grid">

        <div class="pr-benefit">
          <div class="pr-card-icon">01</div>
          <div>
            <h3>Increased Footfall</h3>
            <p>
              Attract more customers by offering frequently needed
              mobile and DTH recharge services at your shop.
            </p>
          </div>
        </div>

        <div class="pr-benefit">
          <div class="pr-card-icon">02</div>
          <div>
            <h3>Additional Revenue Opportunity</h3>
            <p>
              Explore an additional business opportunity through
              applicable commissions on eligible transactions.
            </p>
          </div>
        </div>

        <div class="pr-benefit">
          <div class="pr-card-icon">03</div>
          <div>
            <h3>Customer Loyalty</h3>
            <p>
              Offer useful everyday services and build stronger
              relationships with your regular customers.
            </p>
          </div>
        </div>

        <div class="pr-benefit">
          <div class="pr-card-icon">04</div>
          <div>
            <h3>Ease of Use</h3>
            <p>
              Use a convenient digital platform to manage supported
              recharge services with a simple workflow.
            </p>
          </div>
        </div>

        <div class="pr-benefit">
          <div class="pr-card-icon">05</div>
          <div>
            <h3>Business Flexibility</h3>
            <p>
              Manage your shop and recharge services according to
              your business requirements and availability.
            </p>
          </div>
        </div>

        <div class="pr-benefit">
          <div class="pr-card-icon">06</div>
          <div>
            <h3>Multiple Service Options</h3>
            <p>
              Explore additional supported services and offer
              customers more reasons to visit your shop.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= FRANCHISE ================= -->

  <section class="pr-section">
    <div class="container">

      <div class="pr-franchise">
        <div class="pr-franchise-content">
          <span class="pr-eyebrow" style="color:#fff;">
            Take Your Business Further
          </span>

          <h2>
            Explore Mobile Recharge Franchise Opportunities
          </h2>

          <p>
            Take the next step in your recharge business journey with
            Digital Money Global. Explore partnership opportunities,
            access supported digital services and build your business
            with the help of an established service network.
          </p>

          <a href="#start-business" class="pr-btn">
            Explore Partnership →
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= HOW TO START ================= -->

  <section class="pr-section pr-section-soft" id="start-business">
    <div class="container">

      <div class="pr-heading">
        <span class="pr-eyebrow">Start Your Journey</span>
        <h2>
          How to Start a
          <span>Recharge Business</span>
        </h2>
        <p>
          Get started with digital recharge services and explore
          business opportunities with Digital Money Global.
        </p>
      </div>

      <div class="pr-steps">

        <div class="pr-step">
          <div class="pr-step-number">01</div>
          <h3>Explore Retailer Opportunities</h3>
          <p>
            Learn about the available recharge services and retailer
            business options offered by Digital Money Global.
          </p>
        </div>

        <div class="pr-step">
          <div class="pr-step-number">02</div>
          <h3>Connect with Our Team</h3>
          <p>
            Contact the team to understand the registration process,
            eligibility requirements and applicable business terms.
          </p>
        </div>

        <div class="pr-step">
          <div class="pr-step-number">03</div>
          <h3>Complete Registration</h3>
          <p>
            Complete the required registration and verification
            formalities as per the applicable process.
          </p>
        </div>

        <div class="pr-step">
          <div class="pr-step-number">04</div>
          <h3>Access Recharge Services</h3>
          <p>
            After approval and activation, access the supported
            recharge services available on your platform.
          </p>
        </div>

        <div class="pr-step">
          <div class="pr-step-number">05</div>
          <h3>Serve Your Customers</h3>
          <p>
            Start offering eligible mobile, DTH and data card
            recharge services to customers at your shop.
          </p>
        </div>

        <div class="pr-step">
          <div class="pr-step-number">06</div>
          <h3>Grow Your Business</h3>
          <p>
            Build customer relationships, explore additional
            services and grow your local digital service business.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= OPPORTUNITIES ================= -->

  <section class="pr-section">
    <div class="container">

      <div class="pr-heading">
        <span class="pr-eyebrow">Grow with Us</span>
        <h2>
          More Opportunities with
          <span>Digital Money Global</span>
        </h2>
        <p>
          Discover digital business solutions designed to help
          retailers expand their service offerings.
        </p>
      </div>

      <div class="pr-service-grid">

        <div class="pr-card">
          <div class="pr-card-icon">01</div>
          <h3>Join the Recharge Retailer Network</h3>
          <p>
            Explore retailer opportunities and offer supported
            recharge services to customers through a digital platform.
          </p>
        </div>

        <div class="pr-card">
          <div class="pr-card-icon">02</div>
          <h3>Explore Multi Recharge Services</h3>
          <p>
            Access multiple supported recharge categories and
            make your shop a convenient destination for customers.
          </p>
        </div>

        <div class="pr-card">
          <div class="pr-card-icon">03</div>
          <h3>Become a Business Partner</h3>
          <p>
            Explore distributor and franchise partnership options
            and discover opportunities to expand your business network.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= FINAL CTA ================= -->

  <section class="pr-final-cta">
    <div class="container">

      <span class="pr-eyebrow">Start Today</span>

      <h2>
        Transform Your Local Shop into a
        <span>Digital Recharge Hub</span>
      </h2>

      <p>
        Offer essential prepaid recharge services, serve more customers
        and explore new business opportunities with Digital Money Global.
        Take the first step towards building your digital service business.
      </p>

      <div class="pr-buttons" style="justify-content:center;">
        <a href="products-services.php" class="pr-btn">
          Explore Our Services →
        </a>
        <a href="#start-business" class="pr-btn pr-btn-outline">
          Get Started
        </a>
      </div>

    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
