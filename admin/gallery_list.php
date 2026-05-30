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
                        <i class="fas fa-images me-2 text-primary"></i> Gallery Media
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="upload.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Upload New
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <?php
            $total     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM media"))['t'];
            $total_img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM media WHERE file_type='image'"))['t'];
            $total_vid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM media WHERE file_type='video'"))['t'];
            ?>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-primary mb-0" id="statTotal"><?= $total ?></h3>
                        <small class="text-muted">Total Files</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-info mb-0" id="statImages"><?= $total_img ?></h3>
                        <small class="text-muted">Images</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0" id="statVideos"><?= $total_vid ?></h3>
                        <small class="text-muted">Videos</small>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <!-- Search & Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control"
                                   placeholder="🔍 Search by gallery name...">
                        </div>
                        <div class="col-md-3">
                            <select id="typeFilter" class="form-select">
                                <option value="all">All Types</option>
                                <option value="image">Images Only</option>
                                <option value="video">Videos Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="mediaTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Preview</th>
                                    <th>Gallery Name</th>
                                    <th>Type</th>
                                    <th>File Name</th>
                                    <th>Size</th>
                                    <th>Uploaded</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM media ORDER BY uploaded_at DESC");
                                if (mysqli_num_rows($result) === 0):
                                ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fas fa-images fa-3x mb-3 d-block"></i>
                                            No media found. <a href="upload.php">Upload now</a>
                                        </td>
                                    </tr>
                                <?php else: $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr id="row-<?= $row['id'] ?>" data-type="<?= $row['file_type'] ?>">

                                        <td><?= $i++ ?></td>

                                        <!-- Preview -->
                                        <td id="preview-<?= $row['id'] ?>">
                                            <?php if ($row['file_type'] === 'image'): ?>
                                                <img src="<?= htmlspecialchars($row['file_path']) ?>"
                                                     style="width:70px;height:50px;object-fit:cover;border-radius:6px;cursor:pointer;"
                                                     onclick="previewMedia('image','<?= htmlspecialchars($row['file_path']) ?>','<?= htmlspecialchars($row['gallery_name']) ?>')"
                                                     alt="preview">
                                            <?php else: ?>
                                                <div style="width:70px;height:50px;background:#1a1a2e;border-radius:6px;
                                                            display:flex;align-items:center;justify-content:center;cursor:pointer;"
                                                     onclick="previewMedia('video','<?= htmlspecialchars($row['file_path']) ?>','<?= htmlspecialchars($row['gallery_name']) ?>','<?= htmlspecialchars($row['mime_type']) ?>')">
                                                    <i class="fas fa-play-circle text-white fa-2x"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Gallery Name -->
                                        <td class="fw-bold" id="name-<?= $row['id'] ?>">
                                            <?= htmlspecialchars($row['gallery_name']) ?>
                                        </td>

                                        <!-- Type -->
                                        <td id="type-<?= $row['id'] ?>">
                                            <?php if ($row['file_type'] === 'image'): ?>
                                                <span class="badge bg-info text-dark">
                                                    <i class="fas fa-image me-1"></i> Image
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-video me-1"></i> Video
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- File Name -->
                                        <td class="small text-muted" id="fname-<?= $row['id'] ?>">
                                            <?= htmlspecialchars($row['file_name']) ?>
                                        </td>

                                        <!-- Size -->
                                        <td class="small" id="fsize-<?= $row['id'] ?>">
                                            <?php
                                            $size = $row['file_size'];
                                            echo $size >= 1048576
                                                ? round($size / 1048576, 1) . ' MB'
                                                : round($size / 1024, 1) . ' KB';
                                            ?>
                                        </td>

                                        <!-- Date -->
                                        <td class="small">
                                            <?= date('d M Y', strtotime($row['uploaded_at'])) ?><br>
                                            <span class="text-muted">
                                                <?= date('h:i A', strtotime($row['uploaded_at'])) ?>
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td>
                                            <button class="btn btn-sm btn-outline-warning me-1"
                                                    title="Edit"
                                                    onclick="openEditModal(
                                                        <?= $row['id'] ?>,
                                                        '<?= htmlspecialchars($row['gallery_name']) ?>',
                                                        '<?= htmlspecialchars($row['file_path']) ?>',
                                                        '<?= $row['file_type'] ?>',
                                                        '<?= htmlspecialchars($row['mime_type']) ?>'
                                                    )">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    onclick="deleteMedia(<?= $row['id'] ?>, '<?= htmlspecialchars($row['file_path']) ?>', '<?= $row['file_type'] ?>')">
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
            <div class="modal-header bg-primary text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Edit Media
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editForm" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" id="edit_id" name="id">
                    <input type="hidden" id="edit_old_path" name="old_path">
                    <input type="hidden" name="action" value="edit">

                    <div class="row">
                        <!-- Left: Current Preview -->
                        <div class="col-md-5 text-center">
                            <label class="form-label fw-bold d-block mb-2">Current File</label>
                            <div id="currentPreview" class="border rounded p-2"
                                 style="min-height:180px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
                            </div>
                            <small class="text-muted mt-2 d-block" id="currentFileInfo"></small>
                        </div>

                        <!-- Right: Edit Fields -->
                        <div class="col-md-7">

                            <!-- Gallery Name -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-tag me-1 text-warning"></i> Gallery Name
                                </label>
                                <input type="text" class="form-control" id="edit_gallery_name"
                                       name="gallery_name" required placeholder="Enter gallery name">
                            </div>

                            <!-- Replace File -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-file-upload me-1 text-primary"></i>
                                    Replace File <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="file" class="form-control" id="edit_new_file"
                                       name="new_file"
                                       accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/avi,video/mov,video/mkv,video/webm">
                                <div class="form-text">Leave empty to keep current file</div>
                            </div>

                            <!-- New File Preview -->
                            <div id="newFilePreviewArea" class="d-none mb-3">
                                <label class="form-label fw-bold text-success">New File Preview</label>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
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
function openEditModal(id, galleryName, filePath, fileType, mimeType) {
    document.getElementById('edit_id').value         = id;
    document.getElementById('edit_old_path').value   = filePath;
    document.getElementById('edit_gallery_name').value = galleryName;
    document.getElementById('edit_new_file').value   = '';
    document.getElementById('newFilePreviewArea').classList.add('d-none');
    document.getElementById('newFilePreview').innerHTML = '';

    // Show current file preview
    const previewBox = document.getElementById('currentPreview');
    const infoBox    = document.getElementById('currentFileInfo');

    if (fileType === 'image') {
        previewBox.innerHTML = `<img src="${filePath}" style="max-width:100%;max-height:170px;border-radius:6px;object-fit:contain;">`;
        infoBox.textContent  = '📷 Current Image';
    } else {
        previewBox.innerHTML = `
            <video controls style="max-width:100%;max-height:170px;border-radius:6px;">
                <source src="${filePath}" type="${mimeType}">
            </video>`;
        infoBox.textContent = '🎥 Current Video';
    }

    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// ── New File Preview ──
document.getElementById('edit_new_file').addEventListener('change', function() {
    const file    = this.files[0];
    const area    = document.getElementById('newFilePreviewArea');
    const preview = document.getElementById('newFilePreview');

    if (!file) {
        area.classList.add('d-none');
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        area.classList.remove('d-none');
        if (file.type.startsWith('image/')) {
            preview.innerHTML = `<img src="${e.target.result}"
                                      style="width:100%;height:130px;object-fit:cover;border-radius:6px;">`;
        } else {
            preview.innerHTML = `
                <video muted style="width:100%;height:130px;object-fit:cover;border-radius:6px;">
                    <source src="${e.target.result}" type="${file.type}">
                </video>`;
        }
    };
    reader.readAsDataURL(file);
});

// ── Submit Edit via AJAX ──
function submitEdit() {
    const form     = document.getElementById('editForm');
    const formData = new FormData(form);

    // Validate
    if (!formData.get('gallery_name').trim()) {
        Swal.fire('Validation', 'Gallery name is required!', 'warning');
        return;
    }

    // Loading
    Swal.fire({
        title: 'Saving...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => Swal.showLoading()
    });

    fetch('gallery_action.php', {
        method: 'POST',
        body: formData   // FormData handles file upload automatically
    })
    .then(res => res.text())
    .then(text => {
        try {
            const data = JSON.parse(text);
            if (data.success) {
                const d   = data.data;
                const id  = d.id;

                // Update gallery name in table
                document.getElementById('name-' + id).textContent = d.gallery_name;

                // Update file name
                document.getElementById('fname-' + id).textContent = d.file_name;

                // Update file size
                const sz = parseInt(d.file_size);
                document.getElementById('fsize-' + id).textContent =
                    sz >= 1048576
                        ? (sz / 1048576).toFixed(1) + ' MB'
                        : (sz / 1024).toFixed(1) + ' KB';

                // Update type badge
                const typeBadge = document.getElementById('type-' + id);
                if (d.file_type === 'image') {
                    typeBadge.innerHTML = '<span class="badge bg-info text-dark"><i class="fas fa-image me-1"></i> Image</span>';
                    document.getElementById('row-' + id).setAttribute('data-type', 'image');
                } else {
                    typeBadge.innerHTML = '<span class="badge bg-success"><i class="fas fa-video me-1"></i> Video</span>';
                    document.getElementById('row-' + id).setAttribute('data-type', 'video');
                }

                // Update preview thumbnail
                const previewCell = document.getElementById('preview-' + id);
                if (d.file_type === 'image') {
                    previewCell.innerHTML = `
                        <img src="${d.file_path}"
                             style="width:70px;height:50px;object-fit:cover;border-radius:6px;cursor:pointer;"
                             onclick="previewMedia('image','${d.file_path}','${d.gallery_name}')"
                             alt="preview">`;
                } else {
                    previewCell.innerHTML = `
                        <div style="width:70px;height:50px;background:#1a1a2e;border-radius:6px;
                                    display:flex;align-items:center;justify-content:center;cursor:pointer;"
                             onclick="previewMedia('video','${d.file_path}','${d.gallery_name}','${d.mime_type}')">
                            <i class="fas fa-play-circle text-white fa-2x"></i>
                        </div>`;
                }

                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                });

            } else {
                Swal.fire('Error', data.error ?? 'Could not update.', 'error');
            }
        } catch(e) {
            Swal.fire('Error', 'Server response: ' + text, 'error');
        }
    })
    .catch(err => Swal.fire('Network Error', err.message, 'error'));
}

