
<?php
include 'header.php';
?>

<link rel="stylesheet" href="css/aeps.css" />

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
  <symbol id="i-finger" viewBox="0 0 24 24"><path d="M12 11c0 3-.5 5.5-1.5 8M8 8.5A5 5 0 0117 11c0 2 0 4-.5 6M5.5 11A6.5 6.5 0 0112 4.5M9 13c0 2-.3 3.6-1 5M15 14c-.2 1.7-.5 3-1 4.2"/></symbol>
  <symbol id="i-out" viewBox="0 0 24 24"><path d="M12 15V3M7 8l5-5 5 5M4 21h16"/></symbol>
  <symbol id="i-in" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M4 21h16"/></symbol>
  <symbol id="i-doc" viewBox="0 0 24 24"><path d="M6 2h9l5 5v15H6zM14 2v6h6M9 13h6M9 17h6"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/></symbol>
</svg>

<main id="main" class="aeps-page">

  <!-- HERO -->
  <section class="aeps-hero" aria-labelledby="aeps-title">
    <div class="container aeps-wrap">

      <div class="aeps-hero-content">
        <nav aria-label="Breadcrumb">
          <ol class="aeps-crumbs">
            <li><a href="index.php#home">Home</a></li>
            <li><a href="index.php#services">Products &amp; Services</a></li>
            <li><span aria-current="page">AePS</span></li>
          </ol>
        </nav>

        <h1 id="aeps-title">AePS</h1>

        <p class="aeps-lead">Digital Mony Global’s AePS Service enables customers to avail themselves of hassle-free, secure and biometric authenticated services like cash withdrawal, cash deposit, balance enquiry and mini statement through their Aadhaar linked bank accounts.</p>

        <p class="aeps-commission">
          <svg class="aeps-ic" aria-hidden="true"><use href="#i-rupee"/></svg>
          <span>Now earn up to <b>Rs. 13 commission</b> on each Rs. 3000/- and above transactions (T&amp;C Applied*).</span>
        </p>

        <div class="aeps-btn-row">
          <a href="index.php#partner" class="aeps-btn aeps-btn-primary">Become an agent</a>
          <a href="tel:+919755162570" class="aeps-btn aeps-btn-ghost">
            <svg class="aeps-ic" aria-hidden="true"><use href="#i-call"/></svg>
            +91 97551 62570
          </a>
        </div>
      </div>

      <div class="aeps-phone-stage" aria-hidden="true">
        <div class="aeps-rate">
          <small>up to</small>
          <strong>₹13/-</strong>
          <span>commission</span>
        </div>

        <div class="aeps-phone">
          <div class="aeps-ph-top">
            <div>
              <b>AePS</b>
              <small>Aadhaar Enabled Payment System</small>
            </div>
            <span class="aeps-scan">
              <svg class="aeps-ic" aria-hidden="true"><use href="#i-finger"/></svg>
            </span>
          </div>

          <div class="aeps-svc-grid">
            <div><svg class="aeps-ic" aria-hidden="true"><use href="#i-out"/></svg>Cash Withdrawal</div>
            <div><svg class="aeps-ic" aria-hidden="true"><use href="#i-in"/></svg>Cash Deposit</div>
            <div><svg class="aeps-ic" aria-hidden="true"><use href="#i-doc"/></svg>Mini Statement</div>
            <div><svg class="aeps-ic" aria-hidden="true"><use href="#i-search"/></svg>Balance Enquiry</div>
          </div>

          <div class="aeps-ph-ok"><i></i>Biometric verified</div>
        </div>
      </div>
    </div>
  </section>

  <!-- INTRO + FULL FORM -->
  <section class="aeps-sec" aria-labelledby="intro-title">
    <div class="container aeps-intro-grid">
      <div class="aeps-rv">
        <h2 id="intro-title">Aadhaar Enabled Payment System</h2>
        <div class="aeps-prose" style="margin-top:24px">
          <p>Aadhaar Enabled Payment System (AEPS) is a secure and reliable payment mechanism developed by NPCI that enables customers to transact from their Bank account using an Aadhaar number and biometric authentication. AEPS is a government initiative that brings Aadhaar-based banking to everyone.</p>
        </div>
      </div>

      <div class="aeps-rv">
        <div class="aeps-fullform" role="img" aria-label="AEPS full form: Aadhaar Enabled Payment System">
          <div><em>A</em>Aadhaar</div>
          <div><em>E</em>Enabled</div>
          <div><em>P</em>Payment</div>
          <div><em>S</em>System</div>
        </div>
        <p class="aeps-ff-cap">AEPS Full Form: Aadhaar Enabled Payment System</p>
      </div>
    </div>
  </section>

  <!-- AEPS SERVICE -->
  <section class="aeps-sec aeps-cream" aria-labelledby="svc-title">
    <div class="container">
      <div class="aeps-sec-head aeps-rv">
        <h2 id="svc-title">AEPS Service</h2>
      </div>

      <div class="aeps-svc-cards">
        <article class="aeps-svc-card aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-clock"/></svg></span>
          <p>AEPS or Aadhaar Payment system is a payment mechanism that allows customers to perform basic banking transactions like cash withdrawals, balance inquiry, mini statements, and cash deposits using their Aadhaar number and biometric authentication. The service is available 24/7, making it convenient for users to transact anytime, anywhere.</p>
        </article>

        <article class="aeps-svc-card aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-store"/></svg></span>
          <p>Digital Mony Global as an AePS service provider company is available all over India at retail outlets and banking points, making banking services more accessible wherever you are.</p>
        </article>

        <article class="aeps-svc-card aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-shield"/></svg></span>
          <p>Your transactions are safe and secure with biometric authentication, ensuring peace of mind every time you use it.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- PORTAL -->
  <section class="aeps-sec" aria-labelledby="portal-title">
    <div class="container aeps-portal">
      <div class="aeps-hot aeps-rv">
        <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-laptop"/></svg></span>
        <h2 id="portal-title">Digital Mony Global AEPS Portal: Your Gateway to Seamless Transaction</h2>
      </div>

      <div class="aeps-txt aeps-prose aeps-rv">
        <p>Digital Mony Global has an AEPS online portal that enables users to access their accounts and perform transactions using their Aadhaar number and biometric authentication.</p>
        <p>Visit the Digital Mony Global AEPS portal and get all AEPS-related services in one place. Registering for your AEPS ID is quick and easy, setting you up for effortless banking.</p>
        <p>If you are looking for the best AePS app or portal to provide cash withdrawal services to your customer then you can download this app <a class="aeps-inline-link" href="#">from here</a>.</p>
      </div>
    </div>
  </section>

  <!-- REGISTRATION -->
  <section class="aeps-sec aeps-cream" aria-labelledby="reg-title">
    <div class="container aeps-steps-grid">

      <div class="aeps-sticky aeps-rv">
        <h2 id="reg-title">How to do AEPS ID Registration</h2>
        <p class="aeps-muted" style="margin-top:14px">Follow these simple steps to finish the AePS registration procedure and become a Digital Mony Global business correspondent &amp; now earn up to Rs. 13 commission on each Rs. 3000/- and above transactions (T&amp;C Applied*).</p>

        <div class="aeps-fee">
          <strong>Rs.350</strong>
          <span>minimum payment to start with your chosen plan</span>
        </div>
      </div>

      <ol class="aeps-steps">
        <li class="aeps-rv">
          <div class="aeps-step-body">
            <h3>Register</h3>
            <p>Visit the AePS portal through Digital Mony Global’s website registration page: <a class="aeps-inline-link" href="index.php#partner">Agent registration</a> or you can download the Digital Mony Global agent app.</p>
          </div>
        </li>

        <li class="aeps-rv">
          <div class="aeps-step-body">
            <h3>Choose a plan</h3>
            <p>Choose your plan as per your requirement with minimum payment of Rs. 350.</p>
          </div>
        </li>

        <li class="aeps-rv">
          <div class="aeps-step-body">
            <h3>KYC and verification</h3>
            <p>Complete your KYC &amp; physical verification after payment.</p>
          </div>
        </li>

        <li class="aeps-rv">
          <div class="aeps-step-body">
            <h3>Get your agent ID</h3>
            <p>Once your registration is complete, you’ll receive your unique agent ID, which you can use to access a range of banking services.</p>
          </div>
        </li>

        <li class="aeps-rv">
          <div class="aeps-step-body">
            <h3>Start transacting</h3>
            <p>Enjoy the convenience of AEPS for hassle-free transactions anytime, anywhere.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- Q&A TRIO -->
  <section class="aeps-sec" aria-label="AEPS basics">
    <div class="container aeps-qa">
      <article class="aeps-rv">
        <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-card"/></svg></span>
        <h3>What are AEPS Transactions?</h3>
        <p><b class="aeps-k">AePS Transaction Meaning:</b> Aadhaar Enabled Payment System (AEPS) is a payment service that allows customer to use their Aadhaar card as their identity proof and to access their Aadhaar-enabled bank account and perform basic banking transactions like cash withdrawals, balance inquiries, mini statement and cash deposit.</p>
      </article>

      <article class="aeps-rv">
        <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-shield"/></svg></span>
        <h3>Is AEPS Transaction Safe?</h3>
        <p>AEPS payments or Aadhaar Enabled Payment System is a safe &amp; secure payment method provided by The National Payments Corporation of India (NPCI). That allows users with bank accounts connected to Aadhaar to make payments through Aadhaar-based authentication. Hence ensuring safe transactions.</p>
      </article>

      <article class="aeps-rv">
        <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-bank"/></svg></span>
        <h3>Is AEPS a UPI?</h3>
        <p>AEPS stands for Aadhaar Enabled Payment System while UPI stands for Unified Payment Interface. Both are the digital payment services which are an initiative by NPCI (National Payment Corporation of India) to make a Cashless society under the digital India project.</p>
      </article>
    </div>
  </section>

  <!-- WHAT IS AEPS -->
  <section class="aeps-sec aeps-cream" aria-labelledby="what-title">
    <div class="container aeps-explain">

      <div class="aeps-prose aeps-rv">
        <h2 id="what-title" style="margin-bottom:22px">What is Aadhaar Enabled Payment System?</h2>
        <p>AePS in banking stands for Aadhaar Enabled Payment System. It is a payment mechanism that allows customers to perform basic banking transactions like cash withdrawal, balance enquiry, mini statement and cash deposit using their Aadhaar number and biometric authentication. The service is available 24/7, making it convenient for users to transact anytime, anywhere.</p>
        <p>AePS (Aadhaar Enabled Payment Service) has changed the way how people deal with banking services. Digital Mony Global AEPS Cash Withdrawal makes it easy to get cash using only your Aadhaar number and fingerprints. It is safe, secure, and convenient way to get your cash without using your physical debit card. You just need Aadhaar number and biometric.</p>
        <p>AEPS Transaction includes various types of financial services like cash withdrawal, balance enquiry, mini statement and cash deposit using their Aadhaar Card number and biometric authentication. You can avail all these services from AEPS enabled banking correspondent or agent.</p>
      </div>

      <aside class="aeps-aside aeps-rv">
        <h3>Services at a glance</h3>
        <ul>
          <li><svg class="aeps-ic" aria-hidden="true"><use href="#i-out"/></svg>Cash Withdrawal</li>
          <li><svg class="aeps-ic" aria-hidden="true"><use href="#i-in"/></svg>Cash Deposit</li>
          <li><svg class="aeps-ic" aria-hidden="true"><use href="#i-doc"/></svg>Mini Statement</li>
          <li><svg class="aeps-ic" aria-hidden="true"><use href="#i-search"/></svg>Balance Enquiry</li>
        </ul>
        <a href="index.php#partner" class="aeps-btn aeps-btn-primary">Enroll now</a>
      </aside>
    </div>
  </section>

  <!-- REASONS -->
  <section class="aeps-sec" aria-labelledby="why-title">
    <div class="container">
      <div class="aeps-sec-head aeps-rv">
        <h2 id="why-title">Reasons to Choose Digital Mony Global AEPS Services</h2>
      </div>

      <div class="aeps-bento">
        <article class="aeps-ben aeps-ben-big aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-shield"/></svg></span>
          <h3>Keep your customers safe and secure</h3>
          <p>Keep your customers safe – You can assure your customers that their transactions are safe and secure with Digital Mony Global AEPS Aadhaar Payment Service. Using unique Aadhaar biometrics through fingerprint, we authenticate transactions, providing an additional layer of security. Digital Mony Global AEPS Aadhaar Payment Service ensures that only the real owner has access to their money, which protects them from fraud and illegal activity.</p>
        </article>

        <article class="aeps-ben aeps-ben-wide aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-thumb"/></svg></span>
          <h3>Offer convenience to your customers</h3>
          <p>With Digital Mony Global AEPS Aadhaar payment service, you can make banking easy and convenient for your customers. With AEPS, they can easily handle their banking needs right at their agent location. All they need is their fingerprint and Aadhaar, removing the headache of dealing with paperwork or remembering difficult passwords.</p>
        </article>

        <article class="aeps-ben aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-clock"/></svg></span>
          <h3>24*7 availability</h3>
          <p>Through Digital Mony Global AEPS portal you can provide basic banking services to your customers anytime, anywhere. They can use their Aadhaar number and biometric authentication to make transactions 24/7, even in remote areas where traditional banking services are scarce.</p>
        </article>

        <article class="aeps-ben aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-rupee"/></svg></span>
          <h3>Cost effective</h3>
          <p>With Digital Mony Global portals, you don’t have to worry about high fees or hidden charges. They come with minimal or no cost, making everyday banking more affordable and accessible for your customers.</p>
        </article>

        <article class="aeps-ben aeps-rv">
          <span class="aeps-ico"><svg class="aeps-ic" aria-hidden="true"><use href="#i-pin"/></svg></span>
          <h3>Accessible</h3>
          <p>With Digital Mony Global AEPS Aadhaar payment services, you can provide banking services to even the most remote areas, ensuring that no customer is left behind in India’s journey towards financial inclusion. All you need is your customer’s Aadhaar card and fingerprint to offer them basic banking services like cash withdrawal and balance enquiry.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="aeps-sec aeps-cream" aria-labelledby="faq-title">
    <div class="container">
      <div class="aeps-sec-head aeps-rv">
        <h2 id="faq-title">Frequently Asked Questions</h2>
      </div>

      <div class="aeps-faq aeps-rv">
        <details open>
          <summary>What is AEPS Full Form in Banking?</summary>
          <div class="aeps-ans"><p>The full form of AEPS is Aadhaar Enabled Payment System.</p></div>
        </details>

        <details>
          <summary>What is Aadhaar Based Payment System?</summary>
          <div class="aeps-ans"><p>The Aadhaar Based Payment System is a payment system where various government schemes and subsidies are transferred to the beneficiary’s account using the Aadhaar number. National Payment Corporation of India NPCI enabled this system to make transactions smooth and convenient.</p></div>
        </details>

        <details>
          <summary>What is AEPS Cash Withdrawal (CW)?</summary>
          <div class="aeps-ans"><p>Let’s understand AePS cash withdrawal meaning. After customers withdraw cash using the (Aadhaar-enabled Payment System) AePS withdrawal system, they’ll get a AePS cash withdrawal message confirming it. This message tells them how much they withdrew, when, and if there were any charges. It’s like a digital receipt, showing the transaction was done right.</p></div>
        </details>

        <details>
          <summary>What is AEPS CW Txn Full Form?</summary>
          <div class="aeps-ans"><p>AEPS CW Txn simply means withdrawing cash from the bank using Aadhaar authentication. It’s an easy way for your customers to get cash without any hassle.</p></div>
        </details>

        <details>
          <summary>How to do AEPS Balance Enquiry?</summary>
          <div class="aeps-ans"><p>With AEPS balance enquiry feature, customers can easily check their bank account balance and can do transaction like AEPS money withdrawal. They just need to visit their nearby agent or business correspondent and verify with their Aadhaar biometrics and in seconds they can get real time balance enquiry.</p></div>
        </details>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="aeps-cta-band" aria-labelledby="cta-title">
    <div class="container">
      <h2 id="cta-title">Become a Retailer and earn up to Rs. 1 Lakh per month.</h2>
      <p>Join the Digital Mony Global network and start offering AePS services from your own counter.</p>
      <div class="aeps-btn-row">
        <a href="index.php#partner" class="aeps-btn aeps-btn-primary">Enroll now</a>
        <a href="tel:+919755162570" class="aeps-btn aeps-btn-call">
          <svg class="aeps-ic" aria-hidden="true"><use href="#i-call"/></svg>
          Call now
        </a>
      </div>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
