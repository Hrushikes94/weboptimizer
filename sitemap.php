<?php
/**
 * Web Optimizer - Dynamic Clean XML Sitemap Engine
 * Generates valid XML for 2,500+ Programmatic Clean SEO / AEO / GEO URLs
 * https://www.weboptimizer.in
 * Brand: Web Optimizer (+91 7735973818)
 */
if (!headers_sent()) {
    header('Content-Type: application/xml; charset=utf-8');
}

require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/locations-data.php';
require_once __DIR__ . '/includes/blogs-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$baseUrl = 'https://www.weboptimizer.in';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <!-- Core Main Pages -->
  <url>
    <loc><?php echo $baseUrl; ?>/</loc>
    <priority>1.0</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/about</loc>
    <priority>0.9</priority>
    <changefreq>monthly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/services</loc>
    <priority>0.9</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/locations</loc>
    <priority>0.9</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/blog</loc>
    <priority>0.9</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/contact</loc>
    <priority>0.9</priority>
    <changefreq>monthly</changefreq>
  </url>

  <!-- Dedicated Bangalore (Karnataka) Core Hub Pages -->
  <url>
    <loc><?php echo $baseUrl; ?>/bangalore</loc>
    <priority>0.95</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/bangalore/services</loc>
    <priority>0.9</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/bangalore/blog</loc>
    <priority>0.9</priority>
    <changefreq>weekly</changefreq>
  </url>
  <url>
    <loc><?php echo $baseUrl; ?>/bangalore/contact</loc>
    <priority>0.9</priority>
    <changefreq>monthly</changefreq>
  </url>

  <!-- All Services & Practice Area Clean URLs -->
  <?php foreach ($services_catalog as $s): ?>
    <url>
      <loc><?php echo $baseUrl . '/service/' . $s['slug']; ?></loc>
      <priority>0.85</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- All 50 City Hubs in Odisha (Clean SEO URLs) -->
  <?php foreach ($odisha_locations as $loc): ?>
    <url>
      <loc><?php echo $baseUrl . '/location/' . $loc['slug']; ?></loc>
      <priority>0.85</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- Top Hyper-Local Service + Location Clean Programmatic Landing Pages (Odisha) -->
  <?php 
  $priority_services = [
    'website-development', 'digital-marketing', 'hospital-doctor-appointment-booking',
    'school-website-maintenance', 'quotation-billing-invoice-software', 'google-ads',
    'paid-social-media', 'mobile-application-development', 'custom-web-application',
    'cms-application-development', 'reactjs-application-maintenance', 'laravel-application-development', 'nodejs-application-development', 'lms-application-development',
    'technical-seo', 'performance-marketing', 'social-media-marketing',
    'ecommerce-development', 'shopify-development', 'seo-audit', 'local-seo'
  ];
  foreach ($priority_services as $pSlug):
    if (isset($services_catalog[$pSlug])):
      foreach ($odisha_locations as $lSlug => $lItem):
  ?>
    <url>
      <loc><?php echo $baseUrl . '/service/' . $pSlug . '/' . $lSlug; ?></loc>
      <priority>0.75</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php 
      endforeach;
    endif;
  endforeach; 
  ?>

  <!-- All Practical Client Guides for Odisha Businesses -->
  <?php foreach ($blogs_catalog as $bSlug => $bPost): ?>
    <url>
      <loc><?php echo $baseUrl . '/blog/' . $bSlug; ?></loc>
      <priority>0.8</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- Bangalore: All 33 Custom Services -->
  <?php foreach ($bangalore_services_meta as $bSvcSlug => $bSvcMeta): ?>
    <url>
      <loc><?php echo $baseUrl . '/bangalore/service/' . $bSvcSlug; ?></loc>
      <priority>0.85</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- Bangalore: All 50 Service Areas (40 km Radius) -->
  <?php foreach ($bangalore_locations as $bLocSlug => $bLocItem): ?>
    <url>
      <loc><?php echo $baseUrl . '/bangalore/location/' . $bLocSlug; ?></loc>
      <priority>0.85</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- Bangalore: All 51 Dedicated Blog Guides -->
  <?php foreach ($bangalore_blogs_catalog as $bBlogSlug => $bPost): ?>
    <url>
      <loc><?php echo $baseUrl . '/bangalore/blog/' . $bBlogSlug; ?></loc>
      <priority>0.8</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php endforeach; ?>

  <!-- Bangalore: All 1,650 Hyper-Local Service + Area Landing Pages (33 Services x 50 Areas) -->
  <?php foreach ($bangalore_services_meta as $bSvcSlug => $bSvcMeta):
    foreach ($bangalore_locations as $bLocSlug => $bLocItem):
  ?>
    <url>
      <loc><?php echo $baseUrl . '/bangalore/service/' . $bSvcSlug . '/' . $bLocSlug; ?></loc>
      <priority>0.75</priority>
      <changefreq>monthly</changefreq>
    </url>
  <?php
    endforeach;
  endforeach;
  ?>
</urlset>
