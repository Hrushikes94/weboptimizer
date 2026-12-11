<?php
/**
 * Web Optimizer - Enterprise Malware/Injection WAF, Content/Image DRM Protection,
 * and Unified SEO + GEO (Generative & Geo-Targeting) + AEO (Answer Engine Optimization) Engine
 * https://www.weboptimizer.in | Brand: Web Optimizer (+91 7735973818)
 */

if (!defined('WEBOPTIMIZER_SECURITY_SEO_LOADED')) {
    define('WEBOPTIMIZER_SECURITY_SEO_LOADED', true);

    // =========================================================================
    // 1. RUNTIME MALWARE, XSS, SQLi & PATH TRAVERSAL FIREWALL (WAF)
    // =========================================================================
    if (!headers_sent()) {
        @header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(self), microphone=(), camera=(), payment=(), usb=()');
        header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
    }

    /**
     * Deeply inspect incoming strings for malware/injection signatures
     */
    function weboptimizer_is_malicious_payload($val) {
        if (is_array($val)) {
            foreach ($val as $sub) {
                if (weboptimizer_is_malicious_payload($sub)) return true;
            }
            return false;
        }
        if (!is_string($val) || $val === '') return false;

        $decoded = rawurldecode($val);
        $patterns = [
            '/<\s*script\b/i',
            '/javascript\s*:/i',
            '/vbscript\s*:/i',
            '/data\s*:\s*text\/html/i',
            '/on(load|error|click|mouseover|focus|blur|submit|change|keyup|keydown)\s*=/i',
            '/<\s*(iframe|object|embed|applet|meta|link|style|base)\b/i',
            '/\bunion\s+(all\s+)?select\b/i',
            '/\bselect\b.*\bfrom\b.*\binformation_schema\b/i',
            '/\b(sleep|benchmark|load_file|into\s+outfile|into\s+dumpfile)\s*\(/i',
            '/\b(base64_decode|eval|gzinflate|str_rot13|shell_exec|passthru|system|proc_open|popen)\s*\(/i',
            '/(?:\.\.\/|\.\.\\\\){2,}/',
            '/(?:etc\/passwd|etc\/shadow|boot\.ini|win\.ini|php:\/\/input|php:\/\/filter|expect:\/\/)/i',
            '/document\s*\.\s*(cookie|write|location)/i',
            '/\bGLOBALS\b|\b_REQUEST\b/i'
        ];

        foreach ($patterns as $regex) {
            if (preg_match($regex, $val) || preg_match($regex, $decoded)) {
                return true;
            }
        }
        return false;
    }

    // Run WAF check on Query String, GET, POST, and COOKIE
    $waf_sources = [
        $_SERVER['QUERY_STRING'] ?? '',
        $_GET ?? [],
        $_POST ?? [],
        $_COOKIE ?? []
    ];
    foreach ($waf_sources as $src) {
        if (weboptimizer_is_malicious_payload($src)) {
            if (!headers_sent()) {
                header('HTTP/1.1 403 Forbidden');
                header('Content-Type: text/plain; charset=UTF-8');
            }
            exit('403 Forbidden: Malicious payload blocked by Web Optimizer Security Shield.');
        }
    }

    // Strictly sanitize routing GET parameters
    foreach (['slug', 'service', 'city'] as $route_param) {
        if (isset($_GET[$route_param])) {
            $_GET[$route_param] = preg_replace('/[^a-z0-9\-]/i', '', strtolower((string)$_GET[$route_param]));
        }
    }

    // Stateless HMAC CSRF Token for Contact & Proposal Forms
    $wo_csrf_secret = 'WO_SHIELD_2026_WEBOPTIMIZER_' . date('Y-m');
    $wo_csrf_token = hash_hmac('sha256', 'weboptimizer_form_guard', $wo_csrf_secret);

    // =========================================================================
    // 2. ODISHA GEO COORDINATES LOOKUP (FOR GEO META & LOCALBUSINESS SCHEMA)
    // =========================================================================
    function weboptimizer_get_city_coords($city_slug) {
        $coords = [
            'bhubaneswar'   => ['lat' => '20.2961', 'lng' => '85.8245'],
            'cuttack'       => ['lat' => '20.4625', 'lng' => '85.8830'],
            'rourkela'      => ['lat' => '22.2604', 'lng' => '84.8536'],
            'berhampur'     => ['lat' => '19.3150', 'lng' => '84.7941'],
            'sambalpur'     => ['lat' => '21.4669', 'lng' => '83.9812'],
            'puri'          => ['lat' => '19.8135', 'lng' => '85.8312'],
            'balasore'      => ['lat' => '21.4934', 'lng' => '86.9135'],
            'bhadrak'       => ['lat' => '21.0574', 'lng' => '86.4963'],
            'baripada'      => ['lat' => '21.9320', 'lng' => '86.7515'],
            'jharsuguda'    => ['lat' => '21.8554', 'lng' => '84.0062'],
            'angul'         => ['lat' => '20.8409', 'lng' => '85.1016'],
            'dhenkanal'     => ['lat' => '20.6593', 'lng' => '85.5960'],
            'paradeep'      => ['lat' => '20.3166', 'lng' => '86.6114'],
            'jajpur'        => ['lat' => '20.8378', 'lng' => '86.3377'],
            'kendrapara'    => ['lat' => '20.5015', 'lng' => '86.4186'],
            'khordha'       => ['lat' => '20.1864', 'lng' => '85.6223'],
            'jatni'         => ['lat' => '20.1598', 'lng' => '85.7074'],
            'konark'        => ['lat' => '19.8876', 'lng' => '86.0945'],
            'nayagarh'      => ['lat' => '20.1287', 'lng' => '85.0984'],
            'jagatsinghpur' => ['lat' => '20.2547', 'lng' => '86.1706'],
            'keonjhar'      => ['lat' => '21.6289', 'lng' => '85.5817'],
            'barbil'        => ['lat' => '22.1167', 'lng' => '85.3833'],
            'joda'          => ['lat' => '22.0197', 'lng' => '85.4242'],
            'talcher'       => ['lat' => '20.9501', 'lng' => '85.2168'],
            'bargarh'       => ['lat' => '21.3347', 'lng' => '83.6190'],
            'balangir'      => ['lat' => '20.7011', 'lng' => '83.4846'],
            'kalahandi'     => ['lat' => '19.9137', 'lng' => '83.1649'],
            'rayagada'      => ['lat' => '19.1712', 'lng' => '83.4162'],
            'koraput'       => ['lat' => '18.8135', 'lng' => '82.7123'],
            'jeypore'       => ['lat' => '18.8562', 'lng' => '82.5716'],
            'bhawanipatna'  => ['lat' => '19.9074', 'lng' => '83.1649'],
            'phulbani'      => ['lat' => '20.4794', 'lng' => '84.2336'],
            'sonepur'       => ['lat' => '20.8333', 'lng' => '83.9167'],
            'nuapada'       => ['lat' => '20.8054', 'lng' => '82.5364'],
            'malkangiri'    => ['lat' => '18.3436', 'lng' => '81.8825'],
            'nabarangpur'   => ['lat' => '19.2311', 'lng' => '82.5483'],
            'deogarh'       => ['lat' => '21.5370', 'lng' => '84.7338'],
            'sundargarh'    => ['lat' => '22.1167', 'lng' => '84.0306'],
            'boudh'         => ['lat' => '20.8359', 'lng' => '84.3248'],
            'ganjam'        => ['lat' => '19.3833', 'lng' => '85.0500'],
            'gajapati'      => ['lat' => '18.7817', 'lng' => '84.0942'],
            'kandhamal'     => ['lat' => '20.4794', 'lng' => '84.2336'],
            'mayurbhanj'    => ['lat' => '21.9320', 'lng' => '86.7515'],
            'soro'          => ['lat' => '21.2881', 'lng' => '86.6889'],
            'chhatrapur'    => ['lat' => '19.3547', 'lng' => '84.9866'],
            'aska'          => ['lat' => '19.6119', 'lng' => '84.6596'],
            'hinjilicut'    => ['lat' => '19.4744', 'lng' => '84.7492'],
            'gopalpur'      => ['lat' => '19.2647', 'lng' => '84.9052'],
            'pipili'        => ['lat' => '20.1125', 'lng' => '85.8333'],
            'athagarh'      => ['lat' => '20.5261', 'lng' => '85.6226'],
            'banki'         => ['lat' => '20.3811', 'lng' => '85.5317'],
            'anandapur'     => ['lat' => '21.2156', 'lng' => '86.1182']
        ];
        return $coords[$city_slug] ?? ['lat' => '20.2961', 'lng' => '85.8245'];
    }

    /**
     * Normalize date strings (e.g. "October 2026" or "2026-10-15") to ISO 8601 YYYY-MM-DD for Schema.org
     */
    function weboptimizer_normalize_iso_date($raw_date) {
        $raw = trim((string)$raw_date);
        if ($raw === '') {
            return date('Y-m-d');
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $raw)) {
            return substr($raw, 0, 10);
        }
        if (preg_match('/^[A-Za-z]+\s+\d{4}$/', $raw)) {
            $ts = strtotime('15 ' . $raw);
            if ($ts !== false) {
                return date('Y-m-d', $ts);
            }
        }
        $ts = strtotime($raw);
        return $ts !== false ? date('Y-m-d', $ts) : date('Y-m-d');
    }

    // =========================================================================
    // 3. UNIFIED SEO, GEO & AEO HEAD METADATA + JSON-LD SCHEMA GENERATOR
    // =========================================================================
    function weboptimizer_render_seo_geo_aeo_head($ctx) {
        $page_title    = $ctx['page_title'] ?? 'Web Optimizer | Premier Website Design & Digital Engineering Company';
        $meta_desc     = $ctx['meta_desc'] ?? "Web Optimizer is Bhubaneswar's premier website design, custom WordPress, Custom Quotation & GST Billing Software, and AI SEO agency across all 50 Odisha cities.";
        $canonical_url = $ctx['canonical_url'] ?? 'https://www.weboptimizer.in/';
        $active_nav    = $ctx['active_nav'] ?? 'home';
        $service       = $ctx['service'] ?? null;
        $loc           = $ctx['loc'] ?? null;
        $post          = $ctx['post'] ?? null;
        $slug          = $ctx['slug'] ?? '';
        $service_slug  = $ctx['service_slug'] ?? '';
        $city_slug     = $ctx['city_slug'] ?? 'bhubaneswar';
        $is_bangalore  = (($ctx['region_state'] ?? '') === 'karnataka') || (strpos($canonical_url, '/bangalore') !== false);

        // Determine GEO context (Odisha vs Bangalore / Karnataka)
        if ($is_bangalore) {
            $city_name       = $loc['name'] ?? 'Bengaluru';
            $district        = $loc['district'] ?? 'Bengaluru Urban';
            $region          = $loc['region'] ?? 'Bengaluru Metropolitan Area';
            $coords          = [
                'lat' => !empty($loc['lat']) ? (string)$loc['lat'] : '13.0098',
                'lng' => !empty($loc['lng']) ? (string)$loc['lng'] : '77.7075'
            ];
            $geo_region_code = 'IN-KA';
            $geo_placename   = "{$city_name}, Bengaluru, Karnataka, India";
            $state_label     = 'Karnataka';
            $postal_code     = !empty($loc['pincode']) ? (string)$loc['pincode'] : '560067';
            $street_addr     = 'Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram';
            $entity_auth     = 'Web Optimizer Bangalore | Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067 | Phone: +91 7735973818 | 100% Custom Services';
        } else {
            $city_name       = $loc['name'] ?? 'Bhubaneswar';
            $district        = $loc['district'] ?? 'Khordha';
            $region          = $loc['region'] ?? 'Coastal Odisha';
            $coords          = weboptimizer_get_city_coords($loc['slug'] ?? $city_slug ?: 'bhubaneswar');
            $geo_region_code = 'IN-OR';
            $geo_placename   = "{$city_name}, {$district}, Odisha, India";
            $state_label     = 'Odisha';
            $postal_code     = '751001';
            $street_addr     = 'Bhubaneswar, Odisha';
            $entity_auth     = 'Web Optimizer | Official Digital Engineering & Growth Agency | Phone: +91 7735973818 | Bhubaneswar, Odisha, India | 100% Custom Services';
        }

        // Determine Dynamic OG / Twitter Banner Image
        if ($is_bangalore) {
            $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-bangalore.webp';
            if ($post && !empty($post['image'])) {
                $og_image = 'https://www.weboptimizer.in/' . ltrim($post['image'], '/');
            }
        } else {
            $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-home.webp';
            if ($post && !empty($post['image'])) {
                $og_image = 'https://www.weboptimizer.in/' . ltrim($post['image'], '/');
            } elseif ($service && !empty($service['slug'])) {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/services/banner-' . $service['slug'] . '.webp';
            } elseif ($loc && !empty($loc['slug'])) {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/locations/banner-' . $loc['slug'] . '.webp';
            } elseif ($active_nav === 'services') {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-services.webp';
            } elseif ($active_nav === 'locations') {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-locations.webp';
            } elseif ($active_nav === 'blog') {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-blog.webp';
            } elseif ($active_nav === 'contact') {
                $og_image = 'https://www.weboptimizer.in/assets/images/banners/banner-contact.webp';
            }
        }

        // Dynamic, 100% Unique Page-Specific SEO + GEO + AEO Keywords
        if ($is_bangalore) {
            $kw_parts = [];
            if ($service && $loc) {
                $lbl = $service['blore_label'] ?? $service['title'];
                $kw_parts[] = $lbl . ' in ' . $city_name . ', Bangalore';
                $kw_parts[] = 'Best ' . $lbl . ' Company in ' . $city_name . ' Bengaluru ' . $postal_code;
                $kw_parts[] = $lbl . ' Agency Near ' . $city_name . ' Karnataka';
            } elseif ($service) {
                $lbl = $service['blore_label'] ?? $service['title'];
                $kw_parts[] = $lbl . ' in Bangalore';
                $kw_parts[] = 'Best ' . $lbl . ' Agency Bengaluru Karnataka';
                $kw_parts[] = 'Custom ' . $lbl . ' Services KR Puram Bangalore';
            } elseif ($loc) {
                $kw_parts[] = 'Website Design & Digital Marketing in ' . $city_name . ', Bangalore';
                $kw_parts[] = 'AI SEO & Web Development Agency ' . $city_name . ' Bengaluru ' . $postal_code;
                $kw_parts[] = 'Best Digital Agency Near ' . $city_name . ' Bangalore';
            } elseif ($post) {
                if (!empty($post['keyword'])) $kw_parts[] = $post['keyword'];
                $kw_parts[] = $post['title'];
                $kw_parts[] = ($post['category'] ?? 'Bangalore Digital Guide') . ' Bengaluru';
            } elseif (strpos($canonical_url, '/bangalore/services') !== false) {
                $kw_parts[] = 'All 30 Digital Marketing & Web Services in Bangalore';
                $kw_parts[] = 'Web Optimizer Bangalore Services Directory Bengaluru';
                $kw_parts[] = 'Website UI/UX, AI SEO, Social Media & PPC Agency Bangalore';
            } elseif (strpos($canonical_url, '/bangalore/blog') !== false) {
                $kw_parts[] = 'Bangalore Digital Marketing & Website Design Blog Guides';
                $kw_parts[] = '48 Bengaluru SEO, Paid Ads & Growth Playbooks';
                $kw_parts[] = 'Web Optimizer Bangalore Business Resources';
            } elseif (strpos($canonical_url, '/bangalore/contact') !== false) {
                $kw_parts[] = 'Contact Web Optimizer Bangalore Office KR Puram 560067';
                $kw_parts[] = 'Website & SEO Consultation Bengaluru +91 7735973818';
                $kw_parts[] = 'Kodigehalli Krishnarajapuram Digital Agency Phone & Address';
            } else {
                $kw_parts[] = 'Web Optimizer Bangalore Hub — 50 Bengaluru Areas';
                $kw_parts[] = 'Website Design & AI SEO Company in Bengaluru Karnataka';
                $kw_parts[] = 'KR Puram Digital Engineering & Performance Marketing Agency';
            }
            if ($service && !empty($service['blore_keywords']) && is_array($service['blore_keywords'])) {
                foreach ($service['blore_keywords'] as $bk) {
                    $kw_parts[] = $bk;
                }
            }
            $kw_parts[] = 'Web Optimizer Bangalore';
            $kw_parts[] = 'WordPress & Shopify Developers Bengaluru 560067';
        } else {
            $kw_parts = [];
            if ($service && $loc) {
                $kw_parts[] = $service['title'] . ' in ' . $city_name . ', Odisha';
                $kw_parts[] = 'Best ' . ($service['short_title'] ?? $service['title']) . ' Agency in ' . $city_name . ' (' . $district . ')';
                $kw_parts[] = 'Custom ' . ($service['short_title'] ?? $service['title']) . ' ' . $city_name . ' Web Optimizer';
            } elseif ($service) {
                $kw_parts[] = $service['title'] . ' in Odisha';
                $kw_parts[] = 'Best ' . ($service['short_title'] ?? $service['title']) . ' Company Bhubaneswar Odisha';
                $kw_parts[] = 'Custom ' . ($service['short_title'] ?? $service['title']) . ' Services India';
                if (!empty($service['primary_keyword'])) {
                    array_unshift($kw_parts, $service['primary_keyword']);
                }
                if (!empty($service['secondary_keywords']) && is_array($service['secondary_keywords'])) {
                    foreach (array_slice($service['secondary_keywords'], 0, 5) as $sk) {
                        $kw_parts[] = $sk;
                    }
                }
            } elseif ($loc) {
                $kw_parts[] = 'Website Design & Digital Marketing Agency in ' . $city_name . ', Odisha';
                $kw_parts[] = 'Custom GST Billing Software & AI SEO in ' . $city_name . ' (' . $district . ' District)';
                $kw_parts[] = 'Google Maps & Local SEO Services ' . $city_name;
            } elseif ($post) {
                $kw_parts[] = $post['title'];
                $kw_parts[] = ($post['category'] ?? 'Business Guide') . ' Odisha';
                $kw_parts[] = 'Web Optimizer Business Guide ' . ($post['category'] ?? 'Digital Growth');
            } elseif ($active_nav === 'about') {
                $kw_parts[] = 'About Web Optimizer Bhubaneswar & Bangalore';
                $kw_parts[] = 'Custom Web Engineering & Digital Marketing Agency Since 2017';
                $kw_parts[] = '158+ Projects Delivered Web Optimizer Team';
            } elseif ($active_nav === 'services') {
                $kw_parts[] = 'All 40 Custom Digital Marketing & Web Engineering Services';
                $kw_parts[] = 'Website Design, Mobile Apps, GST Billing, AI SEO & PPC Directory';
                $kw_parts[] = 'Web Optimizer Complete Services Catalog Odisha';
            } elseif ($active_nav === 'locations') {
                $kw_parts[] = '50 Odisha Service Locations — All 30 Districts';
                $kw_parts[] = 'Bhubaneswar, Cuttack, Rourkela, Sambalpur, Berhampur & Puri Web Agency';
                $kw_parts[] = 'Odisha Regional Local SEO & Web Design Hubs';
            } elseif ($active_nav === 'blog') {
                $kw_parts[] = '131 Odisha Business & Technical Digital Growth Guides';
                $kw_parts[] = 'Website Design, SEO, GST Billing & Paid Ads Blog Odisha';
                $kw_parts[] = 'Web Optimizer Knowledge Hub';
            } elseif ($active_nav === 'contact') {
                $kw_parts[] = 'Contact Web Optimizer Bhubaneswar & Bangalore';
                $kw_parts[] = 'Request Free Website Design & Digital Marketing Quotation';
                $kw_parts[] = 'Web Optimizer Phone +91 7735973818 & WhatsApp Consultation';
            } else {
                $kw_parts[] = 'Web Optimizer — Website Design, Custom Software & AI SEO Company';
                $kw_parts[] = 'Custom Quotation Billing GST Invoice Software Odisha';
                $kw_parts[] = 'Hospital Appointment Booking & School Website AMC Services';
            }
            $kw_parts[] = 'Web Optimizer';
            $kw_parts[] = $district . ' Digital Engineering';
        }
        $meta_keywords = implode(', ', array_unique(array_filter($kw_parts)));

        // Build BreadcrumbList Items
        $breadcrumbs = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => 'https://www.weboptimizer.in/'
            ]
        ];
        if ($is_bangalore) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bangalore', 'item' => 'https://www.weboptimizer.in/bangalore'];
            if ($service && $loc) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Services', 'item' => 'https://www.weboptimizer.in/bangalore/services'];
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $service['blore_label'] ?? $service['short_title'] ?? $service['title'], 'item' => 'https://www.weboptimizer.in/bangalore/service/' . $service['slug']];
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 5, 'name' => $city_name . ', Bengaluru', 'item' => $canonical_url];
            } elseif ($service) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Services', 'item' => 'https://www.weboptimizer.in/bangalore/services'];
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $service['blore_label'] ?? $service['title'], 'item' => $canonical_url];
            } elseif ($loc) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $city_name . ', Bengaluru', 'item' => $canonical_url];
            } elseif ($post) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Blog', 'item' => 'https://www.weboptimizer.in/bangalore/blog'];
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $post['title'], 'item' => $canonical_url];
            } elseif (strpos($canonical_url, '/bangalore/services') !== false) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Services', 'item' => $canonical_url];
            } elseif (strpos($canonical_url, '/bangalore/blog') !== false) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Blog Guides', 'item' => $canonical_url];
            } elseif (strpos($canonical_url, '/bangalore/contact') !== false) {
                $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => 'Bangalore Office Contact', 'item' => $canonical_url];
            }
        } elseif ($service && $loc) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://www.weboptimizer.in/services'];
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $service['short_title'] ?? $service['title'], 'item' => 'https://www.weboptimizer.in/service/' . $service['slug']];
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $city_name . ', Odisha', 'item' => $canonical_url];
        } elseif ($service) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://www.weboptimizer.in/services'];
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title'], 'item' => $canonical_url];
        } elseif ($loc) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Odisha Locations', 'item' => 'https://www.weboptimizer.in/locations'];
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $city_name . ' (' . $district . ')', 'item' => $canonical_url];
        } elseif ($post) {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Business Guides', 'item' => 'https://www.weboptimizer.in/blog'];
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $canonical_url];
        } elseif ($active_nav === 'services') {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'All Services', 'item' => $canonical_url];
        } elseif ($active_nav === 'locations') {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'All 50 Odisha Service Locations', 'item' => $canonical_url];
        } elseif ($active_nav === 'blog') {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Business Guides', 'item' => $canonical_url];
        } elseif ($active_nav === 'contact') {
            $breadcrumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact Us', 'item' => $canonical_url];
        }

        // Build AEO FAQPage Entities for Every Page (1:1 parity with visible page FAQs)
        $faq_entities = [];
        if (!empty($ctx['page_faqs']) && is_array($ctx['page_faqs'])) {
            foreach ($ctx['page_faqs'] as $f) {
                $q = trim((string)($f['q'] ?? ''));
                $a = trim((string)($f['a'] ?? ''));
                if ($q !== '' && $a !== '') {
                    $faq_entities[] = [
                        '@type' => 'Question',
                        'name' => $q,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]
                    ];
                }
            }
        } elseif ($is_bangalore && $post && !empty($post['faqs']) && is_array($post['faqs'])) {
            foreach ($post['faqs'] as $f) {
                if (!empty($f['q']) && !empty($f['a'])) {
                    $faq_entities[] = [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]
                    ];
                }
            }
        } elseif ($is_bangalore && $service) {
            $svc_lbl = $service['blore_label'] ?? $service['title'];
            $area_lbl = $loc ? ($city_name . ', Bangalore') : 'Bengaluru, Karnataka';
            $faq_entities = [
                [
                    '@type' => 'Question',
                    'name' => "Which is the best {$svc_lbl} company in {$area_lbl}?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Web Optimizer delivers custom {$svc_lbl} in {$area_lbl} from our Bangalore office at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru 560067. Call or WhatsApp +91 7735973818 for a tailored proposal."
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => "Where is Web Optimizer's Bangalore office located?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Our Bangalore office is located at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram (KR Puram), Bengaluru, Karnataka 560067, serving all 50 major business areas within a 40 km radius of Bengaluru.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => "How much does {$svc_lbl} cost in {$area_lbl}?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Every engagement is 100% custom-scoped based on your deliverables, target audience, and growth timeline—with transparent milestone billing, full ownership, and zero hidden lock-in. Request a free quote via /bangalore/contact or +91 7735973818."
                    ]
                ]
            ];
        } elseif ($is_bangalore) {
            $faq_entities = [
                [
                    '@type' => 'Question',
                    'name' => "What digital services does Web Optimizer provide in {$city_name}, Bangalore?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Web Optimizer provides 30 specialized custom services across 4 main pillars in {$city_name} and all 50 Bangalore areas (40 km radius): (1) Website & UI/UX Engineering (WordPress, Shopify, E-Commerce, Custom Web Apps, API Integrations, Maintenance), (2) SEO & AI SEO (Local SEO, Technical SEO, Audits, Link Building, Content Writing), (3) Social Media Marketing (Facebook, Instagram, LinkedIn, YouTube, Influencers), and (4) Performance & Growth Marketing (Google Ads PPC, Paid Social, Lead Gen, SEM, Affiliate & Email Marketing)."
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Where is Web Optimizer located in Bengaluru?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Visit or consult our Bangalore office at Ground Floor, Lemon Leaf Layout, 1st Main Rd, Kodigehalli, Krishnarajapuram, Bengaluru, Karnataka 560067, or call/WhatsApp +91 7735973818.'
                    ]
                ]
            ];
        } elseif ($service && !empty($service['faqs']) && is_array($service['faqs'])) {
            foreach ($service['faqs'] as $f) {
                $q = $f['q'] ?? '';
                $a = $f['a'] ?? '';
                if ($loc && $q !== '') {
                    $q = rtrim($q, '?') . ' in ' . $city_name . '?';
                }
                if ($q && $a) {
                    $faq_entities[] = [
                        '@type' => 'Question',
                        'name' => $q,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]
                    ];
                }
            }
        } elseif ($loc) {
            $faq_entities = [
                [
                    '@type' => 'Question',
                    'name' => "Which is the best website design and digital marketing agency in {$city_name}, Odisha?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Web Optimizer (+91 7735973818) provides enterprise website design, Custom Quotation & GST Billing Software, AI SEO, Google Maps optimization, and high-ROI paid advertising in {$city_name} ({$district} District) with 158+ verified deployments."
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => "Does Web Optimizer provide Custom Quotation, Billing & GST Invoice Software in {$city_name}?",
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => "Yes. Web Optimizer builds bespoke cloud and desktop Quotation, GST Billing, POS, Barcode, Inventory, and automated WhatsApp PDF Invoice software tailored for manufacturers, traders, hospitals, and retailers in {$city_name}, Odisha."
                    ]
                ]
            ];
        } elseif ($post) {
            if (!empty($post['faqs']) && is_array($post['faqs'])) {
                foreach ($post['faqs'] as $f) {
                    if (!empty($f['q']) && !empty($f['a'])) {
                        $faq_entities[] = [
                            '@type' => 'Question',
                            'name' => $f['q'],
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]
                        ];
                    }
                }
            } else {
                $faq_entities = [
                    [
                        '@type' => 'Question',
                        'name' => $post['title'] . ' — What is the key takeaway for Odisha businesses?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $post['takeaway'] ?? $post['excerpt'] ?? $meta_desc
                        ]
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How can I consult Web Optimizer for implementing this in Odisha?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Call or WhatsApp the Web Optimizer team directly at +91 7735973818 or email info@weboptimizer.in for a bespoke architecture roadmap within 2 hours.'
                        ]
                    ]
                ];
            }
        } else {
            $faq_entities = [
                [
                    '@type' => 'Question',
                    'name' => 'What services does Web Optimizer provide in Bhubaneswar, Odisha and Bengaluru, Karnataka?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Web Optimizer delivers custom website design & UI/UX, WordPress, Shopify, E-Commerce, Custom Web & Mobile Applications, Quotation & GST Billing Apps, AI SEO, Local SEO, Social Media Marketing, and Google & Meta Performance Marketing across all 50 cities in Odisha and all 50 areas within 40 km of Bengaluru.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How do I request a custom website, billing software, or digital marketing proposal?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'You can submit an inquiry directly through our website proposal form, call +91 7735973818, or chat on WhatsApp for a direct consultation with Web Optimizer.'
                    ]
                ]
            ];
        }

        // Build Complete @graph JSON-LD (SEO + GEO + AEO)
        $org_id = $is_bangalore ? 'https://www.weboptimizer.in/bangalore#organization' : 'https://www.weboptimizer.in/#organization';
        $graph = [
            [
                '@type' => ['ProfessionalService', 'LocalBusiness', 'SoftwareCompany'],
                '@id' => $org_id,
                'name' => $is_bangalore ? 'Web Optimizer — Bangalore' : 'Web Optimizer',
                'alternateName' => $is_bangalore
                    ? 'Web Optimizer Website Design, AI SEO & Digital Marketing Agency Bengaluru'
                    : 'Web Optimizer Digital Engineering & Software Agency Odisha',
                'url' => $is_bangalore ? 'https://www.weboptimizer.in/bangalore' : 'https://www.weboptimizer.in/',
                'logo' => 'https://www.weboptimizer.in/assets/images/weboptimizer-logo.webp',
                'image' => $og_image,
                'description' => $meta_desc,
                'telephone' => '+91 7735973818',
                'email' => 'info@weboptimizer.in',
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => '+91-7735973818',
                        'email' => 'info@weboptimizer.in',
                        'contactType' => 'customer service',
                        'areaServed' => 'IN',
                        'availableLanguage' => ['English', 'Hindi', 'Odia', 'Kannada']
                    ]
                ],
                'priceRange' => '$$',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $street_addr,
                    'addressLocality' => $is_bangalore ? 'Bengaluru' : $city_name,
                    'addressRegion' => $state_label,
                    'postalCode' => $postal_code,
                    'addressCountry' => 'IN'
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $coords['lat'],
                    'longitude' => $coords['lng']
                ],
                'openingHoursSpecification' => [
                    [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '08:00',
                        'closes' => '22:00'
                    ]
                ],
                'aggregateRating' => [
                    '@type' => 'AggregateRating',
                    'ratingValue' => '4.9',
                    'bestRating' => '5',
                    'ratingCount' => '158',
                    'reviewCount' => '158'
                ],
                'brand' => [
                    '@type' => 'Brand',
                    'name' => 'Web Optimizer',
                    'url' => 'https://www.weboptimizer.in/'
                ],
                'sameAs' => [
                    'https://www.instagram.com/weboptimizer.in/',
                    'https://www.facebook.com/profile.php?id=100065147613556',
                    'https://www.youtube.com/@weboptimizer-in',
                    'https://www.linkedin.com/in/weboptimizer-in/'
                ],
                'areaServed' => $is_bangalore
                    ? ['@type' => 'City', 'name' => 'Bengaluru, Karnataka, India']
                    : ['@type' => 'State', 'name' => 'Odisha, India'],
                'knowsAbout' => $is_bangalore ? [
                    'Website – UI/UX & Custom Web Application Development in Bangalore',
                    'WordPress, E-Commerce & Shopify Website Development in Bengaluru',
                    'API Integrations & Website Maintenance AMC Service',
                    'AI SEO, Local SEO, Technical SEO, SEO Audit, On-Page, Off-Page & Link Building in Bangalore',
                    'Social Media Marketing (Facebook, Instagram, LinkedIn, YouTube & Influencer Marketing)',
                    'Performance Marketing, Google Ads PPC, Paid Social Media, Lead Generation, SEM, Content, Affiliate & Email Marketing'
                ] : [
                    'Custom Website Design & UI/UX Engineering Service',
                    'Full-Funnel Digital Marketing Service',
                    'Hospital & Doctor Appointment Booking with Online Payment Service',
                    'School Website Design & Annual Maintenance (AMC) Service',
                    'Custom Quotation, Billing & GST Invoice Application Service',
                    'Paid Google Ads (PPC) Management Service',
                    'Meta Paid Ads (Facebook & Instagram) Service',
                    'Custom Android & iOS Mobile Application Development Service',
                    'Custom Cloud Web Application Development Service',
                    'AI SEO, Answer Engine Optimization (AEO) & Geo-Targeting (GEO)',
                    'Google Maps & Local SEO Across All 50 Odisha Cities',
                    'WhatsApp Business API Automation Service'
                ]
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://www.weboptimizer.in/#website',
                'url' => 'https://www.weboptimizer.in/',
                'name' => 'Web Optimizer',
                'inLanguage' => 'en-IN',
                'publisher' => ['@id' => $org_id]
            ],
            [
                '@type' => ($active_nav === 'about')
                    ? 'AboutPage'
                    : (($active_nav === 'contact' || strpos($canonical_url, '/bangalore/contact') !== false)
                        ? 'ContactPage'
                        : (($post)
                            ? 'ItemPage'
                            : ((in_array($active_nav, ['services', 'locations', 'blog'], true) && !$service && !$loc)
                                || strpos($canonical_url, '/bangalore/services') !== false
                                || strpos($canonical_url, '/bangalore/blog') !== false
                                ? 'CollectionPage'
                                : 'WebPage'))),
                '@id' => $canonical_url . '#webpage',
                'url' => $canonical_url,
                'name' => $page_title,
                'description' => $meta_desc,
                'inLanguage' => 'en-IN',
                'isPartOf' => ['@id' => 'https://www.weboptimizer.in/#website'],
                'about' => ['@id' => $org_id],
                'primaryImageOfPage' => [
                    '@type' => 'ImageObject',
                    'url' => $og_image
                ],
                'speakable' => [
                    '@type' => 'SpeakableSpecification',
                    'cssSelector' => ['.hero-title', '.banner-title', '.hero-lead', '.banner-lead', '.blog-callout', '.service-overview-box']
                ]
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical_url . '#breadcrumb',
                'itemListElement' => $breadcrumbs
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $canonical_url . '#faq',
                'mainEntity' => $faq_entities
            ]
        ];

        // Add Service + HowTo Schema on Service & Service+Location pages
        if ($service) {
            $svc_title_display = $is_bangalore ? ($service['blore_label'] ?? $service['title']) : $service['title'];
            $service_node = [
                '@type' => 'Service',
                '@id' => $canonical_url . '#service-entity',
                'name' => $svc_title_display . ($loc ? (' in ' . $city_name . ', ' . ($is_bangalore ? 'Bangalore' : 'Odisha')) : ($is_bangalore ? ' in Bangalore' : '')),
                'serviceType' => $svc_title_display,
                'description' => $meta_desc,
                'provider' => ['@id' => $org_id],
                'areaServed' => [
                    '@type' => ($loc || $is_bangalore) ? 'City' : 'State',
                    'name' => $loc
                        ? ($city_name . ', ' . ($is_bangalore ? 'Bengaluru, Karnataka, India' : 'Odisha, India'))
                        : ($is_bangalore ? 'Bengaluru, Karnataka, India' : 'Odisha, India')
                ]
            ];
            if (file_exists(__DIR__ . '/money-pages-data.php')) {
                require_once __DIR__ . '/money-pages-data.php';
                $mp_pkg = function_exists('wo_get_money_page_packages')
                    ? wo_get_money_page_packages((string)($service['slug'] ?? ''), (string)($service['parent_slug'] ?? ''), $is_bangalore)
                    : null;
                if ($mp_pkg && !empty($mp_pkg['tiers'])) {
                    $offer_items = [];
                    foreach ($mp_pkg['tiers'] as $tier) {
                        $num_price = preg_replace('/[^\d]/', '', (string)($tier['price'] ?? ''));
                        $offer_items[] = [
                            '@type' => 'Offer',
                            'name' => $tier['name'] . ' — ' . $svc_title_display . ($loc ? (' in ' . $city_name) : ''),
                            'priceCurrency' => 'INR',
                            'price' => $num_price !== '' ? $num_price : '4999',
                            'availability' => 'https://schema.org/InStock',
                            'url' => $canonical_url . '#pricing-guide'
                        ];
                    }
                    $service_node['hasOfferCatalog'] = [
                        '@type' => 'OfferCatalog',
                        'name' => $mp_pkg['heading'] . ($loc ? (' in ' . $city_name) : ''),
                        'itemListElement' => $offer_items
                    ];
                }
            }
            $graph[] = $service_node;

            if (!empty($service['process']) && is_array($service['process'])) {
                $steps = [];
                $pos = 1;
                foreach ($service['process'] as $proc) {
                    $steps[] = [
                        '@type' => 'HowToStep',
                        'position' => $pos++,
                        'name' => $proc['title'] ?? ('Step ' . $pos),
                        'text' => $proc['desc'] ?? ''
                    ];
                }
                $graph[] = [
                    '@type' => 'HowTo',
                    '@id' => $canonical_url . '#howto',
                    'name' => 'How Web Optimizer Delivers ' . $svc_title_display . ($is_bangalore ? ' in Bangalore' : ''),
                    'description' => $service['tagline'] ?? $meta_desc,
                    'step' => $steps
                ];
            }
        }

        // Add OfferCatalog to LocalBusiness on Location Hubs (Bangalore & Odisha) when no single Service node is emitted
        if (!$service && ($loc || $active_nav === 'locations' || ($is_bangalore && strpos($canonical_url, '/bangalore/blog') === false && strpos($canonical_url, '/bangalore/contact') === false))) {
            if (file_exists(__DIR__ . '/money-pages-data.php')) {
                require_once __DIR__ . '/money-pages-data.php';
                $hub_key = $is_bangalore ? 'bangalore-hub' : 'odisha-hub';
                $hub_pkg = function_exists('wo_get_money_page_packages') ? wo_get_money_page_packages($hub_key, '', $is_bangalore) : null;
                if ($hub_pkg && !empty($hub_pkg['tiers'])) {
                    $hub_offers = [];
                    foreach ($hub_pkg['tiers'] as $tier) {
                        $num_price = preg_replace('/[^\d]/', '', (string)($tier['price'] ?? ''));
                        $hub_offers[] = [
                            '@type' => 'Offer',
                            'name' => $tier['name'] . ' in ' . $city_name,
                            'priceCurrency' => 'INR',
                            'price' => $num_price !== '' ? $num_price : '4999',
                            'availability' => 'https://schema.org/InStock',
                            'url' => $canonical_url . '#pricing-guide'
                        ];
                    }
                    $graph[0]['hasOfferCatalog'] = [
                        '@type' => 'OfferCatalog',
                        'name' => $hub_pkg['heading'] . ' in ' . $city_name,
                        'itemListElement' => $hub_offers
                    ];
                }
            }
        }

        // Add BlogPosting Schema on Blog Article Pages
        if ($post) {
            $iso_pub_date = weboptimizer_normalize_iso_date($post['date'] ?? '');
            $graph[] = [
                '@type' => 'BlogPosting',
                '@id' => $canonical_url . '#article',
                'headline' => $post['title'] ?? $page_title,
                'description' => $meta_desc,
                'image' => $og_image,
                'datePublished' => $iso_pub_date,
                'dateModified' => $iso_pub_date,
                'author' => [
                    '@type' => 'Organization',
                    'name' => 'Web Optimizer',
                    'url' => 'https://www.weboptimizer.in/'
                ],
                'publisher' => ['@id' => $org_id],
                'mainEntityOfPage' => ['@id' => $canonical_url . '#webpage']
            ];
        }

        $json_ld = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $graph
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Render Complete SEO, GEO, AEO & Security Meta Tags
        ?>
  <!-- Security & Anti-Injection Meta Directives -->
  <meta http-equiv="X-Content-Type-Options" content="nosniff">
  <meta name="referrer" content="strict-origin-when-cross-origin">

  <!-- Core SEO Meta Directives -->
  <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
  <meta name="author" content="Web Optimizer (https://www.weboptimizer.in)">
  <meta name="publisher" content="Web Optimizer">
  <meta name="copyright" content="Web Optimizer (weboptimizer.in) - All Rights Reserved">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="bingbot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="revisit-after" content="3 days">
  <meta name="rating" content="General">
  <meta name="distribution" content="global">
  <meta name="language" content="en-IN">

  <!-- GEO (Geo-Targeting & Local Search Precision) Meta Directives -->
  <meta name="geo.region" content="<?php echo htmlspecialchars($geo_region_code); ?>">
  <meta name="geo.placename" content="<?php echo htmlspecialchars($geo_placename); ?>">
  <meta name="geo.position" content="<?php echo htmlspecialchars($coords['lat'] . ';' . $coords['lng']); ?>">
  <meta name="ICBM" content="<?php echo htmlspecialchars($coords['lat'] . ', ' . $coords['lng']); ?>">
  <meta name="DC.title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta name="DC.coverage" content="<?php echo htmlspecialchars($geo_placename); ?>">

  <!-- AEO (Answer Engine Optimization & AI Search Summary) Meta Directives -->
  <meta name="ai-content-summary" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <meta name="entity-authority" content="<?php echo htmlspecialchars($entity_auth); ?>">
  <meta name="llms-txt" content="https://www.weboptimizer.in/llms.txt">
  <meta name="llms-full-txt" content="https://www.weboptimizer.in/llms-full.txt">
  <link rel="llms" href="https://www.weboptimizer.in/llms.txt" type="text/plain" title="Web Optimizer LLMs.txt AI Index">
  <link rel="llms-full" href="https://www.weboptimizer.in/llms-full.txt" type="text/plain" title="Web Optimizer Complete AI Knowledge Base">

  <!-- Hreflang Regional Targeting -->
  <link rel="alternate" hreflang="en-in" href="<?php echo htmlspecialchars($canonical_url); ?>">
  <link rel="alternate" hreflang="en" href="<?php echo htmlspecialchars($canonical_url); ?>">
  <link rel="alternate" hreflang="x-default" href="<?php echo htmlspecialchars($canonical_url); ?>">

  <!-- Open Graph (Facebook, LinkedIn, WhatsApp Rich Previews) -->
  <meta property="og:type" content="<?php echo $post ? 'article' : 'website'; ?>">
  <meta property="og:site_name" content="Web Optimizer">
  <meta property="og:locale" content="en_IN">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
  <meta property="og:image:alt" content="<?php echo htmlspecialchars($page_title); ?>">

  <!-- Twitter / X Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">
  <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($page_title); ?>">

  <!-- Unified SEO, GEO & AEO Schema.org JSON-LD Graph -->
  <script type="application/ld+json"><?php echo $json_ld; ?></script>
