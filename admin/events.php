<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-star me-2 text-warning"></i>
                        Events Management
                    </h4>
                </div>
                <div class="col-auto">
                    <a href="add_event.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Event
                    </a>
                </div>
            </div>

            <!-- Stats -->
            <?php
            $total_events = mysqli_fetch_assoc(
                mysqli_query($conn, "SELECT COUNT(*) as total FROM events")
            )['total'];
            ?>
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-warning mb-0"><?= $total_events ?></h3>
                        <small class="text-muted">Total Events</small>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchEvent" class="form-control"
                                   placeholder="🔍 Search Event..." style="border: 1px solid black;">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="eventTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Event Name</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Added On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $events = mysqli_query($conn, "SELECT * FROM events ORDER BY id DESC");
                            if (mysqli_num_rows($events) > 0):
                                $i = 1;
                                while ($ev = mysqli_fetch_assoc($events)):
                            ?>
                            <tr id="event-row-<?= $ev['id'] ?>">
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="../<?= htmlspecialchars($ev['image']) ?>"
                                         onerror="this.src='https://via.placeholder.com/60x50?text=No+Img'"
                                         width="70" height="55"
                                         style="object-fit:cover;border-radius:6px;"
                                         alt="<?= htmlspecialchars($ev['name']) ?>">
                                </td>
                                <td><strong><?= htmlspecialchars($ev['name']) ?></strong></td>
                                <td style="max-width:220px;font-size:13px;color:#666;">
                                    <?= htmlspecialchars(substr($ev['description'], 0, 100)) ?>…
                                </td>
                                <td>
                                    <strong class="text-success">
                                        ₹<?= number_format($ev['amount'], 0) ?>
                                    </strong>
                                </td>
                                <td><?= date('d M Y', strtotime($ev['created_at'])) ?></td>
                                <td>
                                    <a href="edit_event.php?id=<?= $ev['id'] ?>"
                                       class="btn btn-sm btn-warning me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger"
                                            onclick="deleteEvent(<?= $ev['id'] ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    No events found. <a href="add_event.php">Add one now</a>.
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
document.getElementById('searchEvent').addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#eventTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});

function deleteEvent(id) {
    Swal.fire({
        title: 'Delete Event?',
        text: "This event will be permanently deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('delete_event.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('event-row-' + id).remove();
                    Swal.fire({ icon: 'success', title: 'Event Deleted',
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