// ── Preview Media ──
function previewMedia(type, path, name, mime = 'video/mp4') {
    if (type === 'image') {
        Swal.fire({
            title: name,
            imageUrl: path,
            imageAlt: name,
            imageWidth: '100%',
            confirmButtonText: 'Close',
            confirmButtonColor: '#0d6efd',
        });
    } else {
        Swal.fire({
            title: name,
            html: `<video controls autoplay style="width:100%;max-height:400px;border-radius:8px;">
                       <source src="${path}" type="${mime}">
                   </video>`,
            confirmButtonText: 'Close',
            confirmButtonColor: '#198754',
            width: '700px',
        });
    }
}

// ── Delete Media ──
function deleteMedia(id, filePath, fileType) {
    Swal.fire({
        title: 'Delete this file?',
        text: 'This will permanently delete the file and record.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete!',
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('gallery_action.php', {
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

                    // Update stats
                    document.getElementById('statTotal').textContent =
                        parseInt(document.getElementById('statTotal').textContent) - 1;

                    if (fileType === 'image') {
                        document.getElementById('statImages').textContent =
                            parseInt(document.getElementById('statImages').textContent) - 1;
                    } else {
                        document.getElementById('statVideos').textContent =
                            parseInt(document.getElementById('statVideos').textContent) - 1;
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true,
                    });
                } else {
                    Swal.fire('Error', data.error ?? 'Could not delete.', 'error');
                }
            })
            .catch(err => Swal.fire('Network Error', err.message, 'error'));
        }
    });
}

// ── Search & Filter ──
document.getElementById('searchInput').addEventListener('keyup', filterTable);
document.getElementById('typeFilter').addEventListener('change', filterTable);

function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const type   = document.getElementById('typeFilter').value;
    document.querySelectorAll('#mediaTable tbody tr').forEach(row => {
        const text      = row.innerText.toLowerCase();
        const rowType   = row.getAttribute('data-type');
        const matchText = text.includes(search);
        const matchType = type === 'all' || rowType === type;
        row.style.display = matchText && matchType ? '' : 'none';
    });
}
</script>

<?php include "include/footer.php"; ?>