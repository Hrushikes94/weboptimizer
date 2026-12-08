<?php
/**
 * Web Optimizer - Private Lead Management Dashboard API (PHP / XAMPP / cPanel Mode)
 * Stores & updates leads in protected data/leads.json with file locking.
 * Protected by Admin Passcode (env WO_DASHBOARD_PIN or default 'WO2026').
 */
require_once __DIR__ . '/includes/security-and-seo.php';

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

$expected_pin = getenv('WO_DASHBOARD_PIN') ?: 'WO2026';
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

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$raw_body = file_get_contents('php://input');
$json_in = $raw_body ? json_decode($raw_body, true) : null;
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

    echo json_encode(['status' => 'success', 'lead' => $new_lead]);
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
    echo json_encode(['status' => 'success', 'lead' => $updated_lead]);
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
    echo json_encode(['status' => 'success', 'deleted_ref_id' => $ref_id]);
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Unsupported action.']);
exit;
