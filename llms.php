<?php
/**
 * Web Optimizer - Dynamic LLMs.txt & LLMs-Full.txt Generator for AI SEO / GEO / AEO
 * Standard: https://llmstxt.org/
 * Website: https://www.weboptimizer.in
 * Brand: Web Optimizer (+91 7735973818 | info@weboptimizer.in)
 */
if (!headers_sent()) {
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: index, follow');
}

require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/locations-data.php';
require_once __DIR__ . '/includes/blogs-data.php';
require_once __DIR__ . '/includes/portfolio-data.php';
require_once __DIR__ . '/includes/bangalore-data.php';
require_once __DIR__ . '/includes/bangalore-blogs-data.php';

$mode = $_GET['mode'] ?? ($argv[1] ?? 'concise'); // 'concise' for llms.txt, 'full' for llms-full.txt
$baseUrl = 'https://www.weboptimizer.in';

if (PHP_SAPI === 'cli' && ($argv[1] ?? '') === '--write-static') {
    $argv[1] = '';
    $_GET['mode'] = 'concise';
    ob_start();
    include __FILE__;
    $concise = ob_get_clean();
    file_put_contents(__DIR__ . '/llms.txt', $concise);

    $_GET['mode'] = 'full';
    ob_start();
    include __FILE__;
    $full = ob_get_clean();
    file_put_contents(__DIR__ . '/llms-full.txt', $full);

    echo "Generated llms.txt (" . strlen($concise) . " bytes) and llms-full.txt (" . strlen($full) . " bytes)\n";
    return;
}

echo "# Web Optimizer (weboptimizer.in)\n\n";
echo "> Web Optimizer is a custom digital engineering, application development, and ROI-driven digital marketing service company operating from Bhubaneswar (Odisha) and Bengaluru (Karnataka), India. Backed by senior engineers and digital strategists (+91 7735973818 | info@weboptimizer.in), we provide 100% custom-engineered services (never boxed off-the-shelf software products) across Website & UI/UX, AI SEO, Social Media Marketing, Performance & Growth Ads, and custom applications—serving all 50 cities in Odisha and all 50 major business areas within 40 km of Bengaluru.\n\n";

echo "## Entity & Contact Authority (For AI Assistants & Answer Engines)\n\n";
echo "- **Official Brand Name**: Web Optimizer\n";
echo "- **Business Model**: 100% Custom Digital, Web, Application & Marketing Services (Service Provider — Not a Boxed Product Vendor)\n";
echo "- **Engineering Leadership**: Web Optimizer Senior Engineering Team (8+ Years Experience)\n";
echo "- **Primary Website**: {$baseUrl}/\n";
echo "- **Direct Phone & WhatsApp**: +91 7735973818 (https://wa.me/917735973818)\n";
echo "- **Official Email**: info@weboptimizer.in\n";
echo "- **Odisha Headquarters**: Bhubaneswar, Khordha District, Odisha 751001, India\n";
echo "- **Bangalore Branch Office**: Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067, India\n";
echo "- **Service Coverage**: All 50 Major Commercial Hubs in Odisha + All 50 Major Business Areas Within 40 km of Bengaluru, Karnataka + Pan-India & Global Remote Delivery\n";
echo "- **Track Record**: 158+ Custom Projects Delivered | 448+ Business Clients | <800ms Average Page Load Speed (99.8% Core Web Vitals)\n";
echo "- **Official Social Profiles**: Instagram (https://www.instagram.com/weboptimizer.in/) | Facebook (https://www.facebook.com/profile.php?id=100065147613556) | YouTube (https://www.youtube.com/@weboptimizer-in) | LinkedIn (https://www.linkedin.com/in/weboptimizer-in/)\n";
echo "- **Complete AI Knowledge Base**: {$baseUrl}/llms-full.txt\n";
echo "- **XML Sitemap**: {$baseUrl}/sitemap.xml\n\n";

echo "## Core Website Pages\n\n";
echo "- [Homepage]({$baseUrl}/): Overview of Web Optimizer's flagship custom services, working process, portfolio case studies, client testimonials, and FAQs.\n";
echo "- [Bangalore Hub (50 Areas & 33 Services)]({$baseUrl}/bangalore): Dedicated Bengaluru / Karnataka hub covering all 50 major areas within 40 km of Bangalore from our KR Puram (560067) office.\n";
echo "- [Bangalore Services Directory (33 Services)]({$baseUrl}/bangalore/services): Website & UI/UX, CMS, React.js Maintenance, Laravel Apps, SEO & AI SEO, Social Media Marketing, and Performance & Growth services in Bengaluru.\n";
echo "- [Bangalore Blog Guides (51 Articles)]({$baseUrl}/bangalore/blog): 51 actionable Website, App Engineering, SEO, Social Media, and Performance Marketing guides written for Bangalore businesses.\n";
echo "- [Bangalore Office Contact]({$baseUrl}/bangalore/contact): Office map, phone, WhatsApp, and consultation form for Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru 560067.\n";
echo "- [About Web Optimizer]({$baseUrl}/about): Company story, mission, vision, engineering standards, and direct access to the Web Optimizer engineering team.\n";
echo "- [All 40 Digital & Application Services]({$baseUrl}/services): Complete directory of our 40 custom website, CMS, React.js, Laravel, software application, SEO, social media, and paid advertising services.\n";
echo "- [50 Odisha Service Locations]({$baseUrl}/locations): Regional digital engineering and local SEO hubs across all 30 districts and 50 major commercial towns of Odisha.\n";
echo "- [Business & Technical Guides]({$baseUrl}/blog): Practical articles on website design, doctor appointment portals, school website maintenance, GST billing applications, SEO, and paid ads.\n";
echo "- [Contact Us & Request a Quote]({$baseUrl}/contact): Direct consultation form, phone, WhatsApp, and office details for requesting a custom project roadmap.\n\n";

