
<?php include 'header.php'; ?>

<style>
/* =====================================================
   CONTACT PAGE - DIGITAL MONEY GLOBAL
   Light Theme | Orange Gradient | Responsive
===================================================== */

.contact-page{
  --orange:#ff8a00;
  --orange2:#ff5a00;
  --dark:#191919;
  --muted:#707070;
  --border:#eee5dc;
  --soft:#fff8f1;
  background:#fff;
  color:var(--dark);
  overflow:hidden;
}

.contact-page *{
  box-sizing:border-box;
}

.contact-page .container{
  width:min(1180px,calc(100% - 40px));
  margin:auto;
}

/* ================= HERO ================= */

.contact-page .contact-hero{
  position:relative;
  padding:78px 0 75px;
  background:linear-gradient(120deg,#fffaf4,#fff0df 60%,#fff8f0);
  overflow:hidden;
}

.contact-page .contact-hero:before{
  content:"";
  position:absolute;
  width:420px;
  height:420px;
  right:-130px;
  top:-190px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(255,138,0,.17),transparent 70%);
}

.contact-page .contact-hero:after{
  content:"";
  position:absolute;
  width:280px;
  height:280px;
  left:-130px;
  bottom:-170px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(255,90,0,.12),transparent 70%);
}

.contact-page .contact-hero-inner{
  position:relative;
  z-index:1;
  text-align:center;
}

.contact-page .breadcrumb{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:23px;
  font-size:13px;
  color:#777;
}

.contact-page .breadcrumb a{
  color:#555;
  text-decoration:none;
}

.contact-page .breadcrumb a:hover{
  color:var(--orange2);
}

.contact-page .breadcrumb span{
  color:var(--orange2);
}

.contact-page .hero-tag{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:8px 16px;
  margin-bottom:18px;
  border:1px solid rgba(255,138,0,.3);
  border-radius:30px;
  background:#fff;
  color:#dc7000;
  font-size:12px;
  font-weight:800;
  letter-spacing:1px;
}

.contact-page .hero-tag i{
  width:7px;
  height:7px;
  border-radius:50%;
  background:var(--orange);
}

.contact-page .contact-hero h1{
  margin:0 0 16px;
  font-size:clamp(36px,5vw,55px);
  font-weight:800;
  line-height:1.15;
  letter-spacing:-1px;
}

.contact-page .contact-hero h1 span{
  color:var(--orange2);
}

.contact-page .contact-hero p{
  max-width:680px;
  margin:0 auto;
  color:#6d6d6d;
  font-size:16px;
  line-height:1.8;
}

/* ================= COMMON SECTION ================= */

.contact-page .contact-section{
  padding:75px 0;
}

.contact-page .section-soft{
  background:#fffaf5;
}

.contact-page .section-heading{
  max-width:740px;
  margin:0 auto 42px;
  text-align:center;
}

.contact-page .section-heading .eyebrow{
  display:inline-block;
  margin-bottom:12px;
  color:var(--orange2);
  font-size:12px;
  font-weight:800;
  letter-spacing:1.5px;
  text-transform:uppercase;
}

.contact-page .section-heading h2{
  margin:0 0 13px;
  font-size:clamp(27px,3.5vw,38px);
  line-height:1.25;
  font-weight:800;
}

.contact-page .section-heading h2 span{
  color:var(--orange2);
}

.contact-page .section-heading p{
  margin:0;
  color:var(--muted);
  font-size:15px;
  line-height:1.8;
}

/* ================= OFFICE CARDS ================= */

.contact-page .office-grid{
  display:grid;
  grid-template-columns:repeat(2,1fr);
  gap:25px;
}

.contact-page .office-card{
  position:relative;
  padding:32px;
  border:1px solid var(--border);
  border-radius:17px;
  background:#fff;
  box-shadow:0 8px 25px rgba(0,0,0,.035);
  transition:.3s;
  overflow:hidden;
}

.contact-page .office-card:hover{
  transform:translateY(-6px);
  border-color:#ffc18b;
  box-shadow:0 16px 35px rgba(0,0,0,.07);
}

.contact-page .office-card:before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:4px;
  background:linear-gradient(90deg,var(--orange),var(--orange2));
}

.contact-page .office-card-top{
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:23px;
}

