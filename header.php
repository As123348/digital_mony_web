<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <title>Digital Mony Global — Digital banking at your counter</title>
    <meta
      name="description"
      content="AePS, money transfer, Micro ATM, bill payments, recharge and more from one wallet. Become a Digital Mony Global partner."
    />
    <meta name="theme-color" content="#000000" />
    <link rel="icon" href="assets/logo-sm.jpg" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
     <!-- <link rel="stylesheet" href="css/dmt.css" /> -->
     <!-- <link rel="stylesheet" href="css/aeps.css" /> -->
    <!-- <style>
      .invert-logo {
    filter: invert(1);
}
    </style> -->
  </head>
  <body>
    <div id="preloader">
      <div style="text-align: center">
        <img
          src="assets/logo.jpg"
          alt="Digital Mony Global"
          width="280"
          height="203"
        />
        <div class="bar"><i></i></div>
      </div>
    </div>
    <div id="progress"></div>
    <button id="to-top" aria-label="Back to top">
      <svg
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="3"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M12 19V5M5 12l7-7 7 7" />
      </svg>
    </button>

    <!-- ================= HEADER ================= -->
    <header class="site-header" id="hdr">
      <div class="container header-in">
        <a href="index.php" aria-label="Digital Mony Global home" style="flex: none"
          ><img
            class="logo invert-logo"
            src="assets/digital_taransparent.png"
            alt="Digital Mony Global"
            width="190"
            height="138"
        /></a>
        <nav class="nav" aria-label="Main">
          <a class="nav-link" href="index.php" data-spy>Home</a>
          <a class="nav-link" href="about.php" data-spy>About Us</a>
          <div class="has-drop">
            <a class="nav-link" href="#services" aria-haspopup="true" data-spy
              >Product and Services<svg
                class="chv"
                viewBox="0 0 12 12"
                fill="none"
                stroke="currentColor"
                stroke-width="2.4"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M2 4l4 4 4-4" /></svg
            ></a>
            <div class="mega">
              <div class="mega-in">
                <div>
                  <h5>Banking</h5>
                  <a class="mi" href="domestic-money-transfer.php"
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"
                        /></svg></i
                    >Domestic Money Transfer</a
                  ><a class="mi" href="aeps.php"
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M12 11v4M8 12a4 4 0 018 0v3M6 14a6 6 0 0112 0v4M5 17a7 7 0 0114 0v2"
                        /></svg></i
                    >AePS Cash Withdrawal</a
                  ><a class="mi" href="micro-atm.php" 
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <path d="M2 10h20M6 15h4" /></svg></i
                    >Micro ATM</a
                  ><a
                    class="mi"
                    href="aadhaar-pay.php"
                   
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M12 11v4M8 12a4 4 0 018 0v3M6 14a6 6 0 0112 0v4M5 17a7 7 0 0114 0v2"
                        /></svg></i
                    >Aadhaar Pay</a
                  >
                </div>
                <div>
                  <h5>Payments</h5>
                  <a
                    class="mi"
                    href="#service-prepaid-cards"
                    
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <path d="M2 10h20M6 15h4" /></svg></i
                    >Prepaid Cards</a
                  ><a
                    class="mi"
                    href="recharges.php"
                    
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <rect x="7" y="2" width="10" height="20" rx="2" />
                        <path d="M11 18h2" /></svg></i
                    >Prepaid Recharges</a
                  ><a class="mi" href="#service-bbps" data-service="bbps"
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M6 2h12v20l-3-2-3 2-3-2-3 2V2zM9 8h6M9 12h6"
                        /></svg></i
                    >Bill Payments (BBPS)</a
                  >
                 
                </div>
                <div>
                  <h5>Grow your shop</h5>
                  <a
                    class="mi"
                    href="travel-stay.php"
                    
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M10 14L21 3M21 3l-7 18-4-7-7-4 18-7z"
                        /></svg></i
                    >Travel & Stay</a
                  ><a
                    class="mi"
                    href="insurance.php"
                    
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path
                          d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"
                        />
                        <path d="M9 12l2 2 4-4" /></svg></i
                    >Insurance</a
                  ><a
                    class="mi"
                    href="pen-card-center.php"
                  
                    ><i
                      ><svg
                        stroke="#fff"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <circle cx="9" cy="11" r="2" />
                        <path d="M14 9h4M14 13h4M6 17h6" /></svg></i
                    >PAN Card Centre</a
                  >
                 
                  
                  
                  
                </div>
                <div class="promo">
                  <div>
                    <b>Retailer ID at just ₹350</b>
                    <p>
                      Start earning from day one with every service in one
                      wallet.
                    </p>
                  </div>
                  <a href="#partner" class="btn btn-dark sm">Get started</a>
                </div>
              </div>
            </div>
          </div>
         
          <a class="nav-link" href="retailer.php" data-spy>Retailer</a>
           <a class="nav-link" href="distributor.php" data-spy>Distributor</a>
          <a class="nav-link" href="#" data-spy>Master Distributor</a>
          <!-- <a class="nav-link" href="#contact" data-spy>FAQ</a> -->
        </nav>
        <div class="header-actions">
          <!-- <a href="#" class="btn btn-light sm login">Login</a -->
          <a href="contact.php" class="btn btn-primary sm">Contact Us</a>
        </div>
        <button
          id="burger"
          class="burger"
          type="button"
          aria-label="Open menu"
          aria-expanded="false"
          aria-controls="mobile-menu"
        >
          <span></span><span></span><span></span>
        </button>
      </div>

      <!-- mobile menu with Services accordion -->
      <div id="mobile-menu" class="mobile-menu">
        <a class="m-link" href="index.php" data-spy>Home</a>
        <a class="m-link" href="#" data-spy>About Us</a>
        <button
          type="button"
          class="m-link m-acc"
          aria-expanded="false"
          aria-controls="m-sub"
        >
          Product and Services<svg
            class="chv"
            viewBox="0 0 12 12"
            fill="none"
            stroke="currentColor"
            stroke-width="2.4"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M2 4l4 4 4-4" />
          </svg>
        </button>
        <div class="m-sub" id="m-sub">
          <p class="grp">Banking</p>
          <a class="ms" href="domestic-money-transfer.php"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" /></svg></i
            >Domestic Money Transfer</a
          ><a class="ms" href="aeps.php" 
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M12 11v4M8 12a4 4 0 018 0v3M6 14a6 6 0 0112 0v4M5 17a7 7 0 0114 0v2"
                /></svg></i
            >AePS Cash Withdrawal</a
          ><a class="ms" href="micro-atm.php" 
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <path d="M2 10h20M6 15h4" /></svg></i
            >Micro ATM</a
          ><a class="ms" href="aadhaar-pay.php" 
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M12 11v4M8 12a4 4 0 018 0v3M6 14a6 6 0 0112 0v4M5 17a7 7 0 0114 0v2"
                /></svg></i
            >Aadhaar Pay</a
          >
          <p class="grp">Payments</p>
          <a
            class="ms"
            href="#service-prepaid-cards"
            data-service="prepaid-cards"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <path d="M2 10h20M6 15h4" /></svg></i
            >Prepaid Cards</a
          ><a class="ms" href="recharges.php" 
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="7" y="2" width="10" height="20" rx="2" />
                <path d="M11 18h2" /></svg></i
            >Prepaid Recharges</a
          ><a class="ms" href="#service-bbps" data-service="bbps"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M6 2h12v20l-3-2-3 2-3-2-3 2V2zM9 8h6M9 12h6"
                /></svg></i
            >Bill Payments (BBPS)</a
          ><a class="ms" href="#service-cms" data-service="cms"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="2" y="6" width="20" height="12" rx="2" />
                <circle cx="12" cy="12" r="3" />
                <path d="M6 12h.01M18 12h.01" /></svg></i
            >Cash Management Service</a
          >
          <p class="grp">Grow your shop</p>
          <a class="ms" href="#service-travel-stay" data-service="travel-stay"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M10 14L21 3M21 3l-7 18-4-7-7-4 18-7z" /></svg></i
            >Travel & Stay</a
          ><a class="ms" href="#service-insurance" data-service="insurance"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z" />
                <path d="M9 12l2 2 4-4" /></svg></i
            >Insurance</a
          ><a class="ms" href="#service-pan-card" data-service="pan-card"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <circle cx="9" cy="11" r="2" />
                <path d="M14 9h4M14 13h4M6 17h6" /></svg></i
            >PAN Card Centre</a
          >
          <a
            class="ms"
            href="#service-atm-franchise"
            data-service="atm-franchise"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <rect x="3" y="3" width="18" height="18" rx="3" />
                <rect x="7" y="7" width="10" height="4" rx="1" />
                <path
                  d="M8 15h.01M12 15h.01M16 15h.01M8 18h.01M12 18h.01M16 18h.01"
                /></svg></i
            >ATM Franchise</a
          >
          <a class="ms" href="#service-atm-centre" data-service="atm-centre"
            ><i
              ><svg
                stroke="#fff"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M4 21V5l8-3 8 3v16M9 9h.01M9 13h.01M9 17h.01M15 9h.01M15 13h.01M15 17h.01"
                /></svg></i
            >ATM Centre</a
          >
          <a class="ms" href="#services" style="color: var(--orange)"
            >View all services &rarr;</a
          >
        </div>
        
        <a class="m-link" href="retailer.php" data-spy>Retailer</a>
        <a class="m-link" href="distributer.php" data-spy>Distributer</a>
        <a class="m-link" href="#" data-spy> Master Distributer</a>
        <div class="m-actions">
          <!-- <a href="#" class="btn btn-light">Login</a> -->
          <a href="contact.php" class="btn btn-primary">Contact Us</a>
        </div>
      </div>
    </header>