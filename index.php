<?php
/**
 * Web Optimizer - Website Design, Custom Business Software & Digital Marketing Company
 * https://www.weboptimizer.in
 * Brand: Web Optimizer (+91 7735973818 | info@weboptimizer.in)
 */
$page_title = 'Web Optimizer | Web Design, Software & SEO Company';
$meta_desc = 'Custom website design, GST billing software, technical SEO, and digital marketing that help businesses grow leads and sales. Call +91 7735973818.';
$canonical_url = 'https://www.weboptimizer.in/';
$active_nav = 'home';
$base_path = './';
$preload_lcp_image = 'assets/images/banners/services/banner-website-development.webp';

require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/blogs-data.php';
require_once __DIR__ . '/includes/portfolio-data.php';
require_once __DIR__ . '/includes/locations-data.php';

// Homepage FAQs for Answer Engine & Search Visibility (passed to unified JSON-LD graph in header.php)
$homepage_faqs = [
    [
        'q' => 'What services does Web Optimizer provide to businesses?',
        'a' => 'Web Optimizer provides end-to-end digital and technology solutions across 6 core areas: (1) Custom Website Design, WordPress & E-Commerce Development, (2) Custom Quotation, Billing & GST Invoice Web/Mobile Software, (3) Technical SEO, Local Google Maps Ranking & AI Search Optimization, (4) Google Ads & Paid Social Media Lead Generation, (5) Social Media Marketing & Creator Campaigns, and (6) Brand Identity Design & WhatsApp Business API Automation.'
    ],
    [
        'q' => 'How does Web Optimizer help my business generate more enquiries and sales?',
        'a' => 'Instead of offering isolated tasks, we align your website speed, user experience, Google search visibility, paid advertising, and WhatsApp lead follow-up into one cohesive system. Visitors find your business easily on Google, understand your value within seconds on a mobile-friendly website, and connect with your sales team immediately via call, form, or WhatsApp.'
    ],
    [
        'q' => 'Can you build custom Quotation, Billing, and GST Invoicing software tailored to our workflow?',
        'a' => 'Yes. We develop custom web and mobile (PWA) Quotation, Billing, and GST Invoicing applications designed around your exact pricing formulas, HSN/SAC tax slabs, inventory rules, and multi-branch staff permissions—complete with one-click quote-to-invoice conversion and instant WhatsApp PDF sharing.'
    ],
    [
        'q' => 'How long does it take to design and launch a custom business website?',
        'a' => 'A standard custom business or corporate website typically takes 2 to 3 weeks from discovery to launch. E-commerce stores (WooCommerce or Shopify) and custom quotation/billing web applications generally take 3 to 5 weeks depending on custom features, product volume, and API integrations.'
    ],
    [
        'q' => 'Will my website be mobile-friendly, secure, and optimized for Google SEO?',
        'a' => 'Absolutely. Every website we build is 100% responsive across Android, iOS, tablets, laptops, and desktops. We engineer clean code for sub-second loading speeds (95+ Core Web Vitals), configure SSL and firewall protection, and include complete on-page SEO, clean URLs, XML sitemaps, and JSON-LD schema markup from day one.'
    ],
    [
        'q' => 'Do I get full ownership of my website, software code, and marketing accounts?',
        'a' => 'Yes. Once your project is completed, you own 100% of your domain name, website source code, custom database, brand design files, and ad accounts. We believe in earning long-term relationships through great service, never by locking clients in.'
    ],
    [
        'q' => 'Which locations and industries do you serve?',
        'a' => 'We are headquartered in Bhubaneswar with a dedicated Bangalore office, serving businesses across all 30 districts and 50 major commercial hubs of Odisha, 50 commercial belts of Bengaluru, as well as corporate and e-commerce clients across India and international markets.'
    ],
    [
        'q' => 'How do we get started or request a quotation?',
        'a' => 'Simply book a 30-minute strategy call, call/WhatsApp us directly at +91 7735973818, or fill out the enquiry form alongside these FAQs. The Web Optimizer senior team will review your requirements and provide a clear project roadmap and itemized quotation within 24 hours.'
    ]
];
$page_faqs = $homepage_faqs;

// 9 Flagship Custom Services for Hero 3x3 Visual Showcase Mosaic
$flagship_services = [
    [
        'num' => '01',
        'label' => 'Website Design',
        'icon' => 'fa-solid fa-laptop-code',
        'url' => $base_path . 'service/website-development',
        'image' => $base_path . 'assets/images/banners/services/banner-website-development.webp',
        'caption' => 'Custom UI/UX • 99+ Core Web Vitals • Mobile-First Speed'
    ],
    [
        'num' => '02',
        'label' => 'Digital Marketing',
        'icon' => 'fa-solid fa-bullhorn',
        'url' => $base_path . 'service/digital-marketing',
        'image' => $base_path . 'assets/images/banners/services/banner-digital-marketing.webp',
        'caption' => '360° Growth Strategy • Verified Enquiries • Clear ROI'
    ],
    [
        'num' => '03',
        'label' => 'Doctor Booking',
        'icon' => 'fa-solid fa-user-doctor',
        'url' => $base_path . 'service/hospital-doctor-appointment-booking',
        'image' => $base_path . 'assets/images/banners/services/banner-hospital-doctor-appointment-booking.webp',
        'caption' => 'Live OPD Slots • Instant UPI Payment • WhatsApp Alerts'
    ],
    [
        'num' => '04',
        'label' => 'School AMC',
        'icon' => 'fa-solid fa-graduation-cap',
        'url' => $base_path . 'service/school-website-maintenance',
        'image' => $base_path . 'assets/images/banners/services/banner-school-website-maintenance.webp',
        'caption' => 'CBSE/ICSE Disclosures • Same-Day Notices • Admissions'
    ],
    [
        'num' => '05',
        'label' => 'GST Billing App',
        'icon' => 'fa-solid fa-file-invoice-dollar',
        'url' => $base_path . 'service/quotation-billing-invoice-software',
        'image' => $base_path . 'assets/images/banners/services/banner-quotation-billing-invoice-software.webp',
        'caption' => '1-Click Quote-to-Invoice • HSN/SAC GST • WhatsApp PDF'
    ],
    [
        'num' => '06',
        'label' => 'Paid Google Ads',
        'icon' => 'fa-brands fa-google',
        'url' => $base_path . 'service/google-ads',
        'image' => $base_path . 'assets/images/banners/services/banner-google-ads.webp',
        'caption' => 'High-Intent Search PPC • Call & Lead Conversion Tracking'
    ],
    [
        'num' => '07',
        'label' => 'Meta Paid Ads',
        'icon' => 'fa-brands fa-meta',
        'url' => $base_path . 'service/paid-social-media',
        'image' => $base_path . 'assets/images/banners/services/banner-paid-social-media.webp',
        'caption' => 'Click-to-WhatsApp Ads • Retargeting Funnels • Meta CAPI'
    ],
    [
        'num' => '08',
        'label' => 'Mobile Apps',
        'icon' => 'fa-solid fa-mobile-screen-button',
        'url' => $base_path . 'service/mobile-application-development',
        'image' => $base_path . 'assets/images/banners/services/banner-mobile-application-development.webp',
        'caption' => 'Custom Android & iOS • UPI Integration • Push Alerts'
    ],
    [
        'num' => '09',
        'label' => 'Web Apps',
        'icon' => 'fa-solid fa-cubes',
        'url' => $base_path . 'service/custom-web-application',
        'image' => $base_path . 'assets/images/banners/services/banner-custom-web-application.webp',
        'caption' => 'Cloud Dashboards • CRM Workflows • Enterprise Security'
    ]
];

require __DIR__ . '/includes/header.php';
?>