.contact-page .office-icon{
  display:flex;
  align-items:center;
  justify-content:center;
  width:55px;
  height:55px;
  flex-shrink:0;
  border-radius:14px;
  background:#fff0df;
  color:var(--orange2);
  font-size:24px;
  font-weight:800;
}

.contact-page .office-card h3{
  margin:0 0 5px;
  font-size:20px;
  line-height:1.4;
}

.contact-page .office-card .card-subtitle{
  margin:0;
  color:#999;
  font-size:12px;
  font-weight:700;
  letter-spacing:.6px;
}

.contact-page .office-detail{
  display:flex;
  align-items:flex-start;
  gap:13px;
  padding:15px 0;
  border-top:1px solid #f1ece7;
}

.contact-page .detail-icon{
  display:flex;
  align-items:center;
  justify-content:center;
  width:36px;
  height:36px;
  flex-shrink:0;
  border-radius:10px;
  background:#fff6ed;
  color:var(--orange2);
  font-size:16px;
}

.contact-page .detail-content small{
  display:block;
  margin-bottom:5px;
  color:#999;
  font-size:11px;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.7px;
}

.contact-page .detail-content a,
.contact-page .detail-content strong{
  color:#292929;
  font-size:14px;
  font-weight:700;
  line-height:1.6;
  text-decoration:none;
  overflow-wrap:anywhere;
}

.contact-page .detail-content a:hover{
  color:var(--orange2);
}

/* ================= SOCIAL MEDIA ================= */

.contact-page .social-section{
  margin-top:30px;
  padding:27px 30px;
  border:1px solid var(--border);
  border-radius:15px;
  background:#fff;
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:20px;
}

.contact-page .social-heading h3{
  margin:0 0 5px;
  font-size:19px;
}

.contact-page .social-heading p{
  margin:0;
  color:#888;
  font-size:13px;
}

.contact-page .social-list{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
}

.contact-page .social-item{
  display:flex;
  align-items:center;
  justify-content:center;
  min-height:39px;
  padding:9px 15px;
  border:1px solid #eee3d8;
  border-radius:7px;
  background:#fffaf5;
  color:#444;
  font-size:12px;
  font-weight:700;
  text-decoration:none;
  transition:.3s;
}

.contact-page .social-item:hover{
  color:#fff;
  background:linear-gradient(120deg,var(--orange),var(--orange2));
  border-color:transparent;
  transform:translateY(-3px);
}

/* ================= CONTACT FORM LAYOUT ================= */

.contact-page .get-in-touch-grid{
  display:grid;
  grid-template-columns:.78fr 1.22fr;
  align-items:start;
  gap:35px;
}

/* LEFT PANEL */

.contact-page .contact-info-panel{
  position:relative;
  padding:36px 30px;
  border-radius:17px;
  background:linear-gradient(145deg,#ff9b16,#ff5900);
  color:#fff;
  overflow:hidden;
}

.contact-page .contact-info-panel:after{
  content:"";
  position:absolute;
  width:220px;
  height:220px;
  right:-95px;
  bottom:-105px;
  border:35px solid rgba(255,255,255,.12);
  border-radius:50%;
}

.contact-page .contact-info-panel .info-content{
  position:relative;
  z-index:1;
}

.contact-page .contact-info-panel .info-label{
  display:inline-block;
  margin-bottom:15px;
  font-size:12px;
  font-weight:800;
  letter-spacing:1.5px;
  color:#fff;
}

.contact-page .contact-info-panel h3{
  margin:0 0 15px;
  color:#fff;
  font-size:29px;
  line-height:1.25;
}

.contact-page .contact-info-panel>div>p{
  margin:0 0 30px;
  color:rgba(255,255,255,.9);
  font-size:14px;
  line-height:1.8;
}

.contact-page .info-point{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:18px;
  font-size:13px;
  font-weight:600;
}

.contact-page .info-point-icon{
  display:flex;
  align-items:center;
  justify-content:center;
  width:37px;
  height:37px;
  flex-shrink:0;
  border-radius:10px;
  background:rgba(255,255,255,.18);
  font-size:17px;
}

/* FORM CARD */

.contact-page .contact-form-card{
  padding:35px;
  border:1px solid var(--border);
  border-radius:17px;
  background:#fff;
  box-shadow:0 10px 35px rgba(0,0,0,.045);
}

.contact-page .form-heading{
  margin-bottom:27px;
}

.contact-page .form-heading h3{
  margin:0 0 8px;
  font-size:25px;
  font-weight:800;
}

.contact-page .form-heading p{
  margin:0;
  color:#888;
  font-size:13px;
  line-height:1.7;
}

.contact-page .form-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}

