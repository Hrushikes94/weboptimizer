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
  <link rel="stylesheet" href="<?php echo htmlspecialchars($base_path); ?>assets/css/site.css?v=20261210">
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
        
        <!-- 1. DIGITAL MARKETING MEGA MENU (6-Column Complete Ecosystem) -->
        <li class="nav-mega-item">
          <a href="<?php echo $base_path; ?>service/digital-marketing" class="js-dropdown-trigger <?php echo ($active_nav === 'services') ? 'active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
            Digital Marketing <i class="fa-solid fa-chevron-down" style="font-size:10px; margin-left:3px;"></i>
          </a>
          <div class="mega-menu-full" role="menu">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary border-opacity-25">
              <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-crown text-gold" style="color:var(--gold-primary);"></i>
                <span style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--gold-primary); font-weight:700;">Full-Service Digital Marketing &amp; Engineering Ecosystem (50 Capabilities)</span>
              </div>
              <div class="d-flex align-items-center gap-3">
                <a href="<?php echo $base_path; ?>service/digital-marketing" style="font-size:12px; color:#cbd5e1; font-weight:600; text-decoration:none;">
                  Digital Marketing Overview <i class="fa-solid fa-arrow-right" style="margin-left:3px;"></i>
                </a>
                <a href="<?php echo $base_path; ?>services" style="font-size:12.5px; color:var(--gold-light); font-weight:700; text-decoration:none;">
                  Explore All 50 Services <i class="fa-solid fa-arrow-right" style="margin-left:4px;"></i>
                </a>
              </div>
            </div>

            <div class="mega-grid-6">
              <!-- Col 1: Social Media Marketing -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-share-nodes"></i>
                  <a href="<?php echo $base_path; ?>service/social-media-marketing">Social Media (SMM)</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/facebook-marketing" class="mega-sub-link"><i class="fa-brands fa-facebook" style="color:var(--gold-primary); width:14px;"></i> Facebook Marketing &amp; Ads</a></li>
                  <li><a href="<?php echo $base_path; ?>service/instagram-marketing" class="mega-sub-link"><i class="fa-brands fa-instagram" style="color:var(--gold-primary); width:14px;"></i> Instagram Marketing &amp; Reels</a></li>
                  <li><a href="<?php echo $base_path; ?>service/linkedin-marketing" class="mega-sub-link"><i class="fa-brands fa-linkedin" style="color:var(--gold-primary); width:14px;"></i> LinkedIn B2B Marketing</a></li>
                  <li><a href="<?php echo $base_path; ?>service/youtube-marketing" class="mega-sub-link"><i class="fa-brands fa-youtube" style="color:var(--gold-primary); width:14px;"></i> YouTube Video Marketing</a></li>
                  <li><a href="<?php echo $base_path; ?>service/influencer-marketing" class="mega-sub-link"><i class="fa-solid fa-users-rays" style="color:var(--gold-primary); width:14px;"></i> Influencer Marketing &amp; UGC</a></li>
                </ul>
              </div>

              <!-- Col 2: AI SEO & Growth -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-chart-line"></i>
                  <a href="<?php echo $base_path; ?>service/ai-seo">AI SEO &amp; Growth</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/seo-audit" class="mega-sub-link"><i class="fa-solid fa-magnifying-glass-chart" style="color:var(--gold-primary); width:14px;"></i> SEO Audit Services</a></li>
                  <li><a href="<?php echo $base_path; ?>service/local-seo" class="mega-sub-link"><i class="fa-solid fa-location-dot" style="color:var(--gold-primary); width:14px;"></i> Local SEO &amp; Google Maps</a></li>
                  <li><a href="<?php echo $base_path; ?>service/technical-seo" class="mega-sub-link"><i class="fa-solid fa-microchip" style="color:var(--gold-primary); width:14px;"></i> Key Technical SEO</a></li>
                  <li><a href="<?php echo $base_path; ?>service/on-page-seo" class="mega-sub-link"><i class="fa-solid fa-file-code" style="color:var(--gold-primary); width:14px;"></i> On-Page SEO Optimization</a></li>
                  <li><a href="<?php echo $base_path; ?>service/off-page-seo" class="mega-sub-link"><i class="fa-solid fa-globe" style="color:var(--gold-primary); width:14px;"></i> Off-Page SEO Outreach</a></li>
                  <li><a href="<?php echo $base_path; ?>service/link-building" class="mega-sub-link"><i class="fa-solid fa-link" style="color:var(--gold-primary); width:14px;"></i> Link Building Services</a></li>
                  <li><a href="<?php echo $base_path; ?>service/content-writing" class="mega-sub-link"><i class="fa-solid fa-pen-nib" style="color:var(--gold-primary); width:14px;"></i> Content Writing Agency</a></li>
                </ul>
              </div>

              <!-- Col 3: Performance Marketing -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-bullseye"></i>
                  <a href="<?php echo $base_path; ?>service/performance-marketing">Performance Ads</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/google-ads" class="mega-sub-link"><i class="fa-brands fa-google" style="color:var(--gold-primary); width:14px;"></i> Google Ads &ndash; PPC &amp; PMax</a></li>
                  <li><a href="<?php echo $base_path; ?>service/paid-social-media" class="mega-sub-link"><i class="fa-solid fa-rectangle-ad" style="color:var(--gold-primary); width:14px;"></i> Paid Social Media Ads</a></li>
                  <li><a href="<?php echo $base_path; ?>service/lead-generation" class="mega-sub-link"><i class="fa-solid fa-filter-circle-dollar" style="color:var(--gold-primary); width:14px;"></i> High-Intent Lead Gen</a></li>
                  <li><a href="<?php echo $base_path; ?>service/search-engine-marketing" class="mega-sub-link"><i class="fa-solid fa-bolt" style="color:var(--gold-primary); width:14px;"></i> Search Engine Marketing</a></li>
                  <li><a href="<?php echo $base_path; ?>service/content-marketing" class="mega-sub-link"><i class="fa-solid fa-newspaper" style="color:var(--gold-primary); width:14px;"></i> Content Marketing</a></li>
                  <li><a href="<?php echo $base_path; ?>service/email-marketing" class="mega-sub-link"><i class="fa-solid fa-envelope-open-text" style="color:var(--gold-primary); width:14px;"></i> Lifecycle Email Marketing</a></li>
                  <li><a href="<?php echo $base_path; ?>service/affiliate-marketing" class="mega-sub-link"><i class="fa-solid fa-handshake" style="color:var(--gold-primary); width:14px;"></i> Affiliate Marketing</a></li>
                </ul>
              </div>

              <!-- Col 4: Website & Billing Apps -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-laptop-code"></i>
                  <a href="<?php echo $base_path; ?>service/web-development">Website &amp; Billing Apps</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="mega-sub-link" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-file-invoice-dollar" style="color:var(--gold-primary); width:14px;"></i> Quotation, Billing &amp; GST App</a></li>
                  <li><a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking" class="mega-sub-link"><i class="fa-solid fa-user-doctor" style="color:var(--gold-primary); width:14px;"></i> Doctor Appointment Booking</a></li>
                  <li><a href="<?php echo $base_path; ?>service/school-website-maintenance" class="mega-sub-link"><i class="fa-solid fa-graduation-cap" style="color:var(--gold-primary); width:14px;"></i> School Website Maintenance</a></li>
                  <li><a href="<?php echo $base_path; ?>service/mobile-application-development" class="mega-sub-link"><i class="fa-solid fa-mobile-screen-button" style="color:var(--gold-primary); width:14px;"></i> Mobile Application Service</a></li>
                  <li><a href="<?php echo $base_path; ?>service/website-development" class="mega-sub-link"><i class="fa-solid fa-desktop" style="color:var(--gold-primary); width:14px;"></i> UI-UX Website Design</a></li>
                  <li><a href="<?php echo $base_path; ?>service/ecommerce-development" class="mega-sub-link"><i class="fa-solid fa-cart-shopping" style="color:var(--gold-primary); width:14px;"></i> E-Commerce &amp; WooCommerce</a></li>
                  <li><a href="<?php echo $base_path; ?>service/custom-web-application" class="mega-sub-link"><i class="fa-solid fa-cubes" style="color:var(--gold-primary); width:14px;"></i> Custom Web Applications</a></li>
                </ul>
              </div>

              <!-- Col 5: Branding & Creative -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-bezier-curve"></i>
                  <a href="<?php echo $base_path; ?>service/branding-design">Branding &amp; Design</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/brand-identity-logo" class="mega-sub-link"><i class="fa-solid fa-shield-halved" style="color:var(--gold-primary); width:14px;"></i> Brand Identity &amp; Logo</a></li>
                  <li><a href="<?php echo $base_path; ?>service/brand-strategy" class="mega-sub-link"><i class="fa-solid fa-chess" style="color:var(--gold-primary); width:14px;"></i> Brand Strategy</a></li>
                  <li><a href="<?php echo $base_path; ?>service/corporate-branding" class="mega-sub-link"><i class="fa-solid fa-building" style="color:var(--gold-primary); width:14px;"></i> Corporate Branding</a></li>
                  <li><a href="<?php echo $base_path; ?>service/marketing-collaterals" class="mega-sub-link"><i class="fa-solid fa-folder-open" style="color:var(--gold-primary); width:14px;"></i> Marketing Collaterals</a></li>
                  <li><a href="<?php echo $base_path; ?>service/creative-advertising" class="mega-sub-link"><i class="fa-solid fa-lightbulb" style="color:var(--gold-primary); width:14px;"></i> Creative Advertising</a></li>
                  <li><a href="<?php echo $base_path; ?>service/brand-consulting" class="mega-sub-link"><i class="fa-solid fa-comments" style="color:var(--gold-primary); width:14px;"></i> Brand Consulting</a></li>
                </ul>
              </div>

              <!-- Col 6: Allied Services & Automation -->
              <div class="mega-col-box">
                <div class="mega-col-title">
                  <i class="fa-solid fa-gears"></i>
                  <a href="<?php echo $base_path; ?>service/allied-services">Allied &amp; Automation</a>
                </div>
                <ul class="mega-sub-list">
                  <li><a href="<?php echo $base_path; ?>service/whatsapp-automation" class="mega-sub-link"><i class="fa-brands fa-whatsapp" style="color:#25d366; width:14px;"></i> WhatsApp Automation</a></li>
                  <li><a href="<?php echo $base_path; ?>service/google-my-business" class="mega-sub-link"><i class="fa-solid fa-store" style="color:var(--gold-primary); width:14px;"></i> Google My Business (GMB)</a></li>
                  <li><a href="<?php echo $base_path; ?>service/analytics-reporting" class="mega-sub-link"><i class="fa-solid fa-chart-pie" style="color:var(--gold-primary); width:14px;"></i> Analytics &amp; Reporting</a></li>
                  <li><a href="<?php echo $base_path; ?>service/online-reputation" class="mega-sub-link"><i class="fa-solid fa-star" style="color:var(--gold-primary); width:14px;"></i> Reputation Management</a></li>
                  <li><a href="<?php echo $base_path; ?>service/strategy-consulting" class="mega-sub-link"><i class="fa-solid fa-compass" style="color:var(--gold-primary); width:14px;"></i> Strategy &amp; Consulting</a></li>
                  <li><a href="<?php echo $base_path; ?>service/website-maintenance" class="mega-sub-link"><i class="fa-solid fa-screwdriver-wrench" style="color:var(--gold-primary); width:14px;"></i> Website Maintenance AMC</a></li>
                </ul>
              </div>
            </div>
          </div>
        </li>

        <!-- 2. WEBSITE & UI/UX DROPDOWN -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/web-development" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            Web &amp; UI/UX <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <a href="<?php echo $base_path; ?>service/quotation-billing-invoice-software" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-file-invoice-dollar"></i> Quotation, Billing &amp; Invoice App</a>
            <a href="<?php echo $base_path; ?>service/hospital-doctor-appointment-booking" class="standard-drop-item"><i class="fa-solid fa-user-doctor"></i> Hospital &amp; Doctor Booking App</a>
            <a href="<?php echo $base_path; ?>service/school-website-maintenance" class="standard-drop-item"><i class="fa-solid fa-graduation-cap"></i> School Website Maintenance</a>
            <a href="<?php echo $base_path; ?>service/mobile-application-development" class="standard-drop-item"><i class="fa-solid fa-mobile-screen-button"></i> Mobile Application Service</a>
            <a href="<?php echo $base_path; ?>service/website-development" class="standard-drop-item"><i class="fa-solid fa-laptop-code"></i> UI-UX Website Design</a>
            <a href="<?php echo $base_path; ?>service/wordpress-development" class="standard-drop-item"><i class="fa-brands fa-wordpress"></i> WordPress Development</a>
            <a href="<?php echo $base_path; ?>service/ecommerce-development" class="standard-drop-item"><i class="fa-solid fa-bag-shopping"></i> WooCommerce E-Commerce</a>
            <a href="<?php echo $base_path; ?>service/shopify-development" class="standard-drop-item"><i class="fa-brands fa-shopify"></i> Shopify Development</a>
            <a href="<?php echo $base_path; ?>service/custom-web-application" class="standard-drop-item"><i class="fa-solid fa-server"></i> Custom Web Applications</a>
            <a href="<?php echo $base_path; ?>service/api-integrations" class="standard-drop-item"><i class="fa-solid fa-network-wired"></i> API Integrations</a>
            <a href="<?php echo $base_path; ?>service/website-maintenance" class="standard-drop-item"><i class="fa-solid fa-screwdriver-wrench"></i> Website Maintenance AMC</a>
          </div>
        </li>

        <!-- 3. AI SEO DROPDOWN -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/ai-seo" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            AI SEO <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <a href="<?php echo $base_path; ?>service/ai-seo" class="standard-drop-item"><i class="fa-solid fa-brain"></i> AI SEO &amp; Search Overview</a>
            <a href="<?php echo $base_path; ?>service/local-seo" class="standard-drop-item"><i class="fa-solid fa-map-location-dot"></i> Local SEO &amp; Google Maps</a>
            <a href="<?php echo $base_path; ?>service/technical-seo" class="standard-drop-item"><i class="fa-solid fa-microchip"></i> Technical SEO &amp; CWV Speed</a>
            <a href="<?php echo $base_path; ?>service/seo-audit" class="standard-drop-item"><i class="fa-solid fa-magnifying-glass-chart"></i> Comprehensive SEO Audit</a>
            <a href="<?php echo $base_path; ?>service/on-page-seo" class="standard-drop-item"><i class="fa-solid fa-file-code"></i> On-Page SEO Optimization</a>
            <a href="<?php echo $base_path; ?>service/off-page-seo" class="standard-drop-item"><i class="fa-solid fa-globe"></i> Off-Page SEO &amp; PR</a>
            <a href="<?php echo $base_path; ?>service/link-building" class="standard-drop-item"><i class="fa-solid fa-link"></i> High-Authority Link Building</a>
            <a href="<?php echo $base_path; ?>service/content-writing" class="standard-drop-item"><i class="fa-solid fa-pen-nib"></i> SEO Content Writing</a>
          </div>
        </li>

        <!-- 4. PERFORMANCE ADS DROPDOWN -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/performance-marketing" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            Performance Ads <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <a href="<?php echo $base_path; ?>service/google-ads" class="standard-drop-item"><i class="fa-brands fa-google"></i> Google Ads &ndash; PPC &amp; PMax</a>
            <a href="<?php echo $base_path; ?>service/paid-social-media" class="standard-drop-item"><i class="fa-brands fa-meta"></i> Meta (FB &amp; Instagram) Ads</a>
            <a href="<?php echo $base_path; ?>service/lead-generation" class="standard-drop-item"><i class="fa-solid fa-filter-circle-dollar"></i> B2B &amp; B2C Lead Generation</a>
            <a href="<?php echo $base_path; ?>service/search-engine-marketing" class="standard-drop-item"><i class="fa-solid fa-bullseye"></i> Search Engine Marketing</a>
            <a href="<?php echo $base_path; ?>service/whatsapp-automation" class="standard-drop-item"><i class="fa-brands fa-whatsapp"></i> WhatsApp API &amp; Chatbots</a>
            <a href="<?php echo $base_path; ?>service/email-marketing" class="standard-drop-item"><i class="fa-solid fa-envelope-open-text"></i> Email Marketing Automation</a>
          </div>
        </li>

        <!-- 5. BRANDING & DESIGN DROPDOWN -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>service/branding-design" class="js-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
            Branding <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <a href="<?php echo $base_path; ?>service/brand-identity-logo" class="standard-drop-item"><i class="fa-solid fa-shield-halved"></i> Brand Identity &amp; Logo Design</a>
            <a href="<?php echo $base_path; ?>service/brand-strategy" class="standard-drop-item"><i class="fa-solid fa-chess"></i> Brand Strategy &amp; Positioning</a>
            <a href="<?php echo $base_path; ?>service/corporate-branding" class="standard-drop-item"><i class="fa-solid fa-building"></i> Corporate Branding Systems</a>
            <a href="<?php echo $base_path; ?>service/marketing-collaterals" class="standard-drop-item"><i class="fa-solid fa-folder-open"></i> Marketing Collaterals Design</a>
            <a href="<?php echo $base_path; ?>service/creative-advertising" class="standard-drop-item"><i class="fa-solid fa-lightbulb"></i> Creative Advertising</a>
            <a href="<?php echo $base_path; ?>service/brand-consulting" class="standard-drop-item"><i class="fa-solid fa-comments"></i> Brand Consulting</a>
          </div>
        </li>

        <!-- 6. BANGALORE (KARNATAKA) HUB DROPDOWN -->
        <li class="nav-dropdown">
          <a href="<?php echo $base_path; ?>bangalore" class="js-dropdown-trigger <?php echo ($active_nav === 'bangalore') ? 'active' : ''; ?>" aria-haspopup="true" aria-expanded="false" style="color: var(--gold-light) !important;">
            Bangalore <i class="fa-solid fa-chevron-down" style="font-size:9px; margin-left:2px;"></i>
          </a>
          <div class="nav-dropdown-menu-standard" role="menu">
            <a href="<?php echo $base_path; ?>bangalore" class="standard-drop-item" style="color:var(--gold-light) !important; font-weight:700 !important;"><i class="fa-solid fa-city"></i> Bangalore Hub (50 Areas)</a>
            <a href="<?php echo $base_path; ?>bangalore/services" class="standard-drop-item"><i class="fa-solid fa-layer-group"></i> Bangalore Services (30)</a>
            <a href="<?php echo $base_path; ?>bangalore/blog" class="standard-drop-item"><i class="fa-solid fa-book-open"></i> Bangalore Blogs (48)</a>
            <a href="<?php echo $base_path; ?>bangalore/contact" class="standard-drop-item"><i class="fa-solid fa-building"></i> Bangalore Office (KR Puram)</a>
            <a href="<?php echo $base_path; ?>bangalore/location/whitefield" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Whitefield &amp; ITPL</a>
            <a href="<?php echo $base_path; ?>bangalore/location/koramangala" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Koramangala &amp; HSR</a>
            <a href="<?php echo $base_path; ?>bangalore/location/electronic-city" class="standard-drop-item"><i class="fa-solid fa-location-dot"></i> Electronic City</a>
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
