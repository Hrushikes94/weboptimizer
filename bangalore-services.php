<?php
/**
 * Web Optimizer - Dedicated Bangalore Services Directory (33 Services Across 4 Ordered Pillars)
 * Clean URL: https://www.weboptimizer.in/bangalore/services
 * Order: 1. Website -> 2. SEO -> 3. Social Media -> 4. Performance & Growth
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$region_state     = 'karnataka';
$canonical_url    = 'https://www.weboptimizer.in/bangalore/services';
$page_title       = '33 Website, App, SEO & Growth Services in Bangalore';
$meta_desc        = 'Explore all 33 custom services in Bengaluru: Website, CMS, React.js maintenance, Laravel apps, AI SEO, Local SEO, Social Media & Google Ads. +91 7735973818.';
$active_nav       = 'bangalore';
$blore_sub_active = 'services';

$page_faqs = [
    [
        'q' => 'How are Web Optimizer’s 33 Bangalore services organized?',
        'a' => 'Our 33 Bengaluru custom services are structured in 4 strategic growth pillars: (1) Website & UI/UX Engineering (11 services including CMS, React.js Maintenance & Laravel), (2) SEO & AI SEO (8 services), (3) Social Media Marketing (6 services), and (4) Performance & Growth Marketing (8 services)—so every website, search campaign, and paid ad funnel works together seamlessly.'
    ],
    [
        'q' => 'Can we combine custom website development with AI SEO and Google Ads in Bangalore?',
        'a' => 'Yes. Most high-growth Bengaluru clients pair a sub-second custom Website/Shopify/WordPress build with Technical & Local SEO plus Google Ads PPC or Meta Performance Ads to capture both instant leads and compounding organic rankings.'
    ],
    [
        'q' => 'How much do web design, SEO, or performance marketing services cost in Bangalore?',
        'a' => 'Pricing is 100% custom-scoped based on deliverables, competition level in your Bangalore micro-market, and ad scale—with milestone-based billing, full asset ownership, and zero hidden retainers. Request a free quote via /bangalore/contact or +91 77359 73818.'
    ],
    [
        'q' => 'Do you build custom Shopify, WooCommerce, and Custom Web Applications with API Integrations?',
        'a' => 'Yes. Our Website pillar covers Figma UI/UX design, custom WordPress, WooCommerce & Shopify e-commerce stores, Razorpay/UPI & CRM/ERP API integrations, custom PHP/Node/React web applications, and ongoing Website Maintenance AMC.'
    ],
    [
        'q' => 'What makes your AI SEO and Local SEO in Bengaluru different from standard SEO agencies?',
        'a' => 'We optimize simultaneously for Google Top 3 Organic, Google Maps Local Pack across all 50 Bangalore areas, and AI Answer Engines (Google AI Overviews, ChatGPT, Perplexity) using clean schema, topical authority clusters, and conversion-focused content.'
    ],
    [
        'q' => 'Are all 33 services available across Whitefield, Koramangala, Indiranagar, Electronic City, and KR Puram?',
        'a' => 'Yes. Every one of our 33 services is delivered across all 50 Bangalore areas within 40 km from our Krishnarajapuram (KR Puram 560067) office with dedicated WhatsApp and call support.'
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
            <span class="current">Services</span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span>33 CUSTOM BANGALORE SERVICES &bull; 4 CORE GROWTH PILLARS</span>
          </div>

          <h1 class="banner-title">
            Complete Digital Services in <br>
            <span class="gold-gradient-text">Bangalore (Bengaluru, Karnataka)</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 780px;">
            Engineered from our Krishnarajapuram (KR Puram 560067) Bangalore office—100% custom Website &amp; UI/UX, AI &amp; Technical SEO, Social Media Marketing, and ROI-driven Performance &amp; Growth across all 50 Bengaluru areas.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-wrap" style="padding-top: 10px; padding-bottom: 70px;">
    <div class="container">
      <?php foreach ($bangalore_service_pillars as $pKey => $pillar): ?>
        <div class="mb-5 pb-4" id="pillar-<?php echo htmlspecialchars($pKey); ?>" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
          <div class="section-header text-start mb-4">
            <span class="section-tag"><i class="fa-solid <?php echo htmlspecialchars($pillar['icon']); ?>"></i> Pillar 0<?php echo (int)$pillar['order']; ?> &bull; <?php echo count($pillar['services']); ?> Custom Services</span>
            <h2 class="section-title-lg" style="text-align:left !important;"><?php echo htmlspecialchars($pillar['name']); ?> in Bangalore</h2>
            <p class="section-desc" style="text-align:left !important; margin-left:0 !important;"><?php echo htmlspecialchars($pillar['tagline']); ?></p>
          </div>

          <div class="row g-4">
            <?php foreach ($pillar['services'] as $sSlug):
              $svcObj = wo_get_bangalore_service($sSlug, $services_catalog, $bangalore_services_meta);
              if (!$svcObj) continue;
            ?>
              <div class="col-lg-4 col-md-6">
                <div class="deliverable-card h-100 d-flex flex-column justify-content-between p-4" style="background: rgba(14, 21, 38, 0.84);">
                  <div>
                    <span class="badge mb-2" style="background:rgba(212,175,55,0.12); color:var(--gold-light); border:1px solid var(--border-gold); font-size:10px;"><?php echo htmlspecialchars($pillar['short']); ?></span>
                    <h3 style="font-family:var(--font-display); font-size:1.12rem; color:#fff; font-weight:700; margin-bottom:8px;">
                      <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($sSlug); ?>" class="text-decoration-none text-white">
                        <?php echo htmlspecialchars($svcObj['blore_label']); ?> in Bangalore
                      </a>
                    </h3>
                    <p style="font-size:13px; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($svcObj['tagline']); ?></p>
                    <div class="d-flex flex-wrap gap-1 mb-3">
                      <?php foreach (array_slice($svcObj['blore_keywords'], 0, 3) as $kw): ?>
                        <span style="font-size:10.5px; color:#cbd5e1; background:rgba(255,255,255,0.04); border:1px solid var(--border-subtle); padding:3px 7px; border-radius:6px;"><?php echo htmlspecialchars($kw); ?></span>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <div class="pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                    <span style="font-size:11.5px; color:var(--text-muted);">50 Bangalore Areas</span>
                    <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($sSlug); ?>" style="font-size:12.5px; color:var(--gold-light); font-weight:700; text-decoration:none;">
                      Explore Service <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'bangaloreServicesFaqs',
      'badge' => 'Bangalore 33 Services FAQs',
      'title' => 'Bangalore <span class="gold-gradient-text">Website, SEO, Social &amp; Growth FAQs</span>',
      'subtitle' => 'Clear answers on combining custom Website Engineering, AI SEO, Social Media Marketing, and Google/Meta Performance Ads in Bengaluru.'
  ]); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
