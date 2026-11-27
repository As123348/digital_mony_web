<?php
/* Page title (use it inside your header.php <title> if you have a variable for it) */
$page_title = 'Customer Support | Digital Mony Global';
include 'header.php';   
?>


<link rel="stylesheet" href="css/privacy.css"> 

<!-- ================= SVG ICON SPRITE ================= -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="pp-i-call" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></symbol>
  <symbol id="pp-i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></symbol>
</svg>

<main id="main" class="pp">

  <!-- ================= HERO ================= -->
  <section class="pp-hero" aria-labelledby="pp-title">
    <div class="pp-dots" aria-hidden="true"></div>
    <div class="pp-wrap">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="pp-crumbs">
            <li><a href="index.php">Home</a></li>
            <li><span aria-current="page">Customer Support</span></li>
          </ol>
        </nav>
        <h1 id="pp-title">Customer Support</h1>
        <p class="pp-lead">Your satisfaction is our priority. Reach out to Digital Mony Global for help, information and solutions tailored to your needs.</p>
        <p class="pp-meta"><span class="pp-dot"></span><strong>Support hours:</strong> Mon to Sat, 9:00 am to 8:00 pm IST</p>
        <div class="pp-btn-row">
          <a href="tel:+919755162570" class="pp-btn pri"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-call"/></svg>+91 97551 62570</a>
          <a href="mailto:helpdesk@digitalmonyglobal.com" class="pp-btn ghost"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-mail"/></svg>Write to us</a>
        </div>
      </div>

      <div class="pp-stage" aria-hidden="true">
        <div class="pp-phone-box">
          <div class="pp-phone">
            <div class="pp-notch"></div>
            <div class="pp-screen">
              <div class="pp-avatar">
                <!-- headset icon -->
                <svg viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/><path d="M19 20c0 1.2-1.6 2-4 2h-2"/></svg>
              </div>
              <div class="pp-bar"></div>
              <div class="pp-bar"></div>
              <div class="pp-login">Talk to support</div>
            </div>
          </div>
          <div class="pp-chip">
            <i><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></i>
            9 AM to 8 PM
          </div>
          <div class="pp-shield">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#161616"/><path d="M7.5 12.4l3 3 6-6.6" stroke="#F47B20" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CONTENT ================= -->
  <section class="pp-content">
    <div class="pp-doc">
      <div class="pp-doc-head">
        <h2>Customer Support</h2>
        <!-- <div class="pp-line"><span></span><i></i><span></span></div> -->
      </div>

      <p>At Digital Mony Global, we offer dedicated customer support from 9:00 am to 8:00 pm so that your financial needs are met quickly and smoothly. Our friendly and knowledgeable support team is here to help you with any question or concern.</p>

      <h3>How we can help</h3>
      <ul>
        <li>Questions about our services and how to use them.</li>
        <li>Help with transactions, including DMT, AePS, Micro ATM, Recharge and Bill Payments.</li>
        <li>Information about your account and KYC.</li>
        <li>Any other concern you may have.</li>
      </ul>

      <h3>Contact us</h3>
      <p>For any support, please contact us:</p>
      <p><strong>Call us at:</strong> <a href="tel:+919755162570">+91 97551 62570</a> (Mon to Sat, between 9:00 am and 8:00 pm IST)</p>
      <p><strong>Write to us at:</strong> <a href="mailto:helpdesk@digitalmonyglobal.com">helpdesk@digitalmonyglobal.com</a></p>

      <h3>Keep these ready for faster help</h3>
      <ul>
        <li>Your registered mobile number or User ID.</li>
        <li>The transaction ID, amount, date and time, if your query is about a transaction.</li>
        <li>A short description of the issue, with a screenshot if possible.</li>
      </ul>
      <p>If your issue is not resolved, you can also write to our Grievance Officer. Details are on the <a href="customer-grievance.php">Customer Grievance</a> page.</p>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
