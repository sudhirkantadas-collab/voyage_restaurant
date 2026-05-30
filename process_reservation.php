<?php
// ── process_reservation.php ──────────────────────────────────────────────────
session_start();
include 'connection.php'; // provides $conn (mysqli)

// ── Only accept POST ─────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservation.php');
    exit;
}

// ── CSRF check ───────────────────────────────────────────────────────────────
$submitted_token = $_POST['csrf_token'] ?? '';
$session_token   = $_SESSION['csrf_token'] ?? '';

if (!hash_equals($session_token, $submitted_token)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Security token mismatch. Please try again.'];
    header('Location: reservation.php#book-a-table');
    exit;
}
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// ── Helper ───────────────────────────────────────────────────────────────────
function clean(string $val): string {
    return trim(strip_tags($val));
}

// ── Collect & sanitise ───────────────────────────────────────────────────────
$name     = clean($_POST['name']    ?? '');
$phone    = clean($_POST['phone']   ?? '');
$email    = trim($_POST['email']    ?? '');
$date     = clean($_POST['date']    ?? '');
$time     = clean($_POST['time']    ?? '');
$guests   = (int)($_POST['guests']  ?? 0);
$event_id = (int)($_POST['event_id'] ?? 0);
$message  = clean($_POST['message'] ?? '');
$ip       = $_SERVER['REMOTE_ADDR'] ?? null;

// ── Validate ─────────────────────────────────────────────────────────────────
$errors = [];

if ($name === '' || mb_strlen($name) > 150)
    $errors[] = 'Please enter a valid name (max 150 characters).';

if ($phone === '' || mb_strlen($phone) > 30)
    $errors[] = 'Please enter a valid phone number.';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255)
    $errors[] = 'Please enter a valid email address.';

if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))
    $errors[] = 'Please select a valid date.';
elseif (strtotime($date) < strtotime(date('Y-m-d')))
    $errors[] = 'The booking date cannot be in the past.';

if ($time === '' || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time))
    $errors[] = 'Please select a valid time.';

if ($guests < 1 || $guests > 9999)
    $errors[] = 'Please enter a valid number of guests (1–9999).';

// ── Validate event_id & fetch amount server-side ──────────────────────────────
$amount = 0;
if ($event_id <= 0) {
    $errors[] = 'Please select a valid event type.';
} else {
    $evtStmt = $conn->prepare("SELECT amount FROM events WHERE id = ?");
    $evtStmt->bind_param('i', $event_id);
    $evtStmt->execute();
    $evtResult = $evtStmt->get_result();
    $evtRow    = $evtResult->fetch_assoc();
    $evtStmt->close();

    if (!$evtRow)
        $errors[] = 'Please select a valid event type.';
    else
        $amount = $evtRow['amount'];
}

// ── Return errors ─────────────────────────────────────────────────────────────
if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => implode(' ', $errors)];
    header('Location: reservation.php#book-a-table');
    exit;
}

// ── Insert ────────────────────────────────────────────────────────────────────
$stmt = $conn->prepare("
    INSERT INTO bookings
        (name, phone, email, booking_date, booking_time, total_guests, event_id, amount, message, ip_address)
    VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param('sssssiidss',
    $name, $phone, $email, $date, $time,
    $guests, $event_id, $amount, $message, $ip
);

if ($stmt->execute()) {
    $ref = $conn->insert_id;
    $stmt->close();
    $_SESSION['flash'] = [
        'type'    => 'success',
        'message' => "Thank you, $name! Your reservation  has been received. We'll confirm within 24 hours.",
    ];
} else {
    error_log('Booking insert error: ' . $conn->error);
    $stmt->close();
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Your reservation could not be saved. Please try again or call us directly.',
    ];
}

$conn->close();
header('Location: reservation.php#book-a-table');
exit;