.contact-page .form-group{
  min-width:0;
  margin-bottom:20px;
}

.contact-page .form-group.full{
  grid-column:1/-1;
}

.contact-page .form-group label{
  display:block;
  margin-bottom:9px;
  color:#303030;
  font-size:13px;
  font-weight:700;
}

.contact-page .form-group label span{
  color:#f04d24;
}

.contact-page .form-group input,
.contact-page .form-group select,
.contact-page .form-group textarea{
  display:block;
  width:100%;
  min-width:0;
  height:49px;
  padding:12px 14px;
  border:1px solid #e9e3dc;
  border-radius:7px;
  outline:none;
  background:#fff;
  color:#292929;
  font-family:inherit;
  font-size:14px;
  transition:.25s;
}

.contact-page .form-group textarea{
  height:130px;
  resize:vertical;
  line-height:1.6;
}

.contact-page .form-group input::placeholder,
.contact-page .form-group textarea::placeholder{
  color:#aaa;
}

.contact-page .form-group input:focus,
.contact-page .form-group select:focus,
.contact-page .form-group textarea:focus{
  border-color:var(--orange);
  box-shadow:0 0 0 3px rgba(255,138,0,.10);
}

/* PHONE INPUT */

.contact-page .phone-input{
  display:grid;
  grid-template-columns:130px 1fr;
  gap:10px;
}

.contact-page .phone-input input{
  min-width:0;
}

.contact-page .country-code{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:7px;
  height:49px;
  padding:10px;
  border:1px solid #e9e3dc;
  border-radius:7px;
  background:#fffaf5;
  color:#444;
  font-size:13px;
  font-weight:700;
}

/* CONSENT */

.contact-page .consent-box{
  display:flex;
  align-items:flex-start;
  gap:11px;
  padding:17px;
  border:1px solid #eee5dc;
  border-radius:9px;
  background:#fffaf5;
  margin:5px 0 23px;
}

.contact-page .consent-box input{
  width:17px;
  height:17px;
  flex-shrink:0;
  margin-top:3px;
  accent-color:var(--orange2);
  cursor:pointer;
}

.contact-page .consent-box label{
  color:#666;
  font-size:12px;
  line-height:1.8;
  cursor:pointer;
}

.contact-page .consent-box label a{
  color:var(--orange2);
  font-weight:700;
  text-decoration:none;
}

.contact-page .submit-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  min-height:49px;
  padding:13px 27px;
  border:0;
  border-radius:7px;
  background:linear-gradient(120deg,var(--orange),var(--orange2));
  color:#fff;
  font-family:inherit;
  font-size:14px;
  font-weight:800;
  cursor:pointer;
  transition:.3s;
}

.contact-page .submit-btn:hover{
  transform:translateY(-3px);
  box-shadow:0 9px 22px rgba(255,100,0,.22);
}

.contact-page .required-note{
  margin:15px 0 0;
  color:#999;
  font-size:11px;
}

/* ================= RESPONSIVE ================= */

@media(max-width:991px){
  .contact-page .get-in-touch-grid{
    grid-template-columns:1fr;
  }

  .contact-page .contact-info-panel{
    padding:30px;
  }

  .contact-page .office-card{
    padding:26px;
  }
}

