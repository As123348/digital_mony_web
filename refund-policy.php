<?php
/* Page title (use it inside your header.php <title> if you have a variable for it) */
$page_title = 'Refund Policy | Digital Mony Global';
include 'header.php';  
?>

<!-- Same CSS file as the Privacy Policy page (all classes are .pp-*), no new CSS needed -->
<link rel="stylesheet" href="css/privacy.css"> <!-- <-- CSS file ka path set karein -->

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
            <li><span aria-current="page">Refund Policy</span></li>
          </ol>
        </nav>
        <h1 id="pp-title">Refund Policy</h1>
        <p class="pp-lead">This refund policy is subject to all the terms and conditions stated in the User Agreement of Digital Mony Global. Please read it carefully.</p>
        <p class="pp-meta"><span class="pp-dot"></span><strong>Failed transactions:</strong> refunded in 3 to 21 working days</p>
        <div class="pp-btn-row">
          <a href="mailto:support@digitalmonyglobal.com" class="pp-btn pri"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-mail"/></svg>Contact customer care</a>
          <a href="tel:+919755162570" class="pp-btn ghost"><svg class="pp-ic" aria-hidden="true"><use href="#pp-i-call"/></svg>+91 97551 62570</a>
        </div>
      </div>

      <div class="pp-stage" aria-hidden="true">
        <div class="pp-phone-box">
          <div class="pp-phone">
            <div class="pp-notch"></div>
            <div class="pp-screen">
              <div class="pp-avatar">
                <!-- rupee refund icon -->
                <svg viewBox="0 0 24 24"><path d="M6 5h12M6 9h12M9 5c4 0 6 1.5 6 4s-2 4-6 4h-1l7 6"/></svg>
              </div>
              <div class="pp-bar"></div>
              <div class="pp-bar"></div>
              <div class="pp-login">Refund initiated</div>
            </div>
          </div>
          <div class="pp-chip">
            <i><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8"/><path d="M3 3v5h5"/></svg></i>
            Back to your bank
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
        <h2>Refund Policy</h2>
        <!-- <div class="pp-line"><span></span><i></i><span></span></div> -->
      </div>

      <h3>Service plans and offers</h3>
      <p>When a User chooses a service plan or offer announced by Digital Mony Global and makes the payment for it, that payment is <strong>non-refundable</strong> under any circumstances. Buying a plan is an irreversible process under the applicable law, so please check the plan details carefully before you pay.</p>

      <h3>KYC verification and User ID</h3>
      <p>After we receive your payment for a plan, Digital Mony Global creates your User ID only after your KYC verification is completed successfully. If KYC cannot be completed successfully, we will not be able to create a User ID for you. To use our services on the portal, successful KYC verification is mandatory.</p>

      <h3>Failed transactions</h3>
      <p>After your User ID is created, if a transaction on the Digital Mony Global portal fails for any reason directly attributable to us, and we have received the corresponding confirmation from the payment gateway, the amount will be refunded automatically to your bank account within <strong>3 to 21 working days</strong> from the date of the transaction. A confirmation email will be sent to the email ID registered with us.</p>
      <p>Only the actual transaction amount is refunded. Payment gateway charges and all applicable taxes are not refunded.</p>

      <h3>Successful transaction but service not received</h3>
      <p>If you have received a successful completion confirmation but have not received the service, please send us a complaint by email to the customer care email ID given on this website. We will look into the matter after receiving your complaint and, based on our findings, we may refund the payment.</p>

      <h3>Limit of liability</h3>
      <p>In all cases, the liability of Digital Mony Global is limited to giving the User a valid refund up to the amount received by us for that particular transaction. We are not responsible for any other claim or consequential liability arising from failed services on our system.</p>

      <h3>Agreement</h3>
      <p>The User accepts that this refund policy is subject to all the terms and conditions stated in the agreement of the User, business associate, retailer or distributor with Digital Mony Global.</p>

      <h3>Contact us</h3>
      <p>For any refund related query, write to us at <a href="mailto:support@digitalmonyglobal.com">support@digitalmonyglobal.com</a> or call <a href="tel:+919755162570">+91 97551 62570</a>. Please mention your registered mobile number or User ID, transaction ID, amount and date so that we can help you faster.</p>
    </div>
  </section>

</main>

<?php include 'footer.php';  ?>