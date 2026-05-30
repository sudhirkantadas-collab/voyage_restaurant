<?php
require_once 'auth_check.php';
include "include/header.php";
include "../connection.php";

// Delete
if (isset($_GET['delete_id'])) {
    $did = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$did");
}

$result   = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY submitted_at DESC");
$messages = [];
$unread   = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
    if (!$row['is_read']) $unread++;
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title Row -->
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-envelope me-2 text-primary"></i> Contact Messages
                        <?php if ($unread > 0): ?>
                            <span class="badge bg-danger ms-2" id="headerUnreadBadge">
                                <?= $unread ?> Unread
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger ms-2 d-none" id="headerUnreadBadge"></span>
                        <?php endif; ?>
                    </h4>
                </div>
                <div class="col-auto">
                    <span class="badge bg-secondary fs-6">
                        Total: <?= count($messages) ?>
                    </span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-primary mb-0" id="statTotal"><?= count($messages) ?></h3>
                        <small class="text-muted">Total Messages</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-danger mb-0" id="statUnread"><?= $unread ?></h3>
                        <small class="text-muted">Unread</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0" id="statRead"><?= count($messages) - $unread ?></h3>
                        <small class="text-muted">Read</small>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <!-- Search & Filter -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <input type="text" id="searchInput" class="form-control"
                                           placeholder="🔍 Search messages...">
                                </div>
                                <div class="col-md-3">
                                    <select id="statusFilter" class="form-select">
                                        <option value="all">All Status</option>
                                        <option value="unread">Unread</option>
                                        <option value="read">Read</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped bg-white shadow"
                                       id="contactTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Message</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($messages)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                                    No messages yet.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($messages as $i => $msg): ?>
                                                <tr id="row-<?= $msg['id'] ?>"
                                                    class="<?= !$msg['is_read'] ? 'table-warning fw-bold' : '' ?>"
                                                    data-status="<?= $msg['is_read'] ? 'read' : 'unread' ?>">

                                                    <td><?= $i + 1 ?></td>

                                                    <td><?= htmlspecialchars($msg['name']) ?></td>

                                                    <td>
                                                        <a href="mailto:<?= htmlspecialchars($msg['email']) ?>">
                                                            <?= htmlspecialchars($msg['email']) ?>
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <?php if (!empty($msg['phone'])): ?>
                                                            <a href="tel:<?= htmlspecialchars($msg['phone']) ?>">
                                                                <?= htmlspecialchars($msg['phone']) ?>
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">—</span>
                                                        <?php endif; ?>
                                                    </td>

                                                    <td style="max-width: 250px;">
                                                        <?php $short = substr($msg['message'], 0, 60); ?>
                                                        <?php if (strlen($msg['message']) > 60): ?>
                                                            <?= htmlspecialchars($short) ?>...
                                                            <a href="#" class="text-primary small"
                                                               onclick="viewMessage(
                                                                   '<?= htmlspecialchars($msg['name']) ?>',
                                                                   `<?= addslashes(htmlspecialchars($msg['message'])) ?>`
                                                               ); return false;">
                                                                Read more
                                                            </a>
                                                        <?php else: ?>
                                                            <?= htmlspecialchars($msg['message']) ?>
                                                        <?php endif; ?>
                                                    </td>

                                                    <td class="small">
                                                        <?= date('d M Y', strtotime($msg['submitted_at'])) ?><br>
                                                        <span class="text-muted">
                                                            <?= date('h:i A', strtotime($msg['submitted_at'])) ?>
                                                        </span>
                                                    </td>

                                                    <td id="badge-<?= $msg['id'] ?>">
                                                        <?php if ($msg['is_read']): ?>
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check me-1"></i> Read
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="fas fa-envelope me-1"></i> Unread
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>

                                                    <td id="action-<?= $msg['id'] ?>">
                                                        <?php if (!$msg['is_read']): ?>
                                                            <button class="btn btn-sm btn-outline-success me-1"
                                                                    title="Mark as Read"
                                                                    onclick="markAsRead(<?= $msg['id'] ?>, this)">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        <?php endif; ?>

                                                        <button class="btn btn-sm btn-outline-danger"
                                                                title="Delete"
                                                                onclick="confirmDelete(<?= $msg['id'] ?>)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>

                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div><!-- table-responsive -->

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// ── View full message ──
function viewMessage(name, message) {
    Swal.fire({
        title: 'Message from ' + name,
        text: message,
        icon: 'info',
        confirmButtonText: 'Close',
        confirmButtonColor: '#0d6efd',
    });
}

