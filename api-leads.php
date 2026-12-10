<?php
/**
 * Web Optimizer - Private Lead Management Dashboard API (MySQL Primary + JSON Fallback)
 * Connects directly to MySQL/MariaDB table `wo_leads` via includes/db.php (PDO),
 * or falls back to protected data/leads.json if MySQL is not configured yet.
 * Protected by Admin Passcode (includes/db-config.local.php -> dashboard_pin or env WO_DASHBOARD_PIN).
 */
require_once __DIR__ . '/includes/security-and-seo.php';
require_once __DIR__ . '/includes/db.php';

wo_send_api_cors_headers();

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$expected_pin = wo_get_dashboard_pin();
$data_dir     = __DIR__ . '/data';
$leads_file   = $data_dir . '/leads.json';

if (!is_dir($data_dir)) {
    @mkdir($data_dir, 0755, true);
}

function wo_read_leads_store(string $file): array {
    if (!file_exists($file)) {
        return [];
    }
    $raw = @file_get_contents($file);
    if (!$raw) {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function wo_write_leads_store(string $file, array $leads): bool {
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return false;
    }
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }
    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, json_encode(array_values($leads), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

function wo_clean_str($val, int $max = 500): string {
    $str = strip_tags((string)$val);
    $str = preg_replace('/[\r\n\t]+/', ' ', $str);
    return mb_substr(trim($str), 0, $max, 'UTF-8');
}

$method   = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$raw_body = file_get_contents('php://input');
$json_in  = $raw_body ? json_decode($raw_body, true) : null;
if (!is_array($json_in)) {
    $json_in = [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? ($json_in['action'] ?? 'list');
// Never accept admin PIN in URL query strings (prevents leakage into access logs/history)
$pin    = $_SERVER['HTTP_X_ADMIN_PIN'] ?? $_POST['pin'] ?? ($json_in['pin'] ?? '');
$pdo    = wo_get_pdo();
$client_ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');

// =========================================================================
// PUBLIC AUTH RECOVERY ENDPOINTS: FORGOT PASSCODE WITH 6-DIGIT EMAIL OTP
// Strictly restricted to authorized owner emails (weboptimizer.in@gmail.com / info@weboptimizer.in)
// =========================================================================
$authorized_admin_emails = ['weboptimizer.in@gmail.com', 'info@weboptimizer.in'];

if ($action === 'request_otp') {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'POST method required.']);
        exit;
    }
    if ($pdo === null) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => 'MySQL database is required for OTP password reset.']);
        exit;
    }

    $req_email = strtolower(trim((string)($json_in['email'] ?? '')));
    if (!in_array($req_email, $authorized_admin_emails, true)) {
        http_response_code(403);
        echo json_encode([
            'status'  => 'error',
            'message' => 'This email is not registered as an Admin email for Web Optimizer CRM.'
        ]);
        exit;
    }

    try {
        $row = wo_ensure_admin_auth_row($pdo);

        // Enforce 60-second cooldown between OTP emails
        if (!empty($row['last_otp_sent_at'])) {
            $stmtWait = $pdo->query('SELECT TIMESTAMPDIFF(SECOND, `last_otp_sent_at`, NOW()) AS elapsed FROM `wo_admin_auth` WHERE `id` = 1 LIMIT 1');
            $elapsed = (int)($stmtWait->fetchColumn() ?? 999);
            if ($elapsed >= 0 && $elapsed < 60) {
                $remaining = 60 - $elapsed;
                http_response_code(429);
                echo json_encode([
                    'status'  => 'error',
                    'message' => "Please wait {$remaining} seconds before requesting a new OTP."
                ]);
                exit;
            }
        }

        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otp_hash = hash('sha256', $otp);

        $upd = $pdo->prepare("
            UPDATE `wo_admin_auth`
            SET `otp_hash` = :otp_hash,
                `otp_expires_at` = DATE_ADD(NOW(), INTERVAL 10 MINUTE),
                `otp_attempts` = 0,
                `last_otp_sent_at` = NOW()
            WHERE `id` = 1
        ");
        $upd->execute([':otp_hash' => $otp_hash]);

        $subject = "[Web Optimizer CRM] Passcode Reset OTP: {$otp}";
        $headers  = "From: Web Optimizer Security <noreply@api.weboptimizer.in>\r\n";
        $headers .= "Reply-To: info@weboptimizer.in\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $body  = "==========================================================\n";
        $body .= "WEB OPTIMIZER LEAD CRM - PASSCODE RESET OTP\n";
        $body .= "==========================================================\n\n";
        $body .= "Your 6-Digit Verification OTP is:  {$otp}\n\n";
        $body .= "This OTP is valid for 10 minutes.\n";
        $body .= "Requested Email : {$req_email}\n";
        $body .= "Request IP      : " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";
        $body .= "Timestamp       : " . date('Y-m-d H:i:s P') . "\n\n";
        $body .= "If you did not request a passcode reset, you can safely ignore this email.\n";
        $body .= "==========================================================\n";

        $sent1 = @mail('weboptimizer.in@gmail.com', $subject, $body, $headers);
        $sent2 = @mail('info@weboptimizer.in', $subject, $body, $headers);

        if (!$sent1 && !$sent2) {
            http_response_code(500);
            echo json_encode([
                'status'  => 'error',
                'message' => 'Could not send OTP email from server right now. Please try again.'
            ]);
            exit;
        }

        echo json_encode([
            'status'  => 'success',
            'message' => 'A 6-digit OTP has been sent to weboptimizer.in@gmail.com & info@weboptimizer.in (valid for 10 minutes). Please check Inbox & Spam.'
        ]);
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Unable to generate OTP right now.']);
        exit;
    }
}

