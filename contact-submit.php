<?php
/**
 * Web Optimizer - Secure Executive Lead & Proposal Submission Endpoint
 * Protected against Malware Injection, XSS, Header Injection & Bot Spam
 * Saves incoming leads into MySQL (`wo_leads` table) + Email + JSON Backup.
 * https://www.weboptimizer.in | Founder: Hrushikesh Swain (+91 7735973818)
 */
require_once __DIR__ . '/includes/security-and-seo.php';
require_once __DIR__ . '/includes/db.php';

wo_send_api_cors_headers();

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method Not Allowed. Please submit via the official form.'
    ]);
    exit;
}

// Check Honeypot field (bots fill hidden fields)
$honeypot = trim($_POST['website_url_hp'] ?? '');
if ($honeypot !== '') {
    echo json_encode([
        'status' => 'success',
        'ref_id' => 'WO-' . date('Ymd') . '-BOT',
        'message' => 'Thank you! Your inquiry has been received.'
    ]);
    exit;
}

function wo_clean_input($str, $max_len = 500) {
    $str = strip_tags((string)$str);
    $str = preg_replace('/[\r\n\t]+/', ' ', $str);
    $str = trim($str);
    return mb_substr($str, 0, $max_len, 'UTF-8');
}

$name    = wo_clean_input($_POST['lead_name'] ?? $_POST['modal_name'] ?? '', 120);
$raw_email = trim($_POST['lead_email'] ?? $_POST['modal_email'] ?? '');
$email   = $raw_email !== '' ? (filter_var($raw_email, FILTER_VALIDATE_EMAIL) ?: 'Not provided') : 'Not provided';
$raw_phone = wo_clean_input($_POST['lead_phone'] ?? $_POST['modal_phone'] ?? '', 30);
$phone_code = wo_clean_input($_POST['lead_phone_code'] ?? $_POST['modal_phone_code'] ?? '+91', 10);
$phone_digits = preg_replace('/\D+/', '', $raw_phone);
if (strlen($phone_digits) === 12 && strpos($phone_digits, '91') === 0) {
    $phone_digits = substr($phone_digits, 2);
} elseif (strlen($phone_digits) === 11 && strpos($phone_digits, '0') === 0) {
    $phone_digits = substr($phone_digits, 1);
} elseif (strlen($phone_digits) > 10) {
    $phone_digits = substr($phone_digits, -10);
}
$phone   = (strlen($phone_digits) === 10) ? ($phone_code . ' ' . $phone_digits) : '';
$service = wo_clean_input($_POST['lead_service'] ?? $_POST['modal_service'] ?? 'General Service Enquiry', 150);
$message = strip_tags(trim($_POST['lead_message'] ?? $_POST['modal_message'] ?? ''));
$message = mb_substr($message, 0, 2000, 'UTF-8');
$page_url = wo_clean_input($_POST['page_url'] ?? '', 250);
$client_ip = wo_clean_input($_SERVER['REMOTE_ADDR'] ?? 'Unknown', 64);

if ($name === '' || $phone === '') {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Please enter your Name and a valid 10-digit Phone/WhatsApp Number.'
    ]);
    exit;
}

// Optional Server-Side Google reCAPTCHA v2 Verification
$recaptcha_secret = wo_get_recaptcha_secret();
if ($recaptcha_secret !== '') {
    $recaptcha_response = trim($_POST['g-recaptcha-response'] ?? '');
    if ($recaptcha_response === '') {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Please complete the "I\'m not a robot" verification.'
        ]);
        exit;
    }
    $verify_payload = http_build_query([
        'secret'   => $recaptcha_secret,
        'response' => $recaptcha_response,
        'remoteip' => $client_ip
    ]);
    $verify_ctx = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $verify_payload,
            'timeout' => 5
        ]
    ]);
    $verify_json = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $verify_ctx);
    $verify_data = $verify_json ? json_decode($verify_json, true) : null;
    if (empty($verify_data['success'])) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'reCAPTCHA verification failed. Please try again.'
        ]);
        exit;
    }
}

$ref_id = 'WO-' . date('Ymd') . '-' . strtoupper(substr(md5($name . $phone . microtime()), 0, 5));
$req_text = $message !== '' ? $message : 'Requested direct consultation.';
$src_text = $page_url !== '' ? $page_url : 'Website Form';

