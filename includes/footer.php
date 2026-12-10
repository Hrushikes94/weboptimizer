<?php
/**
 * Web Optimizer - Modular Footer Component with Expandable Mobile Drawer
 * https://www.weboptimizer.in
 * Brand: Web Optimizer
 */
$base_path = $base_path ?? './';
?>
  <!-- REDESIGNED MODERN LUXURY FOOTER -->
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

  <!-- UNIVERSAL SCRIPTS (Browser-Cached External Bundle) -->
  <script>window.WO_BASE_PATH = <?php echo json_encode($base_path); ?>;</script>
  <script src="<?php echo htmlspecialchars($base_path); ?>assets/js/site.js?v=20261210"></script>
<!-- Bootstrap 5.3.3 Bundle JS (Deferred for zero render blocking; reCAPTCHA lazy-loaded on interaction) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
</body>
</html>
