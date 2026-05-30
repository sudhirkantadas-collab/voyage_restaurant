<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

$success = 0;
$errors  = [];

// ---------- Process Upload ----------
if (isset($_POST['upload'])) {

    $gallery_name = mysqli_real_escape_string($conn, trim($_POST['gallery_name']));
    $batch_id     = uniqid("batch_");

    // Allowed types
    $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowed_video_types = ['video/mp4', 'video/avi', 'video/quicktime', 'video/x-matroska', 'video/webm'];

    $max_image_size = 10 * 1024 * 1024;  // 10MB
    $max_video_size = 100 * 1024 * 1024; // 100MB

    // Create upload folders
    $image_dir = "uploads/images/";
    $video_dir = "uploads/videos/";

    if (!is_dir($image_dir)) mkdir($image_dir, 0755, true);
    if (!is_dir($video_dir)) mkdir($video_dir, 0755, true);

    // ---------- Process Images ----------
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $key => $name) {

            if ($_FILES['images']['error'][$key] !== UPLOAD_ERR_OK) {
                $errors[] = "Image '$name': upload error code " . $_FILES['images']['error'][$key];
                continue;
            }

            $tmp_name  = $_FILES['images']['tmp_name'][$key];
            $mime_type = mime_content_type($tmp_name);
            $file_size = $_FILES['images']['size'][$key];

            if (!in_array($mime_type, $allowed_image_types)) {
                $errors[] = "Image '$name': invalid file type ($mime_type).";
                continue;
            }

            if ($file_size > $max_image_size) {
                $errors[] = "Image '$name': exceeds 10MB limit.";
                continue;
            }

            $ext      = pathinfo($name, PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
            $path     = $image_dir . $new_name;

            if (move_uploaded_file($tmp_name, $path)) {
                $safe_name = mysqli_real_escape_string($conn, $name);
                $safe_path = mysqli_real_escape_string($conn, $path);
                $safe_mime = mysqli_real_escape_string($conn, $mime_type);

                $sql = "INSERT INTO `media` 
                            (gallery_name, batch_id, file_name, file_path, file_type, mime_type, file_size, uploaded_at)
                        VALUES 
                            ('$gallery_name', '$batch_id', '$safe_name', '$safe_path', 'image', '$safe_mime', '$file_size', NOW())";

                if ($conn->query($sql)) {
                    $success++;
                } else {
                    $errors[] = "Image '$name': database error - " . $conn->error;
                }
            } else {
                $errors[] = "Image '$name': failed to move file.";
            }
        }
    }

    // ---------- Process Videos ----------
    if (!empty($_FILES['videos']['name'][0])) {
        foreach ($_FILES['videos']['name'] as $key => $name) {

            if ($_FILES['videos']['error'][$key] !== UPLOAD_ERR_OK) {
                $errors[] = "Video '$name': upload error code " . $_FILES['videos']['error'][$key];
                continue;
            }

            $tmp_name  = $_FILES['videos']['tmp_name'][$key];
            $mime_type = mime_content_type($tmp_name);
            $file_size = $_FILES['videos']['size'][$key];

            if (!in_array($mime_type, $allowed_video_types)) {
                $errors[] = "Video '$name': invalid file type ($mime_type).";
                continue;
            }

            if ($file_size > $max_video_size) {
                $errors[] = "Video '$name': exceeds 100MB limit.";
                continue;
            }

            $ext      = pathinfo($name, PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
            $path     = $video_dir . $new_name;

            if (move_uploaded_file($tmp_name, $path)) {
                $safe_name = mysqli_real_escape_string($conn, $name);
                $safe_path = mysqli_real_escape_string($conn, $path);
                $safe_mime = mysqli_real_escape_string($conn, $mime_type);

                $sql = "INSERT INTO `media` 
                            (gallery_name, batch_id, file_name, file_path, file_type, mime_type, file_size, uploaded_at)
                        VALUES 
                            ('$gallery_name', '$batch_id', '$safe_name', '$safe_path', 'video', '$safe_mime', '$file_size', NOW())";

                if ($conn->query($sql)) {
                    $success++;
                } else {
                    $errors[] = "Video '$name': database error - " . $conn->error;
                }
            } else {
                $errors[] = "Video '$name': failed to move file.";
            }
        }
    }

    // If nothing was selected at all
    if ($success === 0 && empty($errors)) {
        $errors[] = "Please select at least one image or video to upload.";
    }
}
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- SweetAlert Popups -->
<?php if (isset($_POST['upload'])): ?>
<script>
    <?php if ($success > 0 && empty($errors)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Upload Complete!',
            html: '<b><?= $success ?> file(s)</b> uploaded successfully!',
            confirmButtonText: 'Great!',
            confirmButtonColor: '#0d6efd',
            timer: 4000,
            timerProgressBar: true,
        });

    <?php elseif ($success > 0 && !empty($errors)): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Partial Upload',
            html: `
                <p><b><?= $success ?> file(s)</b> uploaded successfully.</p>
                <p class="text-danger"><b><?= count($errors) ?> file(s)</b> failed:</p>
                <ul class="text-start text-danger small">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            `,
            confirmButtonText: 'OK',
            confirmButtonColor: '#ffc107',
        });

    <?php elseif ($success === 0 && !empty($errors)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Upload Failed!',
            html: `
                <ul class="text-start text-danger small">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            `,
            confirmButtonText: 'Try Again',
            confirmButtonColor: '#dc3545',
        });
    <?php endif; ?>
