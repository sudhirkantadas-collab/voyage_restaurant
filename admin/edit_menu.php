<?php
require_once 'auth_check.php';
include "../connection.php";

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: menu.php'); exit; }

$result = mysqli_query($conn, "SELECT * FROM menu_items WHERE id = $id");
if (!mysqli_num_rows($result)) { header('Location: menu.php'); exit; }
$item = mysqli_fetch_assoc($result);

if (isset($_POST['update_menu'])) {

    $name         = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price        = (float) $_POST['price'];
    $category     = mysqli_real_escape_string($conn, trim($_POST['category']));
    $dish_type_id = (int) $_POST['dish_type_id'];
    $is_veg       = isset($_POST['is_veg']) ? 1 : 0;
    $image_path   = $item['image'];

    if (!empty($_FILES['image']['name'])) {
        $allowed    = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext        = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $upload_dir = '../assets/images/menu/';

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        if (in_array($ext, $allowed)) {
            $filename   = 'menu_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $image_path = 'assets/images/menu/' . $filename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $error = "Image upload failed.";
            } else {
                if ($item['image']
                    && strpos($item['image'], 'assets/images/menu/') === 0
                    && file_exists('../' . $item['image'])) {
                    @unlink('../' . $item['image']);
                }
            }
        } else {
            $error = "Invalid image format. Allowed: jpg, jpeg, png, webp, gif";
        }
    }

    if (!isset($error)) {
        $sql = "UPDATE menu_items SET
                    name         = '$name',
                    description  = '$description',
                    price        = '$price',
                    image        = '$image_path',
                    category     = '$category',
                    dish_type_id = '$dish_type_id',
                    is_veg       = '$is_veg'
                WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            $success = "Menu item updated successfully!";
            $item = mysqli_fetch_assoc(
                mysqli_query($conn, "SELECT * FROM menu_items WHERE id = $id")
            );
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}

include "include/header.php";
?>

<style>
/* ── All inputs, selects, textareas — black border ── */
.card .form-control,
.card .form-select,
.card .input-group-text {
    border: 1px solid #000 !important;
    border-radius: 6px;
}

/* Keep input-group seamless */
.card .input-group .form-control {
    border-left: none !important;
    border-radius: 0 6px 6px 0 !important;
}
.card .input-group .input-group-text {
    border-right: none !important;
    border-radius: 6px 0 0 6px !important;
    background: #f8f8f8;
}

/* Focus ring */
.card .form-control:focus,
.card .form-select:focus {
    border-color: #000 !important;
    box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1) !important;
}

/* ── Veg / Non-veg toggle — bigger switch + badge ── */
.veg-toggle-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 18px;
    border: 1px solid #000;
    border-radius: 8px;
    background: #fafafa;
    height: 100%;
}

.veg-toggle-wrap .form-check-input {
    width: 54px !important;
    height: 28px !important;
    cursor: pointer;
    border: 1px solid #000 !important;
    margin-top: 0;
}

.veg-toggle-wrap .form-check-input:checked {
    background-color: #2d8a2d;
    border-color: #2d8a2d !important;
}

.veg-toggle-wrap .form-check-input:not(:checked) {
    background-color: #b02020;
    border-color: #b02020 !important;
}

#vegBadge {
    font-size: 15px !important;
    padding: 7px 16px !important;
    border-radius: 100px !important;
    letter-spacing: 0.03em;
}
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2 text-warning"></i>
                        Edit Menu Item
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="menu.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Menu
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

                            <!-- Row 1: Name | Price | Cuisine -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Item Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($item['name']) ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Price (₹) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="price" class="form-control"
                                           value="<?= $item['price'] ?>"
                                           min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Dish Type / Cuisine <span class="text-danger">*</span>
                                </label>
                                <select name="dish_type_id" class="form-select" required>
                                    <option value="" disabled>Select Cuisine</option>
                                    <?php
                                    $dts = mysqli_query($conn, "SELECT * FROM dish_types ORDER BY name ASC");
                                    while ($dt = mysqli_fetch_assoc($dts)):
                                        $sel = ($item['dish_type_id'] == $dt['id']) ? 'selected' : '';
                                    ?>
                                    <option value="<?= $dt['id'] ?>" <?= $sel ?>>
                                        <?= htmlspecialchars($dt['name']) ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- Row 2: Category | Veg toggle -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select name="category" class="form-select" required>
                                    <?php
                                    $staticCats = [
                                        'Starters', 'Main Course', 'Breads',
                                        'Rice & Biryani', 'Desserts', 'Beverages',
                                        'Soups', 'Salads'
                                    ];
                                    foreach ($staticCats as $sc):
                                        $sel = ($item['category'] === $sc) ? 'selected' : '';
                                    ?>
                                    <option value="<?= $sc ?>" <?= $sel ?>><?= $sc ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Veg toggle — upgraded wrapper -->
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="veg-toggle-wrap w-100">
                                    <input class="form-check-input flex-shrink-0"
                                           type="checkbox"
                                           name="is_veg" id="isVeg"
                                           role="switch"
                                           <?= $item['is_veg'] ? 'checked' : '' ?>>
                                    <label class="fw-semibold mb-0" for="isVeg">
                                        <span id="vegBadge"
                                              class="badge <?= $item['is_veg'] ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $item['is_veg'] ? '🟢 Vegetarian' : '🔴 Non-Vegetarian' ?>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Row 3: Description -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">
                                    Description <span class="text-danger">*</span>
                                </label>
                                <textarea name="description" class="form-control"
                                          rows="3" required
                                ><?= htmlspecialchars($item['description']) ?></textarea>
                            </div>

                            <!-- Row 4: Image -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Item Image</label>
                                <?php if ($item['image']): ?>
                                <div class="mb-2">
                                    <img src="../<?= htmlspecialchars($item['image']) ?>"
                                         id="imagePreview"
                                         onerror="this.src='https://via.placeholder.com/110x88?text=No+Image'"
                                         style="width:110px;height:88px;object-fit:cover;
                                                border-radius:8px;border:2px dashed #c0522a;">
                                    <p class="text-muted mt-1" style="font-size:12px;">
                                        Current image — upload below to replace it.
                                    </p>
                                </div>
                                <?php else: ?>
                                <div class="mb-2">
                                    <img id="imagePreview" src="#"
                                         style="display:none;width:110px;height:88px;
                                                object-fit:cover;border-radius:8px;
                                                border:2px dashed #c0522a;">
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" id="imageInput"
                                       class="form-control" accept="image/*">
                                <small class="text-muted">Leave blank to keep existing image.</small>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 pt-2">
                                <button type="submit" name="update_menu" class="btn btn-warning px-5">
                                    <i class="fas fa-save me-2"></i> Update Item
                                </button>
                                <a href="menu.php" class="btn btn-light ms-2">Cancel</a>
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

document.getElementById('isVeg').addEventListener('change', function () {
    const badge = document.getElementById('vegBadge');
    if (this.checked) {
        badge.className = 'badge bg-success';
        badge.textContent = '🟢 Vegetarian';
    } else {
        badge.className = 'badge bg-danger';
        badge.textContent = '🔴 Non-Vegetarian';
    }
});
</script>

<?php include "include/footer.php"; ?>