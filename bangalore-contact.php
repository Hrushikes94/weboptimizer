<?php
/**
 * Web Optimizer - Dedicated Bangalore Office Contact Page
 * Clean URL: https://www.weboptimizer.in/bangalore/contact
 * Office: Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$region_state     = 'karnataka';
$canonical_url    = 'https://www.weboptimizer.in/bangalore/contact';
$page_title       = 'Contact Web Optimizer Bangalore Office | KR Puram 560067';
$meta_desc        = 'Contact Web Optimizer Bangalore at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru 560067. Call +91 7735973818.';
$active_nav       = 'bangalore';
$blore_sub_active = 'contact';

$page_faqs = [
    [
        'q' => 'What is the exact address of Web Optimizer’s Bangalore office?',
        'a' => 'Web Optimizer’s Bangalore office is located at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram (KR Puram), Bengaluru, Karnataka 560067.'
    ],
    [
        'q' => 'What are your Bangalore office working hours and consultation timings?',
        'a' => 'Our Bangalore consultation desk operates Monday to Sunday from 8:00 AM to 10:00 PM IST via phone (+91 77359 73818), WhatsApp, video calls, and pre-scheduled in-person meetings at our KR Puram office.'
    ],
    [
        'q' => 'How quickly does Web Optimizer respond to Bangalore project enquiries?',
        'a' => 'Every enquiry submitted through /bangalore/contact, phone, or WhatsApp receives a direct response from our senior engineering and digital growth team within 2 business hours.'
    ],
    [
        'q' => 'Do you provide consultations and services for areas like Whitefield, Koramangala, Indiranagar, and Electronic City?',
        'a' => 'Yes. From our Kodigehalli, KR Puram (560067) hub, we serve all 50 major business areas within a 40 km radius of Bengaluru—including Whitefield, ITPL, Mahadevapura, Marathahalli, Indiranagar, Koramangala, HSR Layout, Electronic City, Hebbal, and Yelahanka.'
    ],
    [
        'q' => 'What should we share when requesting a Bangalore website or digital marketing quote?',
        'a' => 'Simply share your name, phone/WhatsApp number, email, required service (Website, SEO, Social Media, or Performance Marketing), and a brief overview of your business goal or existing website URL.'
    ],
    [
        'q' => 'Do you sign NDAs and provide GST invoices for Bangalore companies and startups?',
        'a' => 'Yes. All engagements include written scope milestones, GST-compliant invoicing, full NDA confidentiality when required, and 100% client ownership of code, domains, and ad accounts.'
    ]
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <section class="page-banner-section" style="padding-bottom: 40px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-10 mx-auto text-center">
          <nav class="banner-breadcrumb justify-content-center" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore">Bangalore</a>
            <span class="sep">/</span>
            <span class="current">Contact Bangalore Office</span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span>WEB OPTIMIZER BANGALORE OFFICE &bull; KRISHNARAJAPURAM 560067</span>
          </div>

          <h1 class="banner-title">
            Connect With Our <br>
            <span class="gold-gradient-text">Bangalore Digital Growth Team</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 780px;">
            Visit our Bengaluru office in <strong>Kodigehalli, Krishnarajapuram (560067)</strong> or book an instant consultation for Website &amp; UI/UX, AI SEO, Social Media Marketing, and Performance Ads across all 50 Bangalore areas.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-wrap" style="padding-top: 10px; padding-bottom: 70px;">
    <div class="container">
      <div class="contact-grid">
        <!-- Left: Official Bangalore Office Info & Map -->
        <div class="contact-info-card">
          <div>
            <span class="section-tag"><i class="fa-solid fa-building"></i> Bangalore Branch Office</span>
            <h3><?php echo htmlspecialchars($bangalore_office['brand']); ?></h3>
            <p style="margin-bottom: 18px;">
              Serving startups, IT companies, hospitals, real estate builders, D2C brands, and Peenya/Hoskote/Whitefield industries within a 40 km radius of Bengaluru.
            </p>

            <div class="contact-links-stack">
              <a href="<?php echo htmlspecialchars($bangalore_office['maps_query_url']); ?>" target="_blank" rel="noopener noreferrer" class="contact-link-row">
                <div class="contact-row-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="contact-row-text">
                  <div class="label">Bangalore Office Address</div>
                  <div class="val" style="font-size:13.5px; line-height:1.5;"><?php echo htmlspecialchars($bangalore_office['full_address']); ?></div>
                </div>
              </a>

              <a href="tel:+917735973818" class="contact-link-row">
                <div class="contact-row-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="contact-row-text">
                  <div class="label">Direct Consultation Line</div>
                  <div class="val">+91 77359 73818</div>
                </div>
              </a>

              <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%20Bangalore%2C%20I%20would%20like%20a%20quote%20for%20my%20Bengaluru%20business." target="_blank" rel="noopener noreferrer" class="contact-link-row">
                <div class="contact-row-icon" style="color:#25d366; background:rgba(37,211,102,0.12); border-color:rgba(37,211,102,0.3);"><i class="fa-brands fa-whatsapp"></i></div>
                <div class="contact-row-text">
                  <div class="label">WhatsApp Priority Desk</div>
                  <div class="val">+91 77359 73818 (Instant Chat)</div>
                </div>
              </a>

              <a href="mailto:info@weboptimizer.in" class="contact-link-row">
                <div class="contact-row-icon"><i class="fa-solid fa-envelope"></i></div>
                <div class="contact-row-text">
                  <div class="label">Official Email</div>
                  <div class="val">info@weboptimizer.in</div>
                </div>
              </a>
            </div>

            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
              <div style="font-size:11px; text-transform:uppercase; letter-spacing:0.8px; color:var(--gold-primary); font-weight:700; margin-bottom:8px;">Follow Web Optimizer</div>
              <div class="wo-social-row" style="margin-top:0;">
                <a href="https://www.instagram.com/weboptimizer.in/" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Instagram @weboptimizer.in" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.facebook.com/profile.php?id=100065147613556" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="Facebook Page" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://www.youtube.com/@weboptimizer-in" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="YouTube @weboptimizer-in" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.linkedin.com/in/weboptimizer-in/" target="_blank" rel="noopener noreferrer" class="wo-social-btn" title="LinkedIn Web Optimizer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              </div>
            </div>

            <div class="mt-4">
              <iframe title="Web Optimizer Bangalore Office Google Map - Lemon Leaf Layout, Kodigehalli, KR Puram, Bengaluru 560067"
                      src="<?php echo htmlspecialchars($bangalore_office['maps_embed_url']); ?>"
                      style="width:100%; height:230px; border:1px solid var(--border-gold); border-radius:14px;"
                      loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>

        <!-- Right: Full Bangalore Enquiry Form (reCAPTCHA v2 + Hostinger MySQL CRM) -->
        <div class="contact-form-wrap">
          <h3>Request a Free Bangalore Project Quote</h3>
          <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:20px;">
            Share your details below—our Bangalore specialists will call or WhatsApp you within 2 hours.
          </p>

          <div id="leadFormFeedback" style="display:none; margin-bottom:18px;"></div>

          <form id="leadContactForm" method="POST" action="<?php echo $base_path; ?>bangalore/contact" onsubmit="handleLeadSubmit(event)" novalidate>
            <div style="position:absolute; left:-9999px; top:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
              <label for="leadWebsiteHp">Leave this field blank</label>
              <input type="text" id="leadWebsiteHp" name="website_url_hp" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-field">
              <label for="leadName">Your Name *</label>
              <input type="text" id="leadName" name="lead_name" autocomplete="name" class="form-input" placeholder="Enter your full name" maxlength="120" required>
            </div>

            <div class="form-field">
              <label for="leadPhone">Phone / WhatsApp Number (10 Digits) *</label>
              <div class="d-flex gap-2">
                <select id="leadPhoneCode" name="lead_phone_code" aria-label="Country Code" class="form-input" style="width:120px; flex-shrink:0; background:#080d1a; padding-left:10px; padding-right:8px; font-weight:600;">
                  <option value="+91" selected>🇮🇳 +91</option>
                  <option value="+1">🇺🇸 +1</option>
                  <option value="+44">🇬🇧 +44</option>
                  <option value="+971">🇦🇪 +971</option>
                  <option value="+61">🇦🇺 +61</option>
                  <option value="+65">🇸🇬 +65</option>
                </select>
                <input type="tel" id="leadPhone" name="lead_phone" autocomplete="tel-national" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" class="form-input w-100 js-phone-10digit" placeholder="Enter 10-digit mobile number" required>
              </div>
            </div>

            <div class="form-field">
              <label for="leadEmail">Email ID *</label>
              <input type="email" id="leadEmail" name="lead_email" autocomplete="email" inputmode="email" list="woGmailSuggestions" class="form-input js-smart-gmail-input" placeholder="yourname@gmail.com" maxlength="150" required>
            </div>

            <div class="form-field">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="leadLocation" class="mb-0"><i class="fa-solid fa-location-dot me-1" style="color:var(--gold-primary);"></i>Your Live Area / City</label>
                <button type="button" onclick="woDetectExactGpsArea('leadLocation', this)" class="wo-gps-detect-btn" title="Pinpoint your exact live locality">
                  <i class="fa-solid fa-location-crosshairs"></i> Detect Exact Area
                </button>
              </div>
              <input type="text" id="leadLocation" name="lead_location" autocomplete="address-level2" data-page-fallback="Bengaluru, Karnataka" class="form-input js-auto-live-location" placeholder="Detecting your live area..." maxlength="100">
            </div>

            <div class="form-field">
              <label for="leadService">Select Bangalore Service *</label>
              <select id="leadService" name="lead_service" class="form-input" style="background:#080d1a;">
                <?php foreach ($bangalore_service_pillars as $pillar): ?>
                  <optgroup label="<?php echo htmlspecialchars($pillar['name']); ?>">
                    <?php foreach ($pillar['services'] as $sSlug):
                      $sMeta = $bangalore_services_meta[$sSlug] ?? null;
                      if (!$sMeta) continue;
                    ?>
                      <option value="<?php echo htmlspecialchars($sMeta['label'] . ' (Bangalore)'); ?>"><?php echo htmlspecialchars($sMeta['label']); ?></option>
                    <?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-field">
              <label for="leadMessage">Your Bangalore Locality &amp; Requirement (Optional)</label>
              <textarea id="leadMessage" name="lead_message" rows="3" class="form-input" maxlength="1000" placeholder="e.g. Whitefield / Koramangala — Need Website redesign + AI SEO..."></textarea>
            </div>

            <div class="form-field">
              <div class="wo-recaptcha-wrap">
                <div id="leadRecaptchaWidget" class="wo-recaptcha-slot" aria-label="Google reCAPTCHA verification"></div>
              </div>
            </div>

            <button type="submit" id="leadSubmitBtn" name="lead_submit" class="btn-gold w-100 justify-content-center" style="padding:14px; font-size:14.5px; font-weight:700;">
              <i class="fa-solid fa-paper-plane me-1"></i> Submit Bangalore Enquiry
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'bangaloreContactFaqs',
      'badge' => 'Bangalore Office FAQs',
      'title' => 'Bangalore Office &amp; <span class="gold-gradient-text">Consultation FAQs</span>',
      'subtitle' => 'Directions to our Kodigehalli, KR Puram (560067) office, consultation timings, 2-hour response SLA, and quotation process.'
  ]); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
