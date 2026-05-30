<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0"><i class="fas fa-table me-2 text-primary"></i> Manage Tables</h4>
                </div>
                <div class="col-auto">
                    <a href="add_table.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New Record</a>
                </div>
            </div>

            <!-- Stats -->
            <?php
            $stats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total, SUM(price) as total_price FROM tables"));
            ?>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-primary mb-0" id="statTotal"><?= $stats['total'] ?? 0 ?></h3>
                        <small class="text-muted">Total Items</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0">$<?= number_format($stats['total_price'] ?? 0, 2) ?></h3>
                        <small class="text-muted">Total Value</small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search by name...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="dataTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM tables ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr id="row-<?= $row['id'] ?>">
                                        <td><?= $row['id'] ?></td>
                                        <td class="fw-bold" id="name-<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></td>
                                        <td id="price-<?= $row['id'] ?>">$<?= number_format($row['price'], 2) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-warning me-1" 
                                                onclick="openEditModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>', '<?= $row['price'] ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteRecord(<?= $row['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <input type="hidden" name="action" value="edit">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="edit_price" name="price" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitEdit()">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(id, name, price) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_price').value = price;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function submitEdit() {
    const formData = new FormData(document.getElementById('editForm'));
    fetch('table_action.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('name-' + data.id).textContent = data.name;
            document.getElementById('price-' + data.id).textContent = '$' + parseFloat(data.price).toFixed(2);
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            Swal.fire({ icon: 'success', title: 'Updated!', toast: true, position: 'top-end', timer: 2000, showConfirmButton: false });
        } else {
            Swal.fire('Error', data.error, 'error');
        }
    });
}

function deleteRecord(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const params = new URLSearchParams();
            params.append('action', 'delete');
            params.append('id', id);

            fetch('table_action.php', { method: 'POST', body: params })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('row-' + id).remove();
                    Swal.fire('Deleted!', 'Record has been deleted.', 'success');
                }
            });
        }
    });
}

document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>

<?php include "include/footer.php"; ?>