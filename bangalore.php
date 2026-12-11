<?php
/**
 * Web Optimizer - Dedicated Bangalore (Karnataka) Master Hub
 * Clean URL: https://www.weboptimizer.in/bangalore
 * 4 Main Service Pillars (Website -> SEO -> Social Media -> Performance & Growth) + 33 Services + 50 Bangalore Areas (~40 km) + 51 Blogs
 * Bangalore Office: Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';
require_once __DIR__ . '/includes/money-pages-data.php';

$region_state  = 'karnataka';
$canonical_url = 'https://www.weboptimizer.in/bangalore';
$page_title    = 'Website Design, SEO & Digital Marketing Agency in Bangalore';
$meta_desc     = 'Web Optimizer Bangalore (KR Puram 560067): Website & UI/UX, AI SEO, Social Media & Performance Marketing across 50 Bengaluru areas (40 km). Call +91 7735973818.';
$active_nav    = 'bangalore';
$blore_sub_active = 'hub';

$page_faqs = [
    [
        'q' => 'What services does Web Optimizer provide in Bangalore?',
        'a' => 'Web Optimizer delivers 30 specialized custom services across 4 core pillars in Bengaluru: (1) Website & UI/UX Engineering (UI-UX Design, WordPress, E-Commerce, Shopify, API Integrations, Website Maintenance, Custom Web Applications), (2) SEO & AI SEO (SEO Audits, Local SEO, Link Building, On-Page, Off-Page, Technical SEO, Content Writing), (3) Social Media Marketing (SMM, Facebook, Instagram, LinkedIn, YouTube, Influencer Marketing), and (4) Performance & Growth Marketing (Paid Social, Google Ads PPC, Lead Generation, SEM, Content, Affiliate & Email Marketing).'
    ],
    [
        'q' => 'Where is the Web Optimizer Bangalore office located?',
        'a' => 'Our Bangalore office is located at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram (KR Puram), Bengaluru, Karnataka 560067—conveniently positioned to serve East Bengaluru, Whitefield, Outer Ring Road, North Bangalore, and CBD hubs.'
    ],
    [
        'q' => 'Which Bangalore areas within a 40 km radius do you serve?',
        'a' => 'We actively serve all 50 major business areas within 40 km of Bengaluru—including KR Puram, Whitefield, Koramangala, Indiranagar, HSR Layout, Electronic City, Marathahalli, Bellandur, Sarjapur Road, Hebbal, Yelahanka, Jayanagar, JP Nagar, BTM Layout, Mahadevapura, Malleswaram, Rajajinagar, Devanahalli, Hoskote, and Peenya.'
    ],
    [
        'q' => 'How does Web Optimizer rank Bangalore businesses in AI Search and Google Maps Top 3?',
        'a' => 'We combine sub-second Core Web Vitals web architecture, hyper-local Bengaluru area landing pages, clean Karnataka (IN-KA) LocalBusiness & FAQPage JSON-LD schema, Google Business Profile optimization, and authority content tailored to high-intent Bangalore search queries.'
    ],
    [
        'q' => 'Does Web Optimizer work with Bangalore startups, SaaS companies, clinics, and D2C brands?',
        'a' => 'Yes. From funded Koramangala & HSR Layout startups and Whitefield SaaS enterprises to Indiranagar D2C brands, multi-specialty clinics, real estate developers, and local service businesses, every engagement is 100% custom-engineered for measurable ROI.'
    ],
    [
        'q' => 'How much does website design, AI SEO, or digital marketing cost in Bangalore?',
        'a' => 'At Web Optimizer Bangalore (KR Puram 560067), custom business website design starts from ₹8,999, AI SEO & Google Maps Top-3 plans start from ₹9,500/month, and Performance Ads (Google & Meta) management starts from ₹11,999/month—with transparent milestone billing, GST invoicing, and 100% ownership.'
    ],
    [
        'q' => 'How quickly can I get a custom quote or meet the Bangalore team?',
        'a' => 'Call or WhatsApp +91 77359 73818, email info@weboptimizer.in, or book via /bangalore/contact. Our Bangalore specialists respond within 2 hours with a tailored scope, timeline, and transparent GST-compliant proposal.'
    ]
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <!-- BANGALORE HERO SECTION -->
  <section class="page-banner-section" style="padding-bottom: 45px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-11 mx-auto text-center">
          <nav class="banner-breadcrumb justify-content-center" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <span class="current">Bangalore (Karnataka)</span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span>BENGALURU OFFICE ACTIVE &bull; 50 AREAS (40 KM RADIUS) &bull; 33 CUSTOM SERVICES</span>
          </div>

          <h1 class="banner-title">
            Website Design, AI SEO &amp; Digital Marketing <br>
            <span class="gold-gradient-text">Agency in Bangalore (Bengaluru)</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 820px;">
            Operating from our Bangalore office in <strong>Kodigehalli, Krishnarajapuram (KR Puram 560067)</strong>, <strong>Web Optimizer</strong> delivers high-converting <strong>Website &amp; UI/UX</strong>, <strong>AI &amp; Local SEO</strong>, <strong>Social Media Marketing</strong>, and <strong>Performance &amp; Growth Ads</strong> across all 50 major IT, startup, retail, and industrial corridors within 40 km of Bengaluru.
          </p>

          <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
            <button type="button" class="btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding: 12px 26px; font-size: 14px;">
              <i class="fa-solid fa-file-signature"></i> Request Free Bangalore Quote
            </button>
            <a href="<?php echo $base_path; ?>bangalore/services" class="btn-luxury-outline" style="padding: 12px 24px; font-size: 14px;">
              <i class="fa-solid fa-layer-group"></i> Explore All 33 Services
            </a>
            <a href="https://wa.me/917735973818?text=Hello%20Web%20Optimizer%20Bangalore%2C%20I%20would%20like%20to%20discuss%20Website%2C%20SEO%2C%20or%20Digital%20Marketing%20in%20Bengaluru." target="_blank" rel="noopener noreferrer" class="btn-luxury-outline" style="border-color:#25d366; color:#25d366; padding: 12px 24px; font-size: 14px;">
              <i class="fa-brands fa-whatsapp"></i> WhatsApp (+91 7735973818)
            </a>
          </div>

          <div class="d-flex flex-wrap justify-content-center gap-2">
            <span class="banner-stat-chip"><i class="fa-solid fa-map-location-dot text-gold"></i> 50 Bangalore Areas (40 km)</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-cubes text-gold"></i> 33 Core Digital Services</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-book-open text-gold"></i> 51 Bangalore Growth Guides</span>
            <span class="banner-stat-chip"><i class="fa-solid fa-building text-gold"></i> KR Puram, Bengaluru 560067</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BANGALORE FULL-WIDTH VISUAL BANNER -->
  <section class="full-banner-showcase-section">
    <div class="container">
      <div class="banner-visual-frame">
        <img src="<?php echo $base_path; ?>assets/images/banners/banner-bangalore.webp"
             alt="Web Optimizer Bangalore Office Serving All 50 Business Areas Within 40 km of Bengaluru"
             title="Web Optimizer Bangalore | Website Design, AI SEO, Social Media & Performance Marketing Agency in Bengaluru"
             draggable="false"
             class="img-fluid">
        <div class="banner-floating-badge">
          <span class="gold-dot"></span> Bangalore Office: Lemon Leaf Layout, Kodigehalli, KR Puram 560067
        </div>
      </div>
    </div>
  </section>

  <!-- 4 MAIN SERVICE PILLARS (STRICT ORDER: 1. WEBSITE -> 2. SEO -> 3. SOCIAL MEDIA -> 4. PERFORMANCE & GROWTH) -->
  <section class="section-wrap" id="bangalore-services">
    <div class="container">
      <div class="section-header text-start mb-4">
        <span class="section-tag"><i class="fa-solid fa-layer-group"></i> 4 Main Service Pillars in Bengaluru</span>
        <h2 class="section-title-lg" style="text-align:left !important;">Custom Digital Services Built for Bangalore Businesses</h2>
        <p class="section-desc" style="text-align:left !important; margin-left:0 !important;">
          Explore all 33 custom services organized across our 4 flagship Bangalore practices—Website &amp; App Engineering, SEO &amp; AI Search, Social Media Marketing, and Performance &amp; Growth.
        </p>
      </div>

      <div class="row g-4">
        <?php foreach ($bangalore_service_pillars as $pKey => $pillar): ?>
          <div class="col-lg-6">
            <div class="deliverable-card h-100 p-4" style="background: rgba(14, 21, 38, 0.86); border: 1px solid var(--border-gold);">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-3">
                  <div style="width:46px; height:46px; border-radius:12px; background:rgba(212,175,55,0.14); border:1px solid var(--border-gold); display:flex; align-items:center; justify-content:center; color:var(--gold-primary); font-size:20px;">
                    <i class="fa-solid <?php echo htmlspecialchars($pillar['icon']); ?>"></i>
                  </div>
                  <div>
                    <span style="font-size:11px; text-transform:uppercase; letter-spacing:1px; color:var(--gold-primary); font-weight:700;">Pillar 0<?php echo (int)$pillar['order']; ?> &bull; <?php echo count($pillar['services']); ?> Services</span>
                    <h3 style="font-family:var(--font-display); font-size:1.2rem; color:#fff; font-weight:700; margin:2px 0 0 0;"><?php echo htmlspecialchars($pillar['name']); ?></h3>
                  </div>
                </div>
              </div>
              <p style="font-size:13.5px; color:var(--text-muted); margin-bottom:14px;"><?php echo htmlspecialchars($pillar['tagline']); ?></p>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($pillar['services'] as $sSlug):
                  $sMeta = $bangalore_services_meta[$sSlug] ?? null;
                  if (!$sMeta) continue;
                ?>
                  <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($sSlug); ?>" class="badge text-decoration-none" style="background:rgba(255,255,255,0.05); border:1px solid var(--border-subtle); color:#f1f5f9; font-size:12px; padding:7px 11px; font-weight:600;">
                    <?php echo htmlspecialchars($sMeta['label']); ?> <i class="fa-solid fa-arrow-right ms-1 text-gold" style="font-size:10px;"></i>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4">
        <a href="<?php echo $base_path; ?>bangalore/services" class="btn-gold">
          <i class="fa-solid fa-grid-2"></i> View Detailed Bangalore Services Directory (33 Services) &rarr;
        </a>
      </div>
    </div>
  </section>

  <!-- 50 BANGALORE LOCATIONS (40 KM RADIUS) WITH INTERACTIVE ZONE FILTER & SEARCH -->
  <section class="section-wrap" id="bangalore-areas" style="border-top: 1px solid rgba(255,255,255,0.06);">
    <div class="container">
      <div class="section-header text-start mb-4">
        <span class="section-tag"><i class="fa-solid fa-map-location-dot"></i> Complete 40 km Bengaluru Coverage</span>
        <h2 class="section-title-lg" style="text-align:left !important;">All 50 Bangalore Service Locations Across 6 Zones</h2>
        <p class="section-desc" style="text-align:left !important; margin-left:0 !important;">
          Select your neighbourhood, IT corridor, or industrial belt to explore dedicated Website, SEO, Social Media, and Performance Marketing services tailored to your area.
        </p>
      </div>

      <div class="row align-items-center justify-content-between g-3 mb-4">
        <div class="col-lg-4">
          <div class="position-relative">
            <input type="text" id="bloreLocSearch" class="luxury-form-input w-100" placeholder="Search Bangalore area (e.g. Whitefield, HSR, KR Puram, Peenya...)" style="padding-left:42px;">
            <i class="fa-solid fa-magnifying-glass position-absolute" style="left:15px; top:50%; transform:translateY(-50%); color:var(--gold-primary);"></i>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="portfolio-filter-nav justify-content-lg-end justify-content-start m-0">
            <button class="port-filter-btn active blore-zone-btn" data-zone="all">All (50)</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="Central Bangalore">Central</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="East Bangalore & IT Corridor">East / IT</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="South Bangalore & Electronic City">South / E-City</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="North Bangalore & Airport Corridor">North / Airport</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="West Bangalore & Industrial Belt">West / Industrial</button>
            <button class="port-filter-btn blore-zone-btn" data-zone="ORR & Emerging Suburbs">ORR &amp; Suburbs</button>
          </div>
        </div>
      </div>

      <div class="row g-3" id="bloreLocationsGrid">
        <?php foreach ($bangalore_locations as $bLoc): ?>
          <div class="col-lg-4 col-md-6 blore-loc-card" data-name="<?php echo htmlspecialchars(strtolower($bLoc['name'] . ' ' . $bLoc['landmarks'] . ' ' . $bLoc['pincode'])); ?>" data-zone="<?php echo htmlspecialchars($bLoc['region']); ?>">
            <div class="deliverable-card h-100 d-flex flex-column justify-content-between p-4" style="background: rgba(14, 21, 38, 0.78);">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                  <span class="badge" style="background:rgba(212,175,55,0.12); color:var(--gold-light); border:1px solid var(--border-gold); font-size:10px; padding:4px 8px;">
                    <?php echo htmlspecialchars($bLoc['tier']); ?>
                  </span>
                  <span style="font-size:11px; color:var(--text-muted); font-family:var(--font-mono);"><?php echo htmlspecialchars($bLoc['distance_km']); ?> &bull; <?php echo htmlspecialchars($bLoc['pincode']); ?></span>
                </div>
                <h3 style="font-family:var(--font-display); font-size:1.12rem; color:#fff; font-weight:700; margin-bottom:6px;">
                  <a href="<?php echo $base_path; ?>bangalore/location/<?php echo htmlspecialchars($bLoc['slug']); ?>" class="text-decoration-none text-white">
                    <?php echo htmlspecialchars($bLoc['name']); ?>
                  </a>
                </h3>
                <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($bLoc['profile']); ?></p>
                <div class="d-flex flex-wrap gap-1 mb-3">
                  <a href="<?php echo $base_path; ?>bangalore/service/website-development/<?php echo htmlspecialchars($bLoc['slug']); ?>" style="font-size:11px; color:#93c5fd; text-decoration:none; background:rgba(56,189,248,0.08); border:1px solid rgba(56,189,248,0.25); padding:3px 7px; border-radius:6px;">Website</a>
                  <a href="<?php echo $base_path; ?>bangalore/service/ai-seo/<?php echo htmlspecialchars($bLoc['slug']); ?>" style="font-size:11px; color:#fcd34d; text-decoration:none; background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.25); padding:3px 7px; border-radius:6px;">AI SEO</a>
                  <a href="<?php echo $base_path; ?>bangalore/service/social-media-marketing/<?php echo htmlspecialchars($bLoc['slug']); ?>" style="font-size:11px; color:#c4b5fd; text-decoration:none; background:rgba(167,139,250,0.08); border:1px solid rgba(167,139,250,0.25); padding:3px 7px; border-radius:6px;">SMM</a>
                  <a href="<?php echo $base_path; ?>bangalore/service/google-ads/<?php echo htmlspecialchars($bLoc['slug']); ?>" style="font-size:11px; color:#6ee7b7; text-decoration:none; background:rgba(16,185,129,0.08); border:1px solid rgba(16,185,129,0.25); padding:3px 7px; border-radius:6px;">Google Ads</a>
                </div>
              </div>
              <div class="pt-2 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                <span style="font-size:11px; color:var(--text-muted);"><?php echo htmlspecialchars($bLoc['region']); ?></span>
                <a href="<?php echo $base_path; ?>bangalore/location/<?php echo htmlspecialchars($bLoc['slug']); ?>" style="font-size:12px; color:var(--gold-light); font-weight:700; text-decoration:none;">
                  All 33 Services <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- FEATURED BANGALORE BLOG GUIDES (PREVIEW OF 51 ARTICLES) -->
  <section class="section-wrap" style="border-top: 1px solid rgba(255,255,255,0.06);">
    <div class="container">
      <div class="section-header text-start mb-4">
        <span class="section-tag"><i class="fa-solid fa-book-open"></i> 51 Bangalore Knowledge Guides</span>
        <h2 class="section-title-lg" style="text-align:left !important;">Practical Website, SEO, Social &amp; Performance Guides for Bengaluru</h2>
        <p class="section-desc" style="text-align:left !important; margin-left:0 !important;">
          Dedicated playbooks across Website, CMS, React.js, Laravel, SEO, Social Media, and Performance Ads—written specifically for Bangalore startups, SMEs, clinics, builders, and manufacturers.
        </p>
      </div>
      <div class="row g-4">
        <?php
        $featured_blore_blogs = array_merge(
            array_slice(array_filter($bangalore_blogs_catalog, fn($b) => $b['pillar'] === 'website'), 0, 2, true),
            array_slice(array_filter($bangalore_blogs_catalog, fn($b) => $b['pillar'] === 'seo'), 0, 2, true),
            array_slice(array_filter($bangalore_blogs_catalog, fn($b) => $b['pillar'] === 'social-media'), 0, 2, true),
            array_slice(array_filter($bangalore_blogs_catalog, fn($b) => $b['pillar'] === 'performance-growth'), 0, 2, true)
        );
        foreach ($featured_blore_blogs as $bPost):
        ?>
          <div class="col-lg-3 col-md-6">
            <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($bPost['slug']); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.82);">
              <div>
                <span class="badge mb-2" style="background:rgba(212,175,55,0.14); color:var(--gold-light); border:1px solid var(--border-gold); font-size:10px;"><?php echo htmlspecialchars($bPost['category']); ?></span>
                <h3 style="font-size:15px; color:#fff; font-weight:700; line-height:1.45; margin-bottom:8px;"><?php echo htmlspecialchars($bPost['title']); ?></h3>
                <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:10px;"><?php echo htmlspecialchars($bPost['excerpt']); ?></p>
              </div>
              <div style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Guide &rarr;</div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-4">
        <a href="<?php echo $base_path; ?>bangalore/blog" class="btn-gold">
          <i class="fa-solid fa-book-open"></i> Browse All 51 Bangalore Blog Guides &rarr;
        </a>
      </div>
    </div>
  </section>

  <!-- OFFICIAL BANGALORE OFFICE ADDRESS & CONTACT CARD -->
  <section class="section-wrap" style="border-top: 1px solid rgba(255,255,255,0.06); padding-bottom: 70px;">
    <div class="container">
      <div class="deliverable-card p-4 p-lg-5" style="background: linear-gradient(135deg, rgba(14,21,38,0.95), rgba(8,13,26,0.98)); border: 1px solid var(--border-gold);">
        <div class="row g-4 align-items-center">
          <div class="col-lg-7">
            <span class="section-tag"><i class="fa-solid fa-building"></i> Official Bangalore Branch Office</span>
            <h2 class="section-title-lg" style="text-align:left !important; margin-bottom:12px;">Visit or Consult Web Optimizer in Bengaluru</h2>
            <p style="font-size:14.5px; color:#e2e8f0; margin-bottom:14px;">
              <strong><?php echo htmlspecialchars($bangalore_office['brand']); ?></strong><br>
              <?php echo htmlspecialchars($bangalore_office['full_address']); ?>
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a href="<?php echo $base_path; ?>bangalore/contact" class="btn-gold"><i class="fa-solid fa-envelope-open-text"></i> Bangalore Contact &amp; Map</a>
              <a href="<?php echo htmlspecialchars($bangalore_office['maps_query_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-luxury-outline"><i class="fa-solid fa-map-location-dot"></i> Open in Google Maps</a>
              <a href="tel:+917735973818" class="btn-luxury-outline"><i class="fa-solid fa-phone"></i> +91 77359 73818</a>
            </div>
          </div>
          <div class="col-lg-5">
            <iframe title="Web Optimizer Bangalore Office Map - Kodigehalli, Krishnarajapuram, Bengaluru 560067"
                    src="<?php echo htmlspecialchars($bangalore_office['maps_embed_url']); ?>"
                    style="width:100%; height:240px; border:1px solid var(--border-gold); border-radius:14px;"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php if (function_exists('wo_render_pricing_and_conversion_block')) {
      wo_render_pricing_and_conversion_block('bangalore-hub', ['service_name' => 'Website Design, SEO & Digital Marketing in Bangalore']);
  } ?>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'bangaloreHubFaqs',
      'badge' => 'Bangalore Agency FAQs',
      'title' => 'Frequently Asked Questions — <span class="gold-gradient-text">Web Optimizer Bangalore</span>',
      'subtitle' => 'Everything Bengaluru startups, clinics, and enterprises ask about our 33 services, 50-area coverage, and KR Puram (560067) office.'
  ]); ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('bloreLocSearch');
  const zoneBtns = document.querySelectorAll('.blore-zone-btn');
  const cards = document.querySelectorAll('.blore-loc-card');
  let activeZone = 'all';

  function filterBlore() {
    const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
    cards.forEach(function(c) {
      const z = c.getAttribute('data-zone') || '';
      const n = c.getAttribute('data-name') || '';
      const show = (activeZone === 'all' || z === activeZone) && (!q || n.indexOf(q) !== -1);
      c.style.display = show ? '' : 'none';
    });
  }

  zoneBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      zoneBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeZone = btn.getAttribute('data-zone') || 'all';
      filterBlore();
    });
  });
  if (searchInput) searchInput.addEventListener('input', filterBlore);
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
