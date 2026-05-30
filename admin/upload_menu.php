<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

$success = 0;
$errors  = [];

// ---------- Process Upload ----------
if (isset($_POST['upload'])) {

    $image_name = mysqli_real_escape_string($conn, trim($_POST['image_name']));
    $price      = mysqli_real_escape_string($conn, trim($_POST['price']));

    // Allowed types
    $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_image_size      = 10 * 1024 * 1024; // 10MB

    // Create upload folder
    $image_dir = "uploads/menu_images/";
    if (!is_dir($image_dir)) mkdir($image_dir, 0755, true);

    // ---------- Process Image ----------
    if (!empty($_FILES['image']['name'])) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Upload error code: " . $_FILES['image']['error'];
        } else {

            $tmp_name  = $_FILES['image']['tmp_name'];
            $orig_name = $_FILES['image']['name'];
            $mime_type = mime_content_type($tmp_name);
            $file_size = $_FILES['image']['size'];

            if (!in_array($mime_type, $allowed_image_types)) {
                $errors[] = "Invalid file type ($mime_type). Only JPG, PNG, GIF, WEBP allowed.";
            } elseif ($file_size > $max_image_size) {
                $errors[] = "File exceeds the 10MB size limit.";
            } else {
                $ext      = pathinfo($orig_name, PATHINFO_EXTENSION);
                $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
                $path     = $image_dir . $new_name;

                if (move_uploaded_file($tmp_name, $path)) {
                    $safe_path  = mysqli_real_escape_string($conn, $path);

                    $sql = "INSERT INTO `menu_image` (`image_name`, `price`, `path`, `created_at`)
                            VALUES ('$image_name', '$price', '$safe_path', NOW())";

                    if ($conn->query($sql)) {
                        $success++;
                    } else {
                        $errors[] = "Database error: " . $conn->error;
                    }
                } else {
                    $errors[] = "Failed to move uploaded file.";
                }
            }
        }
    } else {
        $errors[] = "Please select an image to upload.";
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
            html: 'Menu image uploaded successfully!',
            confirmButtonText: 'Great!',
            confirmButtonColor: '#0d6efd',
            timer: 4000,
            timerProgressBar: true,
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
                <i class="fas fa-cloud-upload-alt me-2"></i> Upload Menu Image
            </h3>

            <form action="" method="POST" enctype="multipart/form-data">

                <!-- Image Name -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-utensils me-1 text-primary"></i> Menu Item Name
                    </label>
                    <input type="text" name="image_name" class="form-control"
                        placeholder="e.g. Butter Chicken" required
                        value="<?= isset($_POST['image_name']) ? htmlspecialchars($_POST['image_name']) : '' ?>">
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-tag me-1 text-success"></i> Price
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" name="price" class="form-control"
                            placeholder="e.g. 299" min="0" step="0.01" required
                            value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>">
                    </div>
                </div>

                <!-- Image File -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-image me-1 text-primary"></i> Choose Image
                    </label>
                    <input type="file" name="image" id="imageInput" class="form-control"
                        accept="image/jpeg,image/png,image/gif,image/webp" required>
                    <div class="form-text">Accepted: JPG, PNG, GIF, WEBP — Max 10MB</div>
                </div>

                <!-- Preview Area -->
                <div id="previewArea" class="mb-3 d-none">
                    <label class="form-label fw-bold">Preview</label>
                    <div id="previewContainer"></div>
                </div>

                <button type="submit" name="upload" class="btn btn-primary w-100">
                    <i class="fas fa-upload me-2"></i> Upload Menu Image
                </button>

            </form>
        </div>
    </div>
</div>

<!-- Preview + Loading Script -->
<script>
    const imageInput       = document.getElementById('imageInput');
    const previewArea      = document.getElementById('previewArea');
    const previewContainer = document.getElementById('previewContainer');

    imageInput.addEventListener('change', function () {
        previewContainer.innerHTML = '';
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            const wrapper = document.createElement('div');
            wrapper.style.cssText = 'position:relative; display:inline-block;';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:180px; height:135px; object-fit:cover; border-radius:8px; border:2px solid #0d6efd;';
            wrapper.appendChild(img);

            const sizeBadge = document.createElement('span');
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            sizeBadge.textContent = sizeMB + ' MB';
            sizeBadge.style.cssText = 'position:absolute; top:6px; right:6px; background:rgba(0,0,0,0.6); color:#fff; font-size:10px; padding:2px 6px; border-radius:4px;';
            wrapper.appendChild(sizeBadge);

            previewContainer.appendChild(wrapper);
            previewArea.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });

    // Show SweetAlert loading on submit
    document.querySelector('form').addEventListener('submit', function () {
        if (imageInput.files.length === 0) return;
        Swal.fire({
            title: 'Uploading...',
            html: 'Uploading menu image, please wait.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
</script>

<?php include "include/footer.php"; ?>