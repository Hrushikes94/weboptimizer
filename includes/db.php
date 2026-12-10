<?php
/**
 * Web Optimizer - Secure PDO MySQL / MariaDB Connection & Auto-Schema Helper
 * Reads credentials from includes/db-config.local.php (untracked) or server environment variables.
 */

if (!function_exists('wo_get_db_config')) {
    function wo_get_db_config(): array {
        static $cfg = null;
        if ($cfg !== null) {
            return $cfg;
        }

        $local_file = __DIR__ . '/db-config.local.php';
        $file_cfg = [];
        if (file_exists($local_file)) {
            $loaded = include $local_file;
            if (is_array($loaded)) {
                $file_cfg = $loaded;
            }
        }

        $cfg = [
            'host'             => (string)($file_cfg['host'] ?? getenv('WO_DB_HOST') ?: getenv('DB_HOST') ?: ''),
            'port'             => (string)($file_cfg['port'] ?? getenv('WO_DB_PORT') ?: getenv('DB_PORT') ?: '3306'),
            'database'         => (string)($file_cfg['database'] ?? getenv('WO_DB_NAME') ?: getenv('DB_NAME') ?: ''),
            'username'         => (string)($file_cfg['username'] ?? getenv('WO_DB_USER') ?: getenv('DB_USER') ?: ''),
            'password'         => (string)($file_cfg['password'] ?? getenv('WO_DB_PASS') ?: getenv('DB_PASS') ?: ''),
            'dashboard_pin'    => (string)($file_cfg['dashboard_pin'] ?? getenv('WO_DASHBOARD_PIN') ?: 'WO2026'),
            'recaptcha_secret' => (string)($file_cfg['recaptcha_secret'] ?? getenv('RECAPTCHA_SECRET_KEY') ?: ''),
        ];

        return $cfg;
    }

    function wo_get_dashboard_pin(): string {
        $cfg = wo_get_db_config();
        return $cfg['dashboard_pin'] !== '' ? $cfg['dashboard_pin'] : 'WO2026';
    }

    function wo_get_recaptcha_secret(): string {
        $cfg = wo_get_db_config();
        return $cfg['recaptcha_secret'];
    }

    function wo_send_api_cors_headers(): void {
        if (headers_sent()) {
            return;
        }
        $origin = trim((string)($_SERVER['HTTP_ORIGIN'] ?? ''));
        if ($origin !== '') {
            $parsed = @parse_url($origin);
            $scheme = strtolower((string)($parsed['scheme'] ?? ''));
            $host   = strtolower((string)($parsed['host'] ?? ''));
            $is_allowed = false;

            if ($scheme === 'https' && in_array($host, ['www.weboptimizer.in', 'weboptimizer.in'], true)) {
                $is_allowed = true;
            } elseif (in_array($scheme, ['http', 'https'], true) && in_array($host, ['localhost', '127.0.0.1'], true)) {
                $is_allowed = true;
            }

            if ($is_allowed) {
                header('Access-Control-Allow-Origin: ' . $origin);
                header('Vary: Origin');
            }
        }
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Admin-Pin, Accept');
    }

    /**
     * File-backed per-IP sliding-window rate limiter (works in both MySQL and JSON modes).
     * Returns ['allowed' => bool, 'retry_after' => int].
     */
    function wo_rate_limit_check(string $bucket, string $ip, int $max_attempts, int $window_seconds, bool $record = true): array {
        $data_dir = dirname(__DIR__) . '/data';
        if (!is_dir($data_dir)) {
            @mkdir($data_dir, 0755, true);
        }
        $file = $data_dir . '/.rl_' . preg_replace('/[^a-z0-9_\-]/i', '_', $bucket) . '.json';
        $key  = hash('sha256', $ip);
        $now  = time();

        $fp = @fopen($file, 'c+');
        if (!$fp) {
            return ['allowed' => true, 'retry_after' => 0];
        }
        if (!flock($fp, LOCK_EX)) {
            fclose($fp);
            return ['allowed' => true, 'retry_after' => 0];
        }

        $raw = stream_get_contents($fp);
        $store = $raw ? json_decode($raw, true) : [];
        if (!is_array($store)) {
            $store = [];
        }

        // Prune expired timestamps across buckets
        foreach ($store as $k => $timestamps) {
            if (!is_array($timestamps)) {
                unset($store[$k]);
                continue;
            }
            $fresh = array_values(array_filter($timestamps, function ($ts) use ($now, $window_seconds) {
                return is_int($ts) && ($now - $ts) < $window_seconds;
            }));
            if (empty($fresh)) {
                unset($store[$k]);
            } else {
                $store[$k] = $fresh;
            }
        }

        $hits = $store[$key] ?? [];
        if (count($hits) >= $max_attempts) {
            $oldest = (int)min($hits);
            $retry_after = max(1, $window_seconds - ($now - $oldest));
            flock($fp, LOCK_UN);
            fclose($fp);
            return ['allowed' => false, 'retry_after' => $retry_after];
        }

        if ($record) {
            $hits[] = $now;
            $store[$key] = $hits;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($store));
            fflush($fp);
        }

        flock($fp, LOCK_UN);
        fclose($fp);
        return ['allowed' => true, 'retry_after' => 0];
    }

    function wo_rate_limit_clear(string $bucket, string $ip): void {
        $file = dirname(__DIR__) . '/data/.rl_' . preg_replace('/[^a-z0-9_\-]/i', '_', $bucket) . '.json';
        if (!file_exists($file)) return;
        $key = hash('sha256', $ip);
        $fp = @fopen($file, 'c+');
        if (!$fp || !flock($fp, LOCK_EX)) {
            if ($fp) fclose($fp);
            return;
        }
        $raw = stream_get_contents($fp);
        $store = $raw ? json_decode($raw, true) : [];
        if (is_array($store) && isset($store[$key])) {
            unset($store[$key]);
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($store));
            fflush($fp);
        }
        flock($fp, LOCK_UN);
        fclose($fp);
    }

    /**
     * Returns a connected PDO instance for MySQL/MariaDB with wo_leads table ensured,
     * or null if MySQL is not configured/reachable on this host.
     */
    function wo_get_pdo(): ?PDO {
        static $pdo = false;
        if ($pdo !== false) {
            return $pdo;
        }

        $cfg = wo_get_db_config();
        if ($cfg['host'] === '' || $cfg['database'] === '' || $cfg['username'] === '') {
            $pdo = null;
            return null;
        }

        if (!class_exists('PDO')) {
            $pdo = null;
            return null;
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $cfg['host'],
                $cfg['port'] !== '' ? $cfg['port'] : '3306',
                $cfg['database']
            );
            $conn = new PDO($dsn, $cfg['username'], $cfg['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 4,
            ]);

            // Auto-create wo_leads table on first connection if missing
            $conn->exec("
                CREATE TABLE IF NOT EXISTS `wo_leads` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `ref_id` VARCHAR(40) NOT NULL,
                  `name` VARCHAR(120) NOT NULL,
                  `phone` VARCHAR(32) NOT NULL,
                  `email` VARCHAR(160) NOT NULL DEFAULT 'Not provided',
                  `service` VARCHAR(160) NOT NULL DEFAULT 'General Service Enquiry',
                  `requirement` TEXT NULL,
                  `source_url` VARCHAR(255) NOT NULL DEFAULT '',
                  `client_ip` VARCHAR(64) NOT NULL DEFAULT '',
                  `status` ENUM('New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost') NOT NULL DEFAULT 'New',
                  `deal_value` VARCHAR(40) NOT NULL DEFAULT '',
                  `notes` TEXT NULL,
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uniq_ref_id` (`ref_id`),
                  KEY `idx_status` (`status`),
                  KEY `idx_created_at` (`created_at`),
                  KEY `idx_phone` (`phone`),
                  KEY `idx_email` (`email`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $conn->exec("
                CREATE TABLE IF NOT EXISTS `wo_admin_auth` (
                  `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
                  `pin_hash` VARCHAR(255) NOT NULL,
                  `admin_email` VARCHAR(160) NOT NULL DEFAULT 'weboptimizer.in@gmail.com',
                  `otp_hash` VARCHAR(255) NULL DEFAULT NULL,
                  `otp_expires_at` DATETIME NULL DEFAULT NULL,
                  `otp_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
                  `last_otp_sent_at` DATETIME NULL DEFAULT NULL,
                  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $pdo = $conn;
            return $pdo;
        } catch (Throwable $e) {
            $pdo = null;
            return null;
        }
    }

    /**
     * Ensures the single admin auth row (id = 1) exists in MySQL, seeded from config default PIN.
     */
    function wo_ensure_admin_auth_row(PDO $pdo): array {
        $stmt = $pdo->query('SELECT * FROM `wo_admin_auth` WHERE `id` = 1 LIMIT 1');
        $row = $stmt->fetch();
        if ($row) {
            return $row;
        }
        $default_pin = wo_get_dashboard_pin();
        $hash = password_hash($default_pin, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT IGNORE INTO `wo_admin_auth` (`id`, `pin_hash`, `admin_email`) VALUES (1, :pin_hash, :email)');
        $ins->execute([
            ':pin_hash' => $hash,
            ':email'    => 'weboptimizer.in@gmail.com'
        ]);
        $stmt = $pdo->query('SELECT * FROM `wo_admin_auth` WHERE `id` = 1 LIMIT 1');
        return $stmt->fetch() ?: ['id' => 1, 'pin_hash' => $hash, 'admin_email' => 'weboptimizer.in@gmail.com'];
    }

    /**
     * Verifies dashboard passcode against MySQL wo_admin_auth hash (or config fallback if DB unavailable).
     */
    function wo_verify_dashboard_pin(?PDO $pdo, string $pin): bool {
        if ($pin === '') {
            return false;
        }
        if ($pdo !== null) {
            try {
                $row = wo_ensure_admin_auth_row($pdo);
                if (!empty($row['pin_hash']) && password_verify($pin, $row['pin_hash'])) {
                    return true;
                }
                return false;
            } catch (Throwable $e) {
                // Fall back to config PIN check below
            }
        }
        return hash_equals(wo_get_dashboard_pin(), $pin);
    }
}
