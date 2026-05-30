<?php
// ── table_get_slots.php ───────────────────────────────────────────────────────
// Returns which table IDs are booked (within 1-hour window) for a given date+time.
// Called by the Step 2 table grid to grey out unavailable tables.
// ─────────────────────────────────────────────────────────────────────────────
ob_start();
session_start();

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ob_end_clean(); http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']); exit;
}

$date = trim($_GET['date'] ?? '');
$time = trim($_GET['time'] ?? '');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Invalid date.']); exit;
}
if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
    ob_end_clean(); http_response_code(400);
    echo json_encode(['error' => 'Invalid time.']); exit;
}

$time_norm = date('H:i:s', strtotime($time));

include __DIR__ . '/connection.php';

if (!isset($conn) || $conn->connect_error) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['booked_table_ids' => []]); exit;
}

// Return every table_id that has a booking within 1 hour of the requested time
// on the requested date — mirrors the exact conflict logic in the PHP backends.
$stmt = $conn->prepare("
    SELECT DISTINCT table_id
    FROM   table_bookings
    WHERE  booking_date = ?
      AND  ABS(TIME_TO_SEC(TIMEDIFF(booking_time, ?))) < 3600
");

if (!$stmt) {
    ob_end_clean(); http_response_code(500);
    echo json_encode(['booked_table_ids' => []]); exit;
}

$stmt->bind_param('ss', $date, $time_norm);
$stmt->execute();
$result = $stmt->get_result();

$booked_table_ids = [];
while ($row = $result->fetch_assoc()) {
    $booked_table_ids[] = (int)$row['table_id'];
}

$stmt->close();
$conn->close();

ob_end_clean();
echo json_encode(['booked_table_ids' => $booked_table_ids]);