</script>
<?php endif; ?>

<!-- Upload Form -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="container">
        <div class="card shadow p-4" style="max-width: 700px; margin:auto;">
            <h3 class="text-center text-primary mb-3">
                <i class="fas fa-cloud-upload-alt me-2"></i> Upload Images & Videos
            </h3>

            <form action="" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Gallery Name</label>
                    <input type="text" name="gallery_name" class="form-control"
                        placeholder="Enter gallery name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-image me-1 text-primary"></i> Choose Images
                    </label>
                    <input type="file" name="images[]" class="form-control" multiple
                        accept="image/jpeg,image/png,image/gif,image/webp">
                    <div class="form-text">Accepted: JPG, PNG, GIF, WEBP — Max 10MB each</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-video me-1 text-success"></i> Choose Videos
                    </label>
                    <input type="file" name="videos[]" class="form-control" multiple
                        accept="video/mp4,video/avi,video/mov,video/mkv,video/webm">
                    <div class="form-text">Accepted: MP4, AVI, MOV, MKV, WEBM — Max 100MB each</div>
                </div>

                <!-- Preview Area -->
                <div id="previewArea" class="mb-3 d-none">
                    <label class="form-label fw-bold">Preview</label>
                    <div id="previewContainer" class="d-flex flex-wrap gap-2"></div>
                </div>

                <button type="submit" name="upload" class="btn btn-primary w-100">
                    <i class="fas fa-upload me-2"></i> Upload All Files
                </button>

            </form>
        </div>
    </div>
</div>

<!-- Preview + Upload Progress Script -->
<script>
    const imageInput     = document.querySelector('input[name="images[]"]');
    const videoInput     = document.querySelector('input[name="videos[]"]');
    const previewArea    = document.getElementById('previewArea');
    const previewContainer = document.getElementById('previewContainer');

    function showPreviews(files, type) {
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.style.cssText = 'position:relative; width:120px; height:90px;';

                if (type === 'image') {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.cssText = 'width:120px; height:90px; object-fit:cover; border-radius:8px; border:2px solid #0d6efd;';
                    wrapper.appendChild(img);
                } else {
                    const video = document.createElement('video');
                    video.src = e.target.result;
                    video.style.cssText = 'width:120px; height:90px; object-fit:cover; border-radius:8px; border:2px solid #198754;';
                    video.muted = true;
                    wrapper.appendChild(video);

                    const badge = document.createElement('span');
                    badge.textContent = '▶ Video';
                    badge.style.cssText = 'position:absolute; bottom:4px; left:4px; background:#198754; color:#fff; font-size:10px; padding:2px 5px; border-radius:4px;';
                    wrapper.appendChild(badge);
                }

                // File size badge
                const sizeBadge = document.createElement('span');
                const sizeKB = (file.size / 1024).toFixed(1);
                const sizeMB = (file.size / (1024 * 1024)).toFixed(1);
                sizeBadge.textContent = file.size > 1024 * 1024 ? sizeMB + ' MB' : sizeKB + ' KB';
                sizeBadge.style.cssText = 'position:absolute; top:4px; right:4px; background:rgba(0,0,0,0.6); color:#fff; font-size:9px; padding:2px 4px; border-radius:4px;';
                wrapper.appendChild(sizeBadge);

                previewContainer.appendChild(wrapper);
                previewArea.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    // Show SweetAlert loading on form submit
    document.querySelector('form').addEventListener('submit', function() {
        const images = imageInput.files.length;
        const videos = videoInput.files.length;

        if (images === 0 && videos === 0) return;

        Swal.fire({
            title: 'Uploading...',
            html: `Uploading <b>${images + videos}</b> file(s), please wait.`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });

    imageInput.addEventListener('change', () => {
        previewContainer.innerHTML = '';
        showPreviews(imageInput.files, 'image');
        if (videoInput.files.length > 0) showPreviews(videoInput.files, 'video');
    });

    videoInput.addEventListener('change', () => {
        previewContainer.innerHTML = '';
        if (imageInput.files.length > 0) showPreviews(imageInput.files, 'image');
        showPreviews(videoInput.files, 'video');
    });
</script>

<?php include "include/footer.php"; ?>