if ($action === 'reset_pin_with_otp') {
    if ($method !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'POST method required.']);
        exit;
    }
    if ($pdo === null) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => 'MySQL database is required for OTP password reset.']);
        exit;
    }

    $otp_in  = preg_replace('/\D+/', '', (string)($json_in['otp'] ?? ''));
    $new_pin = trim((string)($json_in['new_pin'] ?? ''));

    if (strlen($otp_in) !== 6) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Please enter the 6-digit OTP sent to your email.']);
        exit;
    }
    if (strlen($new_pin) < 6 || strlen($new_pin) > 64) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'New passcode must be between 6 and 64 characters.']);
        exit;
    }

    try {
        $stmt = $pdo->query("
            SELECT `otp_hash`, `otp_attempts`,
                   (`otp_expires_at` IS NOT NULL AND `otp_expires_at` >= NOW()) AS otp_valid_time
            FROM `wo_admin_auth`
            WHERE `id` = 1
            LIMIT 1
        ");
        $row = $stmt->fetch();

        if (!$row || empty($row['otp_hash']) || empty($row['otp_valid_time'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'OTP has expired or was not requested. Please request a new OTP.']);
            exit;
        }

        if ((int)$row['otp_attempts'] >= 5) {
            $pdo->exec('UPDATE `wo_admin_auth` SET `otp_hash` = NULL, `otp_expires_at` = NULL WHERE `id` = 1');
            http_response_code(429);
            echo json_encode(['status' => 'error', 'message' => 'Too many invalid OTP attempts. Please request a fresh OTP.']);
            exit;
        }

        $input_hash = hash('sha256', $otp_in);
        if (!hash_equals((string)$row['otp_hash'], $input_hash)) {
            $pdo->exec('UPDATE `wo_admin_auth` SET `otp_attempts` = `otp_attempts` + 1 WHERE `id` = 1');
            $left = max(0, 4 - (int)$row['otp_attempts']);
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => "Incorrect OTP. {$left} attempt(s) remaining."]);
            exit;
        }

        $new_hash = password_hash($new_pin, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("
            UPDATE `wo_admin_auth`
            SET `pin_hash` = :pin_hash,
                `otp_hash` = NULL,
                `otp_expires_at` = NULL,
                `otp_attempts` = 0,
                `updated_at` = NOW()
            WHERE `id` = 1
        ");
        $upd->execute([':pin_hash' => $new_hash]);

        echo json_encode([
            'status'  => 'success',
            'message' => 'Passcode updated successfully! You can now sign in with your new passcode.'
        ]);
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to reset passcode. Please try again.']);
        exit;
    }
}

