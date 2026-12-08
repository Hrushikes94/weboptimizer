<?php
/**
 * Web Optimizer - Server Database Configuration Template
 *
 * HOW TO CONFIGURE ON YOUR SERVER (cPanel / Hostinger / VPS / XAMPP):
 * 1. Copy this file to: includes/db-config.local.php
 * 2. Enter your MySQL database credentials below.
 * 3. NEVER commit includes/db-config.local.php to public GitHub (it is gitignored).
 */
return [
    'host'             => '127.0.0.1',          // Usually 'localhost' or '127.0.0.1' on cPanel/XAMPP
    'port'             => '3306',               // Default MySQL port
    'database'         => 'weboptimizer_leads', // Your MySQL Database Name on the server
    'username'         => 'root',               // Your MySQL Database Username
    'password'         => '',                   // Your MySQL Database Password
    'dashboard_pin'    => 'WO2026',             // Change to your private Lead Dashboard passcode
    'recaptcha_secret' => ''                    // Optional: Your Google reCAPTCHA v2 Secret Key
];