// 1. Primary Persistence: MySQL / MariaDB Database (`wo_leads`)
$stored_in = 'email_only';
$pdo = wo_get_pdo();
if ($pdo !== null) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO `wo_leads`
              (`ref_id`, `name`, `phone`, `email`, `service`, `requirement`, `source_url`, `client_ip`, `status`, `deal_value`, `notes`)
            VALUES
              (:ref_id, :name, :phone, :email, :service, :requirement, :source_url, :client_ip, 'New', '', '')
        ");
        $stmt->execute([
            ':ref_id'      => $ref_id,
            ':name'        => $name,
            ':phone'       => $phone,
            ':email'       => $email,
            ':service'     => $service,
            ':requirement' => $req_text,
            ':source_url'  => $src_text,
            ':client_ip'   => $client_ip
        ]);
        $stored_in = 'mysql';
    } catch (Throwable $e) {
        // Fallback to JSON store below
    }
}

// 2. Fallback / Local Backup: Protected data/leads.json
if ($stored_in !== 'mysql') {
    $data_dir = __DIR__ . '/data';
    $leads_file = $data_dir . '/leads.json';
    if (!is_dir($data_dir)) {
        @mkdir($data_dir, 0755, true);
    }
    $fp = @fopen($leads_file, 'c+');
    if ($fp && flock($fp, LOCK_EX)) {
        $raw_existing = stream_get_contents($fp);
        $existing_leads = $raw_existing ? json_decode($raw_existing, true) : [];
        if (!is_array($existing_leads)) {
            $existing_leads = [];
        }
        array_unshift($existing_leads, [
            'ref_id'      => $ref_id,
            'created_at'  => date('c'),
            'updated_at'  => date('c'),
            'name'        => $name,
            'phone'       => $phone,
            'email'       => $email,
            'service'     => $service,
            'requirement' => $req_text,
            'source_url'  => $src_text,
            'status'      => 'New',
            'notes'       => '',
            'deal_value'  => ''
        ]);
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode(array_values($existing_leads), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        $stored_in = 'json';
    }
}

// 3. Dual Email Delivery to BOTH info@weboptimizer.in & weboptimizer.in@gmail.com
$subject = "[$ref_id] New Customer Enquiry: $service - $name ($phone)";
$headers  = "From: Web Optimizer Portal <noreply@weboptimizer.in>\r\n";
$headers .= "Cc: weboptimizer.in@gmail.com\r\n";
if ($email !== 'Not provided') {
    $headers .= "Reply-To: $email\r\n";
}
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$body  = "==========================================================\n";
$body .= "WEB OPTIMIZER - NEW CUSTOMER ENQUIRY ($ref_id)\n";
$body .= "==========================================================\n\n";
$body .= "Reference ID : $ref_id\n";
$body .= "Client Name  : $name\n";
$body .= "Email        : $email\n";
$body .= "Phone/WA     : $phone\n";
$body .= "Service      : $service\n";
$body .= "Source Page  : $src_text\n";
$body .= "Stored In    : " . strtoupper($stored_in) . "\n";
$body .= "Timestamp    : " . date('Y-m-d H:i:s P') . "\n";
$body .= "Client IP    : $client_ip\n\n";
$body .= "Project Details / Scope:\n";
$body .= "----------------------------------------------------------\n";
$body .= $req_text . "\n";
$body .= "==========================================================\n";

@mail('info@weboptimizer.in', $subject, $body, $headers);
@mail('weboptimizer.in@gmail.com', $subject, $body, $headers);

$wa_text = "Hello Web Optimizer (Ref: $ref_id),\n\nName: $name\nEmail: $email\nPhone: $phone\nService: $service\n\nProject Details:\n" . $req_text;
$wa_url = 'https://wa.me/917735973818?text=' . rawurlencode($wa_text);

echo json_encode([
    'status'       => 'success',
    'ref_id'       => $ref_id,
    'storage'      => $stored_in,
    'message'      => "Thank you, {$name}! Your inquiry ({$ref_id}) has been registered. Senior Developer Hrushikesh Swain will review and respond within 2 hours.",
    'whatsapp_url' => $wa_url
]);
exit;
