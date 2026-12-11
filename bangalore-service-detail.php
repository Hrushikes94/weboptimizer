<?php
/**
 * Web Optimizer - Bangalore Service Hub Page (33 Custom Bangalore Services)
 * Clean URL: https://www.weboptimizer.in/bangalore/service/{service-slug}
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';
require_once __DIR__ . '/includes/money-pages-data.php';

$service_slug = preg_replace('/[^a-z0-9\-]/i', '', strtolower($_GET['slug'] ?? $_GET['service'] ?? 'web-development'));
$service = wo_get_bangalore_service($service_slug, $services_catalog, $bangalore_services_meta);
if (!$service) {
    $service_slug = 'web-development';
    $service = wo_get_bangalore_service($service_slug, $services_catalog, $bangalore_services_meta);
}

$pillar_key = $service['blore_pillar'];
$pillar = $bangalore_service_pillars[$pillar_key];
$svc_label = $service['blore_label'];

$region_state     = 'karnataka';
$canonical_url    = "https://www.weboptimizer.in/bangalore/service/{$service_slug}";
$page_title       = "{$svc_label} in Bangalore | Web Optimizer";
if (strlen($page_title) > 60) {
    $page_title = substr($svc_label, 0, 32) . ' Bangalore | Web Optimizer';
}
$meta_desc        = "Best {$svc_label} in Bangalore by Web Optimizer (KR Puram 560067). Custom execution across 50 Bengaluru areas within 40 km. Call +91 7735973818.";
if (strlen($meta_desc) > 158) {
    $meta_desc = substr($meta_desc, 0, 155) . '...';
}
$active_nav       = 'bangalore';
$blore_sub_active = 'services';

// Gather relevant Bangalore blog articles (exact service match first, then same pillar)
$related_blogs = [];
foreach ($bangalore_blogs_catalog as $bSlug => $bItem) {
    if ($bItem['service_slug'] === $service_slug) {
        $related_blogs[$bSlug] = $bItem;
    }
}
foreach ($bangalore_blogs_catalog as $bSlug => $bItem) {
    if (count($related_blogs) >= 4) break;
    if ($bItem['pillar'] === $pillar_key && !isset($related_blogs[$bSlug])) {
        $related_blogs[$bSlug] = $bItem;
    }
}

$kw_list = !empty($service['blore_keywords']) ? implode(', ', array_slice($service['blore_keywords'], 0, 4)) : ($svc_label . ' in Bangalore');
$page_faqs = [
    [
        'q' => "Which is the best {$svc_label} agency in Bangalore?",
        'a' => "Web Optimizer provides 100% custom {$svc_label} in Bangalore under our {$pillar['name']} pillar—engineered from our Krishnarajapuram (KR Puram 560067) office with sub-second performance, transparent reporting, and 158+ verified project deliveries."
    ],
    [
        'q' => "What deliverables are included in {$svc_label} for Bengaluru businesses?",
        'a' => "Our {$svc_label} engagements in Bangalore are tailored around high-intent customer keywords ({$kw_list}), custom strategy & architecture, clean conversion tracking, and dedicated senior specialist execution with weekly milestone reviews."
    ],
    [
        'q' => "How much does {$svc_label} cost in Bangalore?",
        'a' => "Pricing for {$svc_label} in Bengaluru is 100% custom-scoped based on project complexity, target areas, and growth goals—with transparent milestone billing, GST invoicing, and zero hidden lock-in. Call or WhatsApp +91 77359 73818 for a quote within 2 hours."
    ],
    [
        'q' => "Which Bangalore areas do you serve for {$svc_label}?",
        'a' => "We deliver {$svc_label} across all 50 major business areas within 40 km of Bangalore—including KR Puram, Whitefield, Koramangala, Indiranagar, HSR Layout, Electronic City, Marathahalli, Bellandur, Sarjapur Road, Hebbal, Yelahanka, Jayanagar, and JP Nagar."
    ],
    [
        'q' => "How long does it take to launch or see measurable ROI from {$svc_label} in Bangalore?",
        'a' => "Custom website & landing architectures typically launch within 2 to 4 weeks, paid performance campaigns start capturing qualified Bengaluru leads within days of launch, and SEO/organic authority compounds steadily within 60–90 days."
    ],
    [
        'q' => "Where is Web Optimizer’s Bangalore office and how can we book a consultation?",
        'a' => "Visit or consult our Bangalore office at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067, call/WhatsApp +91 77359 73818, or submit a request via /bangalore/contact."
    ]
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <!-- HERO -->
  <section class="page-banner-section" style="padding-bottom: 42px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-10 mx-auto text-center">
          <nav class="banner-breadcrumb justify-content-center" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore">Bangalore</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore/services">Services</a>
            <span class="sep">/</span>
            <span class="current"><?php echo htmlspecialchars($svc_label); ?></span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span><?php echo htmlspecialchars(strtoupper($pillar['name'])); ?> &bull; BENGALURU, KARNATAKA</span>
          </div>

          <h1 class="banner-title">
            <?php echo htmlspecialchars($svc_label); ?> <br>
            <span class="gold-gradient-text">in Bangalore (Bengaluru)</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 800px;">
            <?php echo htmlspecialchars($service['tagline']); ?> Delivered directly from our <strong>Kodigehalli, Krishnarajapuram (560067) Bangalore office</strong> across all 50 major business corridors within 40 km of Bengaluru.
          </p>

          <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
            <button type="button" class="btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding:12px 26px; font-size:14px;">
              <i class="fa-solid fa-file-signature"></i> Get Free Bangalore Quote
            </button>
            <a href="https://wa.me/917735973818?text=<?php echo rawurlencode('Hello Web Optimizer Bangalore, I am interested in ' . $svc_label . ' in Bengaluru.'); ?>" target="_blank" rel="noopener noreferrer" class="btn-luxury-outline" style="border-color:#25d366; color:#25d366; padding:12px 24px; font-size:14px;">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp (+91 7735973818)
            </a>
          </div>

          <!-- High-Intent Customer Search Keywords Strip -->
          <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php foreach ($service['blore_keywords'] as $kw): ?>
              <span class="banner-stat-chip"><i class="fa-solid fa-magnifying-glass text-gold"></i> <?php echo htmlspecialchars($kw); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
  $blore_svc_banner = 'assets/images/banners/services/banner-' . $service_slug . '.webp';
  if (file_exists(__DIR__ . '/' . $blore_svc_banner)):
  ?>
  <!-- SERVICE VISUAL BANNER SHOWCASE -->
  <section class="full-banner-showcase-section">
    <div class="container">
      <div class="banner-visual-frame">
        <img src="<?php echo $base_path . htmlspecialchars($blore_svc_banner); ?>"
             alt="<?php echo htmlspecialchars($svc_label); ?> in Bangalore (Bengaluru) - Web Optimizer"
             title="<?php echo htmlspecialchars($svc_label); ?> in Bangalore | Web Optimizer"
             draggable="false"
             class="img-fluid">
        <div class="banner-floating-badge">
          <span class="gold-dot"></span> <?php echo htmlspecialchars($svc_label); ?> &bull; Bengaluru Office (KR Puram 560067)
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- OVERVIEW & DELIVERABLES -->
  <section class="section-wrap" style="padding-top: 15px;">
    <div class="container">
      <div class="row g-4 mb-5">
        <div class="col-lg-8">
          <div class="deliverable-card p-4 p-lg-5 h-100 service-overview-box" style="background: rgba(14,21,38,0.84);">
            <span class="section-tag"><i class="fa-solid fa-award"></i> Custom Bangalore Execution</span>
            <h2 class="section-title-lg" style="text-align:left !important; margin-bottom:14px;">Why Bangalore Businesses Choose Web Optimizer for <?php echo htmlspecialchars($svc_label); ?></h2>
            <p style="font-size:14.5px; color:#e2e8f0; line-height:1.8; margin-bottom:14px;">
              <?php echo htmlspecialchars($service['overview']); ?>
            </p>
            <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:0;">
              <strong style="color:var(--gold-light);">Ideal For in Bengaluru:</strong> <?php echo htmlspecialchars($service['blore_ideal_for']); ?>.
            </p>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="deliverable-card p-4 h-100" style="background: rgba(14,21,38,0.92); border: 1px solid var(--border-gold);">
            <h3 style="font-family:var(--font-display); font-size:1.05rem; color:var(--gold-light); margin-bottom:12px;">
              <i class="fa-solid fa-building me-1"></i> Bangalore Office Support
            </h3>
            <p style="font-size:13px; color:#cbd5e1; line-height:1.65; margin-bottom:14px;">
              <strong><?php echo htmlspecialchars($bangalore_office['brand']); ?></strong><br>
              <?php echo htmlspecialchars($bangalore_office['full_address']); ?>
            </p>
            <ul class="list-unstyled mb-4" style="font-size:12.5px; color:#e2e8f0; line-height:1.9;">
              <li><i class="fa-solid fa-check text-gold me-2"></i> 100% Custom Strategy &amp; Full Ownership</li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> Senior Specialist Direct Communication</li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> GA4 Conversion &amp; ROI Attribution</li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> Serving All 50 Bengaluru Areas (40 km)</li>
            </ul>
            <a href="<?php echo $base_path; ?>bangalore/contact" class="btn-gold w-100 justify-content-center" style="padding:11px;">
              Book Free Bangalore Consultation
            </a>
          </div>
        </div>
      </div>

      <!-- Deliverables Grid -->
      <?php if (!empty($service['deliverables'])): ?>
        <div class="section-header text-start mb-4">
          <span class="section-tag"><i class="fa-solid fa-list-check"></i> What Is Included</span>
          <h2 class="section-title-lg" style="text-align:left !important;">Core <?php echo htmlspecialchars($svc_label); ?> Deliverables in Bangalore</h2>
        </div>
        <div class="row g-4 mb-5">
          <?php foreach ($service['deliverables'] as $del): ?>
            <div class="col-lg-4 col-md-6">
              <div class="deliverable-card p-4 h-100" style="background: rgba(14,21,38,0.78);">
                <div style="width:40px; height:40px; border-radius:10px; background:rgba(212,175,55,0.14); border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--gold-primary); margin-bottom:12px;">
                  <i class="fa-solid <?php echo htmlspecialchars($del['icon'] ?? 'fa-check'); ?>"></i>
                </div>
                <h3 style="font-size:15.5px; color:#fff; font-weight:700; margin-bottom:6px;"><?php echo htmlspecialchars($del['title']); ?></h3>
                <p style="font-size:13px; color:var(--text-muted); margin:0;"><?php echo htmlspecialchars($del['desc']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- ALL 50 BANGALORE AREA LINKS FOR THIS SERVICE -->
      <div class="section-header text-start mb-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
        <span class="section-tag"><i class="fa-solid fa-map-location-dot"></i> Hyper-Local Bangalore Coverage</span>
        <h2 class="section-title-lg" style="text-align:left !important;"><?php echo htmlspecialchars($svc_label); ?> Across All 50 Bangalore Locations (40 km Radius)</h2>
        <p class="section-desc" style="text-align:left !important; margin-left:0 !important;">
          Click your exact Bengaluru neighbourhood or industrial corridor to view local pricing, landmarks, and area-specific strategy.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2 mb-5">
        <?php foreach ($bangalore_locations as $bLoc): ?>
          <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($service_slug); ?>/<?php echo htmlspecialchars($bLoc['slug']); ?>" class="badge text-decoration-none" style="background:rgba(14,21,38,0.88); border:1px solid var(--border-subtle); color:#f1f5f9; font-size:12px; padding:8px 12px; font-weight:600;">
            <i class="fa-solid fa-location-dot text-gold me-1" style="font-size:10px;"></i> <?php echo htmlspecialchars($svc_label); ?> in <?php echo htmlspecialchars($bLoc['name']); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- RELATED BANGALORE BLOG GUIDES -->
      <?php if (!empty($related_blogs)): ?>
        <div class="section-header text-start mb-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
          <span class="section-tag"><i class="fa-solid fa-book-open"></i> Related Bangalore Guides</span>
          <h2 class="section-title-lg" style="text-align:left !important;">Practical <?php echo htmlspecialchars($pillar['short']); ?> Guides for Bengaluru Businesses</h2>
        </div>
        <div class="row g-4">
          <?php foreach ($related_blogs as $bPost): ?>
            <div class="col-lg-3 col-md-6">
              <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($bPost['slug']); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.8);">
                <div>
                  <span class="badge mb-2" style="background:rgba(212,175,55,0.14); color:var(--gold-light); font-size:10px;"><?php echo htmlspecialchars($bPost['category']); ?></span>
                  <h3 style="font-size:14.5px; color:#fff; font-weight:700; line-height:1.45; margin-bottom:8px;"><?php echo htmlspecialchars($bPost['title']); ?></h3>
                  <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:8px;"><?php echo htmlspecialchars($bPost['excerpt']); ?></p>
                </div>
                <div style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Article &rarr;</div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php if (function_exists('wo_render_pricing_and_conversion_block')) {
      wo_render_pricing_and_conversion_block($service_slug, ['parent_slug' => $service['parent_slug'] ?? '', 'city_label' => 'Bangalore', 'service_name' => $svc_label]);
  } ?>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'blrServiceFaqs',
      'badge' => $svc_label . ' — Bangalore FAQs',
      'title' => htmlspecialchars($svc_label) . ' in Bangalore — <span class="gold-gradient-text">Frequently Asked Questions</span>',
      'subtitle' => 'Key answers on custom execution, pricing, timelines, and 50-area coverage across Bengaluru.'
  ]); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