// ── Mark as Read (AJAX) ──
function markAsRead(id, btn) {
    Swal.fire({
        title: 'Mark as Read?',
        text: 'This message will be marked as read.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Mark it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {

            fetch('mark_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {

                    // 1. Remove yellow highlight from row
                    const row = document.getElementById('row-' + id);
                    row.classList.remove('table-warning', 'fw-bold');
                    row.setAttribute('data-status', 'read');

                    // 2. Change badge Unread → Read
                    document.getElementById('badge-' + id).innerHTML =
                        '<span class="badge bg-success"><i class="fas fa-check me-1"></i> Read</span>';

                    // 3. Remove mark-as-read button only (keep delete button)
                    btn.remove();

                    // 4. Update header unread badge
                    const headerBadge = document.getElementById('headerUnreadBadge');
                    let currentUnread = parseInt(document.getElementById('statUnread').textContent);
                    currentUnread--;

                    if (currentUnread <= 0) {
                        headerBadge.classList.add('d-none');
                        headerBadge.textContent = '';
                    } else {
                        headerBadge.classList.remove('d-none');
                        headerBadge.textContent = currentUnread + ' Unread';
                    }

                    // 5. Update stats cards
                    document.getElementById('statUnread').textContent = currentUnread;
                    document.getElementById('statRead').textContent =
                        parseInt(document.getElementById('statRead').textContent) + 1;

                    // 6. Toast notification
                    Swal.fire({
                        icon: 'success',
                        title: 'Marked as Read!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true,
                    });

                } else {
                    Swal.fire('Error', 'Could not update. Try again.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Error', 'Network error. Try again.', 'error');
            });
        }
    });
}

// ── Delete with SweetAlert ──
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete Message?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {

            fetch('mark_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'delete_id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {

                    // Check if row was unread before deleting
                    const row = document.getElementById('row-' + id);
                    const wasUnread = row.getAttribute('data-status') === 'unread';

                    // Remove row with fade effect
                    row.style.transition = 'opacity 0.4s';
                    row.style.opacity    = '0';
                    setTimeout(() => row.remove(), 400);

                    // Update stats
                    const totalEl  = document.getElementById('statTotal');
                    const unreadEl = document.getElementById('statUnread');
                    const readEl   = document.getElementById('statRead');

                    totalEl.textContent = parseInt(totalEl.textContent) - 1;

                    if (wasUnread) {
                        const newUnread = parseInt(unreadEl.textContent) - 1;
                        unreadEl.textContent = newUnread;

                        const headerBadge = document.getElementById('headerUnreadBadge');
                        if (newUnread <= 0) {
                            headerBadge.classList.add('d-none');
                        } else {
                            headerBadge.textContent = newUnread + ' Unread';
                        }
                    } else {
                        readEl.textContent = parseInt(readEl.textContent) - 1;
                    }

                    // Toast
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
                    Swal.fire('Error', 'Could not delete. Try again.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Error', 'Network error. Try again.', 'error');
            });
        }
    });
}

// ── Live Search & Filter ──
document.getElementById('searchInput').addEventListener('keyup', filterTable);
document.getElementById('statusFilter').addEventListener('change', filterTable);

function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const rows   = document.querySelectorAll('#contactTable tbody tr');

    rows.forEach(row => {
        const text        = row.innerText.toLowerCase();
        const rowStatus   = row.getAttribute('data-status');
        const matchText   = text.includes(search);
        const matchStatus = status === 'all' || rowStatus === status;
        row.style.display = matchText && matchStatus ? '' : 'none';
    });
}

// ── Show delete success on page load if redirected ──
<?php if (isset($_GET['delete_id'])): ?>
Swal.fire({
    icon: 'success',
    title: 'Deleted!',
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
});
<?php endif; ?>
</script>

<?php include "include/footer.php"; ?>