<?php
session_start();
include "../connection.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';

// ── FULL EDIT ──
if ($action === 'edit') {
    $id           = (int)$_POST['id'];
    $gallery_name = mysqli_real_escape_string($conn, trim($_POST['gallery_name']));

    if ($id <= 0 || empty($gallery_name)) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit;
    }

    // Handle new file upload if provided
    $file_update_sql = "";

    if (!empty($_FILES['new_file']['name'])) {
        $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $allowed_video_types = ['video/mp4', 'video/avi', 'video/quicktime', 'video/x-matroska', 'video/webm'];
        $max_image_size      = 10 * 1024 * 1024;
        $max_video_size      = 100 * 1024 * 1024;

        $tmp_name  = $_FILES['new_file']['tmp_name'];
        $mime_type = mime_content_type($tmp_name);
        $file_size = $_FILES['new_file']['size'];
        $orig_name = $_FILES['new_file']['name'];

        $is_image = in_array($mime_type, $allowed_image_types);
        $is_video = in_array($mime_type, $allowed_video_types);

        if (!$is_image && !$is_video) {
            echo json_encode(['success' => false, 'error' => 'Invalid file type: ' . $mime_type]);
            exit;
        }

        if ($is_image && $file_size > $max_image_size) {
            echo json_encode(['success' => false, 'error' => 'Image exceeds 10MB limit']);
            exit;
        }

        if ($is_video && $file_size > $max_video_size) {
            echo json_encode(['success' => false, 'error' => 'Video exceeds 100MB limit']);
            exit;
        }

        $file_type = $is_image ? 'image' : 'video';
        $upload_dir = __DIR__ . '/uploads/' . ($is_image ? 'images/' : 'videos/');

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $ext      = pathinfo($orig_name, PATHINFO_EXTENSION);
        $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
        $new_path = 'uploads/' . ($is_image ? 'images/' : 'videos/') . $new_name;

        if (!move_uploaded_file($tmp_name, __DIR__ . '/' . $new_path)) {
            echo json_encode(['success' => false, 'error' => 'Failed to upload new file']);
            exit;
        }

        // Delete old file from disk
        $old_res  = mysqli_query($conn, "SELECT file_path FROM media WHERE id=$id");
        $old_row  = mysqli_fetch_assoc($old_res);
        if ($old_row) {
            $old_real = realpath(__DIR__ . '/' . $old_row['file_path']);
            $base     = realpath(__DIR__ . '/uploads');
            if ($old_real && $base && strpos($old_real, $base) === 0 && file_exists($old_real)) {
                unlink($old_real);
            }
        }

        $safe_path      = mysqli_real_escape_string($conn, $new_path);
        $safe_name      = mysqli_real_escape_string($conn, $orig_name);
        $safe_mime      = mysqli_real_escape_string($conn, $mime_type);
        $safe_type      = mysqli_real_escape_string($conn, $file_type);
        $file_update_sql = ", file_path='$safe_path', file_name='$safe_name', 
                              mime_type='$safe_mime', file_type='$safe_type', 
                              file_size='$file_size'";
    }

    $sql = "UPDATE media SET gallery_name='$gallery_name' $file_update_sql WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        // Return updated row data
        $updated = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM media WHERE id=$id"));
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

    $real_base = realpath(__DIR__ . '/uploads');
    $real_file = realpath(__DIR__ . '/' . ltrim($file_path, '/'));

    if ($real_file && $real_base && strpos($real_file, $real_base) === 0) {
        if (file_exists($real_file)) unlink($real_file);
    }

    $sql = "DELETE FROM media WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
?>