@media(max-width:767px){
  .contact-page .container{
    width:min(100% - 30px,540px);
  }

  .contact-page .contact-hero{
    padding:55px 0;
  }

  .contact-page .contact-hero h1{
    font-size:37px;
  }

  .contact-page .contact-hero p{
    font-size:14px;
  }

  .contact-page .contact-section{
    padding:55px 0;
  }

  .contact-page .section-heading{
    margin-bottom:30px;
  }

  .contact-page .section-heading h2{
    font-size:28px;
  }

  .contact-page .office-grid{
    grid-template-columns:1fr;
    gap:17px;
  }

  .contact-page .social-section{
    align-items:flex-start;
    flex-direction:column;
    padding:23px;
  }

  .contact-page .social-list{
    gap:8px;
  }

  .contact-page .get-in-touch-grid{
    gap:22px;
  }

  .contact-page .contact-info-panel{
    padding:27px 24px;
  }

  .contact-page .contact-form-card{
    padding:25px 20px;
  }

  .contact-page .form-grid{
    grid-template-columns:1fr;
    gap:0;
  }

  .contact-page .form-group.full{
    grid-column:auto;
  }

  .contact-page .form-group{
    margin-bottom:17px;
  }

  .contact-page .submit-btn{
    width:100%;
  }
}

@media(max-width:380px){
  .contact-page .contact-hero h1{
    font-size:32px;
  }

  .contact-page .phone-input{
    grid-template-columns:105px 1fr;
    gap:7px;
  }

  .contact-page .contact-form-card{
    padding:21px 15px;
  }

  .contact-page .office-card{
    padding:23px 19px;
  }
}
</style>

