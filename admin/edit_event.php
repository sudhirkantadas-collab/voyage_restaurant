<?php
require_once 'auth_check.php';
include "../connection.php";

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: events.php'); exit; }

// Fetch event
$result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
if (!mysqli_num_rows($result)) { header('Location: events.php'); exit; }
$ev = mysqli_fetch_assoc($result);

// Handle update
if (isset($_POST['update_event'])) {

    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $amount      = (float) $_POST['amount'];
    $icon        = mysqli_real_escape_string($conn, trim($_POST['icon']));
    $icon_bg     = mysqli_real_escape_string($conn, trim($_POST['icon_bg']));
    $icon_color  = mysqli_real_escape_string($conn, trim($_POST['icon_color']));
    $image_path  = $ev['image']; // keep existing by default

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $allowed    = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext        = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $upload_dir = '../assets/images/events/';

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        if (in_array($ext, $allowed)) {
            $filename   = 'event_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $image_path = 'assets/images/events/' . $filename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $error = "Image upload failed.";
            } else {
                // Delete old image if it exists
                if ($ev['image'] && file_exists('../' . $ev['image'])) {
                    @unlink('../' . $ev['image']);
                }
            }
        } else {
            $error = "Invalid image format. Allowed: jpg, jpeg, png, webp, gif";
        }
    }

    if (!isset($error)) {
        $sql = "UPDATE events SET
                    name        = '$name',
                    description = '$description',
                    image       = '$image_path',
                    amount      = '$amount',
                    icon        = '$icon',
                    icon_bg     = '$icon_bg',
                    icon_color  = '$icon_color'
                WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            $success = "Event updated successfully!";
            // Refresh data
            $ev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id = $id"));
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}

include "include/header.php";
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2 text-warning"></i>
                        Edit Event
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="events.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Events
                    </a>
                </div>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Event Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($ev['name']) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="amount" class="form-control"
                                           value="<?= $ev['amount'] ?>" min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="3" required
                                ><?= htmlspecialchars($ev['description']) ?></textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Event Image</label>
                                <!-- Current image -->
                                <?php if ($ev['image']): ?>
                                <div class="mb-2">
                                    <img src="../<?= htmlspecialchars($ev['image']) ?>"
                                         id="imagePreview"
                                         onerror="this.src='https://via.placeholder.com/160x110?text=No+Image'"
                                         style="width:160px;height:110px;object-fit:cover;
                                                border-radius:8px;border:2px dashed #c0522a;">
                                    <p class="text-muted mt-1" style="font-size:12px;">Current image — upload below to replace it.</p>
                                </div>
                                <?php else: ?>
                                <div class="mb-2">
                                    <img id="imagePreview" src="#" alt="Preview"
                                         style="display:none;width:160px;height:110px;
                                                object-fit:cover;border-radius:8px;
                                                border:2px dashed #c0522a;">
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" id="imageInput"
                                       class="form-control" accept="image/*">
                                <small class="text-muted">Leave blank to keep existing image.</small>
                            </div>

                            <!-- Icon Settings -->
                            <div class="col-12">
                                <p class="fw-semibold mb-2 text-muted"
                                   style="font-size:13px;text-transform:uppercase;letter-spacing:.05em;">
                                    Icon Settings
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Bootstrap Icon Class</label>
                                <input type="text" name="icon" class="form-control"
                                       value="<?= htmlspecialchars($ev['icon']) ?>"
                                       placeholder="e.g. bi bi-heart">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Icon Background Color</label>
                                <div class="input-group">
                                    <input type="color" name="icon_bg"
                                           class="form-control form-control-color"
                                           value="<?= htmlspecialchars($ev['icon_bg']) ?>"
                                           style="max-width:50px;">
                                    <input type="text" id="iconBgText" class="form-control"
                                           value="<?= htmlspecialchars($ev['icon_bg']) ?>"
                                           maxlength="7">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Icon Color</label>
                                <div class="input-group">
                                    <input type="color" name="icon_color"
                                           class="form-control form-control-color"
                                           value="<?= htmlspecialchars($ev['icon_color']) ?>"
                                           style="max-width:50px;">
                                    <input type="text" id="iconColorText" class="form-control"
                                           value="<?= htmlspecialchars($ev['icon_color']) ?>"
                                           maxlength="7">
                                </div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" name="update_event" class="btn btn-warning px-5">
                                    <i class="fas fa-save me-2"></i> Update Event
                                </button>
                                <a href="events.php" class="btn btn-light ms-2">Cancel</a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('imagePreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function syncColor(name, textId) {
    const picker = document.querySelector(`[name="${name}"]`);
    const text   = document.getElementById(textId);
    picker.addEventListener('input', () => { text.value = picker.value; });
    text.addEventListener('input', () => {
        if (/^#[0-9a-fA-F]{6}$/.test(text.value)) picker.value = text.value;
    });
}
syncColor('icon_bg',    'iconBgText');
syncColor('icon_color', 'iconColorText');
</script>

<?php include "include/footer.php"; ?>