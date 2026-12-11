<?php
/**
 * Web Optimizer - Dedicated Bangalore Blog Hub (51 Distinct Growth Guides)
 * Clean URL: https://www.weboptimizer.in/bangalore/blog
 * 15 Website & App Engineering + 12 SEO + 12 Social Media + 12 Performance & Growth
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$region_state     = 'karnataka';
$canonical_url    = 'https://www.weboptimizer.in/bangalore/blog';
$page_title       = '51 Bangalore Website, SEO & Marketing Guides | Web Optimizer';
$meta_desc        = 'Read 51 in-depth Bangalore digital growth guides covering Website UI/UX, CMS, React.js, Laravel, AI SEO, Social Media & Google Ads PPC for Bengaluru firms.';
$active_nav       = 'bangalore';
$blore_sub_active = 'blog';

$page_faqs = [
    [
        'q' => 'What topics are covered in the 51 Bangalore Digital Growth Guides?',
        'a' => 'Our Bengaluru knowledge hub covers 51 actionable playbooks across our 4 pillars: Website, CMS, React.js & Laravel Engineering (15 guides), SEO & AI SEO (12), Social Media Marketing (12), and Performance & Growth Marketing (12).'
    ],
    [
        'q' => 'Are these SEO, Google Ads, and Website guides written specifically for the Bangalore market?',
        'a' => 'Yes. Every guide addresses real Bengaluru benchmarks—such as high-CPC Google Ads niches in Koramangala & Whitefield, Local SEO across 50 Bangalore pincodes, LinkedIn B2B pipelines for ORR SaaS teams, and Shopify/D2C conversion optimization.'
    ],
    [
        'q' => 'How can Bangalore startups and SMBs lower their Customer Acquisition Cost (CAC)?',
        'a' => 'Combining sub-second landing pages (95+ Core Web Vitals), tightly targeted Google/Meta Performance Ads, and hyper-local Bangalore SEO clusters reduces blended CAC significantly over 3–6 months.'
    ],
    [
        'q' => 'Do you publish guides on AI SEO, Technical SEO, and Instagram/YouTube marketing?',
        'a' => 'Yes. You can filter our 51 Bangalore blogs by pillar—Website, SEO, Social Media, or Performance & Growth—to read step-by-step frameworks on CMS, React.js, Laravel, AI Overviews, Technical SEO audits, Instagram Reels, YouTube ads, and LinkedIn B2B lead generation.'
    ],
    [
        'q' => 'Can Web Optimizer’s Bangalore team implement these strategies for our business?',
        'a' => 'Absolutely. Call or WhatsApp +91 77359 73818 or visit /bangalore/contact to get a free website, SEO, or paid ads audit from our KR Puram (560067) Bengaluru team.'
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
            <span class="current">Blog Guides</span>
          </nav>

          <div class="banner-pill-badge mb-3">
            <span class="gold-dot"></span>
            <span>51 BANGALORE GROWTH GUIDES &bull; 4 CORE ENGINEERING &amp; MARKETING PILLARS</span>
          </div>

          <h1 class="banner-title">
            Website, SEO, Social &amp; Performance <br>
            <span class="gold-gradient-text">Knowledge Hub for Bangalore</span>
          </h1>

          <p class="banner-lead mx-auto" style="max-width: 780px;">
            Actionable playbooks, pricing breakdowns, and local strategies written specifically for Bengaluru founders, clinics, builders, D2C brands, and B2B enterprises.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-wrap" style="padding-top: 10px; padding-bottom: 70px;">
    <div class="container">
      <div class="row align-items-center justify-content-between g-3 mb-4">
        <div class="col-lg-4">
          <div class="position-relative">
            <input type="text" id="bloreBlogSearch" class="luxury-form-input w-100" placeholder="Search Bangalore blog topics (e.g. Shopify, AI SEO, Reels, Google Ads...)" style="padding-left:42px;">
            <i class="fa-solid fa-magnifying-glass position-absolute" style="left:15px; top:50%; transform:translateY(-50%); color:var(--gold-primary);"></i>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="portfolio-filter-nav justify-content-lg-end justify-content-start m-0">
            <button class="port-filter-btn active blore-blog-tab" data-pillar="all">All (<?php echo count($bangalore_blogs_catalog); ?>)</button>
            <button class="port-filter-btn blore-blog-tab" data-pillar="website">Website &amp; Apps (15)</button>
            <button class="port-filter-btn blore-blog-tab" data-pillar="seo">SEO (12)</button>
            <button class="port-filter-btn blore-blog-tab" data-pillar="social-media">Social Media (12)</button>
            <button class="port-filter-btn blore-blog-tab" data-pillar="performance-growth">Performance &amp; Growth (12)</button>
          </div>
        </div>
      </div>

      <div class="row g-4" id="bloreBlogGrid">
        <?php foreach ($bangalore_blogs_catalog as $bPost): ?>
          <div class="col-lg-4 col-md-6 blore-blog-card" data-pillar="<?php echo htmlspecialchars($bPost['pillar']); ?>" data-search="<?php echo htmlspecialchars(strtolower($bPost['title'] . ' ' . $bPost['keyword'] . ' ' . $bPost['focus_area'] . ' ' . $bPost['excerpt'])); ?>">
            <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($bPost['slug']); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.84);">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge" style="background:rgba(212,175,55,0.14); color:var(--gold-light); border:1px solid var(--border-gold); font-size:10px;"><?php echo htmlspecialchars($bPost['category']); ?></span>
                  <span style="font-size:11px; color:var(--text-muted);"><?php echo htmlspecialchars($bPost['read_time']); ?></span>
                </div>
                <h2 style="font-size:16px; color:#fff; font-weight:700; line-height:1.45; margin-bottom:8px;"><?php echo htmlspecialchars($bPost['title']); ?></h2>
                <p style="font-size:13px; color:var(--text-muted); margin-bottom:12px;"><?php echo htmlspecialchars($bPost['excerpt']); ?></p>
              </div>
              <div class="pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                <span style="font-size:11px; color:#94a3b8;"><i class="fa-solid fa-location-dot text-gold me-1"></i><?php echo htmlspecialchars($bPost['focus_area']); ?></span>
                <span style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Guide &rarr;</span>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php wo_render_faq_section($page_faqs, [
      'id' => 'bangaloreBlogFaqs',
      'badge' => 'Bangalore Growth Guides FAQs',
      'title' => 'Frequently Asked Questions About <span class="gold-gradient-text">Bangalore SEO &amp; Marketing Guides</span>',
      'subtitle' => 'How Bengaluru brands apply our 51 playbooks to win AI Overviews, Google Maps Top 3, and scalable web & app growth.'
  ]); ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const input = document.getElementById('bloreBlogSearch');
  const tabs = document.querySelectorAll('.blore-blog-tab');
  const cards = document.querySelectorAll('.blore-blog-card');
  let activePillar = 'all';

  function filterBlogs() {
    const q = (input ? input.value : '').toLowerCase().trim();
    cards.forEach(function(c) {
      const p = c.getAttribute('data-pillar') || '';
      const s = c.getAttribute('data-search') || '';
      const ok = (activePillar === 'all' || p === activePillar) && (!q || s.indexOf(q) !== -1);
      c.style.display = ok ? '' : 'none';
    });
  }

  tabs.forEach(function(t) {
    t.addEventListener('click', function() {
      tabs.forEach(b => b.classList.remove('active'));
      t.classList.add('active');
      activePillar = t.getAttribute('data-pillar') || 'all';
      filterBlogs();
    });
  });
  if (input) input.addEventListener('input', filterBlogs);
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
