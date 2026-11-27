<?php
include('header.php');
?>
<link rel="stylesheet" href="css/dmt.css" />
<!-- ================= SVG ICON SPRITE ================= -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></symbol>
  <symbol id="i-rupee" viewBox="0 0 24 24"><path d="M7 5h10M7 9.5h10M10 5c5 0 6 6 0 6H7l7 8"/></symbol>
  <symbol id="i-thumb" viewBox="0 0 24 24"><path d="M7 11v9H4v-9h3zM7 11l4-8c1.6 0 2.6 1.2 2.1 3L12 10h6.2a2 2 0 012 2.3l-1 6A2 2 0 0117.2 20H7"/></symbol>
  <symbol id="i-badge" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></symbol>
  <symbol id="i-store" viewBox="0 0 24 24"><path d="M3 9l2-5h14l2 5M3 9h18M3 9v11h18V9M9 20v-6h6v6"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></symbol>
  <symbol id="i-laptop" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="2"/><path d="M2 20h20"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></symbol>
  <symbol id="i-ext" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9.5v5l4.5-2.5z"/></symbol>
  <symbol id="i-wallet" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h13v4M3 7v11a2 2 0 002 2h15V9H5a2 2 0 01-2-2z"/><path d="M16 14.5h.01"/></symbol>
  <symbol id="i-bank" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol>
  <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 00-14-4L4 9M4 4v5h5M4 13a8 8 0 0014 4l2-2M20 20v-5h-5"/></symbol>
  <symbol id="i-userplus" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
  <symbol id="i-card" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></symbol>
  <symbol id="i-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="i-trend" viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></symbol>
  <symbol id="i-msg" viewBox="0 0 24 24"><path d="M4 5h16a1 1 0 011 1v10a1 1 0 01-1 1H9l-5 4V6a1 1 0 011-1z"/></symbol>
  <symbol id="i-id" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5 16c.5-1.8 5.5-1.8 6 0M14 10h5M14 14h4"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
</svg>

