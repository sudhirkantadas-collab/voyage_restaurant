<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

// Fetch all platters once, keyed by ID to avoid multiple queries inside the loop
$allPlatters = [];
$pRes = mysqli_query($conn, "SELECT id, image_name, price, path FROM menu_image ORDER BY id ASC");
while ($pRow = mysqli_fetch_assoc($pRes)) {
    $allPlatters[(int)$pRow['id']] = $pRow;
}
?>

<!-- ══ Full-size image viewer ══ -->
<div id="imgViewer" style="
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.92);
    z-index:99999;
    align-items:center;
    justify-content:center;
    cursor:zoom-out;
" onclick="closeImgViewer()">
    <img id="imgViewerImg" src="" alt="" style="
        max-width:90vw;
        max-height:90vh;
        object-fit:contain;
        border-radius:10px;
        pointer-events:none;
    ">
    <button onclick="closeImgViewer()" style="
        position:fixed;
        top:18px;
        right:24px;
        background:rgba(255,255,255,0.12);
        border:none;
        color:#fff;
        font-size:28px;
        line-height:1;
        width:42px;
        height:42px;
        border-radius:50%;
        cursor:pointer;
        display:flex;
        align-items:center;
        justify-content:center;
    " aria-label="Close fullscreen">&times;</button>
</div>

