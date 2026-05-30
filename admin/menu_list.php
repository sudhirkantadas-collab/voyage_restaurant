<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-utensils me-2 text-primary"></i> Menu Images
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="upload_menu.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add New
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <?php
            $total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM menu_image"))['t'];
            $avg_price = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(price) as a FROM menu_image"))['a'];
            $max_price = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(price) as m FROM menu_image"))['m'];
            ?>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-primary mb-0"><?= $total ?></h3>
                        <small class="text-muted">Total Menu Items</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-info mb-0">₹<?= number_format((float)$avg_price, 2) ?></h3>
                        <small class="text-muted">Average Price</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0">₹<?= number_format((float)$max_price, 2) ?></h3>
                        <small class="text-muted">Highest Price</small>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <!-- Search -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control"
                                   placeholder="🔍 Search by name...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="mediaTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Preview</th>
                                    <th> Name</th>
                                    <th>Price</th>
                                    <th>Uploaded</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM menu_image ORDER BY created_at DESC");
                                if (mysqli_num_rows($result) === 0):
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fas fa-utensils fa-3x mb-3 d-block"></i>
                                            No menu items found. <a href="upload_menu.php">Add one now</a>
                                        </td>
                                    </tr>
                                <?php else: $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr id="row-<?= $row['id'] ?>">

                                        <td><?= $i++ ?></td>

                                        <!-- Preview -->
                                        <td id="preview-<?= $row['id'] ?>">
                                            <img src="<?= htmlspecialchars($row['path']) ?>"
                                                 style="width:70px;height:50px;object-fit:cover;border-radius:6px;cursor:pointer;"
                                                 onclick="previewMedia('<?= htmlspecialchars($row['path']) ?>','<?= htmlspecialchars($row['image_name']) ?>')"
                                                 alt="preview">
                                        </td>

                                        <!-- Item Name -->
                                        <td class="fw-bold" id="name-<?= $row['id'] ?>">
                                            <?= htmlspecialchars($row['image_name']) ?>
                                        </td>

                                        <!-- Price -->
                                        <td id="price-<?= $row['id'] ?>">
                                            <span class="badge bg-success fs-6">
                                                ₹<?= number_format((float)$row['price'], 2) ?>
                                            </span>
                                        </td>

                                        <!-- Date -->
                                        <td class="small">
                                            <?= date('d M Y', strtotime($row['created_at'])) ?><br>
                                            <span class="text-muted">
                                                <?= date('h:i A', strtotime($row['created_at'])) ?>
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td>
                                            <button class="btn btn-sm btn-outline-warning me-1"
                                                    title="Edit"
                                                    onclick="openEditModal(
                                                        <?= $row['id'] ?>,
                                                        '<?= htmlspecialchars($row['image_name'], ENT_QUOTES) ?>',
                                                        '<?= htmlspecialchars($row['path'], ENT_QUOTES) ?>',
                                                        '<?= $row['price'] ?>'
                                                    )">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    onclick="deleteMedia(<?= $row['id'] ?>, '<?= htmlspecialchars($row['path'], ENT_QUOTES) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ══════════════ EDIT MODAL ══════════════ -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Menu Item
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="editForm" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" id="edit_id"       name="id">
                    <input type="hidden" id="edit_old_path" name="old_path">
                    <input type="hidden" name="action"      value="edit">

                    <div class="row">
                        <!-- Left: Current Preview -->
                        <div class="col-md-5 text-center">
                            <label class="form-label fw-bold d-block mb-2">Current Image</label>
                            <div id="currentPreview" class="border rounded p-2"
                                 style="min-height:180px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
                            </div>
                        </div>

                        <!-- Right: Edit Fields -->
                        <div class="col-md-7">

                            <!-- Item Name -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-utensils me-1 text-warning"></i> Item Name
                                </label>
                                <input type="text" class="form-control" id="edit_image_name"
                                       name="image_name" required placeholder="e.g. Butter Chicken">
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-tag me-1 text-success"></i> Price
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="edit_price"
                                           name="price" required min="0" step="0.01"
                                           placeholder="e.g. 299">
                                </div>
                            </div>

                            <!-- Replace Image -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-file-upload me-1 text-primary"></i>
                                    Replace Image <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="file" class="form-control" id="edit_new_file"
                                       name="new_file"
                                       accept="image/jpeg,image/png,image/gif,image/webp">
                                <div class="form-text">Leave empty to keep current image</div>
                            </div>

                            <!-- New File Preview -->
                            <div id="newFilePreviewArea" class="d-none mb-3">
                                <label class="form-label fw-bold text-success">New Image Preview</label>
                                <div id="newFilePreview"
                                     style="width:100%; height:130px; border:2px dashed #198754;
                                            border-radius:8px; display:flex; align-items:center;
                                            justify-content:center; overflow:hidden;">
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning text-dark fw-bold" onclick="submitEdit()">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
// ── Open Edit Modal ──
function openEditModal(id, imageName, filePath, price) {
    document.getElementById('edit_id').value         = id;
    document.getElementById('edit_old_path').value   = filePath;
    document.getElementById('edit_image_name').value = imageName;
    document.getElementById('edit_price').value      = price;
    document.getElementById('edit_new_file').value   = '';
    document.getElementById('newFilePreviewArea').classList.add('d-none');
    document.getElementById('newFilePreview').innerHTML = '';

    document.getElementById('currentPreview').innerHTML =
        `<img src="${filePath}" style="max-width:100%;max-height:170px;border-radius:6px;object-fit:contain;">`;

    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// ── New Image Preview ──
document.getElementById('edit_new_file').addEventListener('change', function () {
    const file    = this.files[0];
    const area    = document.getElementById('newFilePreviewArea');
    const preview = document.getElementById('newFilePreview');

    if (!file) { area.classList.add('d-none'); return; }

    const reader = new FileReader();
    reader.onload = function (e) {
        area.classList.remove('d-none');
        preview.innerHTML = `<img src="${e.target.result}"
                                  style="width:100%;height:130px;object-fit:cover;border-radius:6px;">`;
    };
    reader.readAsDataURL(file);
});

// ── Submit Edit via AJAX ──
function submitEdit() {
    const form     = document.getElementById('editForm');
    const formData = new FormData(form);

    if (!formData.get('image_name').trim()) {
        Swal.fire('Validation', 'Item name is required!', 'warning');
        return;
    }
    if (!formData.get('price')) {
        Swal.fire('Validation', 'Price is required!', 'warning');
        return;
    }

    Swal.fire({ title: 'Saving...', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });

    fetch('menu_action.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    const d  = data.data;
                    const id = d.id;

                    // Update name
                    document.getElementById('name-' + id).textContent = d.image_name;

                    // Update price badge
                    document.getElementById('price-' + id).innerHTML =
                        `<span class="badge bg-success fs-6">₹${parseFloat(d.price).toFixed(2)}</span>`;

                    // Update preview thumbnail
                    document.getElementById('preview-' + id).innerHTML = `
                        <img src="${d.path}"
                             style="width:70px;height:50px;object-fit:cover;border-radius:6px;cursor:pointer;"
                             onclick="previewMedia('${d.path}','${d.image_name}')"
                             alt="preview">`;

                    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();

                    Swal.fire({ icon: 'success', title: 'Updated!', toast: true, position: 'top-end',
                                showConfirmButton: false, timer: 2500, timerProgressBar: true });

                } else {
                    Swal.fire('Error', data.error ?? 'Could not update.', 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Server response: ' + text, 'error');
            }
        })
        .catch(err => Swal.fire('Network Error', err.message, 'error'));
}

// ── Preview Image ──
function previewMedia(path, name) {
    Swal.fire({
        title: name,
        imageUrl: path,
        imageAlt: name,
        imageWidth: '100%',
        confirmButtonText: 'Close',
        confirmButtonColor: '#0d6efd',
    });
}

// ── Delete ──
function deleteMedia(id, filePath) {
    Swal.fire({
        title: 'Delete this item?',
        text: 'This will permanently delete the image and record.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete!',
    }).then(result => {
        if (result.isConfirmed) {
            fetch('menu_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=delete&id=' + id + '&file_path=' + encodeURIComponent(filePath)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('row-' + id);
                    row.style.transition = 'opacity 0.4s';
                    row.style.opacity    = '0';
                    setTimeout(() => row.remove(), 400);

                    // Update total stat
                    const statEl = document.querySelector('.card h3.text-primary');
                    statEl.textContent = parseInt(statEl.textContent) - 1;

                    Swal.fire({ icon: 'success', title: 'Deleted!', toast: true, position: 'top-end',
                                showConfirmButton: false, timer: 2500, timerProgressBar: true });
                } else {
                    Swal.fire('Error', data.error ?? 'Could not delete.', 'error');
                }
            })
            .catch(err => Swal.fire('Network Error', err.message, 'error'));
        }
    });
}

// ── Search ──
document.getElementById('searchInput').addEventListener('keyup', function () {
    const search = this.value.toLowerCase();
    document.querySelectorAll('#mediaTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(search) ? '' : 'none';
    });
});
</script>

<?php include "include/footer.php"; ?>