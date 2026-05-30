<?php
ob_start();
session_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

define('RZP_KEY_ID',     'rzp_live_SqiKIrbUiIS7zY');
define('RZP_KEY_SECRET', 'b1Kyi9aTEIj8Vu8PovsPx6oS');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean(); http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']); exit;
}

// ── CSRF ──────────────────────────────────────────────────────────────────────
$submitted_token = $_POST['csrf_token'] ?? '';
$session_token   = $_SESSION['csrf_token'] ?? '';
if (empty($session_token) || !hash_equals($session_token, $submitted_token)) {
    ob_end_clean(); http_response_code(403);
    echo json_encode(['error' => 'Security token mismatch. Please refresh the page.']); exit;
}

// ── DB ────────────────────────────────────────────────────────────────────────
include __DIR__ . '/connection.php';

if (!isset($conn) || $conn->connect_error) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']); exit;
}

// ── Inputs ────────────────────────────────────────────────────────────────────
$table_id     = (int)trim($_POST['table_id']    ?? 0);
$booking_date = trim($_POST['booking_date']     ?? '');
$booking_time = trim($_POST['booking_time']     ?? '');

// ── Validate ──────────────────────────────────────────────────────────────────
if ($table_id <= 0) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Please select a valid table.']); exit;
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $booking_date)) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Please select a valid booking date.']); exit;
}
if ($booking_date < date('Y-m-d')) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Booking date cannot be in the past.']); exit;
}
if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $booking_time)) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Please select a valid booking time.']); exit;
}

$booking_time_norm = date('H:i:s', strtotime($booking_time));

// ── Fetch table ───────────────────────────────────────────────────────────────
$stmt = $conn->prepare("SELECT name, price FROM `tables` WHERE id = ?");
if (!$stmt) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'DB prepare error: ' . $conn->error]); exit;
}
$stmt->bind_param('i', $table_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Table not found in database.']); exit;
}

$amount_inr   = (float)$row['price'];
$amount_paise = (int)round($amount_inr * 100);

if ($amount_paise <= 0) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Table price is zero or invalid.']); exit;
}

// ── 1-HOUR SLOT CONFLICT CHECK ────────────────────────────────────────────────
$slotStmt = $conn->prepare("
    SELECT id, booking_time
    FROM   table_bookings
    WHERE  table_id     = ?
      AND  booking_date = ?
      AND  ABS(TIME_TO_SEC(TIMEDIFF(booking_time, ?))) < 3600
    LIMIT  1
");
if (!$slotStmt) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'DB slot-check error: ' . $conn->error]); exit;
}
$slotStmt->bind_param('iss', $table_id, $booking_date, $booking_time_norm);
$slotStmt->execute();
$conflict = $slotStmt->get_result()->fetch_assoc();
$slotStmt->close();

if ($conflict) {
    $cTime    = date('h:i A', strtotime($conflict['booking_time']));
    $cTimeEnd = date('h:i A', strtotime($conflict['booking_time']) + 3600);
    ob_end_clean(); http_response_code(409);
    echo json_encode([
        'error' => "This table is already booked from {$cTime} to {$cTimeEnd} on that date. Please choose a different time or table."
    ]); exit;
}

// ── Create Razorpay Order ─────────────────────────────────────────────────────
$payload = json_encode([
    'amount'          => $amount_paise,
    'currency'        => 'INR',
    'receipt'         => 'tbl_' . time() . '_' . $table_id,
    'payment_capture' => 1,
    'notes'           => [
        'table_id'     => $table_id,
        'table_name'   => $row['name'],
        'booking_date' => $booking_date,
        'booking_time' => $booking_time_norm,
    ],
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_USERPWD        => RZP_KEY_ID . ':' . RZP_KEY_SECRET,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Content-Length: ' . strlen($payload)],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    error_log('Razorpay cURL error (table): ' . $curlErr);
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'Could not connect to Razorpay: ' . $curlErr]); exit;
}

$order = json_decode($response, true);
if ($httpCode !== 200 || empty($order['id'])) {
    error_log('Razorpay API error (table): ' . $response);
    $errMsg = $order['error']['description'] ?? ('Razorpay HTTP ' . $httpCode);
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'Payment gateway error: ' . $errMsg]); exit;
}

ob_end_clean();
echo json_encode([
    'order_id'     => $order['id'],
    'amount'       => $amount_paise,
    'amount_inr'   => $amount_inr,
    'currency'     => 'INR',
    'key_id'       => RZP_KEY_ID,
    'table_name'   => $row['name'],
    'booking_date' => $booking_date,
    'booking_time' => $booking_time_norm,
]);