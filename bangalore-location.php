<?php
/**
 * Web Optimizer - Bangalore Area Hub Page (50 Bangalore Areas Within ~40 km)
 * Clean URL: https://www.weboptimizer.in/bangalore/location/{area-slug}
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';
require_once __DIR__ . '/includes/money-pages-data.php';

$city_slug = preg_replace('/[^a-z0-9\-]/i', '', strtolower($_GET['city'] ?? $_GET['area'] ?? 'bengaluru'));
if (!isset($bangalore_locations[$city_slug])) {
    $city_slug = 'bengaluru';
}
$loc = $bangalore_locations[$city_slug];
$area_name = $loc['name'];

$region_state     = 'karnataka';
$canonical_url    = "https://www.weboptimizer.in/bangalore/location/{$city_slug}";
$page_title       = "Web Design, SEO & Digital Marketing in {$area_name}, Bangalore";
if (strlen($page_title) > 60) {
    $page_title = "Web Design & SEO in {$area_name} | Web Optimizer";
}
$meta_desc        = "Website & UI/UX, AI SEO, Social Media & Google Ads in {$area_name} ({$loc['pincode']}), Bangalore by Web Optimizer KR Puram Office. Call +91 7735973818.";
if (strlen($meta_desc) > 158) {
    $meta_desc = substr($meta_desc, 0, 155) . '...';
}
$active_nav       = 'bangalore';
$blore_sub_active = 'locations';

// Adjacent Bangalore areas in the same zone
$nearby_areas = [];
foreach ($bangalore_locations as $k => $other) {
    if ($k !== $city_slug && $other['region'] === $loc['region']) {
        $nearby_areas[] = $other;
        if (count($nearby_areas) >= 6) break;
    }
}

$area_pin  = $loc['pincode'] ?? '560067';
$area_zone = $loc['region'] ?? 'Bengaluru';
$area_ind  = $loc['industries'] ?? 'startups, clinics, retail brands, and local businesses';
$area_land = $loc['landmarks'] ?? ($area_name . ' commercial corridor');

$page_faqs = [
    [
        'q' => "Which is the best website design and digital marketing agency in {$area_name}, Bangalore?",
        'a' => "Web Optimizer is a full-service web engineering, AI SEO, Social Media, and performance marketing agency serving {$area_name} ({$area_pin}, {$area_zone}) from our Kodigehalli, Krishnarajapuram (KR Puram 560067) Bengaluru office."
    ],
    [
        'q' => "What custom digital services does Web Optimizer provide in {$area_name} ({$area_pin})?",
        'a' => "We deliver all 33 custom services in {$area_name} across 4 pillars: Website & App Engineering (WordPress, Shopify, E-Commerce, CMS Apps, React.js Maintenance, Laravel Apps, Custom Web Apps, APIs, AMC), SEO & AI SEO (Local SEO, Technical SEO, Audits, Link Building, Content), Social Media Marketing (Facebook, Instagram, LinkedIn, YouTube, Influencers), and Performance & Growth (Google Ads PPC, Paid Social, Lead Gen, SEM, Email & Affiliate Marketing)."
    ],
    [
        'q' => "How does Web Optimizer help businesses near {$area_land} rank #1 on Google Maps?",
        'a' => "We optimize your Google Business Profile for {$area_name} ({$area_pin}) buyer searches, build fast hyper-local landing pages with Karnataka (IN-KA) LocalBusiness schema, strengthen local citations, and deploy review-growth workflows that drive real phone calls and walk-ins."
    ],
    [
        'q' => "Which industries in {$area_name}, Bengaluru do you specialize in?",
        'a' => "In {$area_name} ({$area_zone}), Web Optimizer builds high-converting digital growth engines tailored for {$area_ind}—focusing on qualified leads, WhatsApp enquiries, and measurable revenue ROI."
    ],
    [
        'q' => "How close is Web Optimizer’s Bangalore office to {$area_name}?",
        'a' => "Our Bangalore office is located at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru 560067—offering fast video consultations, WhatsApp priority support (+91 77359 73818), and in-person meetings for businesses across {$area_name} and the entire 40 km Bengaluru belt."
    ],
    [
        'q' => "How quickly can I get a custom website or digital marketing quotation for {$area_name}?",
        'a' => "Call or WhatsApp +91 77359 73818 or submit the enquiry form at /bangalore/contact. Our senior Bangalore team responds within 2 hours with a transparent scope, timeline, and GST-compliant quote."
    ]
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <!-- AREA HERO -->
  <section class="page-banner-section" style="padding-bottom: 40px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-10 mx-auto text-center">
          <nav class="banner-breadcrumb justify-content-center" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore">Bangalore</a>
            <span class="sep">/</span>
            <span class="current"><?php echo htmlspecialchars($area_name); ?></span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span><?php echo htmlspecialchars(strtoupper($loc['region'])); ?> &bull; PIN <?php echo htmlspecialchars($loc['pincode']); ?> &bull; <?php echo htmlspecialchars($loc['distance_km']); ?> FROM CBD</span>
          </div>

          <h1 class="banner-title">
            Website Design, AI SEO &amp; Digital Marketing <br>
            <span class="gold-gradient-text">in <?php echo htmlspecialchars($area_name); ?>, Bangalore</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 800px;">
            <?php echo htmlspecialchars($loc['profile']); ?> Serving businesses around <strong><?php echo htmlspecialchars($loc['landmarks']); ?></strong> with all 33 custom Website, App, SEO, Social Media, and Performance Marketing services.
          </p>

          <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
            <button type="button" class="btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding:12px 26px; font-size:14px;">
              <i class="fa-solid fa-file-signature"></i> Request Free Quote for <?php echo htmlspecialchars($area_name); ?>
            </button>
            <a href="https://wa.me/917735973818?text=<?php echo rawurlencode('Hello Web Optimizer Bangalore, I am looking for Website Design / SEO / Digital Marketing in ' . $area_name . ', Bengaluru.'); ?>" target="_blank" rel="noopener noreferrer" class="btn-luxury-outline" style="border-color:#25d366; color:#25d366; padding:12px 24px; font-size:14px;">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp (+91 7735973818)
            </a>
          </div>

          <div class="d-flex flex-wrap justify-content-center gap-2">
            <span class="banner-stat-chip"><i class="fa-solid fa-location-dot text-gold"></i> <?php echo htmlspecialchars($loc['tier']); ?></span>
            <span class="banner-stat-chip"><i class="fa-solid fa-envelopes-bulk text-gold"></i> Pincode: <?php echo htmlspecialchars($loc['pincode']); ?></span>
            <span class="banner-stat-chip"><i class="fa-solid fa-cubes text-gold"></i> 33 Custom Services Active</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ALL 33 SERVICES IN THIS BANGALORE AREA (ORDERED: WEBSITE -> SEO -> SOCIAL MEDIA -> PERFORMANCE & GROWTH) -->
  <section class="section-wrap" style="padding-top: 15px;">
    <div class="container">
      <div class="deliverable-card p-4 mb-5" style="background: rgba(14,21,38,0.86); border: 1px solid var(--border-gold);">
        <div class="row g-3 align-items-center">
          <div class="col-lg-8">
            <h2 style="font-family:var(--font-display); font-size:1.25rem; color:#fff; margin-bottom:6px;">Local Business Landscape in <?php echo htmlspecialchars($area_name); ?>, Bengaluru</h2>
            <p style="font-size:13.5px; color:#cbd5e1; margin-bottom:6px;"><strong style="color:var(--gold-light);">Key Landmarks:</strong> <?php echo htmlspecialchars($loc['landmarks']); ?></p>
            <p style="font-size:13.5px; color:#cbd5e1; margin-bottom:0;"><strong style="color:var(--gold-light);">Key Industries Served:</strong> <?php echo htmlspecialchars($loc['industries']); ?></p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;"><i class="fa-solid fa-building text-gold me-1"></i> Served From Our Bangalore Office:</div>
            <div style="font-size:12.5px; color:#fff; font-weight:600;"><?php echo htmlspecialchars($bangalore_office['short_address']); ?></div>
          </div>
        </div>
      </div>

      <?php foreach ($bangalore_service_pillars as $pKey => $pillar): ?>
        <div class="mb-5">
          <div class="section-header text-start mb-3">
            <span class="section-tag"><i class="fa-solid <?php echo htmlspecialchars($pillar['icon']); ?>"></i> 0<?php echo (int)$pillar['order']; ?> &bull; <?php echo htmlspecialchars($pillar['short']); ?></span>
            <h2 class="section-title-lg" style="text-align:left !important; font-size:1.55rem;"><?php echo htmlspecialchars($pillar['name']); ?> in <?php echo htmlspecialchars($area_name); ?></h2>
          </div>
          <div class="row g-3">
            <?php foreach ($pillar['services'] as $sSlug):
              $sMeta = $bangalore_services_meta[$sSlug] ?? null;
              if (!$sMeta) continue;
            ?>
              <div class="col-lg-3 col-md-6">
                <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($sSlug); ?>/<?php echo htmlspecialchars($city_slug); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-3 text-decoration-none" style="background: rgba(14,21,38,0.8);">
                  <div>
                    <h3 style="font-size:14.5px; color:#fff; font-weight:700; margin-bottom:6px;"><?php echo htmlspecialchars($sMeta['label']); ?> in <?php echo htmlspecialchars($area_name); ?></h3>
                    <p style="font-size:12px; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($sMeta['keywords'][0]); ?></p>
                  </div>
                  <div style="font-size:12px; color:var(--gold-light); font-weight:700;">View Details &rarr;</div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- LOCAL BANGALORE AREA GROWTH GUIDES -->
      <?php
      $area_blogs = function_exists('wo_get_bangalore_blogs_for_area') ? wo_get_bangalore_blogs_for_area($city_slug, $area_name, 3) : [];
      if (!empty($area_blogs)):
      ?>
        <div class="pt-4 mt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
          <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
              <span class="section-tag"><i class="fa-solid fa-book-open"></i> <?php echo htmlspecialchars($area_name); ?> Knowledge Hub</span>
              <h3 style="font-family:var(--font-display); font-size:1.35rem; color:#fff; margin: 6px 0 0;">
                Local SEO, Website &amp; Marketing Blogs for <?php echo htmlspecialchars($area_name); ?>, Bangalore
              </h3>
            </div>
            <a href="<?php echo $base_path; ?>bangalore/blog?area=<?php echo urlencode($city_slug); ?>" class="btn-luxury-outline" style="padding:7px 14px; font-size:12px;">
              Explore All <?php echo htmlspecialchars($area_name); ?> Blogs &rarr;
            </a>
          </div>
          <div class="row g-3 mb-2">
            <?php foreach ($area_blogs as $abSlug => $ab): ?>
              <div class="col-lg-4 col-md-6">
                <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($abSlug); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.84);">
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <span class="badge" style="background:rgba(212,175,55,0.14); color:var(--gold-light); border:1px solid var(--border-gold); font-size:10px;"><?php echo htmlspecialchars($ab['category']); ?></span>
                      <span style="font-size:11px; color:var(--text-muted);"><?php echo htmlspecialchars($ab['read_time']); ?></span>
                    </div>
                    <h4 style="font-size:15px; color:#fff; font-weight:700; line-height:1.4; margin-bottom:8px;"><?php echo htmlspecialchars($ab['title']); ?></h4>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($ab['excerpt']); ?></p>
                  </div>
                  <div class="pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                    <span style="font-size:11px; color:#94a3b8;"><i class="fa-solid fa-location-dot text-gold me-1"></i><?php echo htmlspecialchars($ab['focus_area']); ?></span>
                    <span style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Guide &rarr;</span>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- NEARBY BANGALORE AREAS -->
      <?php if (!empty($nearby_areas)): ?>
        <div class="pt-4 mt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
          <h3 style="font-family:var(--font-display); font-size:1.15rem; color:#fff; margin-bottom:12px;">Nearby Bangalore Areas in <?php echo htmlspecialchars($loc['region']); ?></h3>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($nearby_areas as $adj): ?>
              <a href="<?php echo $base_path; ?>bangalore/location/<?php echo htmlspecialchars($adj['slug']); ?>" class="btn-luxury-outline" style="padding:7px 14px; font-size:12.5px;">
                <i class="fa-solid fa-location-dot text-gold"></i> <?php echo htmlspecialchars($adj['name']); ?> (<?php echo htmlspecialchars($adj['pincode']); ?>)
              </a>
            <?php endforeach; ?>
            <a href="<?php echo $base_path; ?>bangalore#bangalore-areas" class="btn-gold" style="padding:7px 14px; font-size:12.5px;">View All 50 Bangalore Areas &rarr;</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php if (function_exists('wo_render_pricing_and_conversion_block')) {
      wo_render_pricing_and_conversion_block('bangalore-hub', ['city_label' => $area_name . ', Bangalore', 'service_name' => 'Website Design, AI SEO & Digital Marketing']);
  } ?>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'blrAreaFaqs',
      'badge' => $area_name . ' (' . $area_pin . ') FAQs',
      'title' => 'Web Design, SEO &amp; Marketing in <span class="gold-gradient-text">' . htmlspecialchars($area_name) . ', Bangalore</span> — FAQs',
      'subtitle' => 'Everything local businesses in ' . $area_name . ' (' . $area_zone . ') ask before starting with Web Optimizer.'
  ]); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
