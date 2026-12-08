<?php
/**
 * Web Optimizer - Modular Footer Component with Expandable Mobile Drawer
 * https://www.weboptimizer.in
 * Brand: Web Optimizer
 */
$base_path = $base_path ?? './';
?>
  <!-- REDESIGNED MODERN LUXURY FOOTER -->
  <style>
    .wo-luxury-footer {
      background: radial-gradient(ellipse at 50% 0%, rgba(212, 175, 55, 0.08) 0%, transparent 65%),
                  linear-gradient(180deg, #060a15 0%, #03050b 100%);
      border-top: 1px solid rgba(212, 175, 55, 0.28);
      padding: 64px 0 28px 0;
      position: relative;
      z-index: 2;
    }
    .wo-footer-cta-strip {
      background: linear-gradient(135deg, rgba(15, 24, 48, 0.92) 0%, rgba(8, 13, 26, 0.96) 100%);
      border: 1px solid rgba(212, 175, 55, 0.32);
      border-radius: 20px;
      padding: 32px 36px;
      margin-bottom: 52px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55), 0 0 30px rgba(212, 175, 55, 0.08);
    }
    .wo-footer-grid {
      display: grid;
      grid-template-columns: 1.35fr 0.9fr 1.05fr 1.05fr 1.15fr;
      gap: 32px;
      padding-bottom: 44px;
      border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }
    .wo-footer-col h4 {
      font-family: var(--font-display);
      font-size: 14px;
      font-weight: 700;
      color: var(--gold-light);
      text-transform: uppercase;
      letter-spacing: 0.9px;
      margin-bottom: 18px;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(212, 175, 55, 0.2);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .wo-footer-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 9px;
    }
    .wo-footer-list li a {
      color: #cbd5e1;
      font-size: 13px;
      font-weight: 500;
      text-decoration: none !important;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition-luxury);
      line-height: 1.45;
    }
    .wo-footer-list li a i.link-arrow {
      font-size: 10px;
      color: var(--gold-primary);
      opacity: 0.7;
      transition: transform 0.25s ease, opacity 0.25s ease;
    }
    .wo-footer-list li a:hover {
      color: var(--gold-light) !important;
      transform: translateX(4px);
    }
    .wo-footer-list li a:hover i.link-arrow {
      opacity: 1;
      transform: translateX(2px);
    }
    .wo-social-row {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 18px;
    }
    .wo-social-btn {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: rgba(15, 22, 41, 0.85);
      border: 1px solid rgba(212, 175, 55, 0.25);
      color: var(--gold-light) !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      text-decoration: none !important;
      transition: var(--transition-luxury);
    }
    .wo-social-btn:hover {
      background: var(--gold-primary);
      color: #04070e !important;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
    }
    .wo-city-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-top: 14px;
    }
    .wo-city-pill {
      font-size: 11px;
      color: #cbd5e1 !important;
      background: rgba(15, 22, 41, 0.75);
      border: 1px solid rgba(148, 163, 184, 0.2);
      padding: 4px 10px;
      border-radius: 999px;
      text-decoration: none !important;
      transition: var(--transition-luxury);
    }
    .wo-city-pill:hover {
      border-color: var(--gold-primary);
      color: var(--gold-light) !important;
      background: rgba(212, 175, 55, 0.12);
    }
    .wo-footer-hubs-section {
      padding: 26px 0;
      border-bottom: 1px solid rgba(148, 163, 184, 0.12);
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .wo-hub-card {
      background: rgba(15, 22, 41, 0.55);
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 16px;
      padding: 18px 20px;
    }
    .wo-hub-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 12px;
    }
    .wo-hub-card-title {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.9px;
      color: var(--gold-light);
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    .wo-hub-card-link {
      font-size: 11.5px;
      color: var(--gold-primary) !important;
      font-weight: 700;
      text-decoration: none !important;
    }
    .wo-hub-card-link:hover {
      color: var(--gold-light) !important;
    }
    .wo-hub-card .wo-city-pills {
      margin-top: 0;
      gap: 7px;
    }
    .wo-footer-bottom {
      padding-top: 24px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      font-size: 12.5px;
      color: var(--text-muted);
    }
    .wo-footer-bottom-links {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 18px;
    }
    .wo-footer-bottom-links a {
      color: #cbd5e1;
      text-decoration: none;
      font-size: 12.5px;
      font-weight: 500;
      transition: var(--transition-luxury);
    }
    .wo-footer-bottom-links a:hover {
      color: var(--gold-light);
    }
    @media (max-width: 1199px) {
      .wo-footer-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    @media (max-width: 991px) {
      .wo-footer-hubs-section {
        grid-template-columns: 1fr;
      }
    }
    @media (max-width: 767px) {
      .wo-luxury-footer {
        padding: 44px 0 24px 0;
      }
      .wo-footer-cta-strip {
        padding: 24px 20px;
        margin-bottom: 36px;
        text-align: center;
        justify-content: center;
      }
      .wo-footer-grid {
        grid-template-columns: 1fr;
        gap: 28px;
      }
      .wo-hub-card {
        padding: 16px;
      }
      .wo-footer-bottom {
        flex-direction: column;
        text-align: center;
        justify-content: center;
      }
      .wo-footer-bottom-links {
        justify-content: center;
        gap: 14px;
      }
    }
  </style>

  <footer class="wo-luxury-footer">
    <div class="container">
      <!-- Top Executive CTA Banner -->
      <div class="wo-footer-cta-strip">
        <div style="max-width: 660px;">
          <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; color: var(--gold-primary); font-weight: 700; margin-bottom: 6px;">
            <i class="fa-solid fa-bolt me-1"></i> Start Your Digital Transformation in Odisha
          </div>
          <h3 style="font-family: var(--font-display); font-size: clamp(1.35rem, 2.5vw, 1.85rem); color: #fff; font-weight: 800; margin-bottom: 6px;">
            Need a High-Speed Website, Custom Billing App, or #1 Google Ranking?
          </h3>
          <p style="font-size: 13.5px; color: var(--text-muted); margin: 0;">
            Consult directly with the <strong>Web Optimizer</strong> Engineering Team. Get a custom roadmap &amp; quotation within 2 hours.
          </p>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2">
          <button type="button" class="btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding: 12px 22px; font-size: 13px;">
            <i class="fa-solid fa-file-signature"></i> Request Proposal
          </button>
          <a href="<?php echo $base_path; ?>contact" class="btn-luxury-outline" style="padding: 12px 20px; font-size: 13px;">
            <i class="fa-solid fa-envelope"></i> Contact Us Page
          </a>
          <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" class="btn-luxury-outline" style="border-color: #25d366; color: #25d366; padding: 12px 20px; font-size: 13px;">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp Live
          </a>
        </div>
      </div>

      <!-- Main 5-Column Footer Grid -->
      <div class="wo-footer-grid">
        <!-- Col 1: Brand Identity, Stats & Social Media -->
        <div class="wo-footer-col">
          <a href="<?php echo $base_path; ?>" class="d-inline-block mb-3">
            <img src="<?php echo $base_path; ?>assets/images/weboptimizer-logo.webp" 
                 alt="Web Optimizer - Premier Website Design, Billing Software & Digital Marketing Agency" 
                 title="Web Optimizer | Official Footer Brand Logo"
                 draggable="false"
                 style="height:44px; object-fit:contain;"
                 onerror="this.style.display='none';">
          </a>
          <p style="color:var(--text-muted); font-size:13px; line-height:1.7; margin-bottom:14px;">
            <strong>Web Optimizer</strong> is a premier website engineering, custom <strong>Quotation &amp; GST Billing Software</strong>, AI SEO, Social Media, and performance marketing agency operating across <strong>Odisha</strong> &amp; <strong>Bengaluru (Karnataka)</strong> since 2017.
          </p>
          <div class="d-flex flex-wrap gap-2 mb-2">
            <span style="font-size:11px; background:rgba(212,175,55,0.1); border:1px solid var(--border-gold); color:var(--gold-light); padding:3px 10px; border-radius:999px; font-weight:600;">158+ Projects</span>
            <span style="font-size:11px; background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.3); color:#34d399; padding:3px 10px; border-radius:999px; font-weight:600;">50 Bangalore Areas</span>
            <span style="font-size:11px; background:rgba(56,189,248,0.1); border:1px solid rgba(56,189,248,0.3); color:#38bdf8; padding:3px 10px; border-radius:999px; font-weight:600;">50 Odisha Cities</span>
          </div>
          <div class="wo-social-row" aria-label="Official Web Optimizer Social Media Links">
            <a href="https://www.instagram.com/weboptimizer.in/" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Follow Web Optimizer on Instagram" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.facebook.com/profile.php?id=100065147613556" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Follow Web Optimizer on Facebook" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.youtube.com/@weboptimizer-in" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Subscribe to Web Optimizer on YouTube" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://www.linkedin.com/in/weboptimizer-in/" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Connect with Web Optimizer on LinkedIn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://wa.me/917735973818" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Chat on WhatsApp" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="mailto:info@weboptimizer.in" class="wo-social-btn" title="Email Web Optimizer" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
          </div>
        </div>

        <!-- Col 2: Navigation & Company Hub (Locations, Guides, Contact Us) -->
        <div class="wo-footer-col">
          <h4><i class="fa-solid fa-compass"></i> Quick Navigation</h4>
          <ul class="wo-footer-list">
            <li><a href="<?php echo $base_path; ?>"><i class="fa-solid fa-chevron-right link-arrow"></i> Home</a></li>
            <li><a href="<?php echo $base_path; ?>services"><i class="fa-solid fa-chevron-right link-arrow"></i> All 50 Digital Services</a></li>
            <li><a href="<?php echo $base_path; ?>locations" style="color:var(--gold-light); font-weight:700;"><i class="fa-solid fa-map-location-dot" style="color:var(--gold-primary); font-size:12px;"></i> Odisha 50 Locations</a></li>
            <li><a href="<?php echo $base_path; ?>blog" style="color:var(--gold-light); font-weight:700;"><i class="fa-solid fa-book-open" style="color:var(--gold-primary); font-size:12px;"></i> Business Guides (128)</a></li>
            <li><a href="<?php echo $base_path; ?>contact" style="color:var(--gold-light); font-weight:700;"><i class="fa-solid fa-paper-plane" style="color:var(--gold-primary); font-size:12px;"></i> Contact Us</a></li>
            <li><a href="<?php echo $base_path; ?>#portfolio"><i class="fa-solid fa-chevron-right link-arrow"></i> Client Case Studies</a></li>
            <li><a href="<?php echo $base_path; ?>about"><i class="fa-solid fa-chevron-right link-arrow"></i> About Web Optimizer</a></li>
            <li><a href="<?php echo $base_path; ?>#faqs"><i class="fa-solid fa-chevron-right link-arrow"></i> Frequently Asked Questions</a></li>
          </ul>
        </div>

        <!-- Col 3: Web, Apps & Billing Software -->
        <div class="wo-footer-col">
          <h4><i class="fa-solid fa-laptop-code"></i> Web &amp; Custom Apps</h4>
          <ul class="wo-footer-list">
            <li><a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" style="color:var(--gold-light); font-weight:700;"><i class="fa-solid fa-file-invoice-dollar" style="color:var(--gold-primary); font-size:12px;"></i> Quotation &amp; Billing App Service</a></li>
            <li><a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking"><i class="fa-solid fa-chevron-right link-arrow"></i> Doctor Appointment Booking</a></li>
            <li><a href="<?php echo $base_path; ?>service/school-website-maintenance"><i class="fa-solid fa-chevron-right link-arrow"></i> School Website Maintenance</a></li>
            <li><a href="<?php echo $base_path; ?>service/mobile-application-development"><i class="fa-solid fa-chevron-right link-arrow"></i> Mobile Application Service</a></li>
            <li><a href="<?php echo $base_path; ?>service/website-development"><i class="fa-solid fa-chevron-right link-arrow"></i> Website Design Service</a></li>
            <li><a href="<?php echo $base_path; ?>service/wordpress-development"><i class="fa-solid fa-chevron-right link-arrow"></i> Custom WordPress Dev</a></li>
            <li><a href="<?php echo $base_path; ?>service/ecommerce-development"><i class="fa-solid fa-chevron-right link-arrow"></i> WooCommerce E-Commerce</a></li>
            <li><a href="<?php echo $base_path; ?>service/custom-web-application"><i class="fa-solid fa-chevron-right link-arrow"></i> Web Application Service</a></li>
            <li><a href="<?php echo $base_path; ?>service/website-maintenance"><i class="fa-solid fa-chevron-right link-arrow"></i> Website Maintenance AMC</a></li>
          </ul>
        </div>

        <!-- Col 4: Digital Marketing, AI SEO & Branding -->
        <div class="wo-footer-col">
          <h4><i class="fa-solid fa-chart-line"></i> SEO, Ads &amp; Growth</h4>
          <ul class="wo-footer-list">
            <li><a href="<?php echo $base_path; ?>service/digital-marketing"><i class="fa-solid fa-chevron-right link-arrow"></i> Digital Marketing Overview</a></li>
            <li><a href="<?php echo $base_path; ?>service/ai-seo"><i class="fa-solid fa-chevron-right link-arrow"></i> AI SEO &amp; Search Dominance</a></li>
            <li><a href="<?php echo $base_path; ?>service/local-seo"><i class="fa-solid fa-chevron-right link-arrow"></i> Local SEO &amp; Google Maps</a></li>
            <li><a href="<?php echo $base_path; ?>service/technical-seo"><i class="fa-solid fa-chevron-right link-arrow"></i> Technical SEO &amp; Speed Audit</a></li>
            <li><a href="<?php echo $base_path; ?>service/performance-marketing"><i class="fa-solid fa-chevron-right link-arrow"></i> Performance Marketing</a></li>
            <li><a href="<?php echo $base_path; ?>service/google-ads"><i class="fa-solid fa-chevron-right link-arrow"></i> Google Ads &ndash; PPC &amp; PMax</a></li>
            <li><a href="<?php echo $base_path; ?>service/paid-social-media"><i class="fa-solid fa-chevron-right link-arrow"></i> Facebook &amp; Instagram Ads</a></li>
            <li><a href="<?php echo $base_path; ?>service/brand-identity-logo"><i class="fa-solid fa-chevron-right link-arrow"></i> Brand Identity &amp; Logo Design</a></li>
            <li><a href="<?php echo $base_path; ?>service/whatsapp-automation"><i class="fa-solid fa-chevron-right link-arrow"></i> Official WhatsApp Automation</a></li>
          </ul>
        </div>

        <!-- Col 5: Direct Contact Info & Odisha City Hubs -->
        <div class="wo-footer-col">
          <h4><i class="fa-solid fa-headset"></i> Get In Touch</h4>
          <ul class="wo-footer-list">
            <li>
              <a href="tel:+917735973818" style="color:#fff; font-weight:700;">
                <i class="fa-solid fa-phone" style="color:var(--gold-primary); width:16px;"></i> +91 77359 73818
              </a>
            </li>
            <li>
              <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" style="color:#25d366; font-weight:600;">
                <i class="fa-brands fa-whatsapp" style="color:#25d366; width:16px;"></i> WhatsApp Priority Support
              </a>
            </li>
            <li>
              <a href="mailto:info@weboptimizer.in">
                <i class="fa-solid fa-envelope" style="color:var(--gold-primary); width:16px;"></i> info@weboptimizer.in
              </a>
            </li>
            <li style="color:var(--text-muted); font-size:12.5px; display:flex; align-items:flex-start; gap:8px; margin-top:4px;">
              <i class="fa-solid fa-location-dot" style="color:var(--gold-primary); width:16px; margin-top:4px;"></i>
              <span><strong>Odisha HQ:</strong> Bhubaneswar, Khordha District, Odisha 751001, India</span>
            </li>
            <li style="color:var(--text-muted); font-size:12.5px; display:flex; align-items:flex-start; gap:8px; margin-top:4px;">
              <i class="fa-solid fa-building" style="color:var(--gold-primary); width:16px; margin-top:4px;"></i>
              <span><strong>Bangalore Office:</strong> Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067</span>
            </li>
            <li style="color:var(--text-dim); font-size:12px; display:flex; align-items:center; gap:8px;">
              <i class="fa-regular fa-clock" style="color:var(--gold-primary); width:16px;"></i>
              <span>Mon &ndash; Sun: 08:00 AM &ndash; 10:00 PM IST</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Dedicated Full-Width Regional Service Hubs Strip (Bangalore 50 Areas + Odisha 50 Cities) -->
      <div class="wo-footer-hubs-section" aria-label="Highlighted Bangalore & Odisha Service Locations">
        <div class="wo-hub-card">
          <div class="wo-hub-card-head">
            <span class="wo-hub-card-title">
              <i class="fa-solid fa-city" style="color:var(--gold-primary);"></i> Bangalore Service Hubs (50 Areas &bull; 40 km Belt)
            </span>
            <a href="<?php echo $base_path; ?>bangalore" class="wo-hub-card-link">View All 50 Areas &rarr;</a>
          </div>
          <div class="wo-city-pills">
            <a href="<?php echo $base_path; ?>bangalore/location/kr-puram" class="wo-city-pill" style="border-color:var(--gold-primary); color:var(--gold-light) !important;">KR Puram (Office)</a>
            <a href="<?php echo $base_path; ?>bangalore/location/whitefield" class="wo-city-pill">Whitefield</a>
            <a href="<?php echo $base_path; ?>bangalore/location/koramangala" class="wo-city-pill">Koramangala</a>
            <a href="<?php echo $base_path; ?>bangalore/location/indiranagar" class="wo-city-pill">Indiranagar</a>
            <a href="<?php echo $base_path; ?>bangalore/location/hsr-layout" class="wo-city-pill">HSR Layout</a>
            <a href="<?php echo $base_path; ?>bangalore/location/electronic-city" class="wo-city-pill">Electronic City</a>
            <a href="<?php echo $base_path; ?>bangalore/location/marathahalli" class="wo-city-pill">Marathahalli</a>
            <a href="<?php echo $base_path; ?>bangalore/location/bellandur" class="wo-city-pill">Bellandur</a>
            <a href="<?php echo $base_path; ?>bangalore/location/sarjapur-road" class="wo-city-pill">Sarjapur Road</a>
            <a href="<?php echo $base_path; ?>bangalore/location/hebbal" class="wo-city-pill">Hebbal</a>
            <a href="<?php echo $base_path; ?>bangalore/location/yelahanka" class="wo-city-pill">Yelahanka</a>
            <a href="<?php echo $base_path; ?>bangalore/location/jayanagar" class="wo-city-pill">Jayanagar</a>
            <a href="<?php echo $base_path; ?>bangalore/location/jp-nagar" class="wo-city-pill">JP Nagar</a>
            <a href="<?php echo $base_path; ?>bangalore/location/btm-layout" class="wo-city-pill">BTM Layout</a>
            <a href="<?php echo $base_path; ?>bangalore/location/mahadevapura" class="wo-city-pill">Mahadevapura</a>
            <a href="<?php echo $base_path; ?>bangalore/location/malleswaram" class="wo-city-pill">Malleswaram</a>
            <a href="<?php echo $base_path; ?>bangalore/location/rajajinagar" class="wo-city-pill">Rajajinagar</a>
            <a href="<?php echo $base_path; ?>bangalore/location/devanahalli" class="wo-city-pill">Devanahalli</a>
            <a href="<?php echo $base_path; ?>bangalore" class="wo-city-pill" style="border-color:var(--gold-primary); color:var(--gold-light) !important;">+32 More Bangalore Areas &rarr;</a>
          </div>
        </div>

        <div class="wo-hub-card">
          <div class="wo-hub-card-head">
            <span class="wo-hub-card-title">
              <i class="fa-solid fa-map-location-dot" style="color:var(--gold-primary);"></i> Major Odisha Service Hubs (50 Cities &bull; 30 Districts)
            </span>
            <a href="<?php echo $base_path; ?>locations" class="wo-hub-card-link">View All 50 Cities &rarr;</a>
          </div>
          <div class="wo-city-pills">
            <a href="<?php echo $base_path; ?>location/bhubaneswar" class="wo-city-pill" style="border-color:var(--gold-primary); color:var(--gold-light) !important;">Bhubaneswar (HQ)</a>
            <a href="<?php echo $base_path; ?>location/cuttack" class="wo-city-pill">Cuttack</a>
            <a href="<?php echo $base_path; ?>location/rourkela" class="wo-city-pill">Rourkela</a>
            <a href="<?php echo $base_path; ?>location/berhampur" class="wo-city-pill">Berhampur</a>
            <a href="<?php echo $base_path; ?>location/sambalpur" class="wo-city-pill">Sambalpur</a>
            <a href="<?php echo $base_path; ?>location/puri" class="wo-city-pill">Puri</a>
            <a href="<?php echo $base_path; ?>location/balasore" class="wo-city-pill">Balasore</a>
            <a href="<?php echo $base_path; ?>location/jharsuguda" class="wo-city-pill">Jharsuguda</a>
            <a href="<?php echo $base_path; ?>location/angul" class="wo-city-pill">Angul</a>
            <a href="<?php echo $base_path; ?>location/paradeep" class="wo-city-pill">Paradeep</a>
            <a href="<?php echo $base_path; ?>location/baripada" class="wo-city-pill">Baripada</a>
            <a href="<?php echo $base_path; ?>location/bhadrak" class="wo-city-pill">Bhadrak</a>
            <a href="<?php echo $base_path; ?>location/jajpur" class="wo-city-pill">Jajpur</a>
            <a href="<?php echo $base_path; ?>location/koraput" class="wo-city-pill">Koraput</a>
            <a href="<?php echo $base_path; ?>location/jeypore" class="wo-city-pill">Jeypore</a>
            <a href="<?php echo $base_path; ?>location/rayagada" class="wo-city-pill">Rayagada</a>
            <a href="<?php echo $base_path; ?>location/dhenkanal" class="wo-city-pill">Dhenkanal</a>
            <a href="<?php echo $base_path; ?>location/balangir" class="wo-city-pill">Balangir</a>
            <a href="<?php echo $base_path; ?>locations" class="wo-city-pill" style="border-color:var(--gold-primary); color:var(--gold-light) !important;">+32 More Odisha Cities &rarr;</a>
          </div>
        </div>
      </div>

      <!-- Footer Bottom Copyright & Quick Links -->
      <div class="wo-footer-bottom">
        <div>
          &copy; 2017 &ndash; <?php echo date('Y'); ?> <strong>Web Optimizer</strong> (weboptimizer.in). All Rights Reserved. Engineered by <strong>Web Optimizer</strong>.
        </div>
        <div class="wo-footer-bottom-links">
          <a href="<?php echo $base_path; ?>bangalore" style="color:var(--gold-light); font-weight:700;">Bangalore (50 Areas)</a>
          <a href="<?php echo $base_path; ?>bangalore/blog">Bangalore Blogs (48)</a>
          <a href="<?php echo $base_path; ?>services">Services (50)</a>
          <a href="<?php echo $base_path; ?>locations">Odisha (50)</a>
          <a href="<?php echo $base_path; ?>blog">Guides (128)</a>
          <a href="<?php echo $base_path; ?>contact">Contact Us</a>
          <a href="<?php echo $base_path; ?>sitemap.xml">XML Sitemap</a>
          <a href="<?php echo $base_path; ?>llms.txt" title="AI & LLM Context Index (llms.txt)">LLMs.txt</a>
          <a href="#navbar" onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;" style="color:var(--gold-primary); font-weight:700;">
            <i class="fa-solid fa-arrow-up"></i> Back to Top
          </a>
        </div>
      </div>
    </div>
  </footer>

  <!-- BOOTSTRAP 5 OFFCANVAS MOBILE NAVIGATION DRAWER WITH ACCORDION SUB-MENUS -->
  <div class="offcanvas offcanvas-end luxury-offcanvas" tabindex="-1" id="luxuryMobileNav" aria-labelledby="luxuryMobileNavLabel">
    <div class="offcanvas-header">
      <div class="d-flex align-items-center gap-2">
        <img src="<?php echo $base_path; ?>assets/images/weboptimizer-icon.webp" 
             alt="Web Optimizer Crest Icon" 
             title="Web Optimizer Mobile Navigation Crest"
             draggable="false"
             style="width:28px; height:28px; border-radius:6px; object-fit:contain;"
             onerror="this.style.display='none';">
        <span class="offcanvas-title" id="luxuryMobileNavLabel" style="font-family: var(--font-display); font-weight:700; color:var(--gold-primary); letter-spacing:1px; font-size:16px;">WEB OPTIMIZER</span>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
      <div>
        <p style="font-size:12px; color:var(--text-dim); margin-bottom:14px;">Senior Web Developer &amp; Full-Service Digital Agency</p>
        
        <!-- Mobile Navigation Accordion -->
        <div class="accordion offcanvas-accordion mb-4" id="mobileMenuAccordion">
          
          <!-- Home & Quick Pills -->
          <div class="py-2 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
            <a href="<?php echo $base_path; ?>" class="text-white text-decoration-none fw-semibold" style="font-size:14px;">
              <i class="fa-solid fa-house me-2" style="color:var(--gold-primary);"></i> Home
            </a>
            <a href="<?php echo $base_path; ?>services" class="badge text-decoration-none" style="background:rgba(212,175,55,0.15); border:1px solid var(--border-gold); color:var(--gold-light); font-size:11px;">
              <i class="fa-solid fa-layer-group me-1"></i> 50 Services
            </a>
          </div>

          <!-- Digital Marketing (Complete Submenu) -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileDM">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileDM" aria-expanded="false" aria-controls="collapseMobileDM">
                <i class="fa-solid fa-bullhorn me-2" style="color:var(--gold-primary);"></i> Digital Marketing
              </button>
            </h2>
            <div id="collapseMobileDM" class="accordion-collapse collapse" aria-labelledby="headingMobileDM" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/digital-marketing" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">Digital Marketing Overview</a>
                <a href="<?php echo $base_path; ?>service/social-media-marketing" class="offcanvas-sub-link">Social Media Marketing (SMM)</a>
                <a href="<?php echo $base_path; ?>service/facebook-marketing" class="offcanvas-sub-link">Facebook Marketing &amp; Ads</a>
                <a href="<?php echo $base_path; ?>service/instagram-marketing" class="offcanvas-sub-link">Instagram Marketing &amp; Reels</a>
                <a href="<?php echo $base_path; ?>service/linkedin-marketing" class="offcanvas-sub-link">LinkedIn B2B Marketing</a>
                <a href="<?php echo $base_path; ?>service/youtube-marketing" class="offcanvas-sub-link">YouTube Video Marketing</a>
                <a href="<?php echo $base_path; ?>service/influencer-marketing" class="offcanvas-sub-link">Influencer Marketing &amp; UGC</a>
                <a href="<?php echo $base_path; ?>services" class="offcanvas-sub-link fw-semibold" style="color:var(--gold-primary);">View All 50 Services &rarr;</a>
              </div>
            </div>
          </div>

          <!-- Web, Apps & Billing Software -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileWeb">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileWeb" aria-expanded="false" aria-controls="collapseMobileWeb">
                <i class="fa-solid fa-laptop-code me-2" style="color:var(--gold-primary);"></i> Website &amp; Custom Apps
              </button>
            </h2>
            <div id="collapseMobileWeb" class="accordion-collapse collapse" aria-labelledby="headingMobileWeb" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);"><i class="fa-solid fa-file-invoice-dollar me-1"></i> Quotation, Billing &amp; Invoice App</a>
                <a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking" class="offcanvas-sub-link">Hospital &amp; Doctor Appointment Booking</a>
                <a href="<?php echo $base_path; ?>service/school-website-maintenance" class="offcanvas-sub-link">School Website Maintenance</a>
                <a href="<?php echo $base_path; ?>service/mobile-application-development" class="offcanvas-sub-link">Mobile Application Service</a>
                <a href="<?php echo $base_path; ?>service/website-development" class="offcanvas-sub-link">UI-UX Website Design</a>
                <a href="<?php echo $base_path; ?>service/wordpress-development" class="offcanvas-sub-link">WordPress Development</a>
                <a href="<?php echo $base_path; ?>service/ecommerce-development" class="offcanvas-sub-link">WooCommerce E-Commerce</a>
                <a href="<?php echo $base_path; ?>service/shopify-development" class="offcanvas-sub-link">Shopify Development</a>
                <a href="<?php echo $base_path; ?>service/custom-web-application" class="offcanvas-sub-link">Custom Web Applications</a>
                <a href="<?php echo $base_path; ?>service/api-integrations" class="offcanvas-sub-link">API &amp; Webhooks</a>
                <a href="<?php echo $base_path; ?>service/website-maintenance" class="offcanvas-sub-link">Website Maintenance AMC</a>
              </div>
            </div>
          </div>

          <!-- AI SEO & Growth -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileSEO">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileSEO" aria-expanded="false" aria-controls="collapseMobileSEO">
                <i class="fa-solid fa-chart-line me-2" style="color:var(--gold-primary);"></i> AI SEO &amp; Growth
              </button>
            </h2>
            <div id="collapseMobileSEO" class="accordion-collapse collapse" aria-labelledby="headingMobileSEO" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/ai-seo" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">AI SEO Overview</a>
                <a href="<?php echo $base_path; ?>service/seo-audit" class="offcanvas-sub-link">SEO Audit Services</a>
                <a href="<?php echo $base_path; ?>service/local-seo" class="offcanvas-sub-link">Local SEO &amp; Google Maps</a>
                <a href="<?php echo $base_path; ?>service/technical-seo" class="offcanvas-sub-link">Technical SEO</a>
                <a href="<?php echo $base_path; ?>service/on-page-seo" class="offcanvas-sub-link">On-Page SEO</a>
                <a href="<?php echo $base_path; ?>service/off-page-seo" class="offcanvas-sub-link">Off-Page SEO</a>
                <a href="<?php echo $base_path; ?>service/link-building" class="offcanvas-sub-link">Link Building Services</a>
                <a href="<?php echo $base_path; ?>service/content-writing" class="offcanvas-sub-link">Content Writing Agency</a>
              </div>
            </div>
          </div>

          <!-- Performance Marketing -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileAds">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileAds" aria-expanded="false" aria-controls="collapseMobileAds">
                <i class="fa-solid fa-bullseye me-2" style="color:var(--gold-primary);"></i> Performance Ads
              </button>
            </h2>
            <div id="collapseMobileAds" class="accordion-collapse collapse" aria-labelledby="headingMobileAds" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/performance-marketing" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">Performance Marketing Hub</a>
                <a href="<?php echo $base_path; ?>service/google-ads" class="offcanvas-sub-link">Google Ads &ndash; PPC &amp; PMax</a>
                <a href="<?php echo $base_path; ?>service/paid-social-media" class="offcanvas-sub-link">Paid Social Media Ads</a>
                <a href="<?php echo $base_path; ?>service/lead-generation" class="offcanvas-sub-link">Lead Generation Funnels</a>
                <a href="<?php echo $base_path; ?>service/search-engine-marketing" class="offcanvas-sub-link">Search Engine Marketing</a>
                <a href="<?php echo $base_path; ?>service/email-marketing" class="offcanvas-sub-link">Email Marketing &amp; Klaviyo</a>
                <a href="<?php echo $base_path; ?>service/affiliate-marketing" class="offcanvas-sub-link">Affiliate Marketing</a>
              </div>
            </div>
          </div>

          <!-- Branding & Creative -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileBrand">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileBrand" aria-expanded="false" aria-controls="collapseMobileBrand">
                <i class="fa-solid fa-bezier-curve me-2" style="color:var(--gold-primary);"></i> Branding &amp; Design
              </button>
            </h2>
            <div id="collapseMobileBrand" class="accordion-collapse collapse" aria-labelledby="headingMobileBrand" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/branding-design" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">Branding Overview</a>
                <a href="<?php echo $base_path; ?>service/brand-identity-logo" class="offcanvas-sub-link">Brand Identity &amp; Logo Design</a>
                <a href="<?php echo $base_path; ?>service/brand-strategy" class="offcanvas-sub-link">Brand Strategy &amp; Positioning</a>
                <a href="<?php echo $base_path; ?>service/corporate-branding" class="offcanvas-sub-link">Corporate Branding Systems</a>
                <a href="<?php echo $base_path; ?>service/marketing-collaterals" class="offcanvas-sub-link">Marketing Collaterals</a>
                <a href="<?php echo $base_path; ?>service/creative-advertising" class="offcanvas-sub-link">Creative Advertising</a>
                <a href="<?php echo $base_path; ?>service/brand-consulting" class="offcanvas-sub-link">Brand Consulting</a>
              </div>
            </div>
          </div>

          <!-- Allied Services & Automation -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileAllied">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileAllied" aria-expanded="false" aria-controls="collapseMobileAllied">
                <i class="fa-solid fa-gears me-2" style="color:var(--gold-primary);"></i> Allied Automation &amp; Growth
              </button>
            </h2>
            <div id="collapseMobileAllied" class="accordion-collapse collapse" aria-labelledby="headingMobileAllied" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>service/whatsapp-automation" class="offcanvas-sub-link">WhatsApp Automation</a>
                <a href="<?php echo $base_path; ?>service/google-my-business" class="offcanvas-sub-link">Google My Business (GMB)</a>
                <a href="<?php echo $base_path; ?>service/analytics-reporting" class="offcanvas-sub-link">Analytics &amp; Reporting</a>
                <a href="<?php echo $base_path; ?>service/online-reputation" class="offcanvas-sub-link">Reputation Management (ORM)</a>
                <a href="<?php echo $base_path; ?>service/strategy-consulting" class="offcanvas-sub-link">Strategy &amp; Consulting</a>
              </div>
            </div>
          </div>

          <!-- Bangalore Locations (50 Areas - 40 km Radius) -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileBlore">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileBlore" aria-expanded="false" aria-controls="collapseMobileBlore">
                <i class="fa-solid fa-city me-2" style="color:var(--gold-primary);"></i> Bangalore (50 Areas &bull; 40 km)
              </button>
            </h2>
            <div id="collapseMobileBlore" class="accordion-collapse collapse" aria-labelledby="headingMobileBlore" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>bangalore" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">Bangalore Hub (50 Areas)</a>
                <a href="<?php echo $base_path; ?>bangalore/services" class="offcanvas-sub-link">Bangalore Services (30)</a>
                <a href="<?php echo $base_path; ?>bangalore/blog" class="offcanvas-sub-link">Bangalore Blogs (48)</a>
                <a href="<?php echo $base_path; ?>bangalore/contact" class="offcanvas-sub-link">Bangalore Office (KR Puram)</a>
                <a href="<?php echo $base_path; ?>bangalore/location/whitefield" class="offcanvas-sub-link">Whitefield &amp; ITPL</a>
                <a href="<?php echo $base_path; ?>bangalore/location/koramangala" class="offcanvas-sub-link">Koramangala</a>
                <a href="<?php echo $base_path; ?>bangalore/location/indiranagar" class="offcanvas-sub-link">Indiranagar</a>
                <a href="<?php echo $base_path; ?>bangalore/location/hsr-layout" class="offcanvas-sub-link">HSR Layout</a>
                <a href="<?php echo $base_path; ?>bangalore/location/electronic-city" class="offcanvas-sub-link">Electronic City</a>
                <a href="<?php echo $base_path; ?>bangalore/location/hebbal" class="offcanvas-sub-link">Hebbal &amp; Manyata</a>
              </div>
            </div>
          </div>

          <!-- Odisha Locations (50 Cities) -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingMobileLocs">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMobileLocs" aria-expanded="false" aria-controls="collapseMobileLocs">
                <i class="fa-solid fa-map-location-dot me-2" style="color:var(--gold-primary);"></i> Odisha (50 Locations)
              </button>
            </h2>
            <div id="collapseMobileLocs" class="accordion-collapse collapse" aria-labelledby="headingMobileLocs" data-bs-parent="#mobileMenuAccordion">
              <div class="accordion-body">
                <a href="<?php echo $base_path; ?>locations" class="offcanvas-sub-link fw-bold" style="color:var(--gold-light);">All 50 Cities Directory</a>
                <a href="<?php echo $base_path; ?>location/bhubaneswar" class="offcanvas-sub-link">Bhubaneswar (HQ)</a>
                <a href="<?php echo $base_path; ?>location/cuttack" class="offcanvas-sub-link">Cuttack</a>
                <a href="<?php echo $base_path; ?>location/rourkela" class="offcanvas-sub-link">Rourkela</a>
                <a href="<?php echo $base_path; ?>location/berhampur" class="offcanvas-sub-link">Berhampur</a>
                <a href="<?php echo $base_path; ?>location/sambalpur" class="offcanvas-sub-link">Sambalpur</a>
                <a href="<?php echo $base_path; ?>location/puri" class="offcanvas-sub-link">Puri</a>
                <a href="<?php echo $base_path; ?>location/balasore" class="offcanvas-sub-link">Balasore</a>
                <a href="<?php echo $base_path; ?>location/jharsuguda" class="offcanvas-sub-link">Jharsuguda</a>
                <a href="<?php echo $base_path; ?>location/angul" class="offcanvas-sub-link">Angul</a>
                <a href="<?php echo $base_path; ?>location/paradeep" class="offcanvas-sub-link">Paradeep</a>
              </div>
            </div>
          </div>

          <!-- Direct Quick Links (Guides & Contact Us) -->
          <div class="py-2 border-bottom border-secondary border-opacity-25">
            <a href="<?php echo $base_path; ?>blog" class="text-white text-decoration-none fw-semibold d-block" style="font-size:14px;">
              <i class="fa-solid fa-book-open me-2" style="color:var(--gold-primary);"></i> Business Guides (125)
            </a>
          </div>
          <div class="py-2">
            <a href="<?php echo $base_path; ?>contact" class="text-white text-decoration-none fw-semibold d-block" style="font-size:14px;">
              <i class="fa-solid fa-envelope me-2" style="color:var(--gold-primary);"></i> Contact Us
            </a>
          </div>

        </div>

        <div class="offcanvas-card p-3 mb-3">
          <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:var(--gold-primary); margin-bottom:6px; font-weight:700;">Direct Engineering Line</div>
          <a href="tel:+917735973818" class="d-flex align-items-center gap-2 text-white mb-2" style="font-size:14px; font-weight:600;"><i class="fa-solid fa-phone text-gold" style="color:var(--gold-primary);"></i> +91 7735973818</a>
          <a href="mailto:info@weboptimizer.in" class="d-flex align-items-center gap-2 text-muted" style="font-size:13px;"><i class="fa-solid fa-envelope text-gold" style="color:var(--gold-primary);"></i> info@weboptimizer.in</a>
        </div>
      </div>

      <div class="d-flex flex-column gap-2 pt-3 border-top border-secondary border-opacity-25">
        <button type="button" class="btn-gold w-100 text-center" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding:12px 20px;">
          <i class="fa-solid fa-file-signature"></i> Request Proposal
        </button>
        <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" class="btn-luxury-outline w-100 text-center" style="border-color: #25d366; color: #25d366; padding:12px 20px;">
          <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
        </a>
      </div>
    </div>
  </div>

  <?php
  // Simple, Non-Confusing Service Options for All Enquiry Forms
  $simple_enquiry_services = [
      'Website Design Service',
      'Digital Marketing Service',
      'Hospital & Doctor Appointment Booking with Payment',
      'School Website Design & Maintenance',
      'Quotation & Billing Application Service',
      'Paid Google Ads Service',
      'Meta Paid Ads (Facebook & Instagram)',
      'Mobile Application Development Service',
      'Web Application Development Service',
      'SEO & Google Maps Ranking Service',
      'Other Custom Service / Consultation'
  ];
  $preselected_service = '';
  if (!empty($service['title'])) {
      $preselected_service = $service['title'];
  }
  $preselected_location = '';
  if (($region_state ?? '') === 'karnataka') {
      if (!empty($loc['name'])) {
          $preselected_location = $loc['name'] . ', Bangalore';
      } else {
          $preselected_location = 'Bengaluru, Karnataka';
      }
  } elseif (!empty($location['name'])) {
      $preselected_location = $location['name'] . ', Odisha';
  }
  ?>

  <!-- SIMPLE CUSTOMER-FRIENDLY POPUP ENQUIRY MODAL (AUTO-OPENS AFTER 10 SECONDS) -->
  <div class="modal fade luxury-modal" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
      <div class="modal-content" style="border-radius: 18px; border: 1px solid var(--border-gold);">
        <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
          <div class="d-flex align-items-center gap-3">
            <div class="crest-icon" style="width:42px; height:42px; font-size:18px; border-radius:50%; background:rgba(212,175,55,0.15); border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
              <i class="fa-solid fa-headset" style="color:var(--gold-primary);"></i>
            </div>
            <div>
              <h4 class="modal-title" id="inquiryModalLabel" style="font-family:var(--font-display); font-size:19px; font-weight:700; color:var(--text-white); margin:0;">
                Quick Enquiry &amp; Free Consultation
              </h4>
              <p style="font-size:12.5px; color:var(--text-muted); margin:2px 0 0 0;">
                Share your details below and we will call or WhatsApp you shortly.
              </p>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pt-3 pb-4 px-4">
          <div id="modalFormFeedback" style="display:none; margin-bottom:14px;"></div>
          <form id="modalInquiryForm" onsubmit="handleModalSubmit(event)" novalidate>
            <!-- Anti-Bot Honeypot Field -->
            <div style="position:absolute; left:-9999px; top:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
              <label for="modalWebsiteHp">Leave this field blank</label>
              <input type="text" id="modalWebsiteHp" name="website_url_hp" tabindex="-1" autocomplete="off">
            </div>
            <div class="row g-3">
              <div class="col-12">
                <label for="modalName" class="form-label mb-1" style="font-size:12px; color:var(--gold-light); font-weight:600;">Your Name *</label>
                <input type="text" id="modalName" name="modal_name" autocomplete="name" required maxlength="120" class="luxury-form-input w-100" placeholder="Enter your full name">
              </div>
              <div class="col-12">
                <label for="modalPhone" class="form-label mb-1" style="font-size:12px; color:var(--gold-light); font-weight:600;">Phone / WhatsApp Number (10 Digits) *</label>
                <div class="d-flex gap-2">
                  <select id="modalPhoneCode" name="modal_phone_code" aria-label="Country Code" class="luxury-form-input" style="width:115px; flex-shrink:0; padding-left:10px; padding-right:8px; font-weight:600;">
                    <option value="+91" selected>🇮🇳 +91</option>
                    <option value="+1">🇺🇸 +1</option>
                    <option value="+44">🇬🇧 +44</option>
                    <option value="+971">🇦🇪 +971</option>
                    <option value="+61">🇦🇺 +61</option>
                    <option value="+65">🇸🇬 +65</option>
                    <option value="+966">🇸🇦 +966</option>
                    <option value="+974">🇶🇦 +974</option>
                    <option value="+49">🇩🇪 +49</option>
                    <option value="+33">🇫🇷 +33</option>
                  </select>
                  <input type="tel" id="modalPhone" name="modal_phone" autocomplete="tel-national" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" required class="luxury-form-input w-100 js-phone-10digit" placeholder="10-digit mobile number">
                </div>
              </div>
              <div class="col-12">
                <label for="modalEmail" class="form-label mb-1" style="font-size:12px; color:var(--gold-light); font-weight:600;">Email ID *</label>
                <input type="email" id="modalEmail" name="modal_email" autocomplete="email" inputmode="email" list="woGmailSuggestions" required maxlength="150" class="luxury-form-input w-100 js-smart-gmail-input" placeholder="yourname@gmail.com">
              </div>
              <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <label for="modalLocation" class="form-label mb-0" style="font-size:12px; color:var(--gold-light); font-weight:600;">
                    <i class="fa-solid fa-location-dot me-1"></i>Your Live Area / City
                  </label>
                  <button type="button" onclick="woDetectExactGpsArea('modalLocation', this)" class="wo-gps-detect-btn" title="Pinpoint your exact live locality">
                    <i class="fa-solid fa-location-crosshairs"></i> Detect Exact Area
                  </button>
                </div>
                <input type="text" id="modalLocation" name="modal_location" autocomplete="address-level2" maxlength="100" data-page-fallback="<?php echo htmlspecialchars($preselected_location); ?>" value="<?php echo htmlspecialchars($preselected_location); ?>" class="luxury-form-input w-100 js-auto-live-location" placeholder="Detecting your live area...">
              </div>
              <div class="col-12">
                <label for="modalService" class="form-label mb-1" style="font-size:12px; color:var(--gold-light); font-weight:600;">Select Service *</label>
                <select id="modalService" name="modal_service" class="luxury-form-input w-100">
                  <?php if ($preselected_service !== '' && !in_array($preselected_service, $simple_enquiry_services, true)): ?>
                    <option value="<?php echo htmlspecialchars($preselected_service); ?>" selected><?php echo htmlspecialchars($preselected_service); ?></option>
                  <?php endif; ?>
                  <?php foreach ($simple_enquiry_services as $ses): ?>
                    <option value="<?php echo htmlspecialchars($ses); ?>" <?php echo ($preselected_service === $ses) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($ses); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label for="modalMessage" class="form-label mb-1" style="font-size:12px; color:var(--gold-light); font-weight:600;">Your Requirement (Optional)</label>
                <textarea id="modalMessage" name="modal_message" rows="2" maxlength="1000" class="luxury-form-input w-100" placeholder="Briefly tell us how we can help your business..."></textarea>
              </div>
              <div class="col-12">
                <div class="wo-recaptcha-wrap">
                  <div id="modalRecaptchaWidget" class="wo-recaptcha-slot" aria-label="Google reCAPTCHA verification"></div>
                </div>
              </div>
            </div>
            <div class="mt-3 pt-2">
              <button type="submit" id="modalSubmitBtn" class="btn-gold w-100 justify-content-center" style="padding:12px 22px; font-size:14px; font-weight:700;">
                <i class="fa-solid fa-paper-plane me-1"></i> Submit Enquiry
              </button>
              <div class="text-center mt-2" style="font-size:12px; color:var(--text-muted);">
                Or call / WhatsApp directly: <a href="tel:+917735973818" style="color:var(--gold-light); font-weight:700; text-decoration:none;">+91 77359 73818</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- SHARED SMART GMAIL AUTO-COMPLETE DATALIST -->
  <datalist id="woGmailSuggestions"></datalist>

  <!-- FLOATING ACTIONS BAR -->
  <aside class="floating-actions-bar" aria-label="Quick Actions">
    <a href="tel:+917735973818"
       class="floating-call-btn"
       aria-label="Call +91 77359 73818"
       title="Call Web Optimizer Directly (+91 77359 73818)">
      <i class="fa-solid fa-phone"></i>
      <span class="floating-tooltip"><i class="fa-solid fa-phone me-1" style="color:var(--gold-primary);"></i> Call +91 77359 73818</span>
    </a>
    <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%2C%20I%20am%20interested%20in%20your%20services." 
       target="_blank" 
       rel="noopener noreferrer" 
       class="floating-whatsapp-btn" 
       title="Chat with Senior Engineer on WhatsApp (+91 7735973818)">
      <i class="fa-brands fa-whatsapp"></i>
      <span class="floating-tooltip">Chat on WhatsApp</span>
      <span class="online-indicator-dot"></span>
    </a>
    <button id="backToTopBtn" class="back-to-top-btn" title="Back to top" aria-label="Back to top">
      <i class="fa-solid fa-arrow-up"></i>
    </button>
  </aside>

  <!-- DRM CONTENT & IMAGE PROTECTION TOAST -->
  <div id="woDrmToast" role="status" aria-live="polite">
    <i class="fa-solid fa-shield-halved" style="color:var(--gold-primary);"></i>
    <span>Protected by Web Optimizer Security Shield &mdash; Content &amp; Images are Copyright Protected</span>
  </div>

  <!-- UNIVERSAL SCRIPTS: MULTI-CHANNEL CONTACT ENGINE, ANTI-MALWARE SANITIZER & DRM PROTECTION -->
  <script>
    // =========================================================================
    // 1. CLIENT-SIDE MALWARE & XSS INPUT SANITIZER
    // =========================================================================
    function woSanitizeText(val) {
      if (!val || typeof val !== 'string') return '';
      return val
        .replace(/<\s*script[^>]*>[\s\S]*?<\s*\/\s*script\s*>/gi, '')
        .replace(/<\/?[a-z][^>]*>/gi, '')
        .replace(/(javascript|vbscript|data)\s*:/gi, '')
        .replace(/on(load|error|click|mouseover|focus|submit)\s*=/gi, '')
        .replace(/\b(union\s+select|information_schema|base64_decode|eval\()\b/gi, '')
        .trim();
    }

    // Generate Reference ID
    function woGenerateRefId() {
      const d = new Date();
      const ymd = d.getFullYear().toString() + String(d.getMonth() + 1).padStart(2, '0') + String(d.getDate()).padStart(2, '0');
      const rnd = Math.random().toString(36).substring(2, 7).toUpperCase();
      return 'WO-' + ymd + '-' + rnd;
    }

    // Render feedback alert box inside form
    function woRenderFormAlert(containerEl, type, htmlContent) {
      if (!containerEl) return;
      containerEl.style.display = 'block';
      if (type === 'success') {
        containerEl.innerHTML = `
          <div style="background:rgba(16,185,129,0.14); border:1px solid #10b981; color:#ecfdf5; padding:16px 20px; border-radius:14px; font-size:13.5px; line-height:1.6;">
            ${htmlContent}
          </div>`;
      } else {
        containerEl.innerHTML = `
          <div style="background:rgba(244,63,94,0.14); border:1px solid #f43f5e; color:#ffe4e6; padding:14px 18px; border-radius:12px; font-size:13px; font-weight:600; display:flex; align-items:center; gap:10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color:#f43f5e; font-size:18px;"></i>
            <span>${htmlContent}</span>
          </div>`;
      }
    }

    // Smart Gmail Auto-Complete & Auto-Fix Helper (Google Form Style)
    function woAutoFixGmail(rawVal) {
      let v = woSanitizeText(rawVal || '').toLowerCase().replace(/\s+/g, '');
      if (!v) return '';
      if (v.indexOf('@') === -1) {
        return v + '@gmail.com';
      }
      const parts = v.split('@');
      const user = parts[0];
      const domain = parts.slice(1).join('');
      if (!user) return v;
      const gmailTypos = ['', 'g', 'gm', 'gma', 'gmai', 'gmail', 'gmail.', 'gmail.c', 'gmail.co', 'gmail.con', 'gamil.com', 'gmai.com', 'gmial.com', 'gmail.comm', 'gmal.com'];
      if (gmailTypos.indexOf(domain) !== -1) {
        return user + '@gmail.com';
      }
      return user + '@' + domain;
    }

    // Smart 10-Digit Phone Auto-Fix Helper (Strips +91/0 prefix on paste/autofill & enforces 10 digits)
    function woExtractTenDigitPhone(rawVal) {
      let digits = String(rawVal || '').replace(/\D+/g, '');
      if (digits.length === 12 && digits.indexOf('91') === 0) {
        digits = digits.substring(2);
      } else if (digits.length === 11 && digits.indexOf('0') === 0) {
        digits = digits.substring(1);
      } else if (digits.length > 10) {
        digits = digits.slice(-10);
      }
      return digits.substring(0, 10);
    }

    // Google reCAPTCHA v2 Explicit Multi-Widget Controller (Supports Modal + Page Forms on Same Page)
    window.WO_RECAPTCHA_SITE_KEY = '6Lezl0IuAAAAANKV7DKrswsp7Du1_xXCqdpRUl51';
    // Live Hostinger PHP + MySQL Server API Base URL
    window.WO_SERVER_API_BASE_URL = 'https://api.weboptimizer.in';
    // Optional Google Sheets Apps Script URL (Alternative serverless cloud sync if no PHP+MySQL server is used)
    window.WO_LEADS_CLOUD_API_URL = '';
    window.woRecaptchaWidgetIds = window.woRecaptchaWidgetIds || {};

    window.woInitRecaptchaWidgets = function() {
      if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render !== 'function') return;
      const slots = [
        { key: 'modal', id: 'modalRecaptchaWidget' },
        { key: 'lead', id: 'leadRecaptchaWidget' }
      ];
      slots.forEach(function(slot) {
        const el = document.getElementById(slot.id);
        if (!el || el.dataset.woRendered === '1') return;
        try {
          window.woRecaptchaWidgetIds[slot.key] = grecaptcha.render(el, {
            sitekey: window.WO_RECAPTCHA_SITE_KEY,
            theme: 'dark'
          });
          el.dataset.woRendered = '1';
        } catch (err) {
          // Ignore if already rendered
        }
      });
    };

    // Unified Multi-Channel Submission (Works on PHP+MySQL Servers AND Static GitHub Pages)
    async function woProcessFormSubmission(opts) {
      const name = woSanitizeText(opts.name);
      const email = woAutoFixGmail(opts.email);
      const phoneCode = woSanitizeText(opts.phoneCode || '+91');
      const phone10 = woExtractTenDigitPhone(opts.phone);
      const phone = phone10 ? (phoneCode + ' ' + phone10) : '';
      const location = woSanitizeText(opts.location || '').slice(0, 80);
      const service = woSanitizeText(opts.service || 'General Digital Consultation');
      const message = woSanitizeText(opts.message || '');
      const honeypot = opts.honeypot || '';
      const recaptchaKey = opts.recaptchaKey || '';
      const feedbackEl = opts.feedbackEl;
      const submitBtn = opts.submitBtn;
      const formEl = opts.formEl;

      if (honeypot !== '') return;

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!name || name.length < 2) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter your name.');
        return;
      }
      if (!phone10 || phone10.length !== 10 || (phoneCode === '+91' && !/^[6-9][0-9]{9}$/.test(phone10))) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter a valid 10-digit Phone / WhatsApp number.');
        return;
      }
      if (!email || !emailRegex.test(email)) {
        woRenderFormAlert(feedbackEl, 'error', 'Please enter your Email ID (e.g. yourname@gmail.com).');
        return;
      }

      // Verify Google reCAPTCHA v2 Checkbox
      let recaptchaToken = '';
      if (recaptchaKey) {
        if (typeof grecaptcha === 'undefined' || typeof grecaptcha.getResponse !== 'function') {
          woRenderFormAlert(feedbackEl, 'error', 'Security verification (reCAPTCHA) is loading. Please wait a second and check "I\'m not a robot".');
          return;
        }
        window.woInitRecaptchaWidgets();
        const widgetId = window.woRecaptchaWidgetIds[recaptchaKey];
        recaptchaToken = (widgetId !== undefined) ? grecaptcha.getResponse(widgetId) : '';
        if (!recaptchaToken) {
          woRenderFormAlert(feedbackEl, 'error', 'Please complete the "I\'m not a robot" verification before submitting.');
          return;
        }
      }

      const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Sending Enquiry...';
      }

      // Pack clean source URL + optional user-entered Area so Hostinger MySQL stores exact location (<= 245 chars)
      const cleanPageHref = window.location.origin + window.location.pathname;
      const sourceWithArea = location
        ? (cleanPageHref.slice(0, 236 - location.length) + ' | Area: ' + location)
        : window.location.href.slice(0, 245);

      let refId = woGenerateRefId();
      const waText = `Hello Web Optimizer (Ref: ${refId}),\n\nName: ${name}\nPhone: ${phone}${email ? '\nEmail: ' + email : ''}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nRequirement:\n${message || 'Please call or WhatsApp me regarding this service.'}`;
      let waUrl = `https://wa.me/917735973818?text=${encodeURIComponent(waText)}`;
      const mailSubject = `[${refId}] New Service Enquiry - ${service}${location ? ' (' + location + ')' : ''} - ${name}`;
      const mailUrl = `mailto:info@weboptimizer.in,weboptimizer.in@gmail.com?subject=${encodeURIComponent(mailSubject)}&body=${encodeURIComponent(waText)}`;

      // Channel 1: PHP + MySQL Server Backend (contact-submit.php -> saves into MySQL wo_leads + sends dual emails)
      try {
        const fd = new FormData();
        fd.append('lead_name', name);
        fd.append('lead_email', email);
        fd.append('lead_phone_code', phoneCode);
        fd.append('lead_phone', phone10);
        fd.append('lead_location', location);
        fd.append('lead_service', service);
        fd.append('lead_message', message);
        fd.append('page_url', sourceWithArea);
        fd.append('website_url_hp', honeypot);
        if (recaptchaToken) {
          fd.append('g-recaptcha-response', recaptchaToken);
        }

        const customApiBase = (window.WO_SERVER_API_BASE_URL || localStorage.getItem('wo_server_api_base') || '').trim();
        const submitEndpoint = customApiBase
          ? (customApiBase.replace(/\/+$/, '') + '/contact-submit.php')
          : '<?php echo $base_path; ?>contact-submit.php';

        const res = await fetch(submitEndpoint, {
          method: 'POST',
          body: fd
        });
        if (res.ok) {
          const data = await res.json();
          if (data && data.ref_id) refId = data.ref_id;
          if (data && data.whatsapp_url) waUrl = data.whatsapp_url;
        }
      } catch (err) {
        // Static host fallback handled below
      }

      // Channel 2: Serverless Cloud Email Relay to BOTH info@weboptimizer.in & weboptimizer.in@gmail.com
      const relayPayload = {
        _subject: mailSubject,
        _cc: 'weboptimizer.in@gmail.com,info@weboptimizer.in',
        _captcha: 'false',
        Reference_ID: refId,
        Name: name,
        Phone: phone,
        Email: email || 'Not provided',
        Area_Location: location || 'Auto-detected from Source URL',
        Service: service,
        Requirement: message || 'Requested callback / consultation',
        Source_URL: sourceWithArea
      };
      ['https://formsubmit.co/ajax/info@weboptimizer.in', 'https://formsubmit.co/ajax/weboptimizer.in@gmail.com'].forEach(function(endpoint) {
        try {
          fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(relayPayload)
          }).catch(() => {});
        } catch (e) {}
      });

      // Channel 3: Lead Dashboard Live Cloud Sync (Google Sheets Apps Script) + Local Browser Backup
      const leadRecord = {
        ref_id: refId,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        name: name,
        phone: phone,
        email: email || 'Not provided',
        service: service,
        requirement: message || 'Requested callback / consultation',
        source_url: sourceWithArea,
        status: 'New',
        notes: '',
        deal_value: ''
      };
      try {
        const localRaw = localStorage.getItem('wo_leads_local_v1');
        const localArr = localRaw ? JSON.parse(localRaw) : [];
        if (Array.isArray(localArr)) {
          localArr.unshift(leadRecord);
          localStorage.setItem('wo_leads_local_v1', JSON.stringify(localArr.slice(0, 500)));
        }
      } catch (e) {}

      try {
        const cloudUrl = (window.WO_LEADS_CLOUD_API_URL || localStorage.getItem('wo_leads_cloud_url') || '').trim();
        if (cloudUrl) {
          fetch(cloudUrl, {
            method: 'POST',
            mode: 'no-cors',
            headers: { 'Content-Type': 'text/plain;charset=utf-8' },
            body: JSON.stringify({ action: 'capture', lead: leadRecord })
          }).catch(() => {});
        }
      } catch (e) {}

      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-check"></i> Enquiry Sent!';
        setTimeout(() => { submitBtn.innerHTML = origBtnHtml; }, 5000);
      }

      try { sessionStorage.setItem('wo_enquiry_submitted', '1'); } catch (e) {}
      try {
        if (typeof gtag === 'function') {
          gtag('event', 'generate_lead', {
            event_category: 'enquiry_form',
            event_label: service,
            service_name: service,
            lead_location: location || window.location.pathname,
            lead_ref: refId
          });
        }
      } catch (e) {}

      woRenderFormAlert(feedbackEl, 'success', `
        <div class="d-flex align-items-start gap-3">
          <i class="fa-solid fa-circle-check" style="color:#10b981; font-size:22px; margin-top:3px;"></i>
          <div class="w-100">
            <div style="font-weight:700; font-size:14.5px; color:#fff; margin-bottom:4px;">
              Thank You, ${name}! Your Enquiry Has Been Sent.
            </div>
            <p style="color:#d1fae5; font-size:13px; margin-bottom:10px;">
              Our team will call or WhatsApp you shortly regarding <strong>${service}</strong>. You can also connect with us right now on WhatsApp:
            </p>
            <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn-gold" style="padding:8px 16px; font-size:12.5px; background:#25d366; color:#04070e; border:none;">
              <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now (+91 7735973818)
            </a>
          </div>
        </div>
      `);

      if (formEl) {
        formEl.reset();
        if (typeof window.woApplyLiveLocationToForms === 'function') {
          window.woApplyLiveLocationToForms(true);
        }
      }
      if (recaptchaKey && typeof grecaptcha !== 'undefined' && typeof grecaptcha.reset === 'function') {
        const widgetId = window.woRecaptchaWidgetIds[recaptchaKey];
        if (widgetId !== undefined) {
          try { grecaptcha.reset(widgetId); } catch (e) {}
        }
      }
    }

    // Homepage / Contact Lead Form Submit Handler
    function handleLeadSubmit(e) {
      if (e) e.preventDefault();
      woProcessFormSubmission({
        name: (document.getElementById('leadName') || {}).value || '',
        email: (document.getElementById('leadEmail') || {}).value || '',
        phoneCode: (document.getElementById('leadPhoneCode') || {}).value || '+91',
        phone: (document.getElementById('leadPhone') || {}).value || '',
        location: (document.getElementById('leadLocation') || {}).value || '',
        service: (document.getElementById('leadService') || {}).value || '',
        message: (document.getElementById('leadMessage') || {}).value || '',
        honeypot: (document.getElementById('leadWebsiteHp') || {}).value || '',
        recaptchaKey: 'lead',
        feedbackEl: document.getElementById('leadFormFeedback'),
        submitBtn: document.getElementById('leadSubmitBtn'),
        formEl: document.getElementById('leadContactForm')
      });
    }

    // Send Homepage Lead Form directly via WhatsApp
    function sendLeadViaWhatsApp() {
      const name = woSanitizeText((document.getElementById('leadName') || {}).value) || 'Client';
      const email = woSanitizeText((document.getElementById('leadEmail') || {}).value) || 'Not specified';
      const phoneCode = woSanitizeText((document.getElementById('leadPhoneCode') || {}).value || '+91');
      const phone = phoneCode + ' ' + woExtractTenDigitPhone((document.getElementById('leadPhone') || {}).value || '');
      const location = woSanitizeText((document.getElementById('leadLocation') || {}).value);
      const service = woSanitizeText((document.getElementById('leadService') || {}).value) || 'Digital Engineering';
      const message = woSanitizeText((document.getElementById('leadMessage') || {}).value);

      const text = `Hello Web Optimizer,\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nProject Details:\n${message || 'Requesting architecture proposal'}`;
      window.open(`https://wa.me/917735973818?text=${encodeURIComponent(text)}`, '_blank');
    }

    // Modal Proposal Form Submit Handler
    function handleModalSubmit(e) {
      if (e) e.preventDefault();
      woProcessFormSubmission({
        name: (document.getElementById('modalName') || {}).value || '',
        email: (document.getElementById('modalEmail') || {}).value || '',
        phoneCode: (document.getElementById('modalPhoneCode') || {}).value || '+91',
        phone: (document.getElementById('modalPhone') || {}).value || '',
        location: (document.getElementById('modalLocation') || {}).value || '',
        service: (document.getElementById('modalService') || {}).value || '',
        message: (document.getElementById('modalMessage') || {}).value || '',
        honeypot: (document.getElementById('modalWebsiteHp') || {}).value || '',
        recaptchaKey: 'modal',
        feedbackEl: document.getElementById('modalFormFeedback'),
        submitBtn: document.getElementById('modalSubmitBtn'),
        formEl: document.getElementById('modalInquiryForm')
      });
    }

    // Send Modal Info directly via WhatsApp
    function sendModalViaWhatsApp() {
      const name = woSanitizeText((document.getElementById('modalName') || {}).value) || 'Client';
      const email = woSanitizeText((document.getElementById('modalEmail') || {}).value) || 'Not specified';
      const phoneCode = woSanitizeText((document.getElementById('modalPhoneCode') || {}).value || '+91');
      const phone = phoneCode + ' ' + woExtractTenDigitPhone((document.getElementById('modalPhone') || {}).value || '');
      const location = woSanitizeText((document.getElementById('modalLocation') || {}).value);
      const service = woSanitizeText((document.getElementById('modalService') || {}).value) || 'Digital Proposal';
      const message = woSanitizeText((document.getElementById('modalMessage') || {}).value);

      const text = `Hello Web Optimizer,\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}${location ? '\nLocation / Area: ' + location : ''}\nService: ${service}\n\nProject Scope:\n${message || 'Requesting architecture proposal'}`;
      window.open(`https://wa.me/917735973818?text=${encodeURIComponent(text)}`, '_blank');
    }

    // =========================================================================
    // 2. CONTENT & IMAGE ANTI-THEFT DRM PROTECTION ENGINE
    // =========================================================================
    (function() {
      let toastTimer = null;
      function showDrmNotice() {
        const toast = document.getElementById('woDrmToast');
        if (!toast) return;
        toast.classList.add('active');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
          toast.classList.remove('active');
        }, 2400);
      }

      function isEditableInput(el) {
        if (!el) return false;
        const tag = (el.tagName || '').toUpperCase();
        return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || el.isContentEditable;
      }

      // Block Right-Click Context Menu on Images & Page Content
      document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        showDrmNotice();
        return false;
      }, false);

      // Block Dragging of Images & Links
      document.addEventListener('dragstart', function(e) {
        e.preventDefault();
        return false;
      }, false);

      // Block Copy & Cut Outside Form Inputs
      ['copy', 'cut'].forEach(function(evtName) {
        document.addEventListener(evtName, function(e) {
          if (!isEditableInput(e.target)) {
            e.preventDefault();
            showDrmNotice();
            return false;
          }
        }, false);
      });

      // Block Keyboard Shortcuts (Ctrl+C, Ctrl+U, Ctrl+S, Ctrl+P, Ctrl+A, F12, Ctrl+Shift+I/J/C)
      document.addEventListener('keydown', function(e) {
        const key = (e.key || '').toLowerCase();
        const ctrlOrCmd = e.ctrlKey || e.metaKey;

        // F12 or PrintScreen
        if (e.key === 'F12' || e.keyCode === 123 || e.key === 'PrintScreen' || e.keyCode === 44) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+Shift+I / J / C (DevTools Inspector)
        if (ctrlOrCmd && e.shiftKey && (key === 'i' || key === 'j' || key === 'c')) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+U (View Source), Ctrl+S (Save Page), Ctrl+P (Print Page)
        if (ctrlOrCmd && (key === 'u' || key === 's' || key === 'p')) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }

        // Ctrl+C, Ctrl+X, Ctrl+A outside form fields
        if (ctrlOrCmd && (key === 'c' || key === 'x' || key === 'a') && !isEditableInput(e.target)) {
          e.preventDefault();
          showDrmNotice();
          return false;
        }
      }, false);

      // Ensure every <img> in DOM has non-empty alt, title, and anti-drag attributes
      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('img').forEach(function(img) {
          img.setAttribute('draggable', 'false');
          const alt = (img.getAttribute('alt') || '').trim();
          const title = (img.getAttribute('title') || '').trim();
          if (!alt) {
            img.setAttribute('alt', title || 'Web Optimizer Digital Engineering Showcase Odisha');
          }
          if (!title) {
            img.setAttribute('title', (img.getAttribute('alt') || 'Web Optimizer') + ' | Web Optimizer');
          }
        });

        // Interactive Desktop/Tablet Mega Menu & Dropdown Controller
        const dropItems = document.querySelectorAll('.nav-mega-item, .nav-dropdown');
        dropItems.forEach(function(item) {
          let closeTimeout = null;
          const trigger = item.querySelector('.js-dropdown-trigger');

          item.addEventListener('mouseenter', function() {
            clearTimeout(closeTimeout);
            dropItems.forEach(function(other) {
              if (other !== item) other.classList.remove('is-open');
            });
            item.classList.add('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
          });

          item.addEventListener('mouseleave', function() {
            closeTimeout = setTimeout(function() {
              item.classList.remove('is-open');
              if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }, 140);
          });

          if (trigger) {
            trigger.addEventListener('click', function(e) {
              // On touch screens or if menu is not yet open, toggle open first
              if (!item.classList.contains('is-open') || ('ontouchstart' in window && !item.dataset.clickedOnce)) {
                e.preventDefault();
                dropItems.forEach(function(other) {
                  if (other !== item) {
                    other.classList.remove('is-open');
                    delete other.dataset.clickedOnce;
                  }
                });
                item.classList.add('is-open');
                item.dataset.clickedOnce = '1';
                trigger.setAttribute('aria-expanded', 'true');
              }
            });
          }
        });

        document.addEventListener('click', function(e) {
          if (!e.target.closest('.nav-mega-item, .nav-dropdown')) {
            dropItems.forEach(function(item) {
              item.classList.remove('is-open');
              delete item.dataset.clickedOnce;
              const trig = item.querySelector('.js-dropdown-trigger');
              if (trig) trig.setAttribute('aria-expanded', 'false');
            });
          }
        });

        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') {
            dropItems.forEach(function(item) {
              item.classList.remove('is-open');
              delete item.dataset.clickedOnce;
            });
          }
        });
      });
    })();

    // Back to top
    const backToTopBtn = document.getElementById('backToTopBtn');
    if (backToTopBtn) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
          backToTopBtn.classList.add('visible');
        } else {
          backToTopBtn.classList.remove('visible');
        }
      }, { passive: true });

      backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    // Bind Smart Gmail Auto-Suggestion & Auto-Fix to all Email Inputs
    document.addEventListener('DOMContentLoaded', function() {
      const datalist = document.getElementById('woGmailSuggestions');
      const emailInputs = document.querySelectorAll('.js-smart-gmail-input, #modalEmail, #leadEmail');
      emailInputs.forEach(function(input) {
        input.addEventListener('input', function() {
          const val = (input.value || '').trim().toLowerCase().replace(/\s+/g, '');
          if (!datalist) return;
          const atIdx = val.indexOf('@');
          const prefix = atIdx === -1 ? val : val.substring(0, atIdx);
          if (prefix.length >= 2) {
            datalist.innerHTML =
              '<option value="' + prefix + '@gmail.com"></option>' +
              '<option value="' + prefix + '@yahoo.com"></option>' +
              '<option value="' + prefix + '@outlook.com"></option>';
          } else {
            datalist.innerHTML = '';
          }
        });
        input.addEventListener('blur', function() {
          if (input.value && input.value.trim() !== '') {
            input.value = woAutoFixGmail(input.value);
          }
        });
      });

      // Also auto-suggest Gmail username from Name field if Email is empty when focused
      function linkNameToEmail(nameId, emailId) {
        const nameEl = document.getElementById(nameId);
        const emailEl = document.getElementById(emailId);
        if (!nameEl || !emailEl || !datalist) return;
        emailEl.addEventListener('focus', function() {
          if (!emailEl.value && nameEl.value) {
            const slug = nameEl.value.trim().toLowerCase().replace(/[^a-z0-9]/g, '');
            if (slug.length >= 2) {
              datalist.innerHTML = '<option value="' + slug + '@gmail.com"></option>';
            }
          }
        });
      }
      linkNameToEmail('modalName', 'modalEmail');
      linkNameToEmail('leadName', 'leadEmail');

      // Bind Strict 10-Digit Phone Auto-Fix & Country-Code Stripper to all Phone Inputs
      const phoneInputs = document.querySelectorAll('.js-phone-10digit, #modalPhone, #leadPhone');
      phoneInputs.forEach(function(pInput) {
        pInput.addEventListener('input', function() {
          const cleaned = woExtractTenDigitPhone(pInput.value);
          if (pInput.value !== cleaned) {
            pInput.value = cleaned;
          }
        });
        pInput.addEventListener('blur', function() {
          pInput.value = woExtractTenDigitPhone(pInput.value);
        });
      });

      // Lazy-load heavy third-party helpers (Google reCAPTCHA + Live Area Geo) on first interaction or modal open
      // Keeps initial Lighthouse/PageSpeed FCP, LCP & TBT near-zero while remaining instant for real visitors
      window.woEnsureRecaptchaLoaded = function() {
        if (window._woRecaptchaLoading) {
          if (typeof window.woInitRecaptchaWidgets === 'function') window.woInitRecaptchaWidgets();
          return;
        }
        window._woRecaptchaLoading = true;
        const sc = document.createElement('script');
        sc.src = 'https://www.google.com/recaptcha/api.js?onload=woInitRecaptchaWidgets&render=explicit';
        sc.async = true;
        sc.defer = true;
        document.body.appendChild(sc);
      };

      let woInteractiveBooted = false;
      function woBootInteractiveHelpers() {
        if (woInteractiveBooted) return;
        woInteractiveBooted = true;
        window.woEnsureRecaptchaLoaded();
        if (typeof window.woInitLiveLocationAutoFill === 'function') {
          window.woInitLiveLocationAutoFill();
        }
      }

      ['pointerdown', 'keydown', 'touchstart', 'scroll', 'focusin'].forEach(function(evt) {
        window.addEventListener(evt, woBootInteractiveHelpers, { once: true, passive: true });
      });

      const inquiryModalEl = document.getElementById('inquiryModal');
      if (inquiryModalEl) {
        inquiryModalEl.addEventListener('shown.bs.modal', function() {
          woBootInteractiveHelpers();
          if (typeof window.woInitRecaptchaWidgets === 'function') {
            window.woInitRecaptchaWidgets();
          }
          if (typeof window.woApplyLiveLocationToForms === 'function') {
            window.woApplyLiveLocationToForms();
          }
        });
      }
    });

    // =========================================================================
    // LIVE VISITOR AREA AUTO-FILL ENGINE (SILENT IP GEO + OPTIONAL EXACT GPS)
    // =========================================================================
    window.WO_DETECTED_LIVE_AREA = '';

    window.woApplyLiveLocationToForms = function(force) {
      const area = (window.WO_DETECTED_LIVE_AREA || '').trim();
      const inputs = document.querySelectorAll('.js-auto-live-location, #modalLocation, #leadLocation');
      inputs.forEach(function(inp) {
        if (!force && inp.dataset.woUserEdited === '1') return;
        if (area) {
          inp.value = area;
        } else if (!inp.value && inp.dataset.pageFallback) {
          inp.value = inp.dataset.pageFallback;
        }
        inp.placeholder = 'Enter your area / city';
      });
    };

    window.woInitLiveLocationAutoFill = async function() {
      const inputs = document.querySelectorAll('.js-auto-live-location, #modalLocation, #leadLocation');
      inputs.forEach(function(inp) {
        if (inp.dataset.woBoundLoc === '1') return;
        inp.dataset.woBoundLoc = '1';
        inp.addEventListener('input', function() {
          inp.dataset.woUserEdited = '1';
        });
      });

      // 1. Check sessionStorage cache first for instant zero-latency fill
      try {
        const cached = sessionStorage.getItem('wo_live_visitor_area');
        if (cached && cached.length >= 3) {
          window.WO_DETECTED_LIVE_AREA = cached;
          window.woApplyLiveLocationToForms(false);
          return;
        }
      } catch (e) {}

      // 2. Fast, free HTTPS IP-Geolocation cascade (no intrusive browser prompt)
      const providers = [
        async function() {
          const r = await fetch('https://ipwho.is/', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          if (!d || d.success === false) return '';
          const parts = [d.city, d.region].filter(Boolean);
          if (!parts.length) return '';
          return parts.join(', ') + (d.postal ? ' ' + d.postal : '');
        },
        async function() {
          const r = await fetch('https://get.geojs.io/v1/ip/geo.json', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          const parts = [d.city, d.region].filter(Boolean);
          return parts.join(', ');
        },
        async function() {
          const r = await fetch('https://ipapi.co/json/', { cache: 'no-store' });
          if (!r.ok) return '';
          const d = await r.json();
          const parts = [d.city, d.region].filter(Boolean);
          if (!parts.length) return '';
          return parts.join(', ') + (d.postal ? ' ' + d.postal : '');
        }
      ];

      for (let i = 0; i < providers.length; i++) {
        try {
          const detected = woSanitizeText(await providers[i]()).slice(0, 80);
          if (detected && detected.length >= 3) {
            window.WO_DETECTED_LIVE_AREA = detected;
            try { sessionStorage.setItem('wo_live_visitor_area', detected); } catch (ex) {}
            window.woApplyLiveLocationToForms(false);
            return;
          }
        } catch (err) {}
      }

      // Fallback cleanly to page area if IP lookup was blocked
      window.woApplyLiveLocationToForms(false);
    };

    // Optional One-Click Exact Neighborhood/Locality Pinpoint via Browser GPS + Reverse Geocode
    window.woDetectExactGpsArea = function(inputId, btnEl) {
      const inp = document.getElementById(inputId);
      if (!inp) return;
      if (!navigator.geolocation) {
        if (btnEl) btnEl.innerHTML = '<i class="fa-solid fa-circle-info"></i> GPS unavailable';
        return;
      }
      const origHtml = btnEl ? btnEl.innerHTML : '';
      if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Locating...';
      }
      navigator.geolocation.getCurrentPosition(
        async function(pos) {
          try {
            const lat = pos.coords.latitude;
            const lon = pos.coords.longitude;
            const res = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lon) + '&zoom=15&addressdetails=1', {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            const addr = (data && data.address) || {};
            const locality = addr.suburb || addr.neighbourhood || addr.city_district || addr.town || addr.village || '';
            const city = addr.city || addr.state_district || addr.county || '';
            const state = addr.state || '';
            const pin = addr.postcode || '';
            const uniqueParts = [];
            [locality, city, state].forEach(function(p) {
              const clean = (p || '').trim();
              if (clean && !uniqueParts.some(u => u.toLowerCase() === clean.toLowerCase())) {
                uniqueParts.push(clean);
              }
            });
            const fullArea = woSanitizeText(uniqueParts.join(', ') + (pin ? ' ' + pin : '')).slice(0, 80);
            if (fullArea) {
              window.WO_DETECTED_LIVE_AREA = fullArea;
              try { sessionStorage.setItem('wo_live_visitor_area', fullArea); } catch (e) {}
              inp.dataset.woUserEdited = '1';
              inp.value = fullArea;
              window.woApplyLiveLocationToForms(false);
            }
          } catch (e) {}
          if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = '<i class="fa-solid fa-check" style="color:#10b981;"></i> Area Updated';
            setTimeout(function() { btnEl.innerHTML = origHtml; }, 3000);
          }
        },
        function() {
          if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = origHtml;
          }
        },
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
      );
    };

    // Automatically open the Popup Contact Form 18 seconds after page load (never blocks LCP / PageSpeed)
    window.addEventListener('load', function() {
      setTimeout(function() {
        try {
          if (sessionStorage.getItem('wo_enquiry_submitted') === '1') return;
        } catch (e) {}
        const modalEl = document.getElementById('inquiryModal');
        if (!modalEl || modalEl.classList.contains('show')) return;
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          const popupInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
          popupInstance.show();
        }
      }, 18000);
    });
  </script>

  <style>
    .wo-gps-detect-btn {
      background: rgba(212, 175, 55, 0.1);
      border: 1px solid rgba(212, 175, 55, 0.35);
      color: var(--gold-light);
      font-size: 11px;
      font-weight: 600;
      padding: 2px 9px;
      border-radius: 999px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.2s ease;
      line-height: 1.4;
    }
    .wo-gps-detect-btn:hover {
      background: rgba(212, 175, 55, 0.22);
      border-color: var(--gold-primary);
      color: #fff;
    }
    .wo-recaptcha-wrap {
      margin: 6px 0 4px;
      min-height: 78px;
      overflow: hidden;
    }
    .wo-recaptcha-slot {
      display: inline-block;
      transform-origin: 0 0;
    }
    @media (max-width: 390px) {
      .wo-recaptcha-slot {
        transform: scale(0.86);
      }
      .wo-recaptcha-wrap {
        min-height: 68px;
      }
    }
  </style>

  <!-- Bootstrap 5.3.3 Bundle JS (Deferred for zero render blocking; reCAPTCHA lazy-loaded on interaction) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
</body>
</html>
