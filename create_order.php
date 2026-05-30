<?php
// ── create_order.php (no Composer required — uses cURL) ─────────────────────
session_start();

ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');
ob_start();

define('RZP_KEY_ID',     'rzp_live_SqiKIrbUiIS7zY');
define('RZP_KEY_SECRET', 'b1Kyi9aTEIj8Vu8PovsPx6oS');

// ── Only POST ────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// ── CSRF check ───────────────────────────────────────────────────────────────
$submitted_token = $_POST['csrf_token'] ?? '';
$session_token   = $_SESSION['csrf_token'] ?? '';

if (empty($session_token) || !hash_equals($session_token, $submitted_token)) {
    ob_end_clean();
    http_response_code(403);
    echo json_encode(['error' => 'Security token mismatch. Please refresh the page and try again.']);
    exit;
}

// ── DB connection ────────────────────────────────────────────────────────────
$connFile = __DIR__ . '/connection.php';
if (!file_exists($connFile)) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'connection.php not found']);
    exit;
}
include $connFile; // provides $conn

// ── Validate event_id and fetch amount ───────────────────────────────────────
$event_id = (int)($_POST['event_id'] ?? 0);
if ($event_id <= 0) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Please select a valid event type.']);
    exit;
}

$evtStmt = $conn->prepare("SELECT amount FROM events WHERE id = ?");
if (!$evtStmt) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'DB error: ' . $conn->error]);
    exit;
}
$evtStmt->bind_param('i', $event_id);
$evtStmt->execute();
$evtRow = $evtStmt->get_result()->fetch_assoc();
$evtStmt->close();

if (!$evtRow) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Event not found in database.']);
    exit;
}

$amount_inr   = (float)$evtRow['amount'];
$amount_paise = (int)round($amount_inr * 100);

if ($amount_paise <= 0) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Event amount is zero or invalid.']);
    exit;
}

// ── Create Razorpay Order via cURL (no SDK needed) ───────────────────────────
$payload = json_encode([
    'amount'          => $amount_paise,
    'currency'        => 'INR',
    'receipt'         => 'rcpt_' . time(),
    'payment_capture' => 1,
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_USERPWD        => RZP_KEY_ID . ':' . RZP_KEY_SECRET,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload),
    ],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    error_log('Razorpay cURL error: ' . $curlErr);
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Could not connect to Razorpay: ' . $curlErr]);
    exit;
}

$order = json_decode($response, true);

if ($httpCode !== 200 || empty($order['id'])) {
    error_log('Razorpay API error: ' . $response);
    $errMsg = $order['error']['description'] ?? ('Razorpay returned HTTP ' . $httpCode);
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Payment gateway error: ' . $errMsg]);
    exit;
}

ob_end_clean();
echo json_encode([
    'order_id'   => $order['id'],
    'amount'     => $amount_paise,
    'amount_inr' => $amount_inr,
    'currency'   => 'INR',
    'key_id'     => RZP_KEY_ID,
]);