<main class="contact-page">

  <!-- ================= HERO ================= -->

  <section class="contact-hero">
    <div class="container">
      <div class="contact-hero-inner">

        <div class="breadcrumb">
          <a href="index.php">Home</a>
          <span>›</span>
          <span>Contact Us</span>
        </div>

        <div class="hero-tag">
          <i></i>
          WE ARE HERE TO HELP
        </div>

        <h1>Get in <span>Touch With Us</span></h1>

        <p>
          Have a question, need assistance or want to explore a business
          opportunity? Connect with Digital Money Global. Our team is
          here to help you.
        </p>

      </div>
    </div>
  </section>

  <!-- ================= OUR OFFICE ================= -->

  <section class="contact-section">
    <div class="container">

      <div class="section-heading">
        <span class="eyebrow">Contact Information</span>
        <h2>Our <span>Office</span></h2>
        <p>
          Reach out to the right team for support, complaints,
          general enquiries or business-related queries.
        </p>
      </div>

      <div class="office-grid">

        <!-- SUPPORT CARD -->

        <div class="office-card">

          <div class="office-card-top">
            <div class="office-icon">?</div>
            <div>
              <h3>For Any Support / Complaints</h3>
              <p class="card-subtitle">CUSTOMER SUPPORT</p>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">✉</div>
            <div class="detail-content">
              <small>Email Address</small>
              <a href="mailto:helpdesk@digitalmoneyglobal.com">
                helpdesk@digitalmoneyglobal.com
              </a>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">☎</div>
            <div class="detail-content">
              <small>Phone Number</small>
              <a href="tel:91 9755162570">
                91 9755162570
              </a>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">◷</div>
            <div class="detail-content">
              <small>Working Hours</small>
              <strong>9:00 AM to 8:00 PM, Mon-Sat</strong>
            </div>
          </div>

        </div>

        <!-- SALES CARD -->

        <div class="office-card">

          <div class="office-card-top">
            <div class="office-icon">↗</div>
            <div>
              <h3>For General / Sales Queries</h3>
              <p class="card-subtitle">BUSINESS ENQUIRIES</p>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">✉</div>
            <div class="detail-content">
              <small>Email Address</small>
              <a href="mailto:helpdesk@digitalmoneyglobal.com">
                helpdesk@digitalmoneyglobal.com
              </a>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">☎</div>
            <div class="detail-content">
              <small>Phone Number</small>
              <a href="tel:91 9755162570">
                +91 9755162570
              </a>
            </div>
          </div>

          <div class="office-detail">
            <div class="detail-icon">◷</div>
            <div class="detail-content">
              <small>Working Hours</small>
              <strong>9:00 AM to 8:00 PM, Mon-Sat</strong>
            </div>
          </div>

        </div>

      </div>

      <!-- SOCIAL MEDIA -->

      <div class="social-section">

        <div class="social-heading">
          <h3>Connect With Us</h3>
          <p>Follow us on our social media platforms.</p>
        </div>

        <div class="social-list">
          <span class="social-item">Facebook</span>
          <span class="social-item">Twitter</span>
          <span class="social-item">LinkedIn</span>
          <span class="social-item">YouTube</span>
          <span class="social-item">WordPress</span>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= GET IN TOUCH ================= -->

  <section class="contact-section section-soft" id="get-in-touch">

    <div class="container">

      <div class="section-heading">
        <span class="eyebrow">Let's Talk</span>
        <h2>Get in <span>Touch</span></h2>
        <p>
          Fill out the form below and share your enquiry with us.
          Please provide the required details so our team can assist you.
        </p>
      </div>

      <div class="get-in-touch-grid">

        <!-- LEFT INFORMATION PANEL -->

        <div class="contact-info-panel">

          <div class="info-content">

            <span class="info-label">DIGITAL MONEY GLOBAL</span>

            <h3>Let's Build Something Great Together.</h3>

            <p>
              Whether you are looking for assistance, exploring
              partnership opportunities or have a general enquiry,
              we would love to hear from you.
            </p>

            <div class="info-point">
              <span class="info-point-icon">✉</span>
              <span>Connect with our support team</span>
            </div>

            <div class="info-point">
              <span class="info-point-icon">☎</span>
              <span>Speak with our business team</span>
            </div>

            <div class="info-point">
              <span class="info-point-icon">◷</span>
              <span>Monday to Saturday, 9 AM – 8 PM</span>
            </div>

          </div>

        </div>

        <!-- CONTACT FORM -->

        <div class="contact-form-card">

          <div class="form-heading">
            <h3>Contact Form</h3>
            <p>
              Fields marked with <span style="color:#f04d24;">*</span>
              are required.
            </p>
          </div>

          <form id="dmgContactForm" method="post" action="">

            <div class="form-grid">

              <!-- FIRST NAME -->

              <div class="form-group">
                <label for="first_name">
                  First Name <span>*</span>
                </label>
                <input
                  type="text"
                  id="first_name"
                  name="first_name"
                  placeholder="Enter first name"
                  autocomplete="given-name"
                  required
                >
              </div>

              <!-- LAST NAME -->

              <div class="form-group">
                <label for="last_name">Last Name</label>
                <input
                  type="text"
                  id="last_name"
                  name="last_name"
                  placeholder="Enter last name"
                  autocomplete="family-name"
                >
              </div>

              <!-- EMAIL -->

              <div class="form-group">
                <label for="email">
                  Email Address <span>*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  placeholder="Enter your email"
                  autocomplete="email"
                  required
                >
              </div>

              <!-- PHONE -->

              <div class="form-group">
                <label for="phone">
                  Phone Number <span>*</span>
                </label>

                <div class="phone-input">
                  <div class="country-code">
                    🇮🇳 +91
                  </div>

                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Mobile number"
                    inputmode="numeric"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    minlength="10"
                    autocomplete="tel-national"
                    required
                  >
                </div>
              </div>

              <!-- PARTNER TYPE -->

              <div class="form-group full">
                <label for="partner_type">
                  Partner Type <span>*</span>
                </label>

                <select
                  id="partner_type"
                  name="partner_type"
                  required
                >
                  <option value="">Please Select</option>
                  <option value="Retailer">Retailer</option>
                  <option value="Distributor">Distributor</option>
                  <option value="Master Distributor">Master Distributor</option>
                  <option value="Business Enquiry">Business Enquiry</option>
                  <option value="Customer">Customer</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <!-- MESSAGE -->

              <div class="form-group full">
                <label for="message">
                  Message <span>*</span>
                </label>

                <textarea
                  id="message"
                  name="message"
                  placeholder="Write your message here..."
                  required
                ></textarea>
              </div>

            </div>

            <!-- CONSENT -->

            <div class="consent-box">

              <input
                type="checkbox"
                id="consent"
                name="consent"
                value="yes"
                required
              >

              <label for="consent">
                I understand all the privacy policies and user agreement.
                I authorise BANKIT and its affiliated third parties to
                send promotional material, transactional information/details,
                account information, and other information by way of
                messages and notifications through WhatsApp on my
                registered phone number. <span style="color:#f04d24;">*</span>
              </label>

            </div>

            <button type="submit" class="submit-btn">
              Submit Enquiry <span>→</span>
            </button>

            <p class="required-note">
              Please review your information before submitting the form.
            </p>

          </form>

        </div>

      </div>

    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
