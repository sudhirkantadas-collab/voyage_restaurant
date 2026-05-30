<?php
session_start();
include "../connection.php";

header('Content-Type: application/json');

// Block if not logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Mark as read
if (isset($_POST['id'])) {
    $id  = (int)$_POST['id'];
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid ID']);
        exit;
    }
    $sql = "UPDATE contact_messages SET is_read=1 WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

// Delete
if (isset($_POST['delete_id'])) {
    $id  = (int)$_POST['delete_id'];
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid ID']);
        exit;
    }
    $sql = "DELETE FROM contact_messages WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'No valid action']);
?>