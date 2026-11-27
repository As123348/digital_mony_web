<?php
/* Page title (use it inside your header.php <title> if you have a variable for it) */
$page_title = 'Customer Grievance | Digital Mony Global';
include 'header.php';   // <-- apne header ka path yahan set karein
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
            <li><span aria-current="page">Customer Grievance</span></li>
          </ol>
        </nav>
        <h1 id="pp-title">Customer Grievance</h1>
        <p class="pp-lead">Facing a problem with Digital Mony Global's website, app or services? Tell us and our grievance team will look into it and help you resolve it.</p>
        <p class="pp-meta"><span class="pp-dot"></span><strong>Support hours:</strong> Mon to Sat, 9:00 am to 8:00 pm IST</p>
        <div class="pp-btn-row">
          <a href="mailto:nodal@digitalmonyglobal.com" class="pp-btn pri"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-mail"/></svg>Email the Nodal Officer</a>
          <a href="tel:+919755162570" class="pp-btn ghost"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-call"/></svg>+91 97551 62570</a>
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
              <div class="pp-login">Raise a request</div>
            </div>
          </div>
          <div class="pp-chip">
            <i><svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z"/></svg></i>
            We are here to help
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
        <h2>Customer Grievance</h2>
        <div class="pp-line"><span></span><i></i><span></span></div>
      </div>

      <p>At Digital Mony Global, we want every user to have a smooth and safe experience. If something goes wrong, you can reach us using the details below. We will note your complaint, look into it and keep you informed until it is resolved.</p>

      <h3>Website, mobile app and technical issues</h3>
      <ul>
        <li>For any grievance relating to the use of the Digital Mony Global website or mobile application, or any technical issue such as hacking, technical errors or downtime, please contact our <strong>Grievance Officer</strong>.</li>
      </ul>
      <p><strong>Nodal Officer name:</strong> [Nodal Officer Name]</p>

      <h3>Service related grievances</h3>
      <ul>
        <li>For any other grievance relating to the services provided by Digital Mony Global, such as Domestic Money Transfer (DMT), AePS, Micro ATM, Recharge and Bill Payments, please contact us at:</li>
      </ul>
      <p><strong>Nodal Officer name:</strong> [Nodal Officer Name]</p>
      <p><strong>Nodal Officer email:</strong> <a href="mailto:nodal@digitalmonyglobal.com">nodal@digitalmonyglobal.com</a></p>
      <p><strong>Nodal Officer contact no.:</strong> <a href="tel:+919755162570">+91 97551 62570</a></p>
      <p><strong>Legal team email:</strong> <a href="mailto:legal@digitalmonyglobal.com">legal@digitalmonyglobal.com</a></p>
      <p><strong>Call us at:</strong> <a href="tel:+919755162570">+91 97551 62570</a> (Mon to Sat, between 9:00 am and 8:00 pm IST)</p>

      <h3>What to include in your complaint</h3>
      <p>To help us resolve your issue faster, please share these details:</p>
      <ul>
        <li>Your name and registered mobile number or user ID.</li>
        <li>The service you were using, for example DMT, AePS, Micro ATM, Recharge or Bill Payment.</li>
        <li>The transaction ID, amount, date and time, if the issue is about a transaction.</li>
        <li>A short description of the problem, with a screenshot if you have one.</li>
      </ul>
    </div>
  </section>

</main>

<?php include 'footer.php'; //  ?>
