<?php
// ── table_booking_action.php ──────────────────────────────────────────────────
// Admin AJAX handler for table bookings (delete).
// ─────────────────────────────────────────────────────────────────────────────
session_start();
include "../connection.php";

header('Content-Type: application/json');

// Auth check
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$action = trim($_POST['action'] ?? '');
$id     = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid booking ID.']);
    exit;
}

// ── DELETE ────────────────────────────────────────────────────────────────────
if ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM table_bookings WHERE id = ?");
    if (!$stmt) {
        echo json_encode(['success' => false, 'error' => 'DB error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['success' => true]);
    } else {
        $err = $conn->error;
        $stmt->close();
        echo json_encode(['success' => false, 'error' => $err]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action.']);
$conn->close();