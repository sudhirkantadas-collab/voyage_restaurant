<?php
session_start();
include "../connection.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';

// UPDATE
if ($action === 'edit') {
    $id    = (int)$_POST['id'];
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $sql = "UPDATE tables SET name='$name', price='$price' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'id' => $id, 'name' => $name, 'price' => $price]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

// DELETE
if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM tables WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);