// =========================================================================
// AUTHENTICATION GUARD FOR ALL DASHBOARD DATA ENDPOINTS (WITH BRUTE-FORCE LOCKOUT)
// =========================================================================
$pin_rl = wo_rate_limit_check('admin_pin_fail', $client_ip, 8, 900, false);
if (!$pin_rl['allowed']) {
    http_response_code(429);
    header('Retry-After: ' . $pin_rl['retry_after']);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Too many failed passcode attempts. Please wait ' . ceil($pin_rl['retry_after'] / 60) . ' minute(s) and try again.'
    ]);
    exit;
}

if (!wo_verify_dashboard_pin($pdo, (string)$pin)) {
    wo_rate_limit_check('admin_pin_fail', $client_ip, 8, 900, true);
    http_response_code(401);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid dashboard passcode.'
    ]);
    exit;
}
wo_rate_limit_clear('admin_pin_fail', $client_ip);

$allowed_statuses = ['New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'];

// =========================================================================
// MODE A: MYSQL / MARIADB SERVER DATABASE (`wo_leads` & `wo_admin_auth`)
// =========================================================================
if ($pdo !== null) {
    try {
        if ($action === 'change_pin') {
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode(['status' => 'error', 'message' => 'POST method required.']);
                exit;
            }
            $new_pin = trim((string)($json_in['new_pin'] ?? ''));
            if (strlen($new_pin) < 6 || strlen($new_pin) > 64) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'New passcode must be between 6 and 64 characters.']);
                exit;
            }
            wo_ensure_admin_auth_row($pdo);
            $upd = $pdo->prepare('UPDATE `wo_admin_auth` SET `pin_hash` = :pin_hash, `updated_at` = NOW() WHERE `id` = 1');
            $upd->execute([':pin_hash' => password_hash($new_pin, PASSWORD_DEFAULT)]);
            echo json_encode(['status' => 'success', 'mode' => 'mysql', 'message' => 'Passcode changed successfully!']);
            exit;
        }

        if ($action === 'list') {
            $stmt = $pdo->query("
                SELECT `ref_id`, `created_at`, `updated_at`, `name`, `phone`, `email`,
                       `service`, `requirement`, `source_url`, `status`, `notes`, `deal_value`
                FROM `wo_leads`
                ORDER BY `created_at` DESC, `id` DESC
                LIMIT 1000
            ");
            $rows = $stmt->fetchAll();
            echo json_encode([
                'status' => 'success',
                'mode'   => 'mysql',
                'leads'  => $rows
            ]);
            exit;
        }

        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'POST method required.']);
            exit;
        }

        if ($action === 'create') {
            $name        = wo_clean_str($json_in['name'] ?? '', 120);
            $phone       = wo_clean_str($json_in['phone'] ?? '', 32);
            $email       = wo_clean_str($json_in['email'] ?? '', 160);
            $service     = wo_clean_str($json_in['service'] ?? 'General Consultation', 160);
            $requirement = wo_clean_str($json_in['requirement'] ?? '', 2000);
            $source_url  = wo_clean_str($json_in['source_url'] ?? 'Manual Entry', 255);
            $status      = in_array($json_in['status'] ?? 'New', $allowed_statuses, true) ? $json_in['status'] : 'New';
            $notes       = wo_clean_str($json_in['notes'] ?? '', 2000);
            $deal_value  = wo_clean_str($json_in['deal_value'] ?? '', 40);

            if ($name === '' || $phone === '') {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Name and Phone are required.']);
                exit;
            }

            $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
            if ($ref_id === '') {
                $ref_id = 'WO-' . date('Ymd') . '-' . strtoupper(substr(md5($name . $phone . microtime()), 0, 5));
            }

            $stmt = $pdo->prepare("
                INSERT INTO `wo_leads`
                  (`ref_id`, `name`, `phone`, `email`, `service`, `requirement`, `source_url`, `client_ip`, `status`, `deal_value`, `notes`)
                VALUES
                  (:ref_id, :name, :phone, :email, :service, :requirement, :source_url, :client_ip, :status, :deal_value, :notes)
            ");
            $stmt->execute([
                ':ref_id'      => $ref_id,
                ':name'        => $name,
                ':phone'       => $phone,
                ':email'       => $email ?: 'Not provided',
                ':service'     => $service,
                ':requirement' => $requirement ?: 'Direct enquiry',
                ':source_url'  => $source_url,
                ':client_ip'   => wo_clean_str($_SERVER['REMOTE_ADDR'] ?? '', 64),
                ':status'      => $status,
                ':deal_value'  => $deal_value,
                ':notes'       => $notes
            ]);

            echo json_encode([
                'status' => 'success',
                'mode'   => 'mysql',
                'lead'   => [
                    'ref_id'      => $ref_id,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                    'name'        => $name,
                    'phone'       => $phone,
                    'email'       => $email ?: 'Not provided',
                    'service'     => $service,
                    'requirement' => $requirement ?: 'Direct enquiry',
                    'source_url'  => $source_url,
                    'status'      => $status,
                    'notes'       => $notes,
                    'deal_value'  => $deal_value
                ]
            ]);
            exit;
        }

        if ($action === 'update') {
            $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
            if ($ref_id === '') {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing ref_id.']);
                exit;
            }

            $sets = [];
            $params = [':ref_id' => $ref_id];

            if (isset($json_in['status']) && in_array($json_in['status'], $allowed_statuses, true)) {
                $sets[] = '`status` = :status';
                $params[':status'] = $json_in['status'];
            }
            if (isset($json_in['notes'])) {
                $sets[] = '`notes` = :notes';
                $params[':notes'] = wo_clean_str($json_in['notes'], 2000);
            }
            if (isset($json_in['deal_value'])) {
                $sets[] = '`deal_value` = :deal_value';
                $params[':deal_value'] = wo_clean_str($json_in['deal_value'], 40);
            }
            if (isset($json_in['service']) && trim((string)$json_in['service']) !== '') {
                $sets[] = '`service` = :service';
                $params[':service'] = wo_clean_str($json_in['service'], 160);
            }

            if (empty($sets)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Nothing to update.']);
                exit;
            }

            $sql = 'UPDATE `wo_leads` SET ' . implode(', ', $sets) . ', `updated_at` = NOW() WHERE `ref_id` = :ref_id LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare('SELECT `id` FROM `wo_leads` WHERE `ref_id` = :ref_id LIMIT 1');
                $check->execute([':ref_id' => $ref_id]);
                if (!$check->fetch()) {
                    http_response_code(404);
                    echo json_encode(['status' => 'error', 'message' => 'Lead not found in database.']);
                    exit;
                }
            }

            echo json_encode(['status' => 'success', 'mode' => 'mysql', 'ref_id' => $ref_id]);
            exit;
        }

        if ($action === 'delete') {
            $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
            $stmt = $pdo->prepare('DELETE FROM `wo_leads` WHERE `ref_id` = :ref_id LIMIT 1');
            $stmt->execute([':ref_id' => $ref_id]);
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Lead not found in database.']);
                exit;
            }
            echo json_encode(['status' => 'success', 'mode' => 'mysql', 'deleted_ref_id' => $ref_id]);
            exit;
        }

        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Unsupported action.']);
        exit;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error while processing lead request.']);
        exit;
    }
}

