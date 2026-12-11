<?php
/**
 * Web Optimizer - Bangalore Blog Article Template (51 Distinct Articles)
 * Clean URL: https://www.weboptimizer.in/bangalore/blog/{blog-slug}
 */
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$slug = preg_replace('/[^a-z0-9\-]/i', '', strtolower($_GET['slug'] ?? ''));
if (!isset($bangalore_blogs_catalog[$slug])) {
    $slug = array_key_first($bangalore_blogs_catalog);
}
$post = $bangalore_blogs_catalog[$slug];
$matched_service = wo_get_bangalore_service($post['service_slug'], $services_catalog, $bangalore_services_meta);

$region_state     = 'karnataka';
$canonical_url    = "https://www.weboptimizer.in/bangalore/blog/{$slug}";
$page_title       = $post['title'];
if (strlen($page_title) > 62) {
    $page_title = substr($page_title, 0, 59) . '...';
}
$meta_desc        = $post['excerpt'];
if (strlen($meta_desc) > 158) {
    $meta_desc = substr($meta_desc, 0, 155) . '...';
}
$active_nav       = 'bangalore';
$blore_sub_active = 'blog';

// Related guides in same pillar
$related_posts = [];
foreach ($bangalore_blogs_catalog as $k => $item) {
    if ($k !== $slug && $item['pillar'] === $post['pillar']) {
        $related_posts[$k] = $item;
        if (count($related_posts) >= 3) break;
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/bangalore-subnav.php';
?>

<main>
  <section class="page-banner-section" style="padding-bottom: 35px;">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-10 mx-auto">
          <nav class="banner-breadcrumb" aria-label="breadcrumb">
            <a href="<?php echo $base_path; ?>"><i class="fa-solid fa-house"></i> Home</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore">Bangalore</a>
            <span class="sep">/</span>
            <a href="<?php echo $base_path; ?>bangalore/blog">Blog</a>
            <span class="sep">/</span>
            <span class="current"><?php echo htmlspecialchars($post['category']); ?></span>
          </nav>

          <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="badge" style="background:rgba(212,175,55,0.16); color:var(--gold-light); border:1px solid var(--border-gold); padding:6px 11px; font-size:11px;"><?php echo htmlspecialchars($post['category']); ?></span>
            <span style="font-size:12px; color:var(--text-muted);"><i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($post['read_time']); ?></span>
            <span style="font-size:12px; color:var(--text-muted);">&bull; <i class="fa-solid fa-location-dot text-gold me-1"></i><?php echo htmlspecialchars($post['focus_area']); ?></span>
          </div>

          <h1 class="banner-title" style="text-align:left !important; font-size: clamp(1.7rem, 3.2vw, 2.55rem);">
            <?php echo htmlspecialchars($post['title']); ?>
          </h1>

          <p class="banner-lead" style="text-align:left !important; margin-left:0 !important;">
            <?php echo htmlspecialchars($post['excerpt']); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-wrap" style="padding-top: 10px; padding-bottom: 70px;">
    <div class="container">
      <div class="row g-4 justify-content-center">
        <div class="col-lg-8">
          <?php if (!empty($post['image'])): ?>
            <div class="mb-4" style="border-radius: 16px; overflow: hidden; border: 1px solid var(--border-gold); box-shadow: 0 18px 42px rgba(0,0,0,0.5);">
              <img src="<?php echo $base_path . htmlspecialchars($post['image']); ?>"
                   alt="<?php echo htmlspecialchars($post['title']); ?> - Web Optimizer Bangalore"
                   title="<?php echo htmlspecialchars($post['title']); ?> | Web Optimizer"
                   loading="eager"
                   class="img-fluid w-100"
                   style="max-height: 400px; object-fit: cover; display: block;">
            </div>
          <?php endif; ?>

          <!-- Key Takeaway Callout (AEO Speakable Box) -->
          <div class="deliverable-card p-4 mb-4 blog-callout" style="background: rgba(212,175,55,0.09); border: 1px solid var(--border-gold);">
            <div style="font-size:11.5px; text-transform:uppercase; letter-spacing:1px; color:var(--gold-light); font-weight:700; margin-bottom:6px;">
              <i class="fa-solid fa-lightbulb me-1"></i> Key Takeaway for Bangalore Businesses
            </div>
            <p style="font-size:14.5px; color:#fff; margin:0; line-height:1.7;"><?php echo htmlspecialchars($post['takeaway']); ?></p>
          </div>

          <!-- Article Body Sections -->
          <article class="deliverable-card p-4 p-lg-5 mb-4" style="background: rgba(14,21,38,0.85);">
            <?php foreach ($post['sections'] as $sec): ?>
              <h2 style="font-family:var(--font-display); font-size:1.35rem; color:#fff; margin:24px 0 10px;"><?php echo htmlspecialchars($sec['heading']); ?></h2>
              <p style="font-size:14.5px; color:#cbd5e1; line-height:1.85; margin-bottom:14px;"><?php echo htmlspecialchars($sec['body']); ?></p>
            <?php endforeach; ?>

            <!-- Interactive SEO & AEO FAQ Accordion -->
            <?php if (!empty($post['faqs'])): ?>
              <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,0.08);">
                <h2 style="font-family:var(--font-display); font-size:1.3rem; color:var(--gold-light); margin-bottom:14px;">
                  <i class="fa-solid fa-circle-question me-2"></i>Frequently Asked Questions
                </h2>
                <div class="accordion luxury-accordion" id="blrBlogFaqAcc">
                  <?php foreach ($post['faqs'] as $fIdx => $f):
                    $fItemId = 'blrBlogFaqItem_' . $fIdx;
                    $fHeadId = 'blrBlogFaqHead_' . $fIdx;
                    $isFirst = ($fIdx === 0);
                  ?>
                    <div class="accordion-item" style="background:rgba(4,7,14,0.65); border:1px solid rgba(212,175,55,0.22); border-radius:12px; margin-bottom:10px; overflow:hidden;">
                      <h3 class="accordion-header" id="<?php echo $fHeadId; ?>">
                        <button class="accordion-button <?php echo $isFirst ? '' : 'collapsed'; ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?php echo $fItemId; ?>"
                                aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>"
                                aria-controls="<?php echo $fItemId; ?>"
                                style="background:rgba(15,22,41,0.9); color:#fff; font-weight:700; font-size:14.5px; padding:14px 18px; box-shadow:none;">
                          <span style="color:var(--gold-primary); font-family:var(--font-mono); font-size:11.5px; margin-right:9px;">Q<?php echo $fIdx + 1; ?>.</span>
                          <span><?php echo htmlspecialchars($f['q']); ?></span>
                        </button>
                      </h3>
                      <div id="<?php echo $fItemId; ?>" class="accordion-collapse collapse <?php echo $isFirst ? 'show' : ''; ?>" aria-labelledby="<?php echo $fHeadId; ?>" data-bs-parent="#blrBlogFaqAcc">
                        <div class="accordion-body" style="background:rgba(4,7,14,0.75); color:#cbd5e1; font-size:13.5px; line-height:1.75; padding:14px 18px;">
                          <?php echo htmlspecialchars($f['a']); ?>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </article>
        </div>

        <!-- Right Sidebar: Matching Service + Bangalore Office + Top Areas -->
        <div class="col-lg-4">
          <div class="deliverable-card p-4 mb-4" style="background: rgba(14,21,38,0.92); border: 1px solid var(--border-gold);">
            <span class="badge mb-2" style="background:rgba(212,175,55,0.14); color:var(--gold-light); font-size:10px;">RECOMMENDED BANGALORE SERVICE</span>
            <?php if ($matched_service): ?>
              <h3 style="font-family:var(--font-display); font-size:1.15rem; color:#fff; margin-bottom:8px;"><?php echo htmlspecialchars($matched_service['blore_label']); ?> in Bangalore</h3>
              <p style="font-size:13px; color:var(--text-muted); margin-bottom:14px;"><?php echo htmlspecialchars($matched_service['tagline']); ?></p>
              <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($matched_service['slug']); ?>" class="btn-gold w-100 justify-content-center mb-2" style="padding:11px;">
                Explore <?php echo htmlspecialchars($matched_service['blore_label']); ?> &rarr;
              </a>
            <?php endif; ?>
            <button type="button" class="btn-luxury-outline w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#inquiryModal" style="padding:10px;">
              Request Free Quote
            </button>
          </div>

          <div class="deliverable-card p-4 mb-4" style="background: rgba(14,21,38,0.82);">
            <h3 style="font-size:14.5px; color:var(--gold-light); font-weight:700; margin-bottom:8px;"><i class="fa-solid fa-building me-1"></i> Bangalore Office</h3>
            <p style="font-size:12.5px; color:#cbd5e1; line-height:1.65; margin-bottom:10px;"><?php echo htmlspecialchars($bangalore_office['full_address']); ?></p>
            <a href="<?php echo $base_path; ?>bangalore/contact" style="font-size:12.5px; color:var(--gold-light); font-weight:700; text-decoration:none;">View Map &amp; Contact &rarr;</a>
          </div>

          <div class="deliverable-card p-4" style="background: rgba(14,21,38,0.82);">
            <h3 style="font-size:14.5px; color:#fff; font-weight:700; margin-bottom:10px;">Top Bangalore Hubs</h3>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach (['kr-puram', 'whitefield', 'koramangala', 'indiranagar', 'hsr-layout', 'electronic-city', 'hebbal', 'peenya'] as $topSlug):
                if (!isset($bangalore_locations[$topSlug])) continue;
              ?>
                <a href="<?php echo $base_path; ?>bangalore/service/<?php echo htmlspecialchars($post['service_slug']); ?>/<?php echo htmlspecialchars($topSlug); ?>" class="badge text-decoration-none" style="background:rgba(255,255,255,0.05); border:1px solid var(--border-subtle); color:#e2e8f0; padding:6px 9px; font-size:11.5px;">
                  <?php echo htmlspecialchars($bangalore_locations[$topSlug]['name']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- RELATED ARTICLES -->
      <?php if (!empty($related_posts)): ?>
        <div class="pt-4 mt-4" style="border-top: 1px solid rgba(255,255,255,0.08);">
          <h3 style="font-family:var(--font-display); font-size:1.2rem; color:#fff; margin-bottom:16px;">More <?php echo htmlspecialchars($post['category']); ?> Guides for Bangalore</h3>
          <div class="row g-4">
            <?php foreach ($related_posts as $rPost): ?>
              <div class="col-lg-4">
                <a href="<?php echo $base_path; ?>bangalore/blog/<?php echo htmlspecialchars($rPost['slug']); ?>" class="deliverable-card h-100 d-flex flex-column justify-content-between p-4 text-decoration-none" style="background: rgba(14,21,38,0.8);">
                  <div>
                    <h4 style="font-size:15px; color:#fff; font-weight:700; line-height:1.45; margin-bottom:8px;"><?php echo htmlspecialchars($rPost['title']); ?></h4>
                    <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:8px;"><?php echo htmlspecialchars($rPost['excerpt']); ?></p>
                  </div>
                  <div style="font-size:12px; color:var(--gold-light); font-weight:700;">Read Article &rarr;</div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
