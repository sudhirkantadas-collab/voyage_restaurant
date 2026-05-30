<?php
require_once 'auth_check.php';
include "../connection.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$id = (int)$_POST['id'];

// Get image path before deleting
$row = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT image FROM menu_items WHERE id = $id")
);

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Item not found.']);
    exit;
}

if (mysqli_query($conn, "DELETE FROM menu_items WHERE id = $id")) {
    // Only delete image if it's inside the menu upload folder (don't delete original assets)
    if ($row['image']
        && strpos($row['image'], 'assets/images/menu/') === 0
        && file_exists('../' . $row['image'])) {
        @unlink('../' . $row['image']);
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}
?>