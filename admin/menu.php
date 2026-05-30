<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

$total_items = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM menu_items")
)['total'];

$total_veg = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM menu_items WHERE is_veg = 1")
)['total'];

$total_nonveg = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM menu_items WHERE is_veg = 0")
)['total'];
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Title -->
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-utensils me-2 text-danger"></i>
                        Menu Management
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="add_menu.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Menu Item
                    </a>
                </div>
            </div>

            <!-- Stats -->
            <div class="row mb-4 g-3">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-danger mb-0"><?= $total_items ?></h3>
                        <small class="text-muted">Total Items</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0"><?= $total_veg ?></h3>
                        <small class="text-muted">Veg Items</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-warning mb-0"><?= $total_nonveg ?></h3>
                        <small class="text-muted">Non-Veg Items</small>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <input type="text" id="searchMenu" class="form-control"
                                   placeholder="🔍 Search menu item..." style="border:1px solid black">
                        </div>
                        <div class="col-md-3 ms-auto">
                            <select id="filterCategory" class="form-select">
                                <option value="">All Categories</option>
                                <?php
                                $cats = mysqli_query($conn,
                                    "SELECT DISTINCT category FROM menu_items ORDER BY category");
                                while ($c = mysqli_fetch_assoc($cats)):
                                ?>
                                <option value="<?= htmlspecialchars($c['category']) ?>">
                                    <?= htmlspecialchars($c['category']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="menuTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Added On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $items = mysqli_query($conn,
                                "SELECT * FROM menu_items ORDER BY category, id DESC");
                            if (mysqli_num_rows($items) > 0):
                                $i = 1;
                                while ($item = mysqli_fetch_assoc($items)):
                            ?>
                            <tr id="menu-row-<?= $item['id'] ?>"
                                data-category="<?= htmlspecialchars($item['category']) ?>">
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="../<?= htmlspecialchars($item['image']) ?>"
                                         onerror="this.src='https://via.placeholder.com/60x50?text=Food'"
                                         width="65" height="50"
                                         style="object-fit:cover;border-radius:6px;"
                                         alt="<?= htmlspecialchars($item['name']) ?>">
                                </td>
                                <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($item['category']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-success">
                                        ₹<?= number_format($item['price'], 0) ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if ($item['is_veg']): ?>
                                    <span class="badge bg-success">🟢 Veg</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">🔴 Non-Veg</span>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width:200px;font-size:13px;color:#666;">
                                    <?= htmlspecialchars(substr($item['description'], 0, 80)) ?>…
                                </td>
                                <td><?= date('d M Y', strtotime($item['created_at'])) ?></td>
                                <td>
                                    <a href="edit_menu.php?id=<?= $item['id'] ?>"
                                       class="btn btn-sm btn-warning me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger"
                                            onclick="deleteMenu(<?= $item['id'] ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    No menu items found.
                                    <a href="add_menu.php">Add your first item</a>.
                                </td>
                            </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Search
document.getElementById('searchMenu').addEventListener('keyup', function () {
    const val = this.value.toLowerCase();
    filterRows(val, document.getElementById('filterCategory').value);
});

// Category filter
document.getElementById('filterCategory').addEventListener('change', function () {
    const val = document.getElementById('searchMenu').value.toLowerCase();
    filterRows(val, this.value);
});

function filterRows(search, category) {
    document.querySelectorAll('#menuTable tbody tr').forEach(row => {
        const textMatch     = row.innerText.toLowerCase().includes(search);
        const categoryMatch = !category || row.dataset.category === category;
        row.style.display   = (textMatch && categoryMatch) ? '' : 'none';
    });
}

// Delete
function deleteMenu(id) {
    Swal.fire({
        title: 'Delete Menu Item?',
        text: "This item will be permanently removed from the menu.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete'
    }).then(result => {
        if (result.isConfirmed) {
            fetch('delete_menu.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('menu-row-' + id).remove();
                    Swal.fire({ icon: 'success', title: 'Item Deleted',
                        toast: true, position: 'top-end',
                        showConfirmButton: false, timer: 2500 });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}
</script>

<?php include "include/footer.php"; ?>