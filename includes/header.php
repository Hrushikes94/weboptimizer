<?php
/**
 * Web Optimizer - Modular Header Component with Multi-Level Mega Menu & Sub-Menus
 * Modeled after enterprise agency standards (analyzed from dcstudio.in)
 * https://www.weboptimizer.in
 * Brand: Web Optimizer
 * Official Phone: +91 7735973818 | Email: info@weboptimizer.in | Location: Bhubaneswar, Odisha
 */
require_once __DIR__ . '/services-data.php';
require_once __DIR__ . '/security-and-seo.php';

// Handle Contact Form Submission if POSTed directly without JS
$form_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['lead_submit']) || isset($_POST['modal_submit']))) {
    $clean_line = function ($v, $max = 160) {
        $v = strip_tags((string)$v);
        $v = preg_replace('/[\r\n\t]+/', ' ', $v);
        return mb_substr(trim($v), 0, $max, 'UTF-8');
    };
    $name       = $clean_line($_POST['lead_name'] ?? $_POST['modal_name'] ?? '', 120);
    $raw_email  = trim((string)($_POST['lead_email'] ?? $_POST['modal_email'] ?? ''));
    $email      = filter_var($raw_email, FILTER_VALIDATE_EMAIL) ?: '';
    $raw_phone  = $clean_line($_POST['lead_phone'] ?? $_POST['modal_phone'] ?? '', 30);
    $phone_code = $clean_line($_POST['lead_phone_code'] ?? $_POST['modal_phone_code'] ?? '+91', 10);
    $phone_digits = preg_replace('/\D+/', '', $raw_phone);
    if ($phone_code === '+91') {
        if (strlen($phone_digits) === 12 && strpos($phone_digits, '91') === 0) {
            $phone_digits = substr($phone_digits, 2);
        } elseif (strlen($phone_digits) === 11 && strpos($phone_digits, '0') === 0) {
            $phone_digits = substr($phone_digits, 1);
        } elseif (strlen($phone_digits) > 10) {
            $phone_digits = substr($phone_digits, -10);
        }
        $phone = (strlen($phone_digits) === 10) ? ($phone_code . ' ' . $phone_digits) : '';
    } else {
        $phone = (strlen($phone_digits) >= 7 && strlen($phone_digits) <= 15) ? ($phone_code . ' ' . $phone_digits) : '';
    }
    $service = $clean_line($_POST['lead_service'] ?? $_POST['modal_service'] ?? '', 150);
    $message = mb_substr(strip_tags(trim((string)($_POST['lead_message'] ?? $_POST['modal_message'] ?? ''))), 0, 2000, 'UTF-8');

    if ($name && $phone) {
        $subject = "New Service Enquiry: $service - $name ($phone)";
        $headers = "From: Web Optimizer <noreply@weboptimizer.in>\r\n";
        if ($email) {
            $headers .= "Reply-To: " . preg_replace('/[\r\n]+/', '', $email) . "\r\n";
        }
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $body = "Name: $name\nPhone: $phone\nEmail: " . ($email ?: 'Not provided') . "\nService: $service\n\nMessage:\n$message\n\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown');

        @mail('info@weboptimizer.in', $subject, $body, $headers);
        @mail('weboptimizer.in@gmail.com', $subject, $body, $headers);
        $form_status = 'success';
    } else {
        $form_status = 'error';
    }
}

// Intelligent Dynamic Base Path Resolution (works seamlessly on localhost /Portfolio/ and production /)
if (!isset($base_path) || $base_path === './') {
    $script_dir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $clean_dir = str_replace('\\', '/', $script_dir);
    if ($clean_dir === '/' || $clean_dir === '.' || $clean_dir === '') {
        $base_path = '/';
    } else {
        $base_path = rtrim($clean_dir, '/') . '/';
    }
}

$page_title = $page_title ?? 'Web Optimizer | Premier Website Design & Digital Engineering Company';
$meta_desc = $meta_desc ?? "Web Optimizer is Bhubaneswar's premier website design, custom WordPress engineering, WooCommerce development, and technical SEO agency. Over 158+ bespoke projects delivered. Call +91 7735973818.";
$active_nav = $active_nav ?? 'home';
$canonical_url = $canonical_url ?? 'https://www.weboptimizer.in/';
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google tag (gtag.js) - Google Analytics 4 (G-T7GG63SZGN) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-T7GG63SZGN"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-T7GG63SZGN');
  </script>
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <meta name="theme-color" content="#04070e">
  <base href="<?php echo htmlspecialchars($base_path); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />
<?php
  require_once __DIR__ . '/faq-renderer.php';
  if (function_exists('weboptimizer_render_seo_geo_aeo_head')) {
      weboptimizer_render_seo_geo_aeo_head([
          'page_title'    => $page_title,
          'meta_desc'     => $meta_desc,
          'canonical_url' => $canonical_url,
          'active_nav'    => $active_nav ?? 'home',
          'service'       => $service ?? null,
          'loc'           => $loc ?? null,
          'post'          => $post ?? null,
          'slug'          => $slug ?? '',
          'service_slug'  => $service_slug ?? '',
          'city_slug'     => $city_slug ?? 'bhubaneswar',
          'region_state'  => $region_state ?? 'odisha',
          'page_faqs'     => $page_faqs ?? null
      ]);
  }
?>

  <!-- Favicon -->
  <link rel="icon" href="<?php echo htmlspecialchars($base_path); ?>assets/images/weboptimizer-icon.webp" sizes="32x32" />

  <!-- High-Priority Resource Hints & LCP Hero Preload -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if (!empty($preload_lcp_image)): ?>
  <link rel="preload" as="image" href="<?php echo htmlspecialchars($base_path . ltrim($preload_lcp_image, '/')); ?>" fetchpriority="high">
<?php endif; ?>

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Google Fonts (Non-Render-Blocking Async Load for Fast Mobile FCP/LCP) -->
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

  <!-- Font Awesome 6 Icons (Non-Render-Blocking Async Load) -->
  <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

  <!-- Web Optimizer Shared Stylesheet (Browser-Cached) -->
  <link rel="stylesheet" href="<?php echo htmlspecialchars($base_path); ?>assets/css/site.css?v=20261212d">