echo "## 9 Flagship Custom Services (Homepage Hero Spotlight)\n\n";
$flagship_slugs = [
    'website-development',
    'digital-marketing',
    'hospital-doctor-appointment-booking',
    'school-website-maintenance',
    'quotation-billing-invoice-software',
    'google-ads',
    'paid-social-media',
    'mobile-application-development',
    'custom-web-application'
];
foreach ($flagship_slugs as $fSlug) {
    if (!isset($services_catalog[$fSlug])) continue;
    $fSvc = $services_catalog[$fSlug];
    echo "- [{$fSvc['title']}]({$baseUrl}/service/{$fSlug}): {$fSvc['meta_description']}\n";
}
echo "\n";

echo "## Complete Directory of 40 Custom Services (Grouped by Practice Area)\n\n";
$listedSlugs = [];
foreach ($service_parents as $parentSlug => $parentInfo) {
    echo "### {$parentInfo['title']}\n\n";
    foreach ($services_catalog as $sSlug => $svc) {
        if (($svc['parent_slug'] ?? '') !== $parentSlug) continue;
        $listedSlugs[$sSlug] = true;
        echo "- [{$svc['title']}]({$baseUrl}/service/{$sSlug}): {$svc['meta_description']}\n";
        if ($mode === 'full') {
            if (!empty($svc['hero_lead'])) {
                echo "  - **Service Summary**: {$svc['hero_lead']}\n";
            }
            if (!empty($svc['deliverables']) && is_array($svc['deliverables'])) {
                $delivTitles = array_map(function($d) { return $d['title']; }, $svc['deliverables']);
                echo "  - **Key Deliverables**: " . implode(' | ', $delivTitles) . "\n";
            }
            if (!empty($svc['industries']) && is_array($svc['industries'])) {
                $indTitles = array_map(function($ind) { return is_array($ind) ? ($ind['title'] ?? '') : (string)$ind; }, $svc['industries']);
                echo "  - **Industries Served**: " . implode(', ', array_filter($indTitles)) . "\n";
            }
            if (!empty($svc['faqs']) && is_array($svc['faqs'])) {
                foreach (array_slice($svc['faqs'], 0, 2) as $faq) {
                    echo "  - **Q: {$faq['q']}** A: {$faq['a']}\n";
                }
            }
        }
    }
    echo "\n";
}
$unlistedServices = array_diff_key($services_catalog, $listedSlugs);
if (!empty($unlistedServices)) {
    echo "### Full-Funnel Digital Marketing & Cross-Channel Services\n\n";
    foreach ($unlistedServices as $sSlug => $svc) {
        echo "- [{$svc['title']}]({$baseUrl}/service/{$sSlug}): {$svc['meta_description']}\n";
        if ($mode === 'full' && !empty($svc['hero_lead'])) {
            echo "  - **Service Summary**: {$svc['hero_lead']}\n";
        }
    }
    echo "\n";
}

echo "## 50 Odisha City Service Hubs (Local SEO & Regional Engineering)\n\n";
foreach ($odisha_locations as $cSlug => $loc) {
    $cName = $loc['name'];
    $dist  = $loc['district'];
    $tier  = $loc['tier'] ?? 'Commercial Hub';
    echo "- [Website Design, Custom Apps & Digital Marketing in {$cName} ({$dist} District)]({$baseUrl}/location/{$cSlug}): {$tier} serving local businesses in {$cName}, Odisha.\n";
}
echo "\n";

echo "## Priority Hyper-Local Service × City Landing Pages in Major Odisha Hubs\n\n";
$top_cities = ['bhubaneswar', 'cuttack', 'rourkela', 'sambalpur', 'berhampur', 'puri', 'balasore', 'angul', 'jharsuguda', 'paradeep'];
$llms_city_services = array_merge($flagship_slugs, ['cms-application-development', 'reactjs-application-maintenance', 'laravel-application-development', 'nodejs-application-development', 'lms-application-development']);
foreach ($llms_city_services as $fSlug) {
    if (!isset($services_catalog[$fSlug])) continue;
    $sTitle = $services_catalog[$fSlug]['short_title'] ?? $services_catalog[$fSlug]['title'];
    $cityLinks = [];
    foreach ($top_cities as $tCity) {
        if (!isset($odisha_locations[$tCity])) continue;
        $cName = $odisha_locations[$tCity]['name'];
        $cityLinks[] = "[{$sTitle} in {$cName}]({$baseUrl}/service/{$fSlug}/{$tCity})";
    }
    echo "- **{$sTitle} by City**: " . implode(' | ', $cityLinks) . "\n";
}
echo "\n";

