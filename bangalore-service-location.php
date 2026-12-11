<?php
/**
 * Web Optimizer - Hyper-Local Bangalore Service + Area Programmatic Landing Page
 * Clean URL: https://www.weboptimizer.in/bangalore/service/{service-slug}/{area-slug}
 * 33 Custom Services x 50 Bangalore Areas = 1,650 High-Intent SEO/AEO/GEO Landing Pages
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';
require_once __DIR__ . '/includes/money-pages-data.php';

$service_slug = preg_replace('/[^a-z0-9\-]/i', '', strtolower($_GET['service'] ?? 'web-development'));
$city_slug    = preg_replace('/[^a-z0-9\-]/i', '', strtolower($_GET['city'] ?? 'bengaluru'));

$service = wo_get_bangalore_service($service_slug, $services_catalog, $bangalore_services_meta);
if (!$service) {
    $service_slug = 'web-development';
    $service = wo_get_bangalore_service($service_slug, $services_catalog, $bangalore_services_meta);
}
if (!isset($bangalore_locations[$city_slug])) {
    $city_slug = 'bengaluru';
}

$loc        = $bangalore_locations[$city_slug];
$area_name  = $loc['name'];
$pillar_key = $service['blore_pillar'];
$pillar     = $bangalore_service_pillars[$pillar_key];
$svc_label  = $service['blore_label'];

$region_state     = 'karnataka';
$canonical_url    = "https://www.weboptimizer.in/bangalore/service/{$service_slug}/{$city_slug}";
$page_title       = "{$svc_label} in {$area_name}, Bangalore | Web Optimizer";
if (strlen($page_title) > 65) {
    $page_title = "{$svc_label} in {$area_name} | Web Optimizer";
}
if (strlen($page_title) > 65) {
    $trim_svc = preg_replace('/\s+\S*$/', '', substr($svc_label, 0, 28));
    $page_title = ($trim_svc ?: substr($svc_label, 0, 24)) . " in {$area_name} | Web Optimizer";
}
$meta_desc        = "Best {$svc_label} in {$area_name} ({$loc['pincode']}), Bangalore by Web Optimizer KR Puram Office. Custom execution & verified ROI. Call +91 7735973818.";
if (strlen($meta_desc) > 160) {
    $meta_desc = "Best {$svc_label} in {$area_name}, Bangalore by Web Optimizer KR Puram. Custom execution & verified ROI. Call +91 7735973818.";
}
$active_nav       = 'bangalore';
$blore_sub_active = 'services';

// Gather 3 relevant Bangalore blog articles
$related_blogs = [];
foreach ($bangalore_blogs_catalog as $bSlug => $bItem) {
    if ($bItem['service_slug'] === $service_slug) {
        $related_blogs[$bSlug] = $bItem;
        if (count($related_blogs) >= 3) break;
    }
}
foreach ($bangalore_blogs_catalog as $bSlug => $bItem) {
    if (count($related_blogs) >= 3) break;
    if ($bItem['pillar'] === $pillar_key && !isset($related_blogs[$bSlug])) {
        $related_blogs[$bSlug] = $bItem;
    }
}

// Nearby Bangalore areas for same service
$nearby_areas = [];
foreach ($bangalore_locations as $k => $other) {
    if ($k !== $city_slug && $other['region'] === $loc['region']) {
        $nearby_areas[] = $other;
        if (count($nearby_areas) >= 5) break;
    }
}

$area_pin  = $loc['pincode'] ?? '560067';
$area_zone = $loc['region'] ?? 'Bengaluru';
$area_ind  = $loc['industries'] ?? 'local businesses, clinics, startups, and enterprises';
$area_land = $loc['landmarks'] ?? ($area_name . ' main commercial belt');
$kw_top    = !empty($service['blore_keywords']) ? implode(', ', array_slice($service['blore_keywords'], 0, 3)) : ($svc_label . ' in ' . $area_name);

$page_faqs = [
    [
        'q' => "Which is the best {$svc_label} agency in {$area_name}, Bangalore?",
        'a' => "Web Optimizer delivers 100% custom {$svc_label} in {$area_name} ({$area_pin}, {$area_zone}) from our Bangalore office in Kodigehalli, Krishnarajapuram (KR Puram 560067)—combining senior engineering, sub-second speed, and measurable lead generation."
    ],
    [
        'q' => "How much does {$svc_label} cost in {$area_name} ({$area_pin}), Bengaluru?",
        'a' => "Every {$svc_label} engagement in {$area_name} is custom-scoped around your deliverables, target audience, and competition level—with transparent milestone pricing, GST billing, and 100% client ownership. Call or WhatsApp +91 77359 73818 for an exact quote within 2 hours."
    ],
    [
        'q' => "What is included in Web Optimizer’s {$svc_label} for {$area_name} businesses?",
        'a' => "Under our {$pillar['name']} pillar, we deliver tailored strategy, execution targeting high-intent Bengaluru keywords ({$kw_top}), conversion-focused landing & tracking setup, and direct WhatsApp/call reporting for businesses around {$area_land}."
    ],
    [
        'q' => "What types of businesses in {$area_name} hire Web Optimizer for {$svc_label}?",
        'a' => "We partner with {$area_ind} across {$area_name} and nearby {$area_zone} neighborhoods—building reliable digital pipelines that turn local search and social visibility into verified phone calls, WhatsApp chats, and sales."
    ],
    [
        'q' => "How long does {$svc_label} in {$area_name}, Bangalore take to show results?",
        'a' => "Depending on scope, custom website builds launch in 2–4 weeks, paid ad campaigns begin generating {$area_name} enquiries within days of launch, and SEO/organic rankings build compounding visibility over 60–90 days."
    ],
    [
        'q' => "How do I book a free {$svc_label} audit or meeting near {$area_name}?",
        'a' => "Call or WhatsApp +91 77359 73818, email info@weboptimizer.in, or visit our Bangalore office at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru 560067."
    ]
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <!-- HYPER-LOCAL HERO -->
  <section class="page-banner-section" style="padding-bottom: 40px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-10 mx-auto text-center">
          <nav class="banner-breadcrumb justify-content-center" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore">Bangalore</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($service_slug); ?>"><?php echo htmlspecialchars($svc_label); ?></a>
            <span class="sep">/</span>
            <span class="current"><?php echo htmlspecialchars($area_name); ?></span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span><?php echo htmlspecialchars(strtoupper($area_name)); ?> (<?php echo htmlspecialchars($loc['pincode']); ?>) &bull; <?php echo htmlspecialchars(strtoupper($pillar['short'])); ?> &bull; BENGALURU</span>
          </div>

          <h1 class="banner-title">
            Best <?php echo htmlspecialchars($svc_label); ?> <br>
            <span class="gold-gradient-text">in <?php echo htmlspecialchars($area_name); ?>, Bangalore</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 820px;">
            Looking for a results-driven <strong><?php echo htmlspecialchars($service['blore_seo_title']); ?> in <?php echo htmlspecialchars($area_name); ?>, Bengaluru</strong>? Serving businesses around <strong><?php echo htmlspecialchars($loc['landmarks']); ?></strong> directly from our KR Puram (560067) Bangalore office with transparent pricing and measurable lead growth.
          </p>

          <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
            <button type="button" class="btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding:12px 26px; font-size:14px;">
              <i class="fa-solid fa-file-signature"></i> Get Quote in <?php echo htmlspecialchars($area_name); ?>
            </button>
            <a href="https://wa.me/917735973818?text=<?php echo rawurlencode('Hello Web Optimizer Bangalore, I need ' . $svc_label . ' in ' . $area_name . ', Bengaluru (' . $loc['pincode'] . ').'); ?>" target="_blank" rel="noopener noreferrer" class="btn-luxury-outline" style="border-color:#25d366; color:#25d366; padding:12px 24px; font-size:14px;">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp (+91 7735973818)
            </a>
          </div>

          <div class="d-flex flex-wrap justify-content-center gap-2">
            <span class="banner-stat-chip"><i class="fa-solid fa-location-dot text-gold"></i> <?php echo htmlspecialchars($area_name); ?> (<?php echo htmlspecialchars($loc['pincode']); ?>)</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-building text-gold"></i> KR Puram Bangalore Office</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-bolt text-gold"></i> &lt;2h Callback SLA</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-shield-halved text-gold"></i> 100% Custom Service</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LOCALIZED OVERVIEW + DELIVERABLES -->
  <section class="section-wrap" style="padding-top: 15px;">
    <div class="container">
      <div class="row g-4 mb-5">
        <div class="col-lg-8">
          <div class="deliverable-card p-4 p-lg-5 h-100 service-overview-box" style="background: rgba(14,21,38,0.85);">
            <span class="section-tag"><i class="fa-solid fa-bullseye"></i> Tailored for <?php echo htmlspecialchars($area_name); ?>, Bengaluru</span>
            <h2 class="section-title-lg" style="text-align:left !important; margin-bottom:14px;">Custom <?php echo htmlspecialchars($svc_label); ?> for <?php echo htmlspecialchars($area_name); ?> Businesses</h2>
            <p style="font-size:14.5px; color:#e2e8f0; line-height:1.8; margin-bottom:14px;">
              <?php echo htmlspecialchars($service['overview']); ?>
            </p>
            <p style="font-size:13.5px; color:#cbd5e1; line-height:1.75; margin-bottom:14px;">
              <strong style="color:var(--gold-light);">Why <?php echo htmlspecialchars($area_name); ?> (<?php echo htmlspecialchars($loc['pincode']); ?>) Requires Specialized Execution:</strong> <?php echo htmlspecialchars($loc['profile']); ?> We help <?php echo htmlspecialchars($loc['industries']); ?> around <?php echo htmlspecialchars($loc['landmarks']); ?> outperform local and city-wide competitors.
            </p>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($service['blore_keywords'] as $kw): ?>
                <span style="font-size:11.5px; color:var(--gold-light); background:rgba(212,175,55,0.1); border:1px solid var(--border-gold); padding:4px 9px; border-radius:6px;"><?php echo htmlspecialchars($kw); ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="deliverable-card p-4 h-100" style="background: rgba(14,21,38,0.92); border: 1px solid var(--border-gold);">
            <h3 style="font-family:var(--font-display); font-size:1.05rem; color:var(--gold-light); margin-bottom:10px;">
              <i class="fa-solid fa-building me-1"></i> Web Optimizer Bangalore
            </h3>
            <p style="font-size:13px; color:#cbd5e1; line-height:1.65; margin-bottom:14px;">
              <?php echo htmlspecialchars($bangalore_office['full_address']); ?>
            </p>
            <ul class="list-unstyled mb-4" style="font-size:12.5px; color:#e2e8f0; line-height:1.9;">
              <li><i class="fa-solid fa-check text-gold me-2"></i> Zone: <?php echo htmlspecialchars($loc['region']); ?></li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> Pincode Coverage: <?php echo htmlspecialchars($loc['pincode']); ?></li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> GA4 + CRM Lead Tracking Included</li>
              <li><i class="fa-solid fa-check text-gold me-2"></i> Direct Founder &amp; Senior Specialist Access</li>
            </ul>
            <a href="<?php echo $base_path; ?>bangalore/contact" class="btn-gold w-100 justify-content-center" style="padding:11px;">
              Schedule Free Call (+91 7735973818)
            </a>
          </div>
        </div>
      </div>

      <!-- Deliverables -->
      <?php if (!empty($service['deliverables'])): ?>
        <div class="section-header text-start mb-4">
          <span class="section-tag"><i class="fa-solid fa-list-check"></i> Execution Scope</span>
          <h2 class="section-title-lg" style="text-align:left !important;">What You Get With <?php echo htmlspecialchars($svc_label); ?> in <?php echo htmlspecialchars($area_name); ?></h2>
        </div>
        <div class="row g-3 mb-5">
          <?php foreach ($service['deliverables'] as $del): ?>
            <div class="col-lg-4 col-md-6">
              <div class="deliverable-card p-4 h-100" style="background: rgba(14,21,38,0.78);">
                <h3 style="font-size:15px; color:#fff; font-weight:700; margin-bottom:6px;"><i class="fa-solid <?php echo htmlspecialchars($del['icon'] ?? 'fa-check'); ?> text-gold me-2"></i><?php echo htmlspecialchars($del['title']); ?></h3>
                <p style="font-size:12.5px; color:var(--text-muted); margin:0;"><?php echo htmlspecialchars($del['desc']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- RELATED BANGALORE BLOG GUIDES -->
      <?php if (!empty($related_blogs)): ?>
        <div class="section-header text-start mb-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
          <span class="section-tag"><i class="fa-solid fa-book-open"></i> Helpful Bangalore Guides</span>
          <h2 class="section-title-lg" style="text-align:left !important;">Expert <?php echo htmlspecialchars($pillar['short']); ?> Articles for <?php echo htmlspecialchars($area_name); ?></h2>
        </div>
        <div class="row g-4 mb-5">
          <?php foreach ($related_blogs as $bPost): ?>
            <div class="col-lg-4">
              <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($bPost['slug']); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.8);">
                <div>
                  <span class="badge mb-2" style="background:rgba(212,175,55,0.14); color:var(--gold-light); font-size:10px;"><?php echo htmlspecialchars($bPost['category']); ?></span>
                  <h3 style="font-size:15px; color:#fff; font-weight:700; line-height:1.45; margin-bottom:8px;"><?php echo htmlspecialchars($bPost['title']); ?></h3>
                  <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:8px;"><?php echo htmlspecialchars($bPost['excerpt']); ?></p>
                </div>
                <div style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Guide &rarr;</div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- CROSS-LINK MESH: NEARBY AREAS + OTHER SERVICES IN THIS AREA -->
      <div class="row g-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
        <div class="col-lg-6">
          <h3 style="font-family:var(--font-display); font-size:1.1rem; color:#fff; margin-bottom:12px;"><?php echo htmlspecialchars($svc_label); ?> in Nearby Bangalore Areas</h3>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($nearby_areas as $adj): ?>
              <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($service_slug); ?>/<?php echo htmlspecialchars($adj['slug']); ?>" class="btn-luxury-outline" style="padding:6px 12px; font-size:12px;">
                <?php echo htmlspecialchars($adj['name']); ?>
              </a>
            <?php endforeach; ?>
            <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($service_slug); ?>" class="btn-gold" style="padding:6px 12px; font-size:12px;">All 50 Areas &rarr;</a>
          </div>
        </div>
        <div class="col-lg-6">
          <h3 style="font-family:var(--font-display); font-size:1.1rem; color:#fff; margin-bottom:12px;">Other Services in <?php echo htmlspecialchars($area_name); ?></h3>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($pillar['services'] as $otherSlug):
              if ($otherSlug === $service_slug) continue;
              $oMeta = $bangalore_services_meta[$otherSlug] ?? null;
              if (!$oMeta) continue;
            ?>
              <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($otherSlug); ?>/<?php echo htmlspecialchars($city_slug); ?>" class="btn-luxury-outline" style="padding:6px 12px; font-size:12px;">
                <?php echo htmlspecialchars($oMeta['label']); ?>
              </a>
            <?php endforeach; ?>
            <a href="<?php echo $base_path; ?>bangalore/location/<?php echo htmlspecialchars($city_slug); ?>" class="btn-gold" style="padding:6px 12px; font-size:12px;">All 33 Services in <?php echo htmlspecialchars($area_name); ?> &rarr;</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php if (function_exists('wo_render_pricing_and_conversion_block')) {
      wo_render_pricing_and_conversion_block($service_slug, ['parent_slug' => $service['parent_slug'] ?? '', 'city_label' => $area_name . ', Bangalore', 'service_name' => $svc_label]);
  } ?>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'blrSvcAreaFaqs',
      'badge' => $svc_label . ' in ' . $area_name . ' FAQs',
      'title' => htmlspecialchars($svc_label) . ' in <span class="gold-gradient-text">' . htmlspecialchars($area_name) . ', Bangalore</span> — FAQs',
      'subtitle' => 'Direct answers on pricing, deliverables, timelines, and local ROI for ' . $area_name . ' (' . $area_pin . ') businesses.'
  ]); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
