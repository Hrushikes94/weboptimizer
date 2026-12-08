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
$pin    = $_SERVER['HTTP_X_ADMIN_PIN'] ?? $_GET['pin'] ?? $_POST['pin'] ?? ($json_in['pin'] ?? '');

if (!hash_equals($expected_pin, (string)$pin)) {
    http_response_code(401);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid dashboard passcode.'
    ]);
    exit;
}

$allowed_statuses = ['New', 'Contacted', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'];
$pdo = wo_get_pdo();

// =========================================================================
// MODE A: MYSQL / MARIADB SERVER DATABASE (`wo_leads` table)
// =========================================================================
if ($pdo !== null) {
    try {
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
