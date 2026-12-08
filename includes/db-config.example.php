<?php
/**
 * Web Optimizer - Hostinger / cPanel / XAMPP Database Configuration Template
 *
 * HOW TO CONFIGURE ON HOSTINGER:
 * 1. Open Hostinger hPanel -> Files -> File Manager -> public_html/includes/
 * 2. Copy this file and rename it to: db-config.local.php
 * 3. Paste your Hostinger MySQL Database Name, Username, and Password below.
 * 4. NEVER commit includes/db-config.local.php to public GitHub (it is gitignored).
 */
return [
    'host'             => 'localhost',             // Hostinger MySQL Hostname (always 'localhost')
    'port'             => '3306',                  // Default MySQL port
    'database'         => 'u123456789_wo_leads',   // Paste your full Hostinger DB Name (starts with u...)
    'username'         => 'u123456789_wo_user',    // Paste your full Hostinger DB Username (starts with u...)
    'password'         => 'YOUR_STRONG_DB_PASS',   // Paste your Hostinger DB Password
    'dashboard_pin'    => 'WO2026',                // Change to your private Lead Dashboard passcode
    'recaptcha_secret' => ''                       // Optional: Your Google reCAPTCHA v2 Secret Key
];