// =========================================================================
// MODE B: PROTECTED JSON FALLBACK (WHEN MYSQL IS NOT CONFIGURED YET)
// =========================================================================
if ($action === 'list') {
    $leads = wo_read_leads_store($leads_file);
    usort($leads, function ($a, $b) {
        return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
    });
    echo json_encode([
        'status' => 'success',
        'mode'   => 'php',
        'leads'  => $leads
    ]);
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'POST method required.']);
    exit;
}

$leads = wo_read_leads_store($leads_file);

if ($action === 'create') {
    $name        = wo_clean_str($json_in['name'] ?? '', 120);
    $phone       = wo_clean_str($json_in['phone'] ?? '', 30);
    $email       = wo_clean_str($json_in['email'] ?? '', 150);
    $service     = wo_clean_str($json_in['service'] ?? 'General Consultation', 150);
    $requirement = wo_clean_str($json_in['requirement'] ?? '', 1500);
    $source_url  = wo_clean_str($json_in['source_url'] ?? 'Manual Entry', 250);
    $status      = in_array($json_in['status'] ?? 'New', $allowed_statuses, true) ? $json_in['status'] : 'New';
    $notes       = wo_clean_str($json_in['notes'] ?? '', 1500);
    $deal_value  = wo_clean_str($json_in['deal_value'] ?? '', 40);

    if ($name === '' || $phone === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Name and Phone are required.']);
        exit;
    }

    $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
    if ($ref_id === '') {
        $ref_id = 'WO-' . date('Ymd') . '-' . strtoupper(substr(md5($name . $phone . microtime()), 0, 5));
    }

    $new_lead = [
        'ref_id'      => $ref_id,
        'created_at'  => date('c'),
        'updated_at'  => date('c'),
        'name'        => $name,
        'phone'       => $phone,
        'email'       => $email ?: 'Not provided',
        'service'     => $service,
        'requirement' => $requirement ?: 'Direct enquiry',
        'source_url'  => $source_url,
        'status'      => $status,
        'notes'       => $notes,
        'deal_value'  => $deal_value
    ];

    array_unshift($leads, $new_lead);
    wo_write_leads_store($leads_file, $leads);

    echo json_encode(['status' => 'success', 'mode' => 'php', 'lead' => $new_lead]);
    exit;
}