<main id="main">

  <!-- ================= HERO ================= -->
  <section class="dmt-hero" aria-labelledby="dmt-title">
    <div class="container wrap">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="crumbs">
            <li><a href="index.html#home">Home</a></li>
            <li><a href="index.html#services">Products &amp; Services</a></li>
            <li><span aria-current="page">Domestic Money Transfer</span></li>
          </ol>
        </nav>
        <h1 id="dmt-title">Domestic Money Transfer</h1>
        <p class="lead">Digital Mony Global’s Domestic Money Transfer service lets customers send money to any bank account across India, at any time, instantly, with reliability and convenience.</p>
        <div class="btn-row">
          <a href="index.html#partner" class="btn btn-primary">Become an agent</a>
          <a href="tel:+919755162570" class="btn btn-ghost"><svg class="ic" aria-hidden="true"><use href="#i-call"/></svg>+91 97551 62570</a>
        </div>
        <ul class="hero-facts">
          <li><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg>Open 24/7</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>Bank and public holidays too</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-bank"/></svg>NEFT / IMPS banks</li>
        </ul>
      </div>

      <div class="stage" aria-hidden="true">
        <span class="coin c1">₹</span>
        <span class="coin c2">₹</span>
        <div class="receipt">
          <div class="rc-top"><span class="rc-dot"></span>Transfer successful</div>
          <div class="rc-amt">₹ 25,000</div>
          <div class="route">
            <span class="node"><svg class="ic" aria-hidden="true"><use href="#i-wallet"/></svg></span>
            <span class="line"></span>
            <span class="pkt">₹</span>
            <span class="node to"><svg class="ic" aria-hidden="true"><use href="#i-bank"/></svg></span>
          </div>
          <dl class="rc-rows">
            <div><dt>From</dt><dd>Retailer wallet</dd></div>
            <div><dt>To</dt><dd>Any bank account in India</dd></div>
            <div><dt>Mode</dt><dd>IMPS / NEFT</dd></div>
            <div><dt>Credit</dt><dd>Instant</dd></div>
          </dl>
          <div class="rc-sms"><svg class="ic" aria-hidden="true"><use href="#i-msg"/></svg>Confirmation message sent to the sender</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= INTRO + CHARACTERISTICS ================= -->
  <section class="dmt-sec" aria-labelledby="intro-title">
    <div class="container intro-grid">
      <div class="rv">
        <h2 id="intro-title">Domestic Money Transfer Service
          <span class="sub">Remittance Online</span></h2>
        <div class="prose">
          <p>The Domestic Money Transfer service allows money transfers to any bank account in India without visiting a bank. Domestic Money Transfer (DMT) is a service that has been adopted as a requirement in the digital age for the growing financial and banking needs of people.</p>
          <p>Through Domestic Money Transfer, money can be sent to any NEFT/IMPS-supported bank all over India. DMT is a fast, safe and simple way to move money, wherever the receiver’s account is.</p>
        </div>
      </div>

      <div class="chars rv">
        <h3>Characteristics of Domestic Money Transfer</h3>
        <ul>
          <li><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg>Instant Money Transfer</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg>Safe and Secure</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-rupee"/></svg>Cost-Effective</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-thumb"/></svg>Convenient</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-badge"/></svg>Reliable</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg>Available 24/7</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>Available on Bank and Public Holidays</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ================= BUSINESS CORRESPONDENTS ================= -->
  <section class="dmt-sec cream" aria-labelledby="bc-title">
    <div class="container bc-grid">
      <div class="sticky rv">
        <h2 id="bc-title">Business Correspondents (Agents/Retailers)</h2>
        <div class="earn"><strong>₹50,000</strong><span>possible monthly earning<br>as a money transfer agent</span></div>
      </div>
      <ul class="rows">
        <li class="row-item rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg></span><p>Business correspondents who are called Agents/ Retailers, work with a FinTech company and provide the domestic money transfer service to the people of their areas.</p></li>
        <li class="row-item rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-store"/></svg></span><p>You can become an Agent with Digital Mony Global and start a money transfer business in your area.</p></li>
        <li class="row-item rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-trend"/></svg></span><p>After becoming an Agent with Digital Mony Global, you will be eligible for an online money transfer in India and can earn up to <b>Rs.50,000 per month.</b></p></li>
      </ul>
    </div>
  </section>

  <!-- ================= ONLINE MONEY TRANSFER SERVICES ================= -->
  <section class="dmt-sec ink" aria-labelledby="oms-title">
    <div class="container">
      <div class="two-col-text rv" style="margin-bottom:clamp(26px,4vw,44px)">
        <h2 id="oms-title">Online Money Transfer Services</h2>
        <p style="color:var(--muted)">Digital Mony Global provides DMT services to fulfil the money transfer needs of the underbanked, unbanked, and migrant population of India through its widespread network of Agents. Digital Mony Global gives ease and convenience to the end customers as well as its Agents.</p>
      </div>
      <div class="tiles">
        <article class="tile rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg></span><p>The cash is sent to the bank instantly through online money remittance and a confirmation message is sent to the sender immediately.</p></article>
        <article class="tile rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg></span><p>Digital Mony Global’s DMT service is available 24/7 and on public holidays as well.</p></article>
        <article class="tile rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-bank"/></svg></span><p>This service is available at all the branches of a customer’s bank.</p></article>
        <article class="tile rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield"/></svg></span><p>All the transactions made are safe and secure as a receipt is also made handy on the Digital Mony Global’s money transfer portal.</p></article>
      </div>
      <p class="quote-line rv">The Agents of Digital Mony Global are present in every nook and corner of the country.</p>
    </div>
  </section>

  <!-- ================= PORTAL + APP ================= -->
  <section class="dmt-sec cream" aria-label="Money transfer portal and app">
    <div class="container duo">
      <article class="panel-card light rv">
        <div class="top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-laptop"/></svg></span><h2>Money Transfer Portal</h2></div>
        <p class="muted">DMT is one of the 100+ services available in the Digital Mony Global Portal using a Single Wallet.</p>
        <ul class="tick-list">
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>Establish a business of money transfer using the Digital Mony Global Agent Portal and become a money transfer agent with Digital Mony Global.</span></li>
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>With the help of the easy-to-use Digital Mony Global money transfer portal, you can turn your shop into a money transfer shop.</span></li>
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>Help your customers with domestic remittance, check your business activities and manage your activities with this personalized DMT money transfer portal.</span></li>
        </ul>
      </article>

      <article class="panel-card hot rv">
        <div class="top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg></span><h2>Money Transfer App</h2></div>
        <p>Digital Mony Global Agent App is the most convenient and easy-to-understand money transfer business app in India that lets you transfer money in a hassle-free manner.</p>
        <ul class="tick-list">
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>Carry your DMT business in your pocket with the best money transfer app in India.</span></li>
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>Digital Mony Global Agent App allows you to transfer money for your customers from anywhere.</span></li>
          <li><span class="tk"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></span><span>Register online through the Digital Mony Global Agent App and instantly start your journey as a Banker in your area.</span></li>
        </ul>
      </article>
    </div>
  </section>

  <!-- ================= BECOME AN AGENT: STEPS ================= -->
  <section class="dmt-sec" aria-labelledby="steps-title">
    <div class="container steps-grid">
      <div class="sticky rv">
        <h2 id="steps-title">Become a Digital Mony Global Agent in a Few Simple Steps</h2>
        <p class="muted" style="margin-top:14px">To become a money transfer agent with Digital Mony Global, complete the registration process in easy steps.</p>
        <div class="fee"><strong>Rs.350</strong><span>one-time registration fee, with DMT benefits for a lifetime</span></div>
      </div>
      <ol class="steps">
        <li class="rv"><div class="body"><h3>Sign up</h3><p>Complete a sign-up process by providing your mobile number, PAN Card details, and email address.</p></div></li>
        <li class="rv"><div class="body"><h3>Pay the registration fee</h3><p>Pay a one-time registration fee of Rs.350 only and enjoy the benefits of Digital Mony Global DMT Service for a lifetime.</p></div></li>
        <li class="rv"><div class="body"><h3>Complete KYC</h3><p>Complete a one-time KYC process by providing a photo of your PAN Card and Aadhaar.</p></div></li>
        <li class="rv"><div class="body"><h3>Get verified</h3><p>Digital Mony Global will verify your documents and then you will become an authorised Digital Mony Global Agent.</p></div></li>
        <li class="rv"><div class="body"><h3>Start earning</h3><p>Once you have registered, you will be able to use the Digital Mony Global service to send money to any bank account in India and increase your monthly income up to Rs. 50,000/- by earning an attractive commission on transferring money using the Domestic Money Transfer service of Digital Mony Global.</p></div></li>
      </ol>
    </div>
  </section>

  <!-- ================= BENEFITS ================= -->
  <section class="dmt-sec cream" aria-labelledby="ben-title">
    <div class="container">
      <div class="sec-head rv"><h2 id="ben-title">Benefits of Becoming Digital Mony Global’s DMT Agent</h2></div>
      <div class="bento">
        <article class="ben big rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-trend"/></svg></span><p>You can earn an attractive commission on every transaction you make.</p></article>
        <article class="ben wide rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-rupee"/></svg></span><p>Digital Mony Global’s DMT service is available at the most affordable charges, so it is cost-effective.</p></article>
        <article class="ben rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-card"/></svg></span><p>Digital Mony Global enables its Agents to accept all modes of payment from customers.</p></article>
        <article class="ben rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-bank"/></svg></span><p>You can help your customers in sending money to any Public Sector Undertakings or Private banks.</p></article>
        <article class="ben rv"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-refresh"/></svg></span><p>You get a very easy-to-use and reliable web portal through which you can transfer money, refund the money in case of any glitch, and attract more customers.</p></article>
      </div>
    </div>
  </section>

  <!-- ================= HOW TO USE ================= -->
  <section class="dmt-sec ink" aria-labelledby="use-title">
    <div class="container use-grid">
      <div class="rv">
        <h2 id="use-title">How To Use Digital Mony Global’s DMT Services?</h2>
        <p style="margin-top:14px;color:var(--muted)">Digital Mony Global provides two very incredibly easy ways to use its DMT services.</p>
      </div>
      <div class="links">
        <!-- Replace the # links below with your real portal, Play Store and YouTube URLs -->
        <a class="link-row rv" href="#" rel="noopener"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-laptop"/></svg></span><span class="txt"><b>You may log in to your Agent Web Portal</b><small>Agent Web Portal login</small></span><span class="go"><svg class="ic" aria-hidden="true" style="width:18px;height:18px"><use href="#i-ext"/></svg></span></a>
        <a class="link-row rv" href="#" rel="noopener"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg></span><span class="txt"><b>You can download the Digital Mony Global Agent App</b><small>Get it on Google Play</small></span><span class="go"><svg class="ic" aria-hidden="true" style="width:18px;height:18px"><use href="#i-ext"/></svg></span></a>
        <a class="link-row rv" href="#" rel="noopener"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-play"/></svg></span><span class="txt"><b>For a proper tutorial on how to use Digital Mony Global’s DMT services, watch the YouTube video</b><small>Watch on YouTube</small></span><span class="go"><svg class="ic" aria-hidden="true" style="width:18px;height:18px"><use href="#i-ext"/></svg></span></a>
      </div>
    </div>
  </section>

  <!-- ================= CLOSING STORY ================= -->
  <section class="dmt-sec cream" aria-label="More about Digital Mony Global DMT">
    <div class="container story">
      <div class="prose rv">
        <p>With Digital Mony Global’s reliable domestic money transfer service, you can make fast and convenient money transfers to any bank account in India for your customers. So, if you’re looking for a way to help your customers transfer money to any bank account in India, why not become an authorised Digital Mony Global Agent? The process is quick, easy, and secure!</p>
        <p>Helping your customers transfer money to any bank account in India is now easier than ever with Digital Mony Global. As an authorised Digital Mony Global Agent, you can pay a one-time registration fee to allow your customers to transfer money instantly and securely. All you need to do is pay a one-time registration fee and you’re good to go. To become an authorised Digital Mony Global Agent, you need to pay a one-time registration fee of Rs.350 only.</p>
        <p>Now you don’t need to visit long-distance Banks to make NEFT transfers and IMPS transfers. Digital Mony Global agents are here to help you with all money transfer services. Just visit the nearest Digital Mony Global agent and get it done with ease and convenience.</p>
        <p>Facing technical issues while using the money transfer app or needing assistance with online fund transfers, our agents have the expertise to address all your concerns. No more stressing over “online money transfer near me” searches – simply you just need to reach out to a Digital Mony Global agent at a Digital Mony Global store and get all your money transfer issues sorted.</p>
        <p>Need to send money for business purposes? We at Digital Mony Global recognize that every business is different and can provide tailored solutions to make your transactions run more smoothly. Everything from processing bulk payments to resolving all possible issues, our agents are committed to helping your business needs.</p>
        <p>Forget about all the problems involved in online money transfers; when Digital Mony Global agents are here at your side, be stress-free and relax with all your money-related problems.</p>
        <p>Never let worries about money transfers stop you. Reach out to a Digital Mony Global agent today and experience the difference. Transacting money is easy, convenient, and worry-free with Digital Mony Global.</p>
      </div>
      <aside class="rv">
        <h3>At a glance</h3>
        <ul class="tick-list" style="gap:14px">
          <li><svg class="ic" aria-hidden="true"><use href="#i-bolt"/></svg>Instant transfers to any NEFT/IMPS bank</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg>24/7, including public holidays</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-id"/></svg>One-time KYC with PAN and Aadhaar</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-rupee"/></svg>Rs.350 one-time registration</li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-trend"/></svg>Earn commission on every transfer</li>
        </ul>
        <a href="index.html#partner" class="btn btn-primary">Enroll now</a>
      </aside>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="cta-band" aria-labelledby="cta-title">
    <div class="container">
      <h2 id="cta-title">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and start offering money transfer from your own counter.</p>
      <div class="btn-row">
        <a href="index.html#partner" class="btn btn-primary">Enroll now</a>
        <a href="tel:+919755162570" class="btn btn-call"><svg class="ic" aria-hidden="true"><use href="#i-call"/></svg>Call now</a>
      </div>
    </div>
  </section>

</main>


<script src="js/dmt.js"></script>
<?php
include('footer.php');
?>