<!-- ══ Single shared platter modal ══ -->
<div class="modal fade" id="platterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header" style="border-bottom:1px solid #f0ebe4;">
                <h5 class="modal-title">
                    <i class="fas fa-utensils me-2 text-warning"></i>
                    Platters — <span id="pm-guest-name"></span>
                    <span id="pm-count-badge" class="badge bg-warning text-dark ms-2" style="font-size:12px;"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px;">
                <div id="pm-grid" style="display:flex;flex-wrap:wrap;gap:16px;"></div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f0ebe4;justify-content:space-between;">
                <div>
                    <span class="text-muted" style="font-size:13px;">Total platters cost &nbsp;</span>
                    <strong class="text-success" id="pm-total" style="font-size:15px;"></strong>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-3 align-items-center">
                <div class="col">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-check me-2 text-primary"></i>
                        Booking Details
                    </h4>
                </div>
            </div>

            <?php
            $total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
            $total_amount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM bookings"))['total'];
            ?>

            <div class="row mb-4 g-3">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-primary mb-0"><?= $total_booking ?></h3>
                        <small class="text-muted">Total Bookings</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <h3 class="text-success mb-0">₹<?= number_format($total_amount, 0) ?></h3>
                        <small class="text-muted">Total Revenue</small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchBooking" class="form-control" placeholder="🔍 Search Booking...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="bookingTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Guests</th>
                                    <th>Event Type</th>
                                    <th>Amount</th>
                                    <th>Platters</th>
                                    <th>Payment ID</th>
                                    <th>Message</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $query = mysqli_query($conn, "SELECT b.*, e.name AS event_name FROM bookings b LEFT JOIN events e ON b.event_id = e.id ORDER BY b.id DESC");

                            if (mysqli_num_rows($query) > 0):
                                $i = 1;
                                while ($row = mysqli_fetch_assoc($query)):
                                    $selectedPlatters = [];
                                    if (!empty($row['selected_platters'])) {
                                        $ids = json_decode($row['selected_platters'], true);
                                        if (is_array($ids)) {
                                            foreach ($ids as $pid) {
                                                $pid = (int)$pid;
                                                if (isset($allPlatters[$pid])) {
                                                    $selectedPlatters[] = $allPlatters[$pid];
                                                }
                                            }
                                        }
                                    }
                                    $plattersCount = count($selectedPlatters);
                                    $plattersJson = htmlspecialchars(json_encode($selectedPlatters, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                                    $guestName = htmlspecialchars($row['name'], ENT_QUOTES);
                            ?>
                            <tr id="booking-row-<?= $row['id'] ?>">
                                <td><?= $i++ ?></td>
                                <td  style="white-space:nowrap;"><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                                <td style="white-space:nowrap;"><?= htmlspecialchars($row['phone']) ?></td>
                                <td style="white-space:nowrap;"><?= htmlspecialchars($row['email']) ?></td>
                                <td style="white-space:nowrap;"> <?= date('d M Y', strtotime($row['booking_date'])) ?></td>
                                <td style="white-space:nowrap;"><?= date('h:i A', strtotime($row['booking_time'])) ?></td>
                                <td style="white-space:nowrap;"><?= htmlspecialchars($row['total_guests']) ?></td>
                                <td style="white-space:nowrap;"><span class="badge bg-primary"><?= htmlspecialchars($row['event_name'] ?? 'N/A') ?></span></td>
                                <td style="white-space:nowrap;"><strong class="text-success">₹<?= number_format($row['amount'], 0) ?></strong></td>
                                <td style="white-space:nowrap;">
                                    <?php if ($plattersCount > 0): ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick='openPlatterModal("<?= $guestName ?>", <?= $plattersJson ?>)'>
                                            <i class="fas fa-utensils me-1"></i> <?= $plattersCount ?> platter<?= $plattersCount > 1 ? 's' : '' ?>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td style="white-space:nowrap;"><?= htmlspecialchars($row['razorpay_payment_id'] ?? 'N/A') ?></td>
                                <td style="max-width:180px;"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                                <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-danger" onclick="deleteBooking(<?= $row['id'] ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="14" class="text-center py-5 text-muted">No bookings found</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ── Platter cards ── */
.pm-card { flex: 0 0 calc(33.333% - 11px); min-width: 150px; border: 1px solid #ede8e0; border-radius: 12px; overflow: hidden; background: #fff; transition: box-shadow .2s; }
.pm-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); }
.pm-card-img-wrap { position: relative; height: 130px; overflow: hidden; cursor: zoom-in; background: #f5f0eb; }
.pm-card-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.3s ease; }
.pm-card-img-wrap:hover img { transform: scale(1.06); }
.pm-card-img-wrap .zoom-hint { position: absolute; inset: 0; background: rgba(0,0,0,0); display: flex; align-items: center; justify-content: center; transition: background 0.2s; pointer-events: none; }
.pm-card-img-wrap:hover .zoom-hint { background: rgba(0,0,0,0.30); }
.zoom-hint i { color: #fff; font-size: 24px; opacity: 0; transform: scale(0.75); transition: opacity 0.2s, transform 0.2s; }
.pm-card-img-wrap:hover .zoom-hint i { opacity: 1; transform: scale(1); }
.pm-card-body  { padding: 10px 12px 12px; }
.pm-card-name  { font-size: 13px; font-weight: 600; color: #1a1a18; margin-bottom: 4px; }
.pm-card-price { font-size: 13px; font-weight: 700; color: #198754; }
@media (max-width: 576px) { .pm-card { flex: 0 0 calc(50% - 8px); } }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function escHtml(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function openImgViewer(src, alt) {
    var viewer = document.getElementById('imgViewer');
    document.getElementById('imgViewerImg').src = src;
    document.getElementById('imgViewerImg').alt = alt || '';
    viewer.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeImgViewer() {
    document.getElementById('imgViewer').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeImgViewer(); });

function openPlatterModal(guestName, platters) {
    document.getElementById('pm-guest-name').textContent = guestName;
    document.getElementById('pm-count-badge').textContent = platters.length + ' selected';
    var grid = document.getElementById('pm-grid');
    grid.innerHTML = '';
    var total = 0;

    platters.forEach(function(p) {
        total += parseFloat(p.price) || 0;
        
        // FIXED IMAGE PATH LOGIC:
        // Your database stores: "uploads/menu_images/filename.jpg"
        // We use it directly as the source.
        var imgSrc = p.path; 

        var imgAlt = escHtml(p.image_name);
        var imgSrcSafe = imgSrc.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        var imgAltSafe = imgAlt.replace(/'/g, "\\'");

        var card = document.createElement('div');
        card.className = 'pm-card';
        card.innerHTML = `
            <div class="pm-card-img-wrap" onclick="openImgViewer('${imgSrcSafe}', '${imgAltSafe}')">
                <img src="${imgSrc}" alt="${imgAlt}" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                <div class="zoom-hint"><i class="fas fa-expand-alt"></i></div>
            </div>
            <div class="pm-card-body">
                <div class="pm-card-name">${escHtml(p.image_name)}</div>
                <div class="pm-card-price">₹${parseInt(p.price).toLocaleString('en-IN')}</div>
            </div>`;
        grid.appendChild(card);
    });
    
    document.getElementById('pm-total').textContent = '₹' + Math.round(total).toLocaleString('en-IN');
    var modal = new bootstrap.Modal(document.getElementById('platterModal'));
    modal.show();
}

document.getElementById('searchBooking').addEventListener('keyup', function () {
    var value = this.value.toLowerCase();
    document.querySelectorAll('#bookingTable tbody tr').forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});

function deleteBooking(id) {
    Swal.fire({
        title: 'Delete Booking?',
        text: 'This booking will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete'
    }).then(function(result) {
        if (result.isConfirmed) {
            fetch('delete_booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('booking-row-' + id).remove();
                    Swal.fire({ icon: 'success', title: 'Deleted', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    });
}
</script>

<?php include "include/footer.php"; ?>