if ($action === 'update') {
    $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
    if ($ref_id === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing ref_id.']);
        exit;
    }

    $found = false;
    $updated_lead = null;
    foreach ($leads as &$item) {
        if (($item['ref_id'] ?? '') === $ref_id) {
            if (isset($json_in['status']) && in_array($json_in['status'], $allowed_statuses, true)) {
                $item['status'] = $json_in['status'];
            }
            if (isset($json_in['notes'])) {
                $item['notes'] = wo_clean_str($json_in['notes'], 1500);
            }
            if (isset($json_in['deal_value'])) {
                $item['deal_value'] = wo_clean_str($json_in['deal_value'], 40);
            }
            if (isset($json_in['service']) && trim((string)$json_in['service']) !== '') {
                $item['service'] = wo_clean_str($json_in['service'], 150);
            }
            $item['updated_at'] = date('c');
            $updated_lead = $item;
            $found = true;
            break;
        }
    }
    unset($item);

    if (!$found) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Lead not found.']);
        exit;
    }

    wo_write_leads_store($leads_file, $leads);
    echo json_encode(['status' => 'success', 'mode' => 'php', 'lead' => $updated_lead]);
    exit;
}

if ($action === 'delete') {
    $ref_id = wo_clean_str($json_in['ref_id'] ?? '', 40);
    $before = count($leads);
    $leads = array_values(array_filter($leads, function ($item) use ($ref_id) {
        return ($item['ref_id'] ?? '') !== $ref_id;
    }));

    if (count($leads) === $before) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Lead not found.']);
        exit;
    }

    wo_write_leads_store($leads_file, $leads);
    echo json_encode(['status' => 'success', 'mode' => 'php', 'deleted_ref_id' => $ref_id]);
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Unsupported action.']);
exit;