<main>

    <!-- =======================================================================
         SECTION 1: ASYMMETRIC EXECUTIVE HERO + 3x3 SERVICE MOSAIC
         ======================================================================= -->
    <section class="wo-hero-section" id="hero">
      <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center g-4 g-xl-5">

          <!-- Left Column (~58%): Value Prop, Partner Tiles & Dual Contrast CTAs -->
          <div class="col-lg-7">
            <div class="wo-eyebrow">
              <span class="wo-eyebrow-sq"></span>
              <span>Web Engineering &bull; Custom Software &bull; Growth Marketing</span>
            </div>

            <h1 class="wo-hero-title">
              Your Business Has Potential. We Engineer It <span class="wo-hl-gold">Unstoppable.</span>
            </h1>

            <p class="wo-hero-sub">
              Over the last <strong>8+ years</strong>, we have helped <strong>448+ businesses</strong> across Odisha, Bengaluru, and India scale faster with sub-second websites, custom GST billing &amp; booking software, and data-led SEO &amp; paid ads.
            </p>

            <!-- 4 Crisp Platform & Capability Credibility Tiles -->
            <div class="wo-partner-tiles" aria-label="Core Technology and Marketing Ecosystems">
              <a href="<?php echo $base_path; ?>service/ai-seo" class="wo-partner-tile" title="Explore Google Ads, Local Maps &amp; AI SEO Services">
                <div class="wo-partner-tile-top">
                  <i class="fa-brands fa-google"></i>
                  <span>Google Ads &amp; SEO</span>
                </div>
                <div class="wo-partner-tile-sub">Search &bull; Maps &bull; AI SEO</div>
              </a>
              <a href="<?php echo $base_path; ?>service/paid-social-media" class="wo-partner-tile" title="Explore Facebook, Instagram &amp; WhatsApp Paid Ads">
                <div class="wo-partner-tile-top">
                  <i class="fa-brands fa-meta"></i>
                  <span>Meta Growth</span>
                </div>
                <div class="wo-partner-tile-sub">FB &bull; IG &bull; WhatsApp Ads</div>
              </a>
              <a href="<?php echo $base_path; ?>service/website-development" class="wo-partner-tile" title="Explore Custom Website, WordPress &amp; Shopify Development">
                <div class="wo-partner-tile-top">
                  <i class="fa-brands fa-wordpress"></i>
                  <span>Web &amp; Stores</span>
                </div>
                <div class="wo-partner-tile-sub">WP &bull; Woo &bull; Shopify</div>
              </a>
              <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="wo-partner-tile" title="Explore Custom GST Billing, OPD Booking &amp; CRM Applications">
                <div class="wo-partner-tile-top">
                  <i class="fa-solid fa-file-invoice-dollar"></i>
                  <span>Custom Apps</span>
                </div>
                <div class="wo-partner-tile-sub">GST Billing &bull; OPD &bull; CRM</div>
              </a>
            </div>

            <!-- Dual High-Contrast CTA Row -->
            <div class="wo-hero-ctas">
              <a href="#contact" class="wo-cta-primary">
                <span>Book 30 Mins Strategy Call</span>
                <i class="fa-solid fa-caret-right"></i>
              </a>
              <a href="#portfolio" class="wo-cta-secondary">
                <span>Check Case Studies</span>
                <i class="fa-solid fa-caret-right"></i>
              </a>
            </div>

            <!-- Direct Senior Credibility Note -->
            <div class="wo-hero-trust-note">
              <span><i class="fa-solid fa-circle-check" style="color: var(--accent-emerald);"></i> 100% Code &amp; Account Ownership</span>
              <span><i class="fa-solid fa-circle-check" style="color: var(--gold-primary);"></i> Direct Senior Team (+91 7735973818)</span>
              <span><i class="fa-solid fa-circle-check" style="color: var(--accent-cyan);"></i> 24-Hr Itemized Quote</span>
            </div>
          </div>

          <!-- Right Column (~42%): 3x3 Interactive Flagship Service Mosaic -->
          <div class="col-lg-5">
            <div class="wo-hero-mosaic-shell">
              <div class="wo-hero-mosaic-grid" id="heroMosaicGrid">
                <?php foreach ($flagship_services as $f_idx => $fs): ?>
                  <a href="<?php echo htmlspecialchars($fs['url']); ?>"
                     class="wo-mosaic-tile <?php echo $f_idx === 0 ? 'is-featured' : ''; ?>"
                     data-mosaic-title="<?php echo htmlspecialchars($fs['label']); ?>"
                     data-mosaic-cap="<?php echo htmlspecialchars($fs['caption']); ?>"
                     data-mosaic-url="<?php echo htmlspecialchars($fs['url']); ?>">
                    <img src="<?php echo htmlspecialchars($fs['image']); ?>"
                         alt="<?php echo htmlspecialchars($fs['label'] . ' by Web Optimizer'); ?>"
                         width="420" height="315"
                         <?php echo $f_idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
                         draggable="false">
                    <span class="wo-mosaic-num"><?php echo $fs['num']; ?></span>
                    <span class="wo-mosaic-label">
                      <i class="<?php echo htmlspecialchars($fs['icon']); ?>"></i>
                      <span><?php echo htmlspecialchars($fs['label']); ?></span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>

              <!-- Live Hovered/Selected Service Strip -->
              <div class="wo-mosaic-preview-bar">
                <div style="min-width: 0;">
                  <div class="wo-mosaic-preview-title" id="mosaicPreviewTitle"><?php echo htmlspecialchars($flagship_services[0]['label']); ?> Service</div>
                  <div class="wo-mosaic-preview-cap" id="mosaicPreviewCap"><?php echo htmlspecialchars($flagship_services[0]['caption']); ?></div>
                </div>
                <a href="<?php echo htmlspecialchars($flagship_services[0]['url']); ?>" class="wo-mosaic-preview-link" id="mosaicPreviewLink">
                  Explore <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

        </div>

        <!-- Executive Credibility Metrics Bar -->
        <div class="wo-hero-metrics-bar" aria-label="Web Optimizer Performance Proof">
          <a href="#portfolio" class="wo-hero-metric-item">
            <div class="wo-hero-metric-icon"><i class="fa-solid fa-rocket"></i></div>
            <div>
              <div class="wo-hero-metric-val">158+</div>
              <div class="wo-hero-metric-lbl">Production Deployments</div>
            </div>
          </a>
          <a href="<?php echo $base_path; ?>about" class="wo-hero-metric-item">
            <div class="wo-hero-metric-icon"><i class="fa-solid fa-building-user"></i></div>
            <div>
              <div class="wo-hero-metric-val">448+</div>
              <div class="wo-hero-metric-lbl">Businesses Empowered</div>
            </div>
          </a>
          <a href="<?php echo $base_path; ?>service/technical-seo" class="wo-hero-metric-item">
            <div class="wo-hero-metric-icon"><i class="fa-solid fa-gauge-high"></i></div>
            <div>
              <div class="wo-hero-metric-val">&lt;800ms</div>
              <div class="wo-hero-metric-lbl">Avg Mobile Load Speed</div>
            </div>
          </a>
          <a href="<?php echo $base_path; ?>locations" class="wo-hero-metric-item">
            <div class="wo-hero-metric-icon"><i class="fa-solid fa-map-location-dot"></i></div>
            <div>
              <div class="wo-hero-metric-val">100 Hubs</div>
              <div class="wo-hero-metric-lbl">50 Odisha + 50 Bangalore</div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 2: STRATEGY COMPARISON CONTRAST BAND (DOTTED-GRID MIDNIGHT)
         Brandshark Reference: Scattered Effort vs. Clear Direction
         ======================================================================= -->
    <section class="wo-band-dotted" id="what-we-do">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

          <!-- Left Column (~33%): Thesis Headline -->
          <div class="col-lg-4">
            <div class="wo-eyebrow">
              <span class="wo-eyebrow-sq"></span>
              <span>Why Businesses Switch to Us</span>
            </div>
            <h2 class="wo-sec-title">
              The Right Engineering &amp; Strategy Changes <span class="wo-hl-gold">Everything.</span>
            </h2>
            <p class="wo-sec-sub mb-4">
              Most businesses stay stuck paying for disconnected freelancers—slow websites, manual Excel billing, and ad campaigns that burn budget without verified sales enquiries. We replace guesswork with one unified growth engine.
            </p>
            <a href="#contact" class="wo-cta-primary">
              <span>Book 30 Mins Strategy Call</span>
              <i class="fa-solid fa-caret-right"></i>
            </a>
          </div>

          <!-- Right Column (~67%): 2-Card Contrast with Floating Gold Arrow -->
          <div class="col-lg-8">
            <div class="wo-compare-wrap">
              <div class="wo-compare-arrow" aria-hidden="true">
                <i class="fa-solid fa-arrow-right"></i>
              </div>

              <!-- Card 1: Scattered Effort -->
              <div class="wo-compare-card-chaos">
                <div>
                  <div class="wo-compare-kicker">
                    <span class="wo-eyebrow-sq"></span>
                    <span>More Activity</span>
                  </div>
                  <h3 class="wo-compare-title">Scattered Effort</h3>

                  <div class="wo-chaos-pills">
                    <a href="<?php echo $base_path; ?>service/website-development" class="wo-chaos-pill" title="Fix slow templates with custom sub-second websites">Slow Templates</a>
                    <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="wo-chaos-pill" title="Replace Excel with custom GST Quotation &amp; Billing software">Manual Excel Billing</a>
                    <a href="<?php echo $base_path; ?>service/google-ads" class="wo-chaos-pill" title="Stop wasted clicks with ROI-tracked Google Ads">Wasted Ad Spend</a>
                    <a href="<?php echo $base_path; ?>service/local-seo" class="wo-chaos-pill" title="Rank #1 on Google Maps with Local SEO">Zero Local SEO</a>
                    <a href="<?php echo $base_path; ?>service/website-maintenance" class="wo-chaos-pill" title="Fix broken mobile UX and speed bottlenecks">Broken Mobile UX</a>
                    <a href="<?php echo $base_path; ?>service/lead-generation" class="wo-chaos-pill" title="Automate WhatsApp &amp; high-intent lead generation">No WhatsApp Leads</a>
                    <a href="<?php echo $base_path; ?>about" class="wo-chaos-pill" title="Work directly with senior engineers — no junior delays">Junior Delays</a>
                    <a href="<?php echo $base_path; ?>about" class="wo-chaos-pill" title="100% full ownership of domain, code &amp; accounts">Vendor Lock-In</a>
                    <a href="<?php echo $base_path; ?>service/digital-marketing" class="wo-chaos-pill" title="Turn traffic into verified enquiries">Low Conversion</a>
                    <a href="<?php echo $base_path; ?>service/api-integrations" class="wo-chaos-pill" title="Connect CRM, payments, WhatsApp &amp; website APIs">Disconnected Tools</a>
                  </div>
                </div>

                <a href="<?php echo $base_path; ?>contact" class="wo-compare-result-bar">
                  RESULT : BUSY, NOT PROFITABLE &rarr; FIX THIS WITH US
                </a>
              </div>

              <!-- Card 2: Clear Direction -->
              <div class="wo-compare-card-clear">
                <div>
                  <div class="wo-compare-kicker">
                    <span class="wo-eyebrow-sq"></span>
                    <span>Clear Direction</span>
                  </div>
                  <h3 class="wo-compare-title">Engineered Growth</h3>

                  <div class="wo-clear-stack">
                    <a href="<?php echo $base_path; ?>service/website-development" class="wo-clear-row">
                      <div class="wo-clear-icon"><i class="fa-solid fa-laptop-code"></i></div>
                      <div>
                        <h4>Sub-Second Websites &amp; Stores</h4>
                        <p>Mobile-first custom architecture built to convert visitors into calls.</p>
                      </div>
                    </a>

                    <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="wo-clear-row">
                      <div class="wo-clear-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                      <div>
                        <h4>Custom GST Billing &amp; Ops Apps</h4>
                        <p>Tailored quoting, invoicing, OPD booking, and WhatsApp PDF delivery.</p>
                      </div>
                    </a>

                    <a href="<?php echo $base_path; ?>service/ai-seo" class="wo-clear-row">
                      <div class="wo-clear-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                      <div>
                        <h4>Google, Maps &amp; AI Search SEO</h4>
                        <p>Rank #1 where high-intent local and national buyers search first.</p>
                      </div>
                    </a>

                    <a href="<?php echo $base_path; ?>service/performance-marketing" class="wo-clear-row">
                      <div class="wo-clear-icon"><i class="fa-solid fa-bullseye"></i></div>
                      <div>
                        <h4>ROI Paid Ads &amp; Lead CRM</h4>
                        <p>Tracked Google &amp; Meta enquiries routed straight to your sales team.</p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 3: CONNECTED GROWTH PLATFORMS + 5-STEP METHODOLOGY FLYWHEEL
         ======================================================================= -->
    <section class="wo-band-obsidian" id="methodology">
      <div class="container">

        <!-- Part 3A: Connected Growth & Technology Platforms Card -->
        <div class="wo-platforms-card">
          <div class="row align-items-center g-4">
            <div class="col-lg-5">
              <div class="wo-eyebrow mb-2">
                <span class="wo-eyebrow-sq"></span>
                <span>Integrated Ecosystem</span>
              </div>
              <h2 class="wo-sec-title mb-2" style="font-size: clamp(1.45rem, 2.3vw, 2rem);">
                Connected to the World’s Most Powerful <span class="wo-hl-gold">Growth &amp; Tech Platforms.</span>
              </h2>
              <p class="wo-sec-sub" style="font-size: 14px;">
                We engineer seamless connections between your storefront, billing software, ad channels, payment gateways, and WhatsApp CRM.
              </p>
            </div>
            <div class="col-lg-7">
              <div class="wo-platform-tiles-row">
                <a href="<?php echo $base_path; ?>service/google-ads" class="wo-platform-tile" title="Explore Google Search &amp; Paid Ads Management">
                  <i class="fa-brands fa-google"></i>
                  <span>Google Search &amp; Ads</span>
                </a>
                <a href="<?php echo $base_path; ?>service/paid-social-media" class="wo-platform-tile" title="Explore Meta Facebook &amp; Instagram Paid Ads">
                  <i class="fa-brands fa-meta"></i>
                  <span>Meta FB &amp; IG Ads</span>
                </a>
                <a href="<?php echo $base_path; ?>service/wordpress-development" class="wo-platform-tile" title="Explore Custom WordPress &amp; WooCommerce Development">
                  <i class="fa-brands fa-wordpress"></i>
                  <span>WordPress &amp; Woo</span>
                </a>
                <a href="<?php echo $base_path; ?>service/shopify-development" class="wo-platform-tile" title="Explore Shopify E-Commerce Store Development">
                  <i class="fa-brands fa-shopify"></i>
                  <span>Shopify Commerce</span>
                </a>
                <a href="<?php echo $base_path; ?>service/api-integrations" class="wo-platform-tile" title="Explore WhatsApp Business API &amp; Custom Integrations">
                  <i class="fa-brands fa-whatsapp"></i>
                  <span>WhatsApp API</span>
                </a>
                <a href="<?php echo $base_path; ?>service/ecommerce-development" class="wo-platform-tile" title="Explore Razorpay, UPI &amp; E-Commerce Payment Integration">
                  <i class="fa-solid fa-indian-rupee-sign"></i>
                  <span>Razorpay &amp; UPI</span>
                </a>
                <a href="<?php echo $base_path; ?>service/nodejs-application-development" class="wo-platform-tile" title="Explore Node.js, React.js &amp; Laravel Application Development &amp; Maintenance">
                  <i class="fa-brands fa-node-js"></i>
                  <span>Node, React &amp; Laravel</span>
                </a>
                <a href="<?php echo $base_path; ?>service/lead-generation" class="wo-platform-tile" title="Explore GA4 Conversion Tracking &amp; Lead Generation Funnels">
                  <i class="fa-solid fa-chart-line"></i>
                  <span>GA4 &amp; Lead CRM</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Part 3B: Simple, Crystal-Clear 4-Step Working Process -->
        <div class="wo-process-block" id="our-process">
          <div class="wo-sec-head centered mb-4">
            <div class="wo-eyebrow">
              <span class="wo-eyebrow-sq"></span>
              <span>How We Work</span>
            </div>
            <h2 class="wo-sec-title">
              Our Simple 4-Step <span class="wo-hl-gold">Working Process.</span>
            </h2>
            <p class="wo-sec-sub">
              Clear milestones, zero technical confusion, and transparent delivery—from your first call to launch and ongoing support.
            </p>
          </div>

          <div class="wo-process-grid">
            <div class="wo-process-card">
              <div class="wo-process-top">
                <span class="wo-process-step-num">01</span>
                <div class="wo-process-icon"><i class="fa-solid fa-comments"></i></div>
              </div>
              <h3>Free Consultation &amp; Clear Quote</h3>
              <p>We listen to your goals, audit your existing website or workflow, and share a transparent roadmap, timeline, and itemized quotation within 24 hours.</p>
              <div class="wo-process-deliverable"><i class="fa-solid fa-check"></i> Clear Scope &amp; Fixed Quote</div>
            </div>

            <div class="wo-process-card">
              <div class="wo-process-top">
                <span class="wo-process-step-num">02</span>
                <div class="wo-process-icon"><i class="fa-solid fa-pen-ruler"></i></div>
              </div>
              <h3>Design &amp; Approval First</h3>
              <p>We craft clean, mobile-friendly UI/UX layouts, database blueprints, and persuasive copy so you see and approve the exact look before coding begins.</p>
              <div class="wo-process-deliverable"><i class="fa-solid fa-check"></i> Approved Design Preview</div>
            </div>

            <div class="wo-process-card">
              <div class="wo-process-top">
                <span class="wo-process-step-num">03</span>
                <div class="wo-process-icon"><i class="fa-solid fa-code"></i></div>
              </div>
              <h3>Development, SEO &amp; QA Testing</h3>
              <p>Our senior engineers build your website, Node.js/Laravel/React app, GST billing software, or ad funnel—tested thoroughly for speed, mobile UX &amp; security.</p>
              <div class="wo-process-deliverable"><i class="fa-solid fa-check"></i> Staging Link &amp; Speed Test</div>
            </div>

            <div class="wo-process-card">
              <div class="wo-process-top">
                <span class="wo-process-step-num">04</span>
                <div class="wo-process-icon"><i class="fa-solid fa-rocket"></i></div>
              </div>
              <h3>Launch, Ownership &amp; Support</h3>
              <p>We go live smoothly with SSL, backups &amp; WhatsApp lead tracking, hand over 100% code/account ownership, and stay with you for ongoing maintenance &amp; growth.</p>
              <div class="wo-process-deliverable"><i class="fa-solid fa-check"></i> 100% Ownership + Ongoing Care</div>
            </div>
          </div>

          <div class="text-center mt-4 pt-2">
            <a href="#contact" class="wo-cta-primary">
              <span>Start Step 01 — Book Free Call</span>
              <i class="fa-solid fa-caret-right"></i>
            </a>
          </div>
        </div>

      </div>
    </section>

    <!-- =======================================================================
         SECTION 4: CORE SERVICES ECOSYSTEM EXPLORER
         ======================================================================= -->
    <section class="wo-band-surface" id="specialties">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Complete Service Catalog</span>
          </div>
          <h2 class="wo-sec-title">
            Explore Our <?php echo count($services_catalog); ?> Specialized Digital &amp; <span class="wo-hl-gold">Engineering Services.</span>
          </h2>
          <p class="wo-sec-sub">
            Filter by strategic pillar below or switch to Grid view to scan our full web, software, SEO, paid ads, and automation capabilities.
          </p>
        </div>

        <!-- Service Category Filter Tabs -->
        <div class="portfolio-filter-nav" id="skillsFilterNav" style="margin-bottom: 28px;">
          <button class="port-filter-btn active skills-filter-btn" data-filter="all">
            <i class="fa-solid fa-layer-group"></i> All Services <span class="count-badge"><?php echo count($services_catalog); ?></span>
          </button>
          <?php foreach ($service_parents as $parent_key => $p):
            $cat_count = 0;
            foreach ($services_catalog as $sc) {
              if (($sc['parent_slug'] ?? '') === $parent_key) $cat_count++;
            }
          ?>
            <button class="port-filter-btn skills-filter-btn" data-filter="<?php echo htmlspecialchars($parent_key); ?>">
              <i class="fa-solid <?php echo htmlspecialchars($p['icon']); ?>"></i> <?php echo htmlspecialchars($p['short_title']); ?> <span class="count-badge"><?php echo $cat_count; ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <!-- Capabilities Slider Wrapper -->
        <div class="slider-wrapper">
          <button class="slider-arrow arrow-left" id="skillsPrevArrow" aria-label="Previous Service">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="slider-track" id="skillsTrack">
            <?php
            foreach ($services_catalog as $svc_slug => $svc):
              $cat_slug = $svc['parent_slug'] ?? 'web-development';
              $badge_color = !empty($svc['badge_color']) ? $svc['badge_color'] : 'gold';
              $badge_style = ($badge_color === 'blue' || $badge_color === '#38bdf8')
                ? 'color:#38bdf8; border-color:#38bdf8;'
                : (($badge_color === 'purple' || $badge_color === '#c084fc')
                    ? 'color:#c084fc; border-color:#c084fc;'
                    : (($badge_color === 'green' || $badge_color === '#34d399')
                        ? 'color:#34d399; border-color:#34d399;'
                        : ''));
              $subtitle = $svc['meta_description'] ?? $svc['hero_lead'] ?? '';
              if (function_exists('mb_strimwidth')) {
                $subtitle = mb_strimwidth($subtitle, 0, 108, '...');
              } else if (strlen($subtitle) > 108) {
                $subtitle = substr($subtitle, 0, 105) . '...';
              }
            ?>
              <div class="capability-card" data-category="<?php echo htmlspecialchars($cat_slug); ?>">
                <div class="card-crest-top">
                  <div class="card-icon-box">
                    <i class="<?php echo htmlspecialchars($svc['icon'] ?? 'fa-solid fa-gear'); ?>"></i>
                  </div>
                  <span class="card-badge-pill" <?php if ($badge_style) echo 'style="' . $badge_style . '"'; ?>>
                    <?php echo htmlspecialchars($svc['badge'] ?? 'SERVICE'); ?>
                  </span>
                </div>
                <h3 class="card-title"><?php echo htmlspecialchars($svc['title']); ?></h3>
                <div class="card-subtitle"><?php echo htmlspecialchars($subtitle); ?></div>
                <ul class="numbered-features">
                  <?php
                  $delivs = array_slice($svc['deliverables'] ?? [], 0, 4);
                  foreach ($delivs as $d_idx => $deliv):
                  ?>
                    <li>
                      <span class="num-pill"><?php echo ($d_idx + 1); ?></span>
                      <span><?php echo htmlspecialchars($deliv['title']); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                  <a href="<?php echo $base_path; ?>service/<?php echo $svc_slug; ?>" class="btn-luxury-outline w-100 text-center" style="padding:8px 14px; font-size:12.5px;">
                    Explore <?php echo htmlspecialchars($svc['short_title']); ?> <i class="fa-solid fa-arrow-right" style="margin-left:4px;"></i>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="slider-arrow arrow-right" id="skillsNextArrow" aria-label="Next Service">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>

        <!-- Capabilities Slider Footer Controls -->
        <div class="slider-footer-bar">
          <div class="slider-status-indicator">
            <i class="fa-solid fa-microchip" style="color:var(--gold-primary);"></i>
            <span id="skillsCounterText">Showing 1 - 3 of <?php echo count($services_catalog); ?> Services</span>
          </div>
          <div class="progress-bar-track">
            <div class="progress-bar-fill" id="skillsProgressFill" style="width: 10%;"></div>
          </div>
          <div class="mode-switch-group">
            <button class="mode-btn active" id="skillsModeSlider">
              <i class="fa-solid fa-film"></i> Slider
            </button>
            <button class="mode-btn" id="skillsModeGrid">
              <i class="fa-solid fa-table-cells"></i> Grid
            </button>
          </div>
        </div>

        <!-- Services Ecosystem Bridge Bar -->
        <div class="service-ecosystem-bar mt-4 p-4 rounded-3" style="background: linear-gradient(135deg, rgba(15, 22, 41, 0.95) 0%, rgba(8, 13, 26, 0.98) 100%); border: 1px solid var(--border-gold); box-shadow: 0 10px 30px rgba(0,0,0,0.45);">
          <div class="row align-items-center g-3">
            <div class="col-lg-7">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge" style="background: rgba(212, 175, 55, 0.15); color: var(--gold-light); border: 1px solid var(--border-gold); font-size: 11px;">
                  <i class="fa-solid fa-network-wired me-1"></i> TAILORED ROADMAPS
                </span>
                <span style="font-size: 12px; color: var(--text-dim);">
                  <?php echo count($services_catalog); ?> Dedicated Services &bull; Custom Proposals Within 24 Hours
                </span>
              </div>
              <h3 style="font-family: var(--font-display); font-size: 1.25rem; color: #fff; margin: 0 0 6px 0;">
                Not Sure Which Service Fits Your Current Business Goal?
              </h3>
              <p style="font-size: 13px; color: var(--text-muted); margin: 0; line-height: 1.6;">
                Browse our complete Services Directory or speak directly with our team for an honest recommendation and itemized quotation.
              </p>
            </div>
            <div class="col-lg-5 text-lg-end">
              <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="<?php echo $base_path; ?>services" class="btn-gold" style="padding: 10px 20px; font-size: 13px;">
                  <i class="fa-solid fa-list-check me-1"></i> Explore All <?php echo count($services_catalog); ?> Services
                </a>
                <a href="<?php echo $base_path; ?>contact" class="btn-luxury-outline" style="padding: 10px 18px; font-size: 13px;">
                  <i class="fa-solid fa-file-signature me-1"></i> Request a Quote
                </a>
              </div>
            </div>
          </div>

          <div class="pt-3 mt-3 border-top border-secondary border-opacity-25 d-flex flex-wrap align-items-center gap-2">
            <span style="font-size: 11px; color: var(--gold-primary); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Flagship Services:</span>
            <?php foreach ($flagship_services as $fs): ?>
              <a href="<?php echo htmlspecialchars($fs['url']); ?>" class="badge text-decoration-none" style="background: rgba(255,255,255,0.04); border: 1px solid var(--border-subtle); color: #cbd5e1; font-size: 11px; padding: 6px 10px;"><?php echo htmlspecialchars($fs['label']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 5: FEATURED WORK / CASE STUDIES WITH 2-COLUMN KPI FOOTER
         Brandshark Reference: High-Scannability Case Study Cards
         ======================================================================= -->
    <section class="wo-band-obsidian" id="portfolio">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Portfolio &amp; Verified Outcomes</span>
          </div>
          <h2 class="wo-sec-title">
            Systems That Create Momentum. Results That Make Their Own <span class="wo-hl-gold">Statement.</span>
          </h2>
          <p class="wo-sec-sub">
            Explore 50 website engineering deployments, e-commerce platforms, custom billing portals, and local SEO growth campaigns across Odisha and India.
          </p>
        </div>

        <!-- Category Filters + Instant Search -->
        <div class="portfolio-filter-nav" id="portfolioFilterNav">
          <?php foreach ($portfolio_categories as $pKey => $pCat):
            $cCount = ($pKey === 'all') ? count($portfolio_cases) : 0;
            if ($pKey !== 'all') {
              foreach ($portfolio_cases as $pc) {
                if ($pc['category'] === $pKey) $cCount++;
              }
            }
          ?>
            <button class="port-filter-btn <?php echo ($pKey === 'all') ? 'active' : ''; ?>" data-filter="<?php echo $pKey; ?>">
              <i class="fa-solid <?php echo $pCat['icon']; ?>"></i> <?php echo $pCat['name']; ?> <span class="count-badge"><?php echo $cCount; ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="port-search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="portfolioSearchInput" class="port-search-input" placeholder="Search 50 case studies by industry, city, or service (e.g. Bhubaneswar, Healthcare, WooCommerce, SEO)...">
        </div>

        <!-- Portfolio Slider Wrapper -->
        <div class="slider-wrapper">
          <button class="slider-arrow arrow-left" id="portPrevArrow" aria-label="Previous Case Study">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="slider-track" id="portfolioTrack">
            <?php foreach ($portfolio_cases as $cs_idx => $cs):
              $badge_class = 'badge-dev';
              if ($cs['category'] === 'ecommerce') $badge_class = 'badge-digital';
              else if ($cs['category'] === 'seo') $badge_class = 'badge-biz';
              else if ($cs['category'] === 'marketing') $badge_class = 'badge-service';
              else if ($cs['category'] === 'branding') $badge_class = 'badge-biz';

              // Split metrics string into 2 scannable Brandshark-style KPI stat cells
              $raw_metrics = html_entity_decode(strip_tags((string)$cs['metrics']), ENT_QUOTES, 'UTF-8');
              $metric_parts = array_values(array_filter(array_map('trim', preg_split('/\s*[•|]\s*/u', $raw_metrics))));
              $kpi1 = $metric_parts[0] ?? '99+ Core Web Vitals';
              $kpi2 = $metric_parts[1] ?? 'Verified Growth Outcome';
            ?>
              <div class="project-card"
                   data-category="<?php echo htmlspecialchars($cs['category']); ?>"
                   data-title="<?php echo htmlspecialchars(strtolower($cs['title'] . ' ' . $cs['client'] . ' ' . $cs['city'] . ' ' . implode(' ', $cs['tags']))); ?>"
                   data-domain="<?php echo htmlspecialchars($cs['client']); ?>">
                <div class="project-card-thumb">
                  <img src="<?php echo $base_path . $cs['image']; ?>"
                       alt="<?php echo htmlspecialchars($cs['title'] . ' - ' . $cs['client'] . ' (' . $cs['city'] . ', Odisha)'); ?>"
                       title="<?php echo htmlspecialchars($cs['title'] . ' | Case Study by Web Optimizer'); ?>"
                       draggable="false"
                       <?php echo $cs_idx < 3 ? '' : 'loading="lazy"'; ?>>
                </div>
                <div class="project-card-header">
                  <span class="sector-badge <?php echo $badge_class; ?>">
                    <i class="fa-solid fa-award"></i> <?php echo htmlspecialchars($cs['badge']); ?>
                  </span>
                  <span class="badge" style="background: rgba(212, 175, 55, 0.12); color: var(--gold-light); font-size: 10px; border: 1px solid var(--border-gold);">
                    <i class="fa-solid fa-location-dot me-1"></i> <?php echo htmlspecialchars($cs['city']); ?>
                  </span>
                </div>
                <div class="project-card-body d-flex flex-column justify-content-between flex-grow-1">
                  <div>
                    <div class="project-card-domain text-gold" style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 5px;">
                      <i class="fa-solid fa-building me-1"></i> <?php echo htmlspecialchars($cs['client']); ?>
                    </div>
                    <h3 class="project-card-title"><?php echo htmlspecialchars($cs['title']); ?></h3>
                    <p class="project-card-desc" style="margin-bottom: 14px;"><?php echo htmlspecialchars($cs['desc']); ?></p>

                    <!-- Brandshark-style 2-Column Scannable KPI Outcome Footer -->
                    <div class="wo-case-kpi-grid">
                      <div class="wo-case-kpi-box">
                        <div class="wo-case-kpi-val"><?php echo htmlspecialchars($kpi1); ?></div>
                        <div class="wo-case-kpi-lbl">Primary Result</div>
                      </div>
                      <div class="wo-case-kpi-box">
                        <div class="wo-case-kpi-val" style="color: var(--accent-emerald);"><?php echo htmlspecialchars($kpi2); ?></div>
                        <div class="wo-case-kpi-lbl">Business Impact</div>
                      </div>
                    </div>

                    <div class="project-tech-tags">
                      <?php foreach (array_slice($cs['tags'], 0, 3) as $tag): ?>
                        <span class="tech-pill"><?php echo htmlspecialchars($tag); ?></span>
                      <?php endforeach; ?>
                    </div>
                  </div>

                  <div class="project-card-footer mt-auto pt-3 border-top border-secondary border-opacity-25">
                    <button type="button" class="btn-launch-site w-100 text-center" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="border:none; cursor:pointer;">
                      Discuss a Similar Project <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="slider-arrow arrow-right" id="portNextArrow" aria-label="Next Case Study">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>

        <div class="no-results-msg" id="portNoResults" style="display:none; text-align:center; padding:50px 20px; color:var(--text-muted);">
          <i class="fa-solid fa-magnifying-glass" style="font-size:32px; color:var(--gold-primary); margin-bottom:12px; display:block;"></i>
          No case studies match your search. Try searching for "Bhubaneswar", "Rourkela", "Healthcare", or "SEO".
        </div>

        <div class="slider-footer-bar">
          <div class="slider-status-indicator">
            <i class="fa-solid fa-microchip" style="color:var(--gold-primary);"></i>
            <span id="portCounterText">Showing 1 - 3 of <?php echo count($portfolio_cases); ?> Case Studies</span>
          </div>
          <div class="progress-bar-track">
            <div class="progress-bar-fill" id="portProgressFill" style="width: 10%;"></div>
          </div>
          <div class="mode-switch-group">
            <button class="mode-btn active" id="portModeSlider">
              <i class="fa-solid fa-film"></i> Slider
            </button>
            <button class="mode-btn" id="portModeGrid">
              <i class="fa-solid fa-table-cells"></i> Grid
            </button>
          </div>
        </div>

        <div class="text-center mt-5">
          <a href="#contact" class="wo-cta-primary">
            <span>Book 30 Mins Strategy Call</span>
            <i class="fa-solid fa-caret-right"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 6: INDUSTRIES & LIVE WORK COLLAGE BAND (DOTTED-GRID)
         Brandshark Reference: 55% Industry Tile Grid | 45% 3x3 Visual Collage
         ======================================================================= -->
    <section class="wo-band-dotted" id="industries">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

          <!-- Left Column (~55%): Headline + 2x4 Industry Tile Matrix -->
          <div class="col-lg-7">
            <div class="wo-eyebrow">
              <span class="wo-eyebrow-sq"></span>
              <span>Sector Expertise</span>
            </div>
            <h2 class="wo-sec-title">
              Different Industries. One Growth <span class="wo-hl-gold">Mindset.</span>
            </h2>
            <p class="wo-sec-sub mb-4">
              Every sector has distinct buyer expectations and billing or booking workflows. We tailor our websites, custom apps, and ad funnels to match how your customers actually buy.
            </p>

            <div class="wo-ind-grid">
              <a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-hospital"></i></div>
                <div>
                  <div class="wo-ind-name">Healthcare &amp; Clinics</div>
                  <div class="wo-ind-sub">OPD booking, UPI &amp; Maps SEO</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-gears"></i></div>
                <div>
                  <div class="wo-ind-name">Manufacturing &amp; B2B</div>
                  <div class="wo-ind-sub">RFQ portals &amp; GST quoting apps</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/ecommerce-development" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-bag-shopping"></i></div>
                <div>
                  <div class="wo-ind-name">Retail &amp; E-Commerce</div>
                  <div class="wo-ind-sub">WooCommerce, Shopify &amp; POS</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/website-development" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-hotel"></i></div>
                <div>
                  <div class="wo-ind-name">Hotels &amp; Hospitality</div>
                  <div class="wo-ind-sub">Direct bookings, ₹0 OTA fees</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/lead-generation" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-building"></i></div>
                <div>
                  <div class="wo-ind-name">Real Estate &amp; Interiors</div>
                  <div class="wo-ind-sub">Sq-ft quoting &amp; buyer lead ads</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/school-website-maintenance" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                  <div class="wo-ind-name">Schools &amp; Education</div>
                  <div class="wo-ind-sub">CBSE/ICSE sites, AMC &amp; fees</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/custom-web-application" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-truck-fast"></i></div>
                <div>
                  <div class="wo-ind-name">Logistics &amp; Supply Chain</div>
                  <div class="wo-ind-sub">Tracking portals &amp; fleet billing</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>service/digital-marketing" class="wo-ind-pill-card">
                <div class="wo-ind-icon-tile"><i class="fa-solid fa-scale-balanced"></i></div>
                <div>
                  <div class="wo-ind-name">CA, Legal &amp; Consulting</div>
                  <div class="wo-ind-sub">Authority sites &amp; client portals</div>
                </div>
              </a>
            </div>
          </div>

          <!-- Right Column (~45%): 3x3 Real Deployment Visual Mosaic -->
          <div class="col-lg-5">
            <div class="wo-collage-3x3">
              <?php foreach (array_slice($portfolio_cases, 0, 9) as $c_item): ?>
                <a href="#portfolio" class="wo-collage-tile" title="<?php echo htmlspecialchars($c_item['title']); ?>">
                  <img src="<?php echo $base_path . htmlspecialchars($c_item['image']); ?>"
                       alt="<?php echo htmlspecialchars($c_item['title']); ?>"
                       loading="lazy" draggable="false">
                  <span class="wo-collage-badge"><?php echo htmlspecialchars($c_item['badge']); ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 7: AGENCY PEDIGREE, VALUE PILLARS & CREDIBILITY STATS PANEL
         Brandshark Reference: Built on Thinking. Defined by Business Impact.
         ======================================================================= -->
    <section class="wo-band-obsidian" id="about">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Why Choose Web Optimizer</span>
          </div>
          <h2 class="wo-sec-title">
            Built on Clean Engineering. Powered by Strategy. Defined by <span class="wo-hl-gold">Business Impact.</span>
          </h2>
          <p class="wo-sec-sub">
            Since 2017, we have partnered directly with founders and business owners to deliver fast digital platforms with zero vendor lock-in.
          </p>
        </div>

        <div class="row g-4 align-items-stretch">
          <!-- Left: 4 Value Pillars + Direct Brand Seal -->
          <div class="col-lg-6 d-flex flex-column justify-content-between gap-3">
            <div class="row g-3">
              <div class="col-sm-6">
                <a href="<?php echo $base_path; ?>service/technical-seo" class="wo-pillar-mini-card">
                  <div class="wo-clear-icon"><i class="fa-solid fa-bolt"></i></div>
                  <h4>Sub-Second Mobile Speed</h4>
                  <p>Lightweight custom code hitting 95–100 Core Web Vitals without bloated builders.</p>
                </a>
              </div>
              <div class="col-sm-6">
                <a href="<?php echo $base_path; ?>about" class="wo-pillar-mini-card">
                  <div class="wo-clear-icon"><i class="fa-solid fa-shield-halved"></i></div>
                  <h4>100% Ownership &amp; WAF</h4>
                  <p>You keep full ownership of your domain, code, database, and ad accounts forever.</p>
                </a>
              </div>
              <div class="col-sm-6">
                <a href="<?php echo $base_path; ?>service/lead-generation" class="wo-pillar-mini-card">
                  <div class="wo-clear-icon"><i class="fa-solid fa-chart-line"></i></div>
                  <h4>Engineered for Enquiries</h4>
                  <p>Every layout, SEO page, and ad campaign is built to multiply calls and WhatsApp leads.</p>
                </a>
              </div>
              <div class="col-sm-6">
                <a href="<?php echo $base_path; ?>contact" class="wo-pillar-mini-card">
                  <div class="wo-clear-icon"><i class="fa-solid fa-user-tie"></i></div>
                  <h4>Direct Senior Access</h4>
                  <p>Work directly with senior engineers &amp; growth strategists—no junior handoffs.</p>
                </a>
              </div>
            </div>

            <div class="p-3 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: rgba(15, 22, 41, 0.9); border: 1px solid rgba(212, 175, 55, 0.3);">
              <div class="d-flex align-items-center gap-3">
                <div class="wo-hero-metric-icon"><i class="fa-solid fa-crown"></i></div>
                <div>
                  <div style="font-weight: 800; color: #fff; font-size: 14px;">Web Optimizer &bull; Bhubaneswar &amp; Bengaluru</div>
                  <div style="font-size: 12px; color: var(--text-muted);">Senior Digital Engineering &amp; Growth Practice</div>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo $base_path; ?>about" class="btn-luxury-outline" style="padding: 8px 14px; font-size: 12px;">Our Story &rarr;</a>
                <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" class="btn-gold" style="padding: 8px 14px; font-size: 12px;">
                  <i class="fa-brands fa-whatsapp"></i> WhatsApp
                </a>
              </div>
            </div>
          </div>

          <!-- Right: Brandshark-Style Dark Hairline Pedigree & Credentials Stats Panel -->
          <div class="col-lg-6">
            <div class="wo-pedigree-panel">
              <a href="<?php echo $base_path; ?>about" class="wo-pedigree-row">
                <div>
                  <div class="wo-pedigree-stat">8+ Years</div>
                  <div class="wo-pedigree-label">Digital Engineering Track Record</div>
                </div>
                <div class="wo-pedigree-context">Founded in Bhubaneswar, expanded with dedicated Bengaluru operations</div>
              </a>

              <a href="#portfolio" class="wo-pedigree-row">
                <div>
                  <div class="wo-pedigree-stat">158+</div>
                  <div class="wo-pedigree-label">Live Production Deployments</div>
                </div>
                <div class="wo-pedigree-context">Websites, WooCommerce/Shopify stores, OPD systems &amp; GST billing apps</div>
              </a>

              <a href="#testimonials" class="wo-pedigree-row">
                <div>
                  <div class="wo-pedigree-stat">448+</div>
                  <div class="wo-pedigree-label">Business Clients Served</div>
                </div>
                <div class="wo-pedigree-context">Hospitals, manufacturers, resorts, schools, retailers &amp; B2B firms</div>
              </a>

              <a href="<?php echo $base_path; ?>services" class="wo-pedigree-row">
                <div>
                  <div class="wo-pedigree-stat">One Plan</div>
                  <div class="wo-pedigree-label">Code + Software + Growth Aligned</div>
                </div>
                <div class="wo-pedigree-context">Engineered for measurable daily leads and full client ownership</div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 8: CLIENT FEEDBACK WITH PUNCHY PULL-QUOTE HEADLINES
         ======================================================================= -->
    <section class="wo-band-surface" id="testimonials">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Client Voices</span>
          </div>
          <h2 class="wo-sec-title">
            Our Greatest Work Begins With a Shared Vision for <span class="wo-hl-gold">Growth.</span>
          </h2>
          <p class="wo-sec-sub">
            Real feedback from business owners who upgraded their website speed, billing automation, and Google lead flow with Web Optimizer.
          </p>
        </div>

        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="wo-testi-card">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div style="color: var(--gold-primary); font-size: 13px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span style="font-family: var(--font-mono); font-size: 10.5px; color: var(--accent-emerald); font-weight: 700;">HEALTHCARE</span>
                </div>
                <div class="wo-testi-headline">“SUB-SECOND LOAD SPEED &amp; DAILY PATIENT CALLS.”</div>
                <p class="wo-testi-body">
                  "Our previous website took over 6 seconds to open on mobile and barely brought any patient enquiries. Web Optimizer rebuilt our entire portal and optimized our Google Business Profile. The site now opens in under a second and our daily appointment calls have grown steadily."
                </p>
              </div>
              <div class="pt-3 border-top border-secondary border-opacity-25">
                <div style="font-weight: 700; color: #fff; font-size: 14px;">Managing Director</div>
                <div style="font-size: 12px; color: var(--gold-light);">Multi-Specialty Healthcare &amp; Diagnostic Center &bull; Bhubaneswar</div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="wo-testi-card">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div style="color: var(--gold-primary); font-size: 13px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span style="font-family: var(--font-mono); font-size: 10.5px; color: var(--accent-cyan); font-weight: 700;">MANUFACTURING</span>
                </div>
                <div class="wo-testi-headline">“BRANDED WHATSAPP PDF QUOTES IN TWO MINUTES.”</div>
                <p class="wo-testi-body">
                  "Preparing B2B quotations and GST invoices in Excel used to take our sales team hours every day. Web Optimizer built a custom quotation and billing web application tailored to our exact steel and fabrication items. Now we send branded WhatsApp PDF quotes in two minutes."
                </p>
              </div>
              <div class="pt-3 border-top border-secondary border-opacity-25">
                <div style="font-weight: 700; color: #fff; font-size: 14px;">Partner &amp; Operations Head</div>
                <div style="font-size: 12px; color: var(--gold-light);">Heavy Engineering &amp; Fabrication Enterprise &bull; Rourkela</div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="wo-testi-card">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div style="color: var(--gold-primary); font-size: 13px;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span style="font-family: var(--font-mono); font-size: 10.5px; color: var(--gold-light); font-weight: 700;">HOSPITALITY</span>
                </div>
                <div class="wo-testi-headline">“DIRECT ROOM BOOKINGS WITH ZERO OTA FEES.”</div>
                <p class="wo-testi-body">
                  "What sets Web Optimizer apart is that you speak directly to a senior developer who understands both technical code and business ROI. They redesigned our hospitality booking website and set up local SEO, helping us drive direct room bookings without paying heavy OTA commissions."
                </p>
              </div>
              <div class="pt-3 border-top border-secondary border-opacity-25">
                <div style="font-weight: 700; color: #fff; font-size: 14px;">Founder &amp; General Manager</div>
                <div style="font-size: 12px; color: var(--gold-light);">Beach Resort &amp; Hospitality Group &bull; Puri &amp; Konark</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 9: DUAL-MARKET REGIONAL REACH (ODISHA 50 CITIES + BANGALORE 50 AREAS)
         ======================================================================= -->
    <section class="wo-band-obsidian" id="locations-coverage">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Local &amp; Regional Reach</span>
          </div>
          <h2 class="wo-sec-title">
            Serving Businesses Across <span class="wo-hl-gold">Odisha &amp; Bengaluru.</span>
          </h2>
          <p class="wo-sec-sub">
            From our Bhubaneswar HQ across all 50 Odisha commercial hubs to our dedicated 50-area Bengaluru (Karnataka) network—plus Pan-India &amp; global delivery.
          </p>
        </div>

        <!-- Dual Market Highlight Strip (6 Odisha Hubs + Bangalore Hub Link) -->
        <div class="row g-3 justify-content-center text-center mb-4">
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>location/bhubaneswar" class="city-capsule-card">
              <div class="city-capsule-name">Bhubaneswar</div>
              <div class="city-capsule-tag">Odisha HQ &bull; IT</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> Active Hub</span>
            </a>
          </div>
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>bangalore" class="city-capsule-card" style="border-color: rgba(16, 185, 129, 0.45);">
              <div class="city-capsule-name">Bengaluru</div>
              <div class="city-capsule-tag">50 Areas &bull; KA</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> 50-Area Hub</span>
            </a>
          </div>
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>location/cuttack" class="city-capsule-card">
              <div class="city-capsule-name">Cuttack</div>
              <div class="city-capsule-tag">Commercial Hub</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> Active Hub</span>
            </a>
          </div>
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>location/rourkela" class="city-capsule-card">
              <div class="city-capsule-name">Rourkela</div>
              <div class="city-capsule-tag">Steel &amp; Industry</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> Active Hub</span>
            </a>
          </div>
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>location/berhampur" class="city-capsule-card">
              <div class="city-capsule-name">Berhampur</div>
              <div class="city-capsule-tag">Southern Hub</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> Active Hub</span>
            </a>
          </div>
          <div class="col-6 col-lg-2 col-md-4">
            <a href="<?php echo $base_path; ?>location/sambalpur" class="city-capsule-card">
              <div class="city-capsule-name">Sambalpur</div>
              <div class="city-capsule-tag">Western Capital</div>
              <span class="city-live-status"><span class="gold-dot" style="width:6px;height:6px;display:inline-block;background:#10b981;border-radius:50%;"></span> Active Hub</span>
            </a>
          </div>
        </div>

        <!-- Statewide 50 Locations Interactive Cloud -->
        <div class="statewide-cloud-box">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="text-start">
              <h3 style="font-family: var(--font-display); font-size: 19px; color: #fff; margin: 0 0 4px 0;">All 50 Service Locations Across Odisha</h3>
              <p style="font-size: 12.5px; color: var(--text-dim); margin: 0;">Select your city below to view localized web development, custom billing software, and SEO services.</p>
            </div>
            <div style="min-width: 310px;">
              <input type="text" id="locationCloudFilter" class="form-input" placeholder="Quick find city (e.g. Balasore, Paradeep)..." style="padding: 9px 18px; font-size: 12.5px; border-radius: 9999px; background: rgba(4, 7, 14, 0.85);">
            </div>
          </div>

          <div class="d-flex flex-wrap justify-content-center" id="locationsCloudContainer">
            <?php
            if (!empty($odisha_locations)):
              foreach ($odisha_locations as $cSlug => $cData):
            ?>
              <a href="<?php echo $base_path; ?>location/<?php echo htmlspecialchars($cSlug); ?>"
                 class="location-pill-link"
                 data-city="<?php echo strtolower($cData['name'] . ' ' . ($cData['district'] ?? '') . ' ' . ($cData['region'] ?? '')); ?>">
                <i class="fa-solid fa-location-dot" style="color:var(--accent-cyan); font-size:10px; margin-right:4px;"></i>
                <?php echo htmlspecialchars($cData['name']); ?>
              </a>
            <?php
              endforeach;
            endif;
            ?>
          </div>

          <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?php echo $base_path; ?>locations" class="btn-gold" style="padding: 10px 24px; font-size: 13px; text-decoration: none;">
              <i class="fa-solid fa-globe"></i> View 50 Odisha Cities
            </a>
            <a href="<?php echo $base_path; ?>bangalore" class="btn-luxury-outline" style="padding: 10px 22px; font-size: 13px;">
              <i class="fa-solid fa-city"></i> Explore 50 Bangalore Areas
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 10: BUSINESS KNOWLEDGE HUB (BLOGS & PRACTICAL GUIDES)
         ======================================================================= -->
    <section class="wo-band-surface" id="insights">
      <div class="container">
        <div class="wo-sec-head centered">
          <div class="wo-eyebrow">
            <span class="wo-eyebrow-sq"></span>
            <span>Business Knowledge Hub</span>
          </div>
          <h2 class="wo-sec-title">
            Practical Digital Growth &amp; Software <span class="wo-hl-gold">Playbooks.</span>
          </h2>
          <p class="wo-sec-sub">
            Jargon-free guides on website conversion ROI, custom GST billing software, local Google rankings, and lead generation.
          </p>
        </div>

        <div class="slider-wrapper">
          <button class="slider-arrow arrow-left" id="blogPrevArrow" aria-label="Previous Guide">
            <i class="fa-solid fa-chevron-left"></i>
          </button>

          <div class="slider-track" id="blogTrack">
            <?php foreach ($blogs_catalog as $bSlug => $guide): ?>
              <div class="capability-card" data-category="<?php echo htmlspecialchars($guide['category_slug'] ?? 'web'); ?>" style="padding: 22px;">
                <div class="d-flex flex-column h-100 justify-content-between">
                  <div>
                    <a href="<?php echo $base_path; ?>blog/<?php echo $bSlug; ?>" class="d-block blog-card-thumb" style="height: 185px;">
                      <img src="<?php echo $base_path . $guide['image']; ?>"
                           alt="<?php echo htmlspecialchars($guide['title']); ?>"
                           title="<?php echo htmlspecialchars($guide['title'] . ' | Web Optimizer Guide'); ?>"
                           draggable="false"
                           loading="lazy">
                      <span class="thumb-badge"><?php echo htmlspecialchars($guide['category']); ?></span>
                    </a>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <span style="font-size: 11px; color: var(--gold-light); font-weight: 600;">
                        <i class="fa-solid fa-circle-check text-gold me-1"></i> BUSINESS GUIDE
                      </span>
                      <span style="font-size: 11px; color: var(--text-dim);">
                        <i class="fa-regular fa-clock me-1"></i> <?php echo htmlspecialchars($guide['read_time']); ?>
                      </span>
                    </div>
                    <h3 style="font-family: var(--font-display); font-size: 1.12rem; color: #fff; font-weight: 700; line-height: 1.35; margin-bottom: 10px;">
                      <a href="<?php echo $base_path; ?>blog/<?php echo $bSlug; ?>" style="color: #fff; text-decoration: none;">
                        <?php echo htmlspecialchars($guide['title']); ?>
                      </a>
                    </h3>
                    <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 14px;">
                      <?php echo htmlspecialchars($guide['excerpt']); ?>
                    </p>
                  </div>
                  <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                    <span style="font-size: 11.5px; color: var(--text-dim);">
                      By <?php echo htmlspecialchars($guide['author']); ?>
                    </span>
                    <a href="<?php echo $base_path; ?>blog/<?php echo $bSlug; ?>" style="font-size: 12.5px; color: var(--gold-light); font-weight: 700; text-decoration: none;">
                      Read Article &rarr;
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="slider-arrow arrow-right" id="blogNextArrow" aria-label="Next Guide">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>

        <div class="slider-footer-bar">
          <div class="slider-status-indicator">
            <i class="fa-solid fa-book-bookmark" style="color:var(--gold-primary);"></i>
            <span id="blogCounterText">Showing 1 - 3 of <?php echo count($blogs_catalog); ?> Guides</span>
          </div>
          <div class="progress-bar-track">
            <div class="progress-bar-fill" id="blogProgressFill" style="width: 10%;"></div>
          </div>
          <div class="mode-switch-group">
            <button class="mode-btn active" id="blogModeSlider">
              <i class="fa-solid fa-film"></i> Slider
            </button>
            <button class="mode-btn" id="blogModeGrid">
              <i class="fa-solid fa-table-cells"></i> Grid
            </button>
          </div>
        </div>

        <div class="p-4 rounded-3 text-center mt-4" style="background: linear-gradient(135deg, rgba(15, 22, 41, 0.9) 0%, rgba(8, 13, 26, 0.95) 100%); border: 1px solid var(--border-gold);">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 text-start">
            <div>
              <h3 style="font-family: var(--font-display); font-size: 1.2rem; color: #fff; margin: 0 0 4px 0;">
                Explore All <?php echo count($blogs_catalog); ?> Business &amp; Technology Guides
              </h3>
              <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
                Practical articles covering Website Development, GST Billing Software, SEO, Google Ads, E-Commerce, and WhatsApp Automation.
              </p>
            </div>
            <a href="<?php echo $base_path; ?>blog" class="btn-gold" style="padding: 11px 24px; font-size: 13.5px; text-decoration: none; white-space: nowrap;">
              <i class="fa-solid fa-book-open me-1"></i> Visit Blog Hub &rarr;
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 11: CLOSING CONVERSION BAND — 50/50 SPLIT: FAQs LEFT | LEAD FORM RIGHT
         ======================================================================= -->
    <section class="wo-band-dotted wo-closing-band" id="contact">
      <div class="container" id="faqs">
        <div class="row g-4 g-xl-5 align-items-start">

          <!-- Left Column (50%): Closing Headline + Minimalist Hairline FAQs + Direct Channels -->
          <div class="col-lg-6">
            <div class="wo-eyebrow mb-3">
              <span class="wo-eyebrow-sq"></span>
              <span>Start Your Growth Chapter</span>
            </div>
            <h2 class="wo-closing-title">
              Ready to Build a Faster System for Your <span class="wo-hl-gold">Business Growth?</span>
            </h2>
            <p class="wo-closing-sub">
              Get straight answers on timelines, custom GST billing software, full ownership, and SEO ROI—or connect with our senior team right away.
            </p>

            <div class="wo-faq-kicker">
              <span class="wo-eyebrow-sq"></span>
              <span>Frequently Asked Questions</span>
            </div>

            <div class="accordion wo-faq-minimal" id="homeFaqAccordion">
              <?php foreach ($homepage_faqs as $hfIdx => $hFaq): ?>
                <div class="accordion-item">
                  <h3 class="accordion-header" id="homeFaqHeading<?php echo $hfIdx; ?>">
                    <button class="accordion-button <?php echo ($hfIdx === 0) ? '' : 'collapsed'; ?>"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#homeFaqCollapse<?php echo $hfIdx; ?>"
                            aria-expanded="<?php echo ($hfIdx === 0) ? 'true' : 'false'; ?>"
                            aria-controls="homeFaqCollapse<?php echo $hfIdx; ?>">
                      <span><?php echo htmlspecialchars($hFaq['q']); ?></span>
                    </button>
                  </h3>
                  <div id="homeFaqCollapse<?php echo $hfIdx; ?>"
                       class="accordion-collapse collapse <?php echo ($hfIdx === 0) ? 'show' : ''; ?>"
                       aria-labelledby="homeFaqHeading<?php echo $hfIdx; ?>"
                       data-bs-parent="#homeFaqAccordion">
                    <div class="accordion-body">
                      <?php echo htmlspecialchars($hFaq['a']); ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Quick Direct Contact Channels -->
            <div class="wo-direct-contact-grid">
              <a href="tel:+917735973818" class="wo-direct-pill">
                <i class="fa-solid fa-phone"></i>
                <div>
                  <div class="wo-direct-pill-lbl">Phone Hotline</div>
                  <div class="wo-direct-pill-val">+91 77359 73818</div>
                </div>
              </a>
              <a href="https://wa.me/917735973818" target="_blank" rel="noopener noreferrer" class="wo-direct-pill">
                <i class="fa-brands fa-whatsapp" style="color: #25d366;"></i>
                <div>
                  <div class="wo-direct-pill-lbl">WhatsApp Direct</div>
                  <div class="wo-direct-pill-val">Instant Senior Chat</div>
                </div>
              </a>
              <a href="mailto:info@weboptimizer.in" class="wo-direct-pill">
                <i class="fa-solid fa-envelope"></i>
                <div>
                  <div class="wo-direct-pill-lbl">Official Email</div>
                  <div class="wo-direct-pill-val">info@weboptimizer.in</div>
                </div>
              </a>
              <a href="<?php echo $base_path; ?>contact" class="wo-direct-pill">
                <i class="fa-solid fa-location-dot"></i>
                <div>
                  <div class="wo-direct-pill-lbl">Offices</div>
                  <div class="wo-direct-pill-val">Bhubaneswar &amp; Bengaluru</div>
                </div>
              </a>
            </div>
          </div>

          <!-- Right Column (50%): Sticky Elevated Lead-Capture Form Card -->
          <div class="col-lg-6">
            <div class="wo-closing-form-card">
              <div class="wo-closing-form-head">
                <div class="wo-eyebrow mb-2" style="padding: 4px 11px; font-size: 10px;">
                  <span class="wo-eyebrow-sq"></span>
                  <span>Free Strategy Audit &amp; Itemized Quote</span>
                </div>
                <h3>Let’s Talk Growth.</h3>
                <p>Share your details below—our senior engineering &amp; marketing team responds within 24 hours.</p>
              </div>

              <?php if ($form_status === 'success'): ?>
                <div class="form-alert form-alert-success" style="background:rgba(16,185,129,0.15); border:1px solid #10b981; color:#10b981; padding:12px 16px; border-radius:11px; margin-bottom:16px; display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600;">
                  <i class="fa-solid fa-circle-check" style="font-size:18px;"></i>
                  <span>Thank you! Your enquiry has been received. Our team will contact you shortly.</span>
                </div>
              <?php elseif ($form_status === 'error'): ?>
                <div class="form-alert form-alert-error" style="background:rgba(244,63,94,0.15); border:1px solid #f43f5e; color:#f43f5e; padding:12px 16px; border-radius:11px; margin-bottom:16px; display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600;">
                  <i class="fa-solid fa-circle-exclamation" style="font-size:18px;"></i>
                  <span>Please enter your Name and Phone / WhatsApp Number.</span>
                </div>
              <?php endif; ?>

              <div id="leadFormFeedback" style="display:none; margin-bottom:16px;"></div>

              <form id="leadContactForm" method="POST" action="#contact" onsubmit="handleLeadSubmit(event)" novalidate>
                <!-- Anti-Bot Honeypot Field -->
                <div style="position:absolute; left:-9999px; top:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
                  <label for="leadWebsiteHp">Leave this field blank</label>
                  <input type="text" id="leadWebsiteHp" name="website_url_hp" tabindex="-1" autocomplete="off">
                </div>

                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadName">Your Name *</label>
                      </div>
                      <input type="text" id="leadName" name="lead_name" autocomplete="name" class="form-input wo-input-clean" placeholder="Enter your full name" maxlength="120" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadEmail">Business Email ID *</label>
                      </div>
                      <input type="email" id="leadEmail" name="lead_email" autocomplete="email" inputmode="email" list="woGmailSuggestions" class="form-input wo-input-clean js-smart-gmail-input" placeholder="yourname@gmail.com" maxlength="150" required>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadPhone">Phone / WhatsApp Number (10 Digits) *</label>
                      </div>
                      <div class="d-flex gap-2">
                        <select id="leadPhoneCode" name="lead_phone_code" aria-label="Country Code" class="form-input wo-input-clean" style="width:116px; flex-shrink:0; padding-left:10px; padding-right:8px; font-weight:600;">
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
                        <input type="tel" id="leadPhone" name="lead_phone" autocomplete="tel-national" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" class="form-input wo-input-clean w-100 js-phone-10digit" placeholder="Enter 10-digit mobile number" required>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadLocation"><i class="fa-solid fa-location-dot me-1" style="color:var(--gold-primary);"></i>Live Area / City</label>
                        <button type="button" onclick="woDetectExactGpsArea('leadLocation', this)" class="wo-gps-detect-btn" title="Pinpoint your exact live locality">
                          <i class="fa-solid fa-location-crosshairs"></i> Detect
                        </button>
                      </div>
                      <input type="text" id="leadLocation" name="lead_location" autocomplete="address-level2" data-page-fallback="" class="form-input wo-input-clean js-auto-live-location" placeholder="Detecting your live area..." maxlength="100">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadService">Select Service *</label>
                      </div>
                      <select id="leadService" name="lead_service" class="form-input wo-input-clean">
                        <option value="Website Design Service">Website Design Service</option>
                        <option value="Digital Marketing Service">Digital Marketing Service</option>
                        <option value="Hospital & Doctor Appointment Booking with Payment">Hospital &amp; Doctor Appointment Booking with Payment</option>
                        <option value="School Website Design & Maintenance">School Website Design &amp; Maintenance</option>
                        <option value="Quotation & Billing Application Service">Quotation &amp; Billing Application Service</option>
                        <option value="Paid Google Ads Service">Paid Google Ads Service</option>
                        <option value="Meta Paid Ads (Facebook & Instagram)">Meta Paid Ads (Facebook &amp; Instagram)</option>
                        <option value="Mobile Application Development Service">Mobile Application Development Service</option>
                        <option value="Web Application Development Service">Web Application Development Service</option>
                        <option value="Node.js Project Development & Maintenance">Node.js Project Development &amp; Maintenance</option>
                        <option value="Custom LMS Application Development">Custom LMS Application Development</option>
                        <option value="SEO & Google Maps Ranking Service">SEO &amp; Google Maps Ranking Service</option>
                        <option value="Other Custom Service / Consultation">Other Custom Service / Consultation</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="wo-field-group">
                      <div class="wo-field-label-row">
                        <label for="leadMessage">Your Requirement (Optional)</label>
                      </div>
                      <textarea id="leadMessage" name="lead_message" rows="3" class="form-input wo-textarea-clean" maxlength="1000" placeholder="Briefly tell us about your business goals, timeline, or software needs..."></textarea>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="wo-recaptcha-wrap">
                      <div id="leadRecaptchaWidget" class="wo-recaptcha-slot" aria-label="Google reCAPTCHA verification"></div>
                    </div>
                  </div>

                  <div class="col-12">
                    <button type="submit" id="leadSubmitBtn" name="lead_submit" class="wo-cta-primary w-100">
                      <span>Submit Strategy Enquiry</span>
                      <i class="fa-solid fa-caret-right"></i>
                    </button>
                    <div class="wo-form-trust-foot">
                      <span><i class="fa-solid fa-clock"></i> Fast Callback</span>
                      <span><i class="fa-solid fa-lock"></i> 100% Confidential</span>
                      <span><i class="fa-solid fa-ban"></i> Zero Spam</span>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </section>

</main>

<!-- Home Specific JS: Hero Mosaic Preview, 5-Step Methodology Flywheel, and Section Sliders -->
<script>
document.addEventListener('DOMContentLoaded', function() {

  // ==========================================
  // 0A. HERO 3x3 SERVICE MOSAIC LIVE PREVIEW
  // ==========================================
  (function() {
    const tiles = document.querySelectorAll('#heroMosaicGrid .wo-mosaic-tile');
    const titleEl = document.getElementById('mosaicPreviewTitle');
    const capEl = document.getElementById('mosaicPreviewCap');
    const linkEl = document.getElementById('mosaicPreviewLink');
    if (!tiles.length || !titleEl) return;

    function activateTile(tile) {
      tiles.forEach(t => t.classList.remove('is-featured'));
      tile.classList.add('is-featured');
      titleEl.textContent = (tile.getAttribute('data-mosaic-title') || '') + ' Service';
      if (capEl) capEl.textContent = tile.getAttribute('data-mosaic-cap') || '';
      if (linkEl) linkEl.setAttribute('href', tile.getAttribute('data-mosaic-url') || '#specialties');
    }

    tiles.forEach(tile => {
      tile.addEventListener('mouseenter', () => activateTile(tile));
      tile.addEventListener('focus', () => activateTile(tile));
    });
  })();

  // ==========================================
  // 1. CAPABILITIES SLIDER CONTROLLER
  // ==========================================
  (function() {
    const filterBtns = document.querySelectorAll('.skills-filter-btn');
    const cards = document.querySelectorAll('#skillsTrack .capability-card');
    const track = document.getElementById('skillsTrack');
    const prevBtn = document.getElementById('skillsPrevArrow');
    const nextBtn = document.getElementById('skillsNextArrow');
    const progressFill = document.getElementById('skillsProgressFill');
    const counterText = document.getElementById('skillsCounterText');
    const modeSlider = document.getElementById('skillsModeSlider');
    const modeGrid = document.getElementById('skillsModeGrid');

    function updateSkillsCounter() {
      if (!counterText) return;
      const visible = Array.from(cards).filter(c => c.style.display !== 'none');
      const total = visible.length;
      counterText.textContent = 'Showing 1 - ' + Math.min(total, 3) + ' of ' + total + ' Services';
    }

    filterBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const filter = this.getAttribute('data-filter');
        cards.forEach(card => {
          const cat = card.getAttribute('data-category') || '';
          if (filter === 'all' || cat === filter || cat.split(' ').includes(filter)) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });

        updateSkillsCounter();
        if (track) {
          track.scrollLeft = 0;
          if (progressFill) progressFill.style.width = '10%';
        }
      });
    });

    if (prevBtn && nextBtn && track) {
      prevBtn.addEventListener('click', () => track.scrollBy({ left: -380, behavior: 'smooth' }));
      nextBtn.addEventListener('click', () => track.scrollBy({ left: 380, behavior: 'smooth' }));
      track.addEventListener('scroll', () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll > 0 && progressFill) {
          const pct = Math.max(5, Math.min(100, Math.round((track.scrollLeft / maxScroll) * 100)));
          progressFill.style.width = pct + '%';
        }
      }, { passive: true });
    }

    if (modeSlider && modeGrid && track) {
      modeGrid.addEventListener('click', () => {
        modeGrid.classList.add('active');
        modeSlider.classList.remove('active');
        track.classList.add('grid-mode');
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
      });
      modeSlider.addEventListener('click', () => {
        modeSlider.classList.add('active');
        modeGrid.classList.remove('active');
        track.classList.remove('grid-mode');
        if (prevBtn) prevBtn.style.display = 'flex';
        if (nextBtn) nextBtn.style.display = 'flex';
      });
    }

    updateSkillsCounter();
  })();

  // ==========================================
  // 2. SIGNATURE PORTFOLIO (50 CASE STUDIES) SLIDER CONTROLLER
  // ==========================================
  (function() {
    const filterBtns = document.querySelectorAll('#portfolioFilterNav .port-filter-btn');
    const cards = document.querySelectorAll('#portfolioTrack .project-card');
    const track = document.getElementById('portfolioTrack');
    const prevBtn = document.getElementById('portPrevArrow');
    const nextBtn = document.getElementById('portNextArrow');
    const progressFill = document.getElementById('portProgressFill');
    const counterText = document.getElementById('portCounterText');
    const modeSlider = document.getElementById('portModeSlider');
    const modeGrid = document.getElementById('portModeGrid');
    const searchInput = document.getElementById('portfolioSearchInput');
    const noResults = document.getElementById('portNoResults');

    function updatePortCounter() {
      if (!counterText) return;
      const visible = Array.from(cards).filter(c => c.style.display !== 'none');
      const total = visible.length;
      counterText.textContent = 'Showing 1 - ' + Math.min(total, 3) + ' of ' + total + ' Case Studies';
      if (noResults) noResults.style.display = (total === 0) ? 'block' : 'none';
    }

    function applyFilters() {
      const activeBtn = document.querySelector('#portfolioFilterNav .port-filter-btn.active');
      const filter = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
      const query = (searchInput ? searchInput.value : '').toLowerCase().trim();

      cards.forEach(card => {
        const cat = card.getAttribute('data-category') || '';
        const titleData = (card.getAttribute('data-title') || '').toLowerCase();
        const matchesCat = (filter === 'all' || cat === filter);
        const matchesQuery = (!query || titleData.includes(query));
        card.style.display = (matchesCat && matchesQuery) ? '' : 'none';
      });

      updatePortCounter();
      if (track) {
        track.scrollLeft = 0;
        if (progressFill) progressFill.style.width = '10%';
      }
    }

    filterBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        applyFilters();
      });
    });

    if (searchInput) searchInput.addEventListener('input', applyFilters);

    if (prevBtn && nextBtn && track) {
      prevBtn.addEventListener('click', () => track.scrollBy({ left: -380, behavior: 'smooth' }));
      nextBtn.addEventListener('click', () => track.scrollBy({ left: 380, behavior: 'smooth' }));
      track.addEventListener('scroll', () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll > 0 && progressFill) {
          const pct = Math.max(5, Math.min(100, Math.round((track.scrollLeft / maxScroll) * 100)));
          progressFill.style.width = pct + '%';
        }
      }, { passive: true });
    }

    if (modeSlider && modeGrid && track) {
      modeGrid.addEventListener('click', () => {
        modeGrid.classList.add('active');
        modeSlider.classList.remove('active');
        track.classList.add('grid-mode');
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
      });
      modeSlider.addEventListener('click', () => {
        modeSlider.classList.add('active');
        modeGrid.classList.remove('active');
        track.classList.remove('grid-mode');
        if (prevBtn) prevBtn.style.display = 'flex';
        if (nextBtn) nextBtn.style.display = 'flex';
      });
    }

    updatePortCounter();
  })();

  // ==========================================
  // 3. EXECUTIVE BLOG GUIDES SLIDER CONTROLLER
  // ==========================================
  (function() {
    const track = document.getElementById('blogTrack');
    const cards = document.querySelectorAll('#blogTrack .capability-card');
    const prevBtn = document.getElementById('blogPrevArrow');
    const nextBtn = document.getElementById('blogNextArrow');
    const progressFill = document.getElementById('blogProgressFill');
    const counterText = document.getElementById('blogCounterText');
    const modeSlider = document.getElementById('blogModeSlider');
    const modeGrid = document.getElementById('blogModeGrid');

    function updateBlogCounter() {
      if (!counterText) return;
      const visible = Array.from(cards).filter(c => c.style.display !== 'none');
      const total = visible.length;
      counterText.textContent = 'Showing 1 - ' + Math.min(total, 3) + ' of ' + total + ' Guides';
    }

    if (prevBtn && nextBtn && track) {
      prevBtn.addEventListener('click', () => track.scrollBy({ left: -380, behavior: 'smooth' }));
      nextBtn.addEventListener('click', () => track.scrollBy({ left: 380, behavior: 'smooth' }));
      track.addEventListener('scroll', () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll > 0 && progressFill) {
          const pct = Math.max(5, Math.min(100, Math.round((track.scrollLeft / maxScroll) * 100)));
          progressFill.style.width = pct + '%';
        }
      }, { passive: true });
    }

    if (modeSlider && modeGrid && track) {
      modeGrid.addEventListener('click', () => {
        modeGrid.classList.add('active');
        modeSlider.classList.remove('active');
        track.classList.add('grid-mode');
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
      });
      modeSlider.addEventListener('click', () => {
        modeSlider.classList.add('active');
        modeGrid.classList.remove('active');
        track.classList.remove('grid-mode');
        if (prevBtn) prevBtn.style.display = 'flex';
        if (nextBtn) nextBtn.style.display = 'flex';
      });
    }

    updateBlogCounter();
  })();

});
</script>

<?php
require __DIR__ . '/includes/footer.php';
?>
