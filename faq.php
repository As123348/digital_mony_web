
<?php include 'header.php'; ?>

<style id="faq-page-css">

/* ==========================================================
   FAQ PAGE - FINDIBANKIT
   Distributor Style Hero | Responsive | Light Theme
   ========================================================== */

.faq{
  --o:#ff8a00;
  --f:#ff3d00;
  --g:linear-gradient(135deg,#ff9a00 0%,#ff5a00 55%,#ff3d00 100%);
  --cream:#fff3e6;
  --muted:#5d5650;
  --ease:cubic-bezier(.2,.8,.2,1);

  width:100%;
  max-width:100%;
  color:#202124;
  background:#fff;
  text-align:left;
  overflow-x:clip;
}

.faq *,
.faq *::before,
.faq *::after{
  box-sizing:border-box;
}

.faq h1,
.faq h2,
.faq h3,
.faq p{
  margin-top:0;
}

.faq a{
  color:inherit;
  text-decoration:none;
}

.faq svg{
  display:block;
  max-width:100%;
}

.faq :focus-visible{
  outline:3px solid var(--o);
  outline-offset:3px;
}

/* COMMON CONTAINER */

.faq-wrap{
  width:min(1180px,100% - 32px);
  margin-inline:auto;
}

/* ==========================================================
   FAQ HERO - DISTRIBUTOR PAGE STYLE
   ========================================================== */

.faq .dist-hero{
  position:relative;
  width:100%;
  overflow:hidden;
  background:linear-gradient(
    160deg,
    #fff 0%,
    #fff3e6 58%,
    #ffe2c7 100%
  );
}

.faq .dist-hero::before,
.faq .dist-hero::after{
  content:"";
  position:absolute;
  border-radius:50%;
  pointer-events:none;
  filter:blur(85px);
}

.faq .dist-hero::before{
  width:400px;
  height:400px;
  right:-100px;
  top:-140px;
  background:#ff9a00;
  opacity:.18;
}

.faq .dist-hero::after{
  width:300px;
  height:300px;
  left:-100px;
  bottom:-150px;
  background:#ff5a00;
  opacity:.12;
}

/* HERO GRID */

.faq .dist-hero .dist-wrap{
  position:relative;
  z-index:1;
  width:min(1180px,100% - 32px);
  max-width:1180px;
  margin-inline:auto;
  padding-block:clamp(38px,6vw,76px);

  display:grid;
  grid-template-columns:1.05fr .95fr;
  align-items:center;
  gap:clamp(25px,5vw,60px);
}

/* LEFT CONTENT */

.faq .dist-hero .dist-hero-content{
  position:relative;
  z-index:3;
  display:block;
  width:100%;
  min-width:0;
  text-align:left;
}

/* BREADCRUMB */

.faq .dist-hero .dist-crumbs{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  gap:8px;
  margin:0;
  padding:0;
  list-style:none;
  color:#5d5650;
  font-size:14px;
  font-weight:700;
}

.faq .dist-hero .dist-crumbs li{
  display:flex;
  align-items:center;
}

.faq .dist-hero .dist-crumbs li+li::before{
  content:"/";
  margin-right:8px;
  color:#aaa;
}

.faq .dist-hero .dist-crumbs a{
  color:#5d5650;
  text-decoration:none;
}

.faq .dist-hero .dist-crumbs a:hover{
  color:#ff5a00;
}

.faq .dist-hero .dist-crumbs [aria-current]{
  color:#ff3d00;
}

/* HEADING */

.faq .dist-hero .dist-hero-content h1{
  display:block;
  width:100%;
  max-width:100%;
  margin:20px 0 14px;
  padding:0;
  color:#111;
  font-size:clamp(34px,4.2vw,56px);
  font-weight:800;
  line-height:1.15;
  letter-spacing:-1.5px;
  text-align:left;
}

/* DESCRIPTION */

.faq .dist-hero .dist-lead{
  display:block;
  width:100%;
  max-width:560px;
  margin:0;
  padding:0;
  color:#4a443f;
  font-size:16px;
  font-weight:400;
  line-height:1.8;
  text-align:left;
}

/* BUTTON ROW */

.faq .dist-hero .dist-btn-row{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  justify-content:flex-start;
  gap:14px;
  width:100%;
  margin-top:26px;
}

/* BUTTONS */

.faq .dist-hero .dist-btn{
  position:relative;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  width:auto;
  min-width:0;
  min-height:48px;
  padding:10px 26px;
  border:2px solid #111;
  border-radius:999px;
  font-size:15px;
  font-weight:800;
  line-height:1.3;
  text-decoration:none;
  cursor:pointer;
  transition:transform .25s ease,box-shadow .25s ease;
}

.faq .dist-hero .dist-btn.primary{
  color:#fff;
  background:var(--g);
  box-shadow:4px 4px 0 #111;
}

.faq .dist-hero .dist-btn.primary:hover{
  color:#fff;
  transform:translate(-2px,-2px);
  box-shadow:7px 7px 0 #111;
}

.faq .dist-hero .dist-btn.dark{
  color:#111;
  background:#fff;
  box-shadow:4px 4px 0 #ff8a00;
}

.faq .dist-hero .dist-btn.dark:hover{
  color:#fff;
  background:#111;
  transform:translate(-2px,-2px);
}

.faq .dist-hero .dist-btn .dist-ic{
  display:block;
  width:22px;
  height:22px;
  flex:none;
  fill:none;
  stroke:currentColor;
  stroke-width:1.8;
  stroke-linecap:round;
  stroke-linejoin:round;
}

/* ==========================================================
   FAQ HERO ILLUSTRATION
   ========================================================== */

.faq-visual{
  position:relative;
  width:min(100%,440px);
  max-width:100%;
  aspect-ratio:1.15;
  margin-inline:auto;
  display:grid;
  place-items:center;
  min-width:0;
}

.faq-circle{
  position:absolute;
  width:82%;
  height:82%;
  border-radius:50%;
  border:2px dashed rgba(255,138,0,.45);
  background:radial-gradient(
    circle,
    #fff 0%,
    #fff3e6 65%,
    transparent 70%
  );
  animation:faqPulse 5s ease-in-out infinite;
}

.faq-main-card{
  position:relative;
  z-index:2;
  width:65%;
  padding:30px 20px;
  text-align:center;
  background:#fff;
  border:2px solid #111;
  border-radius:24px;
  box-shadow:7px 7px 0 #ff8a00;
  transform:rotate(-3deg);
  transition:transform .35s ease;
}

.faq-visual:hover .faq-main-card{
  transform:rotate(0) scale(1.04);
}

.faq-question-icon{
  width:75px;
  height:75px;
  display:grid;
  place-items:center;
  margin:0 auto 15px;
  border-radius:22px;
  background:var(--g);
  color:#fff;
  font-size:43px;
  font-weight:900;
}

.faq-main-card strong{
  display:block;
  margin:0;
  color:#111;
  font-size:25px;
  font-weight:800;
}

.faq-main-card p{
  margin:7px 0 0;
  color:#665b51;
  font-size:14px;
  line-height:1.5;
}

.faq-float{
  position:absolute;
  z-index:3;
  display:flex;
  align-items:center;
  gap:9px;
  padding:13px 17px;
  background:#fff;
  border:2px solid #111;
  border-radius:15px;
  box-shadow:4px 4px 0 #ff8a00;
  font-size:14px;
  font-weight:800;
  color:#252525;
  animation:faqFloat 4s ease-in-out infinite;
}

.faq-float span{
  color:#ff5a00;
  font-size:23px;
  font-weight:900;
}

.faq-float.f1{
  top:8%;
  left:0;
}

.faq-float.f2{
  top:25%;
  right:-2%;
  animation-delay:.5s;
}

.faq-float.f3{
  bottom:12%;
  left:2%;
  animation-delay:1s;
}

.faq-float.f4{
  bottom:5%;
  right:5%;
  animation-delay:1.5s;
}

@keyframes faqFloat{
  0%,100%{transform:translateY(0)}
  50%{transform:translateY(-9px)}
}

@keyframes faqPulse{
  0%,100%{transform:scale(1);opacity:.9}
  50%{transform:scale(1.04);opacity:.5}
}

/* ==========================================================
   FAQ CONTENT
   ========================================================== */

.faq-section{
  width:100%;
  padding:clamp(40px,6vw,75px) 0;
  background:#fff;
}

.faq-section.alt{
  background:#fff8f0;
}

/* SECTION HEADING */

.faq-heading{
  text-align:center;
  margin-bottom:38px;
}

.faq-eyebrow{
  display:inline-flex;
  align-items:center;
  gap:9px;
  color:var(--f);
  font-weight:800;
  margin-bottom:12px;
}

.faq-eyebrow:before{
  content:"";
  width:25px;
  height:3px;
  background:var(--g);
  border-radius:5px;
}

.faq-heading h2{
  margin-bottom:12px;
}

.faq-heading p{
  color:var(--muted);
  margin-bottom:0;
}

.faq-heading:after{
  content:"";
  display:block;
  width:65px;
  height:3px;
  margin:17px auto 0;
  border-radius:5px;
  background:var(--g);
}

/* FAQ GROUP */

.faq-group{
  width:100%;
  max-width:100%;
  margin:0 auto;
}

.faq-group-title{
  display:flex;
  align-items:center;
  gap:12px;
  margin:0 0 18px;
  color:var(--f);
  font-weight:800;
}

.faq-group-title:after{
  content:"";
  height:1px;
  flex:1;
  background:#f1d9c5;
}

.faq-list{
  display:grid;
  width:100%;
  gap:12px;
}

/* FAQ ITEM */

.faq-item{
  width:100%;
  background:#fff;
  border:1px solid #eae5df;
  border-radius:11px;
  overflow:hidden;
  box-shadow:0 3px 12px rgba(40,30,20,.035);
  transition:border-color .3s,box-shadow .3s,transform .3s;
}

.faq-item:hover{
  border-color:#ffb66f;
  box-shadow:0 7px 20px rgba(255,138,0,.09);
  transform:translateY(-1px);
}

.faq-question{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:15px;
  width:100%;
  padding:17px 19px;
  background:#fff;
  border:0;
  text-align:left;
  cursor:pointer;
  color:#292521;
  font:inherit;
  font-weight:750;
}

.faq-question:hover{
  color:#ed6900;
}

.faq-qleft{
  display:flex;
  align-items:flex-start;
  gap:12px;
  min-width:0;
}

.faq-qicon{
  width:25px;
  height:25px;
  display:grid;
  place-items:center;
  flex:none;
  border-radius:7px;
  background:var(--cream);
  color:var(--f);
  font-weight:900;
}

.faq-plus{
  width:28px;
  height:28px;
  display:grid;
  place-items:center;
  flex:none;
  background:#fff3e6;
  color:#ed6900;
  border-radius:50%;
  font-size:19px;
  transition:transform .3s,background .3s,color .3s;
}

.faq-item.active{
  border-color:#ffad61;
  box-shadow:0 6px 22px rgba(255,138,0,.10);
}

.faq-item.active .faq-question{
  background:#fffaf5;
  color:#ed6900;
}

.faq-item.active .faq-plus{
  background:var(--g);
  color:#fff;
  transform:rotate(45deg);
}

/* ANSWERS */

.faq-answer{
  display:grid;
  grid-template-rows:0fr;
  transition:grid-template-rows .35s var(--ease);
}

.faq-item.active .faq-answer{
  grid-template-rows:1fr;
}

.faq-answer-inner{
  overflow:hidden;
  min-height:0;
}

.faq-answer-content{
  padding:4px 20px 20px 56px;
  color:#55504b;
  line-height:1.8;
}

.faq-answer-content p{
  margin:0 0 12px;
}

.faq-answer-content p:last-child{
  margin-bottom:0;
}

.faq-answer-content ul,
.faq-answer-content ol{
  padding-left:20px;
  margin:10px 0 14px;
}

.faq-answer-content ul{
  list-style:disc;
}

.faq-answer-content ol{
  list-style:decimal;
}

.faq-answer-content li{
  margin:5px 0;
}

.faq-answer-content a{
  color:#ed6900;
  text-decoration:underline;
  overflow-wrap:anywhere;
}

.faq-answer-content strong{
  color:#292521;
}

.faq-list-gap{
  margin-top:55px;
}

/* ==========================================================
   BOTTOM CTA
   ========================================================== */

.faq-bottom{
  position:relative;
  width:100%;
  overflow:hidden;
  padding:45px 0;
  text-align:center;
  color:#fff;
  background:var(--g);
}

.faq-bottom h2{
  color:#fff;
  margin-bottom:10px;
}

.faq-bottom p{
  color:#fff;
  margin-bottom:20px;
}

.faq-bottom a{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding:12px 26px;
  border:2px solid #fff;
  border-radius:50px;
  background:#fff;
  color:#e95a00;
  font-weight:800;
  transition:.3s;
}

.faq-bottom a:hover{
  background:#171717;
  color:#fff;
  transform:translateY(-3px);
}

/* ==========================================================
   RESPONSIVE
   ========================================================== */

@media(max-width:899px){

  .faq .dist-hero .dist-wrap{
    grid-template-columns:1fr 1fr;
    gap:24px;
  }

  .faq-visual{
    width:100%;
  }

}

@media(max-width:767px){

  .faq-wrap{
    width:calc(100% - 30px);
  }

  .faq .dist-hero .dist-wrap{
    grid-template-columns:1fr;
    gap:20px;
    padding-block:38px;
  }

  .faq .dist-hero .dist-hero-content{
    order:1;
  }

  .faq .dist-hero .faq-visual{
    order:2;
    width:min(100%,350px);
    margin:5px auto 0;
  }

  .faq .dist-hero .dist-hero-content h1{
    font-size:36px;
    line-height:1.2;
  }

  .faq .dist-hero .dist-lead{
    font-size:15px;
  }

  .faq .dist-hero .faq-main-card{
    width:62%;
    padding:22px 12px;
  }

  .faq .dist-hero .faq-main-card strong{
    font-size:20px;
  }

  .faq .dist-hero .faq-question-icon{
    width:60px;
    height:60px;
    font-size:35px;
  }

  .faq .dist-hero .faq-float{
    padding:9px 11px;
    font-size:12px;
  }

  .faq .dist-hero .faq-float span{
    font-size:19px;
  }

  .faq-section{
    padding:38px 0;
  }

  .faq-heading{
    margin-bottom:28px;
  }

  .faq-question{
    padding:14px 12px;
    gap:9px;
  }

  .faq-qleft{
    gap:9px;
  }

  .faq-answer-content{
    padding:5px 14px 17px 45px;
  }

  .faq-list-gap{
    margin-top:38px;
  }

  .faq-bottom{
    padding:35px 0;
  }

}

@media(max-width:380px){

  .faq .dist-hero .dist-wrap{
    width:calc(100% - 24px);
  }

  .faq .dist-hero .dist-hero-content h1{
    font-size:32px;
  }

  .faq .dist-hero .dist-btn-row{
    flex-direction:column;
    align-items:stretch;
  }

  .faq .dist-hero .dist-btn{
    width:100%;
  }

  .faq .dist-hero .faq-float{
    padding:7px 9px;
    font-size:11px;
  }

  .faq-question{
    padding:12px 9px;
  }

  .faq-qicon{
    width:22px;
    height:22px;
  }

  .faq-answer-content{
    padding-left:38px;
  }

}

/* REDUCED MOTION */

@media(prefers-reduced-motion:reduce){

  .faq *,
  .faq *::before,
  .faq *::after{
    animation:none!important;
    transition:none!important;
  }

}

</style>


<main class="faq" id="main">

<!-- =====================================================
     FAQ HERO
     ===================================================== -->

<section class="dist-hero" aria-labelledby="faq-title">

  <div class="dist-wrap">

    <!-- LEFT CONTENT -->

    <div class="dist-hero-content">

      <nav aria-label="Breadcrumb">

        <ol class="dist-crumbs">

          <li>
            <a href="index.php">Home</a>
          </li>

          <li>
            <span aria-current="page">FAQ's</span>
          </li>

        </ol>

      </nav>

      <h1 id="faq-title">
        Frequently Asked Questions
      </h1>

      <p class="dist-lead">
        Have questions about FindiBANKIT? Find quick answers to common
        questions about our services, AEPS, money transfers, retailer
        onboarding and digital banking solutions.
      </p>

      <div class="dist-btn-row">

        <a href="#faq-content" class="dist-btn primary">
          Explore FAQs
        </a>

        <a href="tel:+919755162570" class="dist-btn dark">

          <svg class="dist-ic" aria-hidden="true" viewBox="0 0 24 24">
            <path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>
          </svg>

          Contact Us

        </a>

      </div>

    </div>


    <!-- RIGHT ILLUSTRATION -->

    <div class="faq-visual" aria-hidden="true">

      <div class="faq-circle"></div>

      <div class="faq-main-card">

        <div class="faq-question-icon">?</div>

        <strong>Got Questions?</strong>

        <p>We've Got Answers For You!</p>

      </div>

      <div class="faq-float f1">
        <span>?</span> Help Center
      </div>

      <div class="faq-float f2">
        <span>✓</span> Quick Answers
      </div>

      <div class="faq-float f3">
        <span>Q</span> Common Queries
      </div>

      <div class="faq-float f4">
        <span>✓</span> Support
      </div>

    </div>

  </div>

</section>


<!-- =====================================================
     FAQ CONTENT
     ===================================================== -->

<section class="faq-section" id="faq-content">

  <div class="faq-wrap">

    <div class="faq-heading">

      <span class="faq-eyebrow">HELP CENTER</span>

      <h2>Frequently Asked Questions</h2>

      <p>
        Find answers to common questions about our services and portal.
      </p>

    </div>


    <!-- GENERAL FAQ -->

    <div class="faq-group">

      <h3 class="faq-group-title">GENERAL FAQ'S</h3>

      <div class="faq-list">


        <article class="faq-item active">

          <button class="faq-question" aria-expanded="true" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              When will I receive the commission that I earn?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  The commission earned by you in any form will reflect
                  in your Agent Portal instantly.
                </p>

                <p>
                  You can check your wallet and commission details
                  through your Agent Portal.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What is a Wallet Balance?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Wallet balance is the balance that is shown on the portal
                  when you log in to your Agent Portal. The wallet is
                  reloadable and there are three different ways to add
                  money to your Digital Money Global wallet like Cash in
                  Bank, CDM, NEFT/RTGS/IMPS and Power Pay.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How can I reach out to the customer support service of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  You can reach out to the customer support service
                  of Digital Money Global in two ways:
                </p>

                <ul>
                  <li>Mobile Number: 6142000002</li>
                  <li>Email ID: support@bankit.in</li>
                </ul>

                <p>
                  For any complaint or support about Micro ATM Device,
                  reach out at:
                </p>

                <ul>
                  <li>Mobile Number: 18004192229</li>
                  <li>Email ID: support@bankit.in</li>
                </ul>

                <p>
                  For any complaint or support about Mini ATM Device,
                  reach out at:
                </p>

                <ul>
                  <li>Mobile Number: Please refer to the official support contact.</li>
                  <li>Email ID: support@bankit.in</li>
                </ul>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How can I learn to use the services that Digital Money Global offers?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Digital Money Global has made tutorial videos for
                  your convenience. You can check all the videos on
                  the official YouTube channel. Below are some of
                  the services covered in tutorial videos:
                </p>

                <ul>
                  <li>Domestic Money Transfer (DMT)</li>
                  <li>Aadhaar Enabled Payment System (AePS)</li>
                  <li>How to install Mantra Device</li>
                  <li>How to install Morpho Device</li>
                  <li>Mini ATM</li>
                  <li>Prepaid Recharge</li>
                  <li>Bharat Bill Payment System (BBPS)</li>
                  <li>Prepaid Cards</li>
                  <li>Wallet Balance</li>
                </ul>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Can I transfer the commission from my Digital Money Global wallet to my bank account?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Yes, you can transfer the commission from your
                  Digital Money Global wallet to your Bank Account.
                  Moreover, you can use the commission earned on
                  your next transaction.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How can I start the services from my shop that Digital Money Global offers?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  To start the services from your shop, follow these steps:
                </p>

                <ol>
                  <li>Visit the official website of Digital Money Global.</li>
                  <li>Click on the "Sign Up" option.</li>
                  <li>Fill in all the details and click on the "Register" button.</li>
                  <li>Verify your number by entering the OTP sent to your registered mobile number.</li>
                  <li>Choose a suitable plan and make the online payment.</li>
                  <li>After making the payment, you will receive a call or email from the team.</li>
                  <li>Complete your KYC process.</li>
                  <li>After KYC completion, your Agent ID and password will be sent to your registered email address.</li>
                </ol>

              </div>
            </div>
          </div>

        </article>

      </div>

    </div>


    <!-- SERVICES FAQ -->

    <div class="faq-group faq-list-gap">

      <h3 class="faq-group-title">SERVICES FAQ'S</h3>

      <div class="faq-list">


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              AePS transaction has failed, however amount has been debited, what should I do?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  If a transaction fails, the customer's money will be
                  reversed into their account within 2-4 working days.
                  You can call customer care or check the mini statement
                  to check the reversal.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What does the "Invalid agent/CSR code" error mean, while doing an AePS transaction?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  "Invalid agent/CSR code" error occurs when a customer's
                  Aadhaar number is not responding to the associated fingerprint.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What does "No Checking Account" error mean, while doing an AePS transaction?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  "No Checking Account" error occurs when a customer's
                  Aadhaar number is not linked to the customer's bank account.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What services can I offer to the customers using Mini ATM Service?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Mini ATM acts as a conventional ATM but with more convenience.
                  You can provide:
                </p>

                <ul>
                  <li>Cash Withdrawal</li>
                  <li>Balance Enquiry</li>
                  <li>Mini Statement</li>
                </ul>

                <p>
                  For more details, please visit our Mini ATM product page.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              The Mini ATM transaction has timed out, but the amount is debited from the customer's account. What to do?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  If the Mini ATM transaction has timed out but the
                  amount is debited, it will be reversed to the customer's
                  account within one week. In case of delay beyond that,
                  the retailer can call customer care to register the complaint.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What customer details are required for electricity bill payment?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  You will need the following customer details for
                  electricity bill payment:
                </p>

                <ul>
                  <li>Customer Mobile Number</li>
                  <li>Bill Name / Location</li>
                  <li>Consumer Number</li>
                </ul>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Electricity bill payment is successful but amount is not updated, what can be done?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  If the payment is successful, please wait for 24
                  working hours for the payment to reflect in the
                  provider's account. If it isn't updated in 24 hours,
                  please raise a complaint through the Agent Portal.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Electricity bill payment has failed, but amount has been debited from my wallet. What can be done?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  If a bill payment has failed but the amount has
                  been debited from your main wallet, the amount
                  will be reversed back in 24 working hours.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How much money can be withdrawn using AePS Service?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  You can withdraw up to 10,000 in one transaction
                  using AePS. The withdrawal limit for a day/month
                  varies from bank to bank. BANKIT also has a limit
                  of adding up to 15 bank accounts for the settlement
                  service for AePS. You can make one transaction for
                  a single person in 30 minutes. If you want to make
                  another transaction for the same person, you can
                  make it after 30 minutes.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What are Prepaid Cards used for?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Prepaid Cards can be used for anything. Prepaid Cards
                  act like debit cards, but you need to load the cards
                  beforehand. You can make payments offline or online
                  and shop with Prepaid Cards. You can also withdraw
                  cash with Prepaid Cards where permitted.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How can I help my customers with Digital Money Global Prepaid Cards?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  You can help your customers with the Prepaid Card
                  by activating their prepaid cards and reloading
                  the cards whenever needed. The spending limit varies
                  with minimum KYC and full KYC as per applicable terms.
                </p>

                <p>
                  Check the current fee structure from the official portal
                  before publishing.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What are the Prepaid Cards that are offered by Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Prepaid Cards that Digital Money Global offers
                  are an alternative to cash. One can use them to
                  make payments instead of paying with cash.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Do I get a commission on using the Bharat Bill Payment Service of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Yes, Digital Money Global offers a definite amount
                  of commission to its Agents for using the BBPS Service.
                  However, the commission offered may vary.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What are the different types of bills that I can pay for my customers?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  With the help of Bharat Bill Payment Service,
                  you can pay the following bills for your customers:
                </p>

                <ul>
                  <li>Electricity</li>
                  <li>Water</li>
                  <li>Gas</li>
                  <li>Mobile Postpaid</li>
                  <li>DTH</li>
                  <li>Landline Postpaid</li>
                  <li>Broadband</li>
                  <li>Credit Card</li>
                  <li>LIC Premium</li>
                </ul>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Do I get a commission on using the Prepaid Recharge Service of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Commission details for prepaid recharge services
                  depend on the applicable operator and service terms.
                  Please check the Agent Portal for the current
                  commission details.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What are the multiple recharges that can be done from Digital Money Global Portal and Agent App?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  You can check the available mobile, DTH and other
                  recharge services through the Agent Portal and Agent App.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What is the rate of Mini ATM Device of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Please contact the official sales or support team
                  for the latest Mini ATM device price.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Do I get a commission on using the Mini ATM Service of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Commission details depend on the applicable service
                  terms. Please check the Agent Portal for current
                  commission rates.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              How much money can I transfer through DMT Service in a day?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Daily money transfer limits depend on applicable
                  banking and service guidelines. Please check the
                  Agent Portal for your current transaction limits.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              At how much rate am I eligible to use the DMT Service of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Applicable DMT charges depend on the transaction
                  amount and current service tariff. Please check
                  the Agent Portal for the latest charges.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Can DMT Service be used on public holidays and after bank hours?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Availability depends on the bank and service network.
                  Please check the Agent Portal for current service availability.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              My money transfer transaction is in progress. What should I do?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Please wait for the transaction status to update.
                  Avoid repeating the transaction until the previous
                  transaction status is confirmed. Contact customer
                  support if the issue persists.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What services can I offer to the customers using AePS?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  AePS services include cash withdrawal, balance
                  enquiry and mini statement, subject to bank
                  and service availability.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What card can I use with Mini ATM device of Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Supported debit cards depend on the device and
                  enabled payment network. Please check device
                  compatibility with the support team.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              Which biometric devices can I use with Digital Money Global?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  Compatible biometric devices depend on the supported
                  service and portal configuration. Please confirm the
                  currently supported devices with the support team.
                </p>

              </div>
            </div>
          </div>

        </article>


        <article class="faq-item">

          <button class="faq-question" aria-expanded="false" type="button">

            <span class="faq-qleft">
              <span class="faq-qicon">?</span>
              What commission does Digital Money Global offer on AePS Service?
            </span>

            <span class="faq-plus">+</span>

          </button>

          <div class="faq-answer">
            <div class="faq-answer-inner">
              <div class="faq-answer-content">

                <p>
                  AePS commission depends on the applicable transaction
                  slab and service terms. Please check the Agent Portal
                  for current commission details.
                </p>

              </div>
            </div>
          </div>

        </article>


      </div>

    </div>

  </div>

</section>


<!-- =====================================================
     BOTTOM CTA
     ===================================================== -->

<section class="faq-bottom">

  <div class="faq-wrap">

    <h2>Still Have Questions?</h2>

    <p>
      Our team is here to help you with your queries and support.
    </p>

    <a href="tel:+919755162570">
      Call Now
    </a>

  </div>

</section>

</main>


<!-- =====================================================
     FAQ JAVASCRIPT
     ===================================================== -->

<script id="faq-page-js">

(function(){

  "use strict";

  var root = document.querySelector(".faq");

  if(!root) return;

  var items = root.querySelectorAll(".faq-item");

  items.forEach(function(item){

    var btn = item.querySelector(".faq-question");

    if(!btn) return;

    btn.addEventListener("click",function(){

      var isOpen = item.classList.contains("active");

      items.forEach(function(other){

        other.classList.remove("active");

        var otherBtn = other.querySelector(".faq-question");

        if(otherBtn){
          otherBtn.setAttribute("aria-expanded","false");
        }

      });

      if(!isOpen){

        item.classList.add("active");

        btn.setAttribute("aria-expanded","true");

      }

    });

  });

})();

</script>

<?php include 'footer.php'; ?>