<?php
    }

    // =========================================================================
    // 4. OUTPUT BUFFER POST-PROCESSOR: ENFORCE ALT/TITLE ON <img>, TITLE/REL ON <a> & CLEAN URLS
    // =========================================================================
    function weboptimizer_build_link_title($href, $inner_text, $aria_label = '') {
        $label = trim(html_entity_decode(strip_tags((string)$aria_label), ENT_QUOTES, 'UTF-8'));
        $text  = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string)$inner_text), ENT_QUOTES, 'UTF-8')));
        // Remove decorative arrows/bullets at edges
        $text  = trim(preg_replace('/^[\s\-\x{2192}\x{2190}\x{2022}\x{00BB}\x{00AB}\x{25B8}]+|[\s\-\x{2192}\x{2190}\x{2022}\x{00BB}\x{00AB}\x{25B8}]+$/u', '', $text));
        $href_s = trim((string)$href);

        if ($label !== '') {
            $t = $label;
        } elseif (stripos($href_s, 'tel:') === 0) {
            $num = trim(substr($href_s, 4));
            $t = 'Call Web Optimizer at ' . ($num ?: '+91 7735973818');
        } elseif (stripos($href_s, 'mailto:') === 0) {
            $em = trim(preg_replace('/\?.*$/', '', substr($href_s, 7)));
            $t = 'Email Web Optimizer at ' . ($em ?: 'info@weboptimizer.in');
        } elseif (stripos($href_s, 'https://wa.me/') === 0 || stripos($href_s, 'https://api.whatsapp.com/') === 0) {
            $t = ($text !== '' ? $text . ' — ' : '') . 'Chat on WhatsApp with Web Optimizer (+91 7735973818)';
        } elseif ($href_s !== '' && $href_s[0] === '#') {
            $sec = ucwords(str_replace(['-', '_'], ' ', ltrim($href_s, '#')));
            $t = ($text !== '' ? $text : ('Jump to ' . $sec)) . ' | Web Optimizer';
        } else {
            // Derive clean contextual target from URL path if text is short or generic
            $path = trim((string)(parse_url($href_s, PHP_URL_PATH) ?: ''), '/');
            $generic = in_array(strtolower($text), ['', 'learn more', 'read more', 'view details', 'explore', 'view all', 'get started', 'click here', 'read guide', 'explore service', 'open'], true);
            if (!$generic && $text !== '') {
                $t = $text;
                if (stripos($t, 'Web Optimizer') === false) {
                    if (strpos($path, 'bangalore/') === 0 && stripos($t, 'Bangalore') === false && stripos($t, 'Bengaluru') === false) {
                        $t .= ' in Bangalore | Web Optimizer';
                    } else {
                        $t .= ' | Web Optimizer';
                    }
                }
            } elseif ($path !== '') {
                $parts = explode('/', $path);
                $slugLabel = ucwords(str_replace(['-', '_'], ' ', implode(' — ', array_slice($parts, -2))));
                $t = ($text !== '' ? ($text . ': ') : '') . $slugLabel . ' | Web Optimizer';
            } else {
                $t = 'Web Optimizer — Website Design, Custom Software & AI SEO';
            }
        }

        if (mb_strlen($t, 'UTF-8') > 110) {
            $t = rtrim(mb_substr($t, 0, 107, 'UTF-8')) . '...';
        }
        return htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    }

    function weboptimizer_enforce_img_attributes($html) {
        if (!is_string($html) || $html === '') {
            return $html;
        }

        // Mask <script> and <style> blocks so JS template strings/CSS are never mutated
        $masked = [];
        $html = preg_replace_callback('/<(script|style)\b[^>]*>.*?<\/\1>/is', function ($m) use (&$masked) {
            $key = '<!--WO_MASK_' . count($masked) . '-->';
            $masked[$key] = $m[0];
            return $key;
        }, $html);

        // 1. Enforce alt, title, draggable & contextmenu protection on every <img>
        $html = preg_replace_callback('/<img\b[^>]*>/i', function ($matches) {
            $tag = $matches[0];

            $src = '';
            if (preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
                $src = $m[2];
            }
            $alt = '';
            $has_alt = false;
            if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
                $has_alt = true;
                $alt = trim($m[2]);
            }
            $title = '';
            $has_title = false;
            if (preg_match('/\btitle\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
                $has_title = true;
                $title = trim($m[2]);
            }

            $fallback = 'Web Optimizer Digital Engineering & Marketing Showcase';
            if ($src !== '') {
                $base = pathinfo(parse_url($src, PHP_URL_PATH) ?: $src, PATHINFO_FILENAME);
                $base = preg_replace('/^(banner-|port-|logo-)/i', '', $base);
                $base = ucwords(str_replace(['-', '_'], ' ', $base));
                if (strlen($base) > 2) {
                    $fallback = $base . ' - Web Optimizer';
                }
            }

            if ($alt === '') {
                $alt = ($title !== '') ? $title : $fallback;
            }
            if ($title === '') {
                $title = $alt;
                if (stripos($title, 'Web Optimizer') === false) {
                    $title .= ' | Web Optimizer';
                }
            }

            $safe_alt = htmlspecialchars(html_entity_decode($alt, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
            $safe_title = htmlspecialchars(html_entity_decode($title, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');

            if ($has_alt) {
                $tag = preg_replace('/\balt\s*=\s*(["\'])(.*?)\1/i', 'alt="' . $safe_alt . '"', $tag, 1);
            } else {
                $tag = preg_replace('/^<img\b/i', '<img alt="' . $safe_alt . '"', $tag, 1);
            }

            if ($has_title) {
                $tag = preg_replace('/\btitle\s*=\s*(["\'])(.*?)\1/i', 'title="' . $safe_title . '"', $tag, 1);
            } else {
                $tag = preg_replace('/^<img\b/i', '<img title="' . $safe_title . '"', $tag, 1);
            }

            if (stripos($tag, 'draggable=') === false) {
                $tag = preg_replace('/^<img\b/i', '<img draggable="false"', $tag, 1);
            }
            if (stripos($tag, 'oncontextmenu=') === false) {
                $tag = preg_replace('/^<img\b/i', '<img oncontextmenu="return false;"', $tag, 1);
            }

            return $tag;
        }, $html);

        // 2. Enforce 100% Clean Extensionless URLs across all internal href attributes
        $html = preg_replace('/href="([^"]*?)service-location\.php\?service=([a-z0-9\-]+)&(?:amp;)?city=([a-z0-9\-]+)"/i', 'href="$1service/$2/$3"', $html);
        $html = preg_replace('/href="([^"]*?)location\.php\?city=([a-z0-9\-]+)"/i', 'href="$1location/$2"', $html);
        $html = preg_replace('/href="([^"]*?)service-detail\.php\?slug=([a-z0-9\-]+)"/i', 'href="$1service/$2"', $html);
        $html = preg_replace('/href="([^"]*?)blog-post\.php\?slug=([a-z0-9\-]+)"/i', 'href="$1blog/$2"', $html);
        $html = preg_replace('/href="([^"]*?)index\.php#contact"/i', 'href="$1contact"', $html);
        $html = preg_replace('/href="([^"]*?)index\.php(#[^"]*)?"/i', 'href="$1$2"', $html);
        $html = preg_replace('/href="([^"]*?)(services|locations|blog|contact|about|bangalore)\.php(#[^"]*)?"/i', 'href="$1$2$3"', $html);
        $html = preg_replace('/href="([^"]*?)([a-z0-9\-]+)\.php(#[^"]*)?"/i', 'href="$1service/$2$3"', $html);

        // 3. Enforce descriptive title="..." & rel="noopener noreferrer" on EVERY <a> link
        $html = preg_replace_callback('/<a\b([^>]*)>(.*?)<\/a>/is', function ($m) {
            $attrs = $m[1];
            $inner = $m[2];

            $href = '';
            if (preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/i', $attrs, $hm)) {
                $href = $hm[2];
            }

            // Enforce rel="noopener noreferrer" on target="_blank" links
            if (preg_match('/\btarget\s*=\s*(["\'])_blank\1/i', $attrs)) {
                if (!preg_match('/\brel\s*=\s*(["\'])(.*?)\1/i', $attrs)) {
                    $attrs .= ' rel="noopener noreferrer"';
                } elseif (stripos($attrs, 'noopener') === false) {
                    $attrs = preg_replace('/\brel\s*=\s*(["\'])(.*?)\1/i', 'rel="$2 noopener noreferrer"', $attrs, 1);
                }
            }

            // Enforce non-empty descriptive title="..." on every <a> tag
            $has_title = preg_match('/\btitle\s*=\s*(["\'])(.*?)\1/i', $attrs, $tm);
            if (!$has_title || trim($tm[2]) === '') {
                $aria = '';
                if (preg_match('/\baria-label\s*=\s*(["\'])(.*?)\1/i', $attrs, $am)) {
                    $aria = $am[2];
                }
                $safe_title = weboptimizer_build_link_title($href, $inner, $aria);
                if ($has_title) {
                    $attrs = preg_replace('/\btitle\s*=\s*(["\'])(.*?)\1/i', 'title="' . $safe_title . '"', $attrs, 1);
                } else {
                    $attrs .= ' title="' . $safe_title . '"';
                }
            }

            return '<a' . $attrs . '>' . $inner . '</a>';
        }, $html);

        // Restore masked <script> and <style> blocks
        if (!empty($masked)) {
            $html = strtr($html, $masked);
        }

        return $html;
    }

    // Start Output Buffering on web requests so every page's HTML goes through the ALT/TITLE/DRM enforcer
    if (PHP_SAPI !== 'cli') {
        ob_start('weboptimizer_enforce_img_attributes');
    }
}
