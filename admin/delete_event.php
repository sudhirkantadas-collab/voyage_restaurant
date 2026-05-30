<?php
require_once 'auth_check.php';
include "../connection.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$id = (int)$_POST['id'];

// Check if any bookings reference this event
$check = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE event_id = $id")
);

if ($check['total'] > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Cannot delete: ' . $check['total'] . ' booking(s) are linked to this event.'
    ]);
    exit;
}

// Get image path before deleting
$ev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM events WHERE id = $id"));

if (mysqli_query($conn, "DELETE FROM events WHERE id = $id")) {
    // Delete image file if exists
    if ($ev && $ev['image'] && file_exists('../' . $ev['image'])) {
        @unlink('../' . $ev['image']);
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}
?>