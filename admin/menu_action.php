<?php
session_start();
include "../connection.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';

// ── EDIT ──
if ($action === 'edit') {
    $id         = (int)$_POST['id'];
    $image_name = mysqli_real_escape_string($conn, trim($_POST['image_name']));
    $price      = mysqli_real_escape_string($conn, trim($_POST['price']));

    if ($id <= 0 || empty($image_name) || $price === '') {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit;
    }

    $path_update_sql = "";

    if (!empty($_FILES['new_file']['name'])) {
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_image_size      = 10 * 1024 * 1024; // 10MB

        $tmp_name  = $_FILES['new_file']['tmp_name'];
        $mime_type = mime_content_type($tmp_name);
        $file_size = $_FILES['new_file']['size'];
        $orig_name = $_FILES['new_file']['name'];

        if (!in_array($mime_type, $allowed_image_types)) {
            echo json_encode(['success' => false, 'error' => 'Invalid file type: ' . $mime_type]);
            exit;
        }

        if ($file_size > $max_image_size) {
            echo json_encode(['success' => false, 'error' => 'Image exceeds 10MB limit']);
            exit;
        }

        $upload_dir = __DIR__ . '/uploads/menu_images/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $ext      = pathinfo($orig_name, PATHINFO_EXTENSION);
        $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
        $new_path = 'uploads/menu_images/' . $new_name;

        if (!move_uploaded_file($tmp_name, __DIR__ . '/' . $new_path)) {
            echo json_encode(['success' => false, 'error' => 'Failed to upload new image']);
            exit;
        }

        // Delete old image from disk
        $old_res = mysqli_query($conn, "SELECT path FROM menu_image WHERE id=$id");
        $old_row = mysqli_fetch_assoc($old_res);
        if ($old_row) {
            $old_real = realpath(__DIR__ . '/' . $old_row['path']);
            $base     = realpath(__DIR__ . '/uploads');
            if ($old_real && $base && strpos($old_real, $base) === 0 && file_exists($old_real)) {
                unlink($old_real);
            }
        }

        $safe_path       = mysqli_real_escape_string($conn, $new_path);
        $path_update_sql = ", path='$safe_path'";
    }

    $sql = "UPDATE menu_image SET image_name='$image_name', price='$price' $path_update_sql WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $updated = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu_image WHERE id=$id"));
        echo json_encode(['success' => true, 'data' => $updated]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

// ── DELETE ──
if ($action === 'delete') {
    $id        = (int)$_POST['id'];
    $file_path = $_POST['file_path'] ?? '';

    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid ID']);
        exit;
    }

    // Safe file deletion
    $real_base = realpath(__DIR__ . '/uploads');
    $real_file = realpath(__DIR__ . '/' . ltrim($file_path, '/'));

    if ($real_file && $real_base && strpos($real_file, $real_base) === 0) {
        if (file_exists($real_file)) unlink($real_file);
    }

    if (mysqli_query($conn, "DELETE FROM menu_image WHERE id=$id")) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
?>