</head>
<body>

  <!-- Ambient Luxury Glow -->
  <div class="luxury-ambient">
    <div class="beam-1"></div>
    <div class="beam-2"></div>
    <div class="beam-3"></div>
  </div>

  <!-- Top Contact & Announcement Bar -->
  <aside class="top-bar">
    <div class="container-fluid px-xl-5 px-lg-4 px-3 top-bar-inner">
      <div class="top-bar-left">
        <a href="tel:+917735973818"><i class="fa-solid fa-phone"></i> +91 77359 73818</a>
        <a href="mailto:info@weboptimizer.in"><i class="fa-solid fa-envelope"></i> info@weboptimizer.in</a>
        <span><i class="fa-solid fa-location-dot" style="color:var(--gold-primary);"></i> <?php echo (($region_state ?? 'odisha') === 'karnataka') ? 'Kodigehalli, KR Puram, Bengaluru 560067' : 'Bhubaneswar, Odisha, India'; ?></span>
      </div>
      <div class="top-bar-right">
        <span class="top-bar-badge"><i class="fa-solid fa-crown"></i> High Performance Web Engineering &amp; Growth</span>
      </div>
    </div>
  </aside>

  <!-- Luxury Navigation Bar with Mega Menu & Multi-Level Dropdowns -->
  <header class="navbar" id="navbar">
    <div class="container-fluid px-xl-5 px-lg-4 px-3 nav-container position-relative">
      <a href="<?php echo $base_path; ?>" class="brand-logo-wrap" title="Web Optimizer - Premier Website Design, Custom Billing Software & Digital Marketing Agency">
        <img src="<?php echo $base_path; ?>assets/images/weboptimizer-logo.webp" 
             alt="Web Optimizer - Premier Website Design, Custom Billing Software & Digital Marketing Agency in Odisha" 
             title="Web Optimizer | Official Brand Logo"
             draggable="false"
             class="brand-logo-img"
             onerror="this.style.display='none'; document.getElementById('logoFallback').style.display='block';">
        <div id="logoFallback" class="brand-text" style="display:none;">
          <span class="brand-name">WEB OPTIMIZER</span>
          <span class="brand-tagline">Architects of High Performance</span>
        </div>
      </a>

      <ul class="nav-menu" id="navMenu">
        <li><a href="<?php echo $base_path; ?>" class="<?php echo ($active_nav === 'home') ? 'active' : ''; ?>">Home</a></li>

        <!-- 1. WEB & CUSTOM APPS (Category 1: Websites, E-Commerce & Custom Software — 2-Column) -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/web-development" class="js-dropdown-trigger <?php echo ($active_nav === 'services') ? 'active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
            Web &amp; Apps <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard nav-dropdown-2col" role="menu">
            <div>
              <div class="nav-drop-group-label"><i class="fa-solid fa-laptop-code"></i> Websites &amp; E-Commerce</div>
              <a href="<?php echo $base_path; ?>service/website-development" class="standard-drop-item"><i class="fa-solid fa-desktop"></i> UI-UX Website Design</a>
              <a href="<?php echo $base_path; ?>service/wordpress-development" class="standard-drop-item"><i class="fa-brands fa-wordpress"></i> WordPress Development</a>
              <a href="<?php echo $base_path; ?>service/ecommerce-development" class="standard-drop-item"><i class="fa-solid fa-bag-shopping"></i> WooCommerce E-Commerce</a>
              <a href="<?php echo $base_path; ?>service/shopify-development" class="standard-drop-item"><i class="fa-brands fa-shopify"></i> Shopify Store Development</a>
              <a href="<?php echo $base_path; ?>service/school-website-maintenance" class="standard-drop-item"><i class="fa-solid fa-graduation-cap"></i> School Website &amp; AMC</a>
              <a href="<?php echo $base_path; ?>service/website-maintenance" class="standard-drop-item"><i class="fa-solid fa-screwdriver-wrench"></i> Website Maintenance AMC</a>
            </div>
            <div>
              <div class="nav-drop-group-label"><i class="fa-solid fa-cubes"></i> Custom Software &amp; Apps</div>
              <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-file-invoice-dollar"></i> Quotation, Billing &amp; GST App</a>
              <a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking" class="standard-drop-item"><i class="fa-solid fa-user-doctor"></i> Hospital &amp; Doctor Booking</a>
              <a href="<?php echo $base_path; ?>service/mobile-application-development" class="standard-drop-item"><i class="fa-solid fa-mobile-screen-button"></i> Mobile Apps (Android &amp; iOS)</a>
              <a href="<?php echo $base_path; ?>service/custom-web-application" class="standard-drop-item"><i class="fa-solid fa-server"></i> Custom Web Applications</a>
              <a href="<?php echo $base_path; ?>service/cms-application-development" class="standard-drop-item"><i class="fa-solid fa-layer-group"></i> CMS App Dev &amp; Maintenance</a>
              <a href="<?php echo $base_path; ?>service/reactjs-application-maintenance" class="standard-drop-item"><i class="fa-brands fa-react"></i> React.js App Maintenance</a>
              <a href="<?php echo $base_path; ?>service/laravel-application-development" class="standard-drop-item"><i class="fa-brands fa-laravel"></i> Laravel App Development</a>
              <a href="<?php echo $base_path; ?>service/nodejs-application-development" class="standard-drop-item"><i class="fa-brands fa-node-js"></i> Node.js Dev &amp; Maintenance</a>
              <a href="<?php echo $base_path; ?>service/lms-application-development" class="standard-drop-item"><i class="fa-solid fa-chalkboard-user"></i> Custom LMS Application</a>
              <a href="<?php echo $base_path; ?>service/api-integrations" class="standard-drop-item"><i class="fa-solid fa-network-wired"></i> API &amp; WhatsApp Integrations</a>
            </div>
          </div>
        </li>

        <!-- 2. AI SEO & ORGANIC GROWTH (Category 2) -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/ai-seo" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            AI SEO <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <div class="nav-drop-group-label"><i class="fa-solid fa-chart-line"></i> Search &amp; Organic Growth</div>
            <a href="<?php echo $base_path; ?>service/ai-seo" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-brain"></i> AI SEO &amp; Search Overview</a>
            <a href="<?php echo $base_path; ?>service/local-seo" class="standard-drop-item"><i class="fa-solid fa-map-location-dot"></i> Local SEO &amp; Google Maps</a>
            <a href="<?php echo $base_path; ?>service/technical-seo" class="standard-drop-item"><i class="fa-solid fa-microchip"></i> Technical SEO &amp; Speed</a>
            <a href="<?php echo $base_path; ?>service/seo-audit" class="standard-drop-item"><i class="fa-solid fa-magnifying-glass-chart"></i> Comprehensive SEO Audit</a>
            <a href="<?php echo $base_path; ?>service/on-page-seo" class="standard-drop-item"><i class="fa-solid fa-file-code"></i> On-Page SEO Optimization</a>
            <a href="<?php echo $base_path; ?>service/off-page-seo" class="standard-drop-item"><i class="fa-solid fa-globe"></i> Off-Page SEO &amp; Outreach</a>
            <a href="<?php echo $base_path; ?>service/link-building" class="standard-drop-item"><i class="fa-solid fa-link"></i> High-Authority Link Building</a>
            <a href="<?php echo $base_path; ?>service/content-writing" class="standard-drop-item"><i class="fa-solid fa-pen-nib"></i> SEO Content Writing</a>
          </div>
        </li>

        <!-- 3. PERFORMANCE ADS & LEAD GEN (Category 3) -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/performance-marketing" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            Paid Ads <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <div class="nav-drop-group-label"><i class="fa-solid fa-bullseye"></i> Paid Acquisition &amp; Leads</div>
            <a href="<?php echo $base_path; ?>service/performance-marketing" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-rocket"></i> Performance Marketing Hub</a>
            <a href="<?php echo $base_path; ?>service/google-ads" class="standard-drop-item"><i class="fa-brands fa-google"></i> Google Ads &ndash; PPC &amp; PMax</a>
            <a href="<?php echo $base_path; ?>service/paid-social-media" class="standard-drop-item"><i class="fa-brands fa-meta"></i> Meta (FB &amp; Instagram) Ads</a>
            <a href="<?php echo $base_path; ?>service/lead-generation" class="standard-drop-item"><i class="fa-solid fa-filter-circle-dollar"></i> B2B &amp; B2C Lead Generation</a>
            <a href="<?php echo $base_path; ?>service/search-engine-marketing" class="standard-drop-item"><i class="fa-solid fa-bolt"></i> Search Engine Marketing</a>
            <a href="<?php echo $base_path; ?>service/content-marketing" class="standard-drop-item"><i class="fa-solid fa-newspaper"></i> Content Marketing</a>
            <a href="<?php echo $base_path; ?>service/email-marketing" class="standard-drop-item"><i class="fa-solid fa-envelope-open-text"></i> Email Marketing Automation</a>
            <a href="<?php echo $base_path; ?>service/affiliate-marketing" class="standard-drop-item"><i class="fa-solid fa-handshake"></i> Affiliate Marketing</a>
          </div>
        </li>

        <!-- 4. SOCIAL MEDIA & DIGITAL MARKETING (Category 4) -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/social-media-marketing" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            Social Media <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <div class="nav-drop-group-label"><i class="fa-solid fa-share-nodes"></i> Social &amp; Full-Suite Growth</div>
            <a href="<?php echo $base_path; ?>service/digital-marketing" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-bullhorn"></i> Full-Suite Digital Marketing</a>
            <a href="<?php echo $base_path; ?>service/social-media-marketing" class="standard-drop-item"><i class="fa-solid fa-share-nodes"></i> Social Media Marketing (SMM)</a>
            <a href="<?php echo $base_path; ?>service/facebook-marketing" class="standard-drop-item"><i class="fa-brands fa-facebook"></i> Facebook Marketing</a>
            <a href="<?php echo $base_path; ?>service/instagram-marketing" class="standard-drop-item"><i class="fa-brands fa-instagram"></i> Instagram Marketing &amp; Reels</a>
            <a href="<?php echo $base_path; ?>service/linkedin-marketing" class="standard-drop-item"><i class="fa-brands fa-linkedin"></i> LinkedIn B2B Marketing</a>
            <a href="<?php echo $base_path; ?>service/youtube-marketing" class="standard-drop-item"><i class="fa-brands fa-youtube"></i> YouTube Video Marketing</a>
            <a href="<?php echo $base_path; ?>service/influencer-marketing" class="standard-drop-item"><i class="fa-solid fa-users-rays"></i> Influencer Marketing &amp; UGC</a>
          </div>
        </li>

        <!-- 5. LOCATIONS HUB (Category 5: Bangalore 50 Areas + Odisha 50 Cities — 2-Column) -->
        <li class="nav-dropdown nav-dropdown-right">
          <a href="<?php echo $base_path; ?>locations" class="js-dropdown-trigger <?php echo ($active_nav === 'bangalore' || $active_nav === 'locations') ? 'active' : ''; ?>" aria-haspopup="true" aria-expanded="false" style="color: var(--gold-light) !important;">
            Locations <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard nav-dropdown-2col" role="menu">
            <div>
              <div class="nav-drop-group-label"><i class="fa-solid fa-city"></i> Bangalore (50 Areas)</div>
              <a href="<?php echo $base_path; ?>bangalore" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-city"></i> Bangalore Hub (50 Areas)</a>
              <a href="<?php echo $base_path; ?>bangalore/services" class="standard-drop-item"><i class="fa-solid fa-layer-group"></i> Bangalore Services (30)</a>
              <a href="<?php echo $base_path; ?>bangalore/blog" class="standard-drop-item"><i class="fa-solid fa-book-open"></i> Bangalore Blogs</a>
              <a href="<?php echo $base_path; ?>bangalore/contact" class="standard-drop-item"><i class="fa-solid fa-building"></i> Bangalore Office (KR Puram)</a>
              <a href="<?php echo $base_path; ?>bangalore/location/whitefield" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Whitefield &amp; ITPL</a>
              <a href="<?php echo $base_path; ?>bangalore/location/koramangala" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Koramangala &amp; HSR</a>
            </div>
            <div>
              <div class="nav-drop-group-label"><i class="fa-solid fa-map-location-dot"></i> Odisha (50 Cities)</div>
              <a href="<?php echo $base_path; ?>locations" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-globe"></i> All 50 Odisha Cities</a>
              <a href="<?php echo $base_path; ?>location/bhubaneswar" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Bhubaneswar (HQ)</a>
              <a href="<?php echo $base_path; ?>location/cuttack" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Cuttack</a>
              <a href="<?php echo $base_path; ?>location/rourkela" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Rourkela</a>
              <a href="<?php echo $base_path; ?>location/berhampur" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Berhampur</a>
              <a href="<?php echo $base_path; ?>location/sambalpur" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Sambalpur</a>
            </div>
          </div>
        </li>

        <!-- 6. COMPANY & RESOURCES (Category 6) -->
        <li class="nav-dropdown nav-dropdown-right">
          <a href="<?php echo $base_path; ?>services" class="js-dropdown-trigger <?php echo ($active_nav === 'blog' || $active_nav === 'about' || $active_nav === 'contact') ? 'active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
            Company <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <div class="nav-drop-group-label"><i class="fa-solid fa-compass"></i> Agency &amp; Resources</div>
            <a href="<?php echo $base_path; ?>services" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-list-check"></i> All <?php echo count($services_catalog); ?> Services Directory</a>
            <a href="<?php echo $base_path; ?>about" class="standard-drop-item"><i class="fa-solid fa-building-user"></i> About Web Optimizer</a>
            <a href="<?php echo $base_path; ?>#portfolio" class="standard-drop-item"><i class="fa-solid fa-briefcase"></i> Client Case Studies (50)</a>
            <a href="<?php echo $base_path; ?>blog" class="standard-drop-item"><i class="fa-solid fa-book-open"></i> Business Guides &amp; Blog</a>
            <a href="<?php echo $base_path; ?>contact" class="standard-drop-item"><i class="fa-solid fa-envelope"></i> Contact Us</a>
          </div>
        </li>
      </ul>

      <div class="nav-actions">
        <button type="button" class="btn-proposal-nav" data-bs-toggle="modal" data-bs-target="#inquiryModal">
          <i class="fa-solid fa-file-signature text-gold"></i> Request Proposal
        </button>
        <button class="mobile-nav-toggle" id="mobileNavToggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#luxuryMobileNav" aria-controls="luxuryMobileNav" aria-label="Toggle navigation">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>
