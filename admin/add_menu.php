<?php
require_once 'auth_check.php';
include "../connection.php";

if (isset($_POST['submit_menu'])) {

    $name         = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price        = (float) $_POST['price'];
    $category     = mysqli_real_escape_string($conn, trim($_POST['category']));
    $dish_type_id = (int) $_POST['dish_type_id'];
    $is_veg       = isset($_POST['is_veg']) ? 1 : 0;
    $image_path   = '';

    if (!empty($_FILES['image']['name'])) {
        $allowed    = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext        = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $upload_dir = '../assets/images/menu/';

        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        if (in_array($ext, $allowed)) {
            $filename   = 'menu_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $image_path = 'assets/images/menu/' . $filename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $error = "Image upload failed. Please try again.";
            }
        } else {
            $error = "Invalid image format. Allowed: jpg, jpeg, png, webp, gif";
        }
    }

    if (!isset($error)) {
        $sql = "INSERT INTO menu_items (name, description, price, image, category, dish_type_id, is_veg)
                VALUES ('$name','$description','$price','$image_path','$category','$dish_type_id','$is_veg')";

        if (mysqli_query($conn, $sql)) {
            $success = "Menu item added successfully!";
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

/* Focus ring stays visible */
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
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        Add Menu Item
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
                                       placeholder="e.g. Paneer Tikka Masala" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Price (₹) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="price" class="form-control"
                                           placeholder="e.g. 240" min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Dish Type / Cuisine <span class="text-danger">*</span>
                                </label>
                                <select name="dish_type_id" class="form-select" required>
                                    <option value="" disabled selected>Select Cuisine</option>
                                    <?php
                                    $dts = mysqli_query($conn, "SELECT * FROM dish_types ORDER BY name ASC");
                                    while ($dt = mysqli_fetch_assoc($dts)):
                                    ?>
                                    <option value="<?= $dt['id'] ?>">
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
                                    <option value="" disabled selected>Select Category</option>
                                    <option value="Starters">Starters</option>
                                    <option value="Main Course">Main Course</option>
                                    <option value="Breads">Breads</option>
                                    <option value="Rice & Biryani">Rice &amp; Biryani</option>
                                    <option value="Desserts">Desserts</option>
                                    <option value="Beverages">Beverages</option>
                                    <option value="Soups">Soups</option>
                                    <option value="Salads">Salads</option>
                                </select>
                            </div>

                            <!-- Veg toggle — upgraded wrapper -->
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="veg-toggle-wrap w-100">
                                    <input class="form-check-input flex-shrink-0"
                                           type="checkbox"
                                           name="is_veg" id="isVeg"
                                           role="switch" checked>
                                    <label class="fw-semibold mb-0" for="isVeg">
                                        <span id="vegBadge" class="badge bg-success">
                                            🟢 Vegetarian
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Row 3: Description -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">
                                    Description <span class="text-danger">*</span>
                                </label>
                                <textarea name="description" class="form-control" rows="3"
                                          placeholder="Brief description of the dish..." required></textarea>
                            </div>

                            <!-- Row 4: Image -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Item Image</label>
                                <input type="file" name="image" id="imageInput"
                                       class="form-control" accept="image/*">
                                <small class="text-muted">Accepted: jpg, jpeg, png, webp, gif</small>
                                <div class="mt-2">
                                    <img id="imagePreview" src="#" alt="Preview"
                                         style="display:none;width:110px;height:88px;
                                                object-fit:cover;border-radius:8px;
                                                border:2px dashed #c0522a;">
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 pt-2">
                                <button type="submit" name="submit_menu" class="btn btn-primary px-5">
                                    <i class="fas fa-save me-2"></i> Save Menu Item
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