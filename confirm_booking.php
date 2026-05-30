<?php
// ── confirm_booking.php (no Composer required — uses hash_hmac) ──────────────
session_start();

ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');
ob_start();

// define('RZP_KEY_ID',     'rzp_test_SoQ59gSW5NPAiQ');
// define('RZP_KEY_SECRET', '05ry6Dk1HfmAPNBPM9gfrsEz');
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

// ── Razorpay payment fields ───────────────────────────────────────────────────
$rzp_order_id   = trim($_POST['razorpay_order_id']   ?? '');
$rzp_payment_id = trim($_POST['razorpay_payment_id'] ?? '');
$rzp_signature  = trim($_POST['razorpay_signature']  ?? '');

if (!$rzp_order_id || !$rzp_payment_id || !$rzp_signature) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Missing payment details.']);
    exit;
}

// ── Verify Razorpay signature (pure PHP — no SDK needed) ─────────────────────
// Razorpay signature = HMAC-SHA256(order_id + "|" + payment_id, secret)
$expected_signature = hash_hmac(
    'sha256',
    $rzp_order_id . '|' . $rzp_payment_id,
    RZP_KEY_SECRET
);

if (!hash_equals($expected_signature, $rzp_signature)) {
    error_log('Razorpay signature mismatch for payment: ' . $rzp_payment_id);
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Payment verification failed. Please contact support.']);
    exit;
}

// ── DB connection ────────────────────────────────────────────────────────────
include __DIR__ . '/connection.php'; // provides $conn

// ── Sanitise form fields ─────────────────────────────────────────────────────
function clean(string $v): string { return trim(strip_tags($v)); }

$name     = clean($_POST['name']     ?? '');
$phone    = clean($_POST['phone']    ?? '');
$email    = trim($_POST['email']     ?? '');
$date     = clean($_POST['date']     ?? '');
$time     = clean($_POST['time']     ?? '');
$guests   = (int)($_POST['guests']   ?? 0);
$event_id = (int)($_POST['event_id'] ?? 0);
$message  = clean($_POST['message']  ?? '');
$ip       = $_SERVER['REMOTE_ADDR']  ?? null;

// ── Sanitise platter IDs (optional, multiple) ─────────────────────────────────
$raw_platter_ids = $_POST['platter_ids'] ?? [];
$platter_ids     = array_values(
    array_filter(
        array_map('intval', (array)$raw_platter_ids),
        fn($v) => $v > 0
    )
);
// Store as JSON string — NULL when none selected
$platters_json = !empty($platter_ids) ? json_encode($platter_ids) : null;

$errors = [];

if ($name === '' || mb_strlen($name) > 150)           $errors[] = 'Invalid name.';
if ($phone === '' || mb_strlen($phone) > 30)           $errors[] = 'Invalid phone.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors[] = 'Invalid email.';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))      $errors[] = 'Invalid date.';
elseif (strtotime($date) < strtotime(date('Y-m-d')))  $errors[] = 'Date cannot be in the past.';
if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time))   $errors[] = 'Invalid time.';
if ($guests < 1 || $guests > 9999)                     $errors[] = 'Invalid guest count.';

$amount = 0;
if ($event_id <= 0) {
    $errors[] = 'Invalid event.';
} else {
    $evtStmt = $conn->prepare("SELECT amount FROM events WHERE id = ?");
    $evtStmt->bind_param('i', $event_id);
    $evtStmt->execute();
    $evtRow = $evtStmt->get_result()->fetch_assoc();
    $evtStmt->close();
    if (!$evtRow) $errors[] = 'Event not found.';
    else $amount = $evtRow['amount'];
}

// ── Validate platter IDs against DB (if any provided) ────────────────────────
if (!empty($platter_ids)) {
    $placeholders = implode(',', array_fill(0, count($platter_ids), '?'));
    $types        = str_repeat('i', count($platter_ids));
    $pStmt        = $conn->prepare("SELECT COUNT(*) as cnt FROM menu_image WHERE id IN ($placeholders)");
    $pStmt->bind_param($types, ...$platter_ids);
    $pStmt->execute();
    $pRow = $pStmt->get_result()->fetch_assoc();
    $pStmt->close();
    if ((int)$pRow['cnt'] !== count($platter_ids)) {
        $errors[] = 'One or more selected platters are invalid.';
    }
}

if (!empty($errors)) {
    ob_end_clean();
    http_response_code(422);
    echo json_encode(['error' => implode(' ', $errors)]);
    exit;
}

// ── Insert booking ────────────────────────────────────────────────────────────
$stmt = $conn->prepare("
    INSERT INTO bookings
        (name, phone, email, booking_date, booking_time, total_guests,
         event_id, amount, message, selected_platters, razorpay_payment_id, ip_address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'DB prepare failed: ' . $conn->error]);
    exit;
}

// bind: s s s s s i i d s s s s
// name phone email date time guests event_id amount message platters_json payment_id ip
$stmt->bind_param('sssssiidssss',
    $name, $phone, $email, $date, $time,
    $guests, $event_id, $amount, $message,
    $platters_json, $rzp_payment_id, $ip
);

if ($stmt->execute()) {
    $booking_id = $conn->insert_id;
    $stmt->close();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    ob_end_clean();
    echo json_encode([
        'success'    => true,
        'booking_id' => $booking_id,
        'message'    => "Thank you, {$name}! Your reservation has been confirmed and payment received. We'll be in touch within 24 hours.",
    ]);
} else {
    error_log('Booking insert error: ' . $conn->error);
    $stmt->close();
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => "Payment received (ID: {$rzp_payment_id}) but booking save failed. Please call us directly."]);
}

$conn->close();