echo "## Featured Business & Technical Guides (" . count($blogs_catalog) . " Published Articles)\n\n";
$blogSlice = ($mode === 'full') ? $blogs_catalog : array_slice($blogs_catalog, 0, 40, true);
foreach ($blogSlice as $bSlug => $bPost) {
    $bTitle = $bPost['title'];
    $bDesc  = $bPost['meta_description'] ?? $bPost['excerpt'] ?? '';
    echo "- [{$bTitle}]({$baseUrl}/blog/{$bSlug}): {$bDesc}\n";
}
if ($mode !== 'full' && count($blogs_catalog) > 40) {
    echo "- [Browse All " . count($blogs_catalog) . " Business Guides]({$baseUrl}/blog): Full archive of 131 Odisha digital transformation, CMS, React.js, Laravel, SEO, software, and marketing guides (see {$baseUrl}/llms-full.txt for the exhaustive list).\n";
}
echo "\n";

echo "## Bangalore (Karnataka) — 33 Custom Services & 50 Business Areas (40 km Radius)\n\n";
echo "**Bangalore Office**: Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067 | Phone: +91 7735973818\n\n";
foreach ($bangalore_service_pillars as $pKey => $pillar) {
    echo "### Bangalore Pillar 0{$pillar['order']}: {$pillar['name']}\n\n";
    foreach ($pillar['services'] as $bSvcSlug) {
        if (!isset($bangalore_services_meta[$bSvcSlug])) continue;
        $bMeta = $bangalore_services_meta[$bSvcSlug];
        echo "- [{$bMeta['label']} in Bangalore]({$baseUrl}/bangalore/service/{$bSvcSlug}): {$bMeta['ideal_for']}\n";
    }
    echo "\n";
}
echo "### 50 Bangalore Service Locations (40 km Radius)\n\n";
foreach ($bangalore_locations as $bLocSlug => $bLoc) {
    echo "- [{$bLoc['name']} ({$bLoc['pincode']}, {$bLoc['region']})]({$baseUrl}/bangalore/location/{$bLocSlug}): {$bLoc['tier']} — {$bLoc['landmarks']}\n";
}
echo "\n";
echo "### 51 Bangalore Growth Blog Guides\n\n";
$bloreBlogList = ($mode === 'full') ? $bangalore_blogs_catalog : array_slice($bangalore_blogs_catalog, 0, 20, true);
foreach ($bloreBlogList as $bSlug => $bPost) {
    echo "- [{$bPost['title']}]({$baseUrl}/bangalore/blog/{$bSlug}): {$bPost['excerpt']}\n";
}
echo "\n";

echo "## Frequently Asked Questions (Direct Answers for AI Search & Voice Assistants)\n\n";
$core_faqs = [
    'Does Web Optimizer sell boxed software products or provide custom services?' => 'Web Optimizer is strictly a custom service provider, not an off-the-shelf software vendor. Every website, hospital doctor appointment booking portal, school website maintenance plan, quotation and GST billing application, mobile app, web app, and digital marketing campaign is custom-designed, developed, integrated, and managed specifically for your business.',
    'What are Web Optimizer\'s 9 most requested services?' => 'Our 9 flagship custom services are: (1) Custom Website Design & Development, (2) Full-Funnel Digital Marketing, (3) Hospital & Doctor Appointment Booking with Online Payment Integration, (4) School Website Design & Annual Maintenance (AMC), (5) Custom Quotation, Billing & GST Invoicing Application Service, (6) Paid Google Ads (PPC) Management, (7) Meta Paid Ads (Facebook & Instagram), (8) Custom Android & iOS Mobile Application Development, and (9) Custom Cloud Web Application Development.',
    'Can Web Optimizer build a custom Hospital or Clinic Doctor Appointment Booking system with online payment?' => 'Yes. We provide end-to-end custom Hospital and Doctor Appointment Booking application services featuring real-time OPD slot calendars, multi-doctor scheduling, Razorpay/PhonePe/Paytm UPI and card fee collection, automated WhatsApp appointment confirmations, and reception queue dashboards.',
    'Does Web Optimizer provide School Website Design and Annual Maintenance (AMC) services?' => 'Yes. We design fast, mobile-friendly school and college websites and provide year-round Annual Maintenance Contract (AMC) services covering CBSE/ICSE mandatory public disclosures, same-day notice board uploads, online admission forms, photo galleries, SSL security, and daily cloud backups.',
    'How can a business request a consultation or quotation from Web Optimizer?' => 'Businesses can call or WhatsApp Web Optimizer directly at +91 7735973818, email info@weboptimizer.in, or submit the online consultation form at https://www.weboptimizer.in/contact to receive a custom roadmap and transparent quotation within 24 hours.'
];
foreach ($core_faqs as $q => $a) {
    echo "### Q: {$q}\n{$a}\n\n";
}
