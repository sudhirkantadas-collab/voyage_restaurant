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

// ── Razorpay fields ───────────────────────────────────────────────────────────
$rzp_order_id   = trim($_POST['razorpay_order_id']   ?? '');
$rzp_payment_id = trim($_POST['razorpay_payment_id'] ?? '');
$rzp_signature  = trim($_POST['razorpay_signature']  ?? '');

if (!$rzp_order_id || !$rzp_payment_id || !$rzp_signature) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Missing payment details.']); exit;
}

// ── Verify Razorpay signature ─────────────────────────────────────────────────
$expected = hash_hmac('sha256', $rzp_order_id . '|' . $rzp_payment_id, RZP_KEY_SECRET);
if (!hash_equals($expected, $rzp_signature)) {
    error_log('Razorpay sig mismatch: ' . $rzp_payment_id);
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Payment verification failed. Please contact support.']); exit;
}

// ── DB ────────────────────────────────────────────────────────────────────────
include __DIR__ . '/connection.php';

if (!isset($conn) || $conn->connect_error) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']); exit;
}

// ── Sanitise inputs ───────────────────────────────────────────────────────────
function tbl_clean(string $v): string { return trim(strip_tags($v)); }

$name         = tbl_clean($_POST['name']        ?? '');
$phone        = tbl_clean($_POST['phone']       ?? '');
$email        = trim($_POST['email']            ?? '');
$table_id     = (int)($_POST['table_id']        ?? 0);
$booking_date = trim($_POST['booking_date']     ?? '');
$booking_time = trim($_POST['booking_time']     ?? '');
$ip           = $_SERVER['REMOTE_ADDR']         ?? null;

// ── Menu IDs ──────────────────────────────────────────────────────────────────
$raw_menu_ids  = $_POST['menu_ids'] ?? [];
$menu_ids      = array_values(array_filter(array_map('intval', (array)$raw_menu_ids), fn($v) => $v > 0));
$menu_ids_json = !empty($menu_ids) ? json_encode($menu_ids) : null;

// ── Validate ──────────────────────────────────────────────────────────────────
$errors = [];
if ($name  === '' || mb_strlen($name)  > 150)               $errors[] = 'Invalid name.';
if ($phone === '' || mb_strlen($phone) > 30)                 $errors[] = 'Invalid phone.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))              $errors[] = 'Invalid email.';
if ($table_id <= 0)                                          $errors[] = 'Invalid table.';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $booking_date))    $errors[] = 'Invalid booking date.';
elseif ($booking_date < date('Y-m-d'))                       $errors[] = 'Booking date cannot be in the past.';
if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $booking_time)) $errors[] = 'Invalid booking time.';

if (!empty($errors)) {
    ob_end_clean(); http_response_code(422);
    echo json_encode(['error' => implode(' ', $errors)]); exit;
}

$booking_time_norm = date('H:i:s', strtotime($booking_time));

// ── Fetch table ───────────────────────────────────────────────────────────────
$tStmt = $conn->prepare("SELECT name, price FROM `tables` WHERE id = ?");
if (!$tStmt) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'DB error: ' . $conn->error]); exit;
}
$tStmt->bind_param('i', $table_id);
$tStmt->execute();
$tRow = $tStmt->get_result()->fetch_assoc();
$tStmt->close();

if (!$tRow) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Table not found.']); exit;
}
$amount = (float)$tRow['price'];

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
        'error' => "This table is already reserved from {$cTime} to {$cTimeEnd} on the selected date. Please choose a different time or table."
    ]); exit;
}

// ── Validate menu IDs ─────────────────────────────────────────────────────────
if (!empty($menu_ids)) {
    $placeholders = implode(',', array_fill(0, count($menu_ids), '?'));
    $types        = str_repeat('i', count($menu_ids));
    $mStmt        = $conn->prepare("SELECT COUNT(*) AS cnt FROM menu_items WHERE id IN ($placeholders)");
    if ($mStmt) {
        $mStmt->bind_param($types, ...$menu_ids);
        $mStmt->execute();
        $mRow = $mStmt->get_result()->fetch_assoc();
        $mStmt->close();
        if ((int)$mRow['cnt'] !== count($menu_ids)) {
            ob_end_clean(); http_response_code(422);
            echo json_encode(['error' => 'One or more selected menu items are invalid.']); exit;
        }
    }
}

// ── Duplicate payment guard ───────────────────────────────────────────────────
$dupStmt = $conn->prepare("SELECT id FROM table_bookings WHERE razorpay_payment_id = ? LIMIT 1");
if ($dupStmt) {
    $dupStmt->bind_param('s', $rzp_payment_id);
    $dupStmt->execute();
    if ($dupStmt->get_result()->num_rows > 0) {
        $dupStmt->close();
        ob_end_clean();
        $fDate = date('d M Y', strtotime($booking_date));
        $fTime = date('h:i A', strtotime($booking_time_norm));
        echo json_encode([
            'success' => true,
            'message' => "Your table ({$tRow['name']}) on {$fDate} at {$fTime} is already confirmed, {$name}! See you at Voyage.",
        ]); exit;
    }
    $dupStmt->close();
}

// ── INSERT ────────────────────────────────────────────────────────────────────
// Columns: name, phone, email, table_id, booking_date, booking_time,
//          selected_menu_items, amount, razorpay_payment_id, razorpay_order_id, ip_address
// Types:   s     s      s      i        s             s
//          s                   d         s                   s                  s
// = 11 params → 'sssisssdsss'
$stmt = $conn->prepare("
    INSERT INTO table_bookings
        (name, phone, email, table_id, booking_date, booking_time,
         selected_menu_items, amount, razorpay_payment_id, razorpay_order_id, ip_address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    error_log('DB prepare failed: ' . $conn->error);
    ob_end_clean(); http_response_code(500);
    echo json_encode(['error' => 'DB prepare failed: ' . $conn->error]); exit;
}

$stmt->bind_param('sssisssdsss',
    $name,
    $phone,
    $email,
    $table_id,
    $booking_date,
    $booking_time_norm,
    $menu_ids_json,
    $amount,
    $rzp_payment_id,
    $rzp_order_id,
    $ip
);

if ($stmt->execute()) {
    $booking_id = $conn->insert_id;
    $stmt->close();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $fDate    = date('d M Y', strtotime($booking_date));
    $fTime    = date('h:i A', strtotime($booking_time_norm));
    $fTimeEnd = date('h:i A', strtotime($booking_time_norm) + 3600);

    ob_end_clean();
    echo json_encode([
        'success'    => true,
        'booking_id' => $booking_id,
        'message'    => "Thank you, {$name}! Your table ({$tRow['name']}) is confirmed for {$fDate} at {$fTime}–{$fTimeEnd}. We look forward to welcoming you at Voyage!",
    ]);
} else {
    error_log('Table booking insert error: ' . $conn->error);
    $stmt->close();
    ob_end_clean(); http_response_code(500);
    echo json_encode([
        'error' => "Payment received (ID: {$rzp_payment_id}) but booking save failed. Please call us directly.",
    ]);
}

$conn->close();