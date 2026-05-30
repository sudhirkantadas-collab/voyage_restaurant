<?php
require_once 'auth_check.php';
include "../connection.php";
include "include/header.php";

// ── Stats ─────────────────────────────────────────────────────────────────────
$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM table_bookings"))['t'];
$today_ct = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM table_bookings WHERE booking_date = CURDATE()"))['t'];
$revenue  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS t FROM table_bookings"))['t'];
$upcoming = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM table_bookings WHERE booking_date >= CURDATE()"))['t'];

// ── Fetch all bookings ────────────────────────────────────────────────────────
$result = mysqli_query($conn, "
    SELECT tb.*, t.name AS table_label
    FROM   table_bookings tb
    LEFT JOIN `tables` t ON t.id = tb.table_id
    ORDER BY tb.booking_date DESC, tb.booking_time DESC
");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --brand:     #c0522a;
        --brand-dk:  #a03d1c;
        --brand-lt:  #fff5f0;
        --gold:      #d4a853;
        --ink:       #1a1a18;
        --muted:     #6b7280;
        --border:    #e8e0d8;
        --bg:        #faf8f5;
        --card:      #ffffff;
        --success:   #2e7d32;
        --danger:    #c62828;
    }

    body { background: var(--bg) !important; font-family: 'Georgia', serif; }

    /* ── Page header ── */
    .tbk-header {
        background: linear-gradient(135deg, var(--ink) 0%, #2d1f15 100%);
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 32px rgba(0,0,0,.18);
    }
    .tbk-header h2 {
        font-family: 'Georgia', serif;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin: 0;
        letter-spacing: .02em;
    }
    .tbk-header p { color: #bbb; font-size: 13px; margin: 4px 0 0; }
    .tbk-header .brand-dot {
        width: 10px; height: 10px; border-radius: 50%;
        background: var(--brand); display: inline-block; margin-right: 10px;
    }

    /* ── Stat cards ── */
    .tbk-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
    @media(max-width:768px) { .tbk-stats { grid-template-columns: repeat(2,1fr); } }
    @media(max-width:480px) { .tbk-stats { grid-template-columns: 1fr; } }

    .tbk-stat {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
        transition: transform .2s, box-shadow .2s;
    }
    .tbk-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .tbk-stat::before {
        content: '';
        position: absolute; top: 0; left: 0;
        width: 4px; height: 100%;
        border-radius: 14px 0 0 14px;
    }
    .tbk-stat.s1::before { background: var(--brand); }
    .tbk-stat.s2::before { background: var(--gold); }
    .tbk-stat.s3::before { background: var(--success); }
    .tbk-stat.s4::before { background: #1565c0; }

    .tbk-stat-val {
        font-family: 'Georgia', serif;
        font-size: 30px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
        margin-bottom: 4px;
    }
    .tbk-stat-lbl { font-size: 12px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .08em; }
    .tbk-stat-ico {
        position: absolute; right: 18px; top: 50%;
        transform: translateY(-50%);
        font-size: 32px; opacity: .08;
    }

    /* ── Toolbar ── */
    .tbk-toolbar {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .tbk-toolbar input, .tbk-toolbar select {
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 13px;
        color: var(--ink);
        background: var(--bg);
        outline: none;
        transition: border-color .2s;
    }
    .tbk-toolbar input:focus, .tbk-toolbar select:focus { border-color: var(--brand); }
    .tbk-toolbar input { min-width: 220px; }
    .tbk-count { margin-left: auto; font-size: 12px; color: var(--muted); white-space: nowrap; }

    /* ── Table ── */
    .tbk-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,.06);
    }
    .tbk-table { width: 100%; border-collapse: collapse; }
    .tbk-table thead th {
        background: var(--ink);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: 14px 16px;
        white-space: nowrap;
    }
    .tbk-table thead th:first-child { border-radius: 0; }
    .tbk-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }
    .tbk-table tbody tr:last-child { border-bottom: none; }
    .tbk-table tbody tr:hover { background: var(--brand-lt); }
    .tbk-table td {
        padding: 13px 16px;
        font-size: 13px;
        color: var(--ink);
        vertical-align: middle;
    }

    /* Guest avatar */
    .tbk-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--brand), var(--gold));
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 10px;
    }
    .tbk-guest { display: flex; align-items: center; }
    .tbk-name  { font-weight: 600; color: var(--ink); }
    .tbk-phone { font-size: 11px; color: var(--muted); }

    /* Date/time badge */
    .tbk-dt {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 10px;
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        color: var(--ink);
        white-space: nowrap;
    }
    .tbk-dt span { color: var(--brand); display: block; font-size: 11px; margin-top: 1px; }

    /* Table badge */
    .tbk-tbl-badge {
        background: var(--brand-lt);
        color: var(--brand);
        border: 1px solid #f0c5b0;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Amount */
    .tbk-amount {
        font-family: 'Georgia', serif;
        font-size: 15px;
        font-weight: 700;
        color: var(--success);
    }

    /* Menu picks */
    .tbk-menu-pill {
        background: #e8f5e9;
        color: var(--success);
        border-radius: 100px;
        padding: 2px 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }
    .tbk-no-menu { color: #bbb; font-size: 11px; }

    /* Payment ID */
    .tbk-pay-id {
        font-family: 'Courier New', monospace;
        font-size: 11px;
        color: var(--muted);
        max-width: 130px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        cursor: pointer;
        transition: color .15s;
    }
    .tbk-pay-id:hover { color: var(--brand); }

    /* Delete btn */
    .tbk-del-btn {
        background: none;
        border: 1.5px solid #f5c6c6;
        border-radius: 8px;
        color: var(--danger);
        width: 34px; height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: background .15s, border-color .15s, transform .1s;
    }
    .tbk-del-btn:hover { background: #ffeaea; border-color: var(--danger); transform: scale(1.08); }
    .tbk-del-btn:active { transform: scale(.95); }

    /* View btn */
    .tbk-view-btn {
        background: none;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        color: var(--brand);
        width: 34px; height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: background .15s, border-color .15s;
        margin-right: 4px;
    }
    .tbk-view-btn:hover { background: var(--brand-lt); border-color: var(--brand); }

    /* Empty state */
    .tbk-empty {
        text-align: center;
        padding: 60px 20px;
        color: var(--muted);
    }
    .tbk-empty i { font-size: 48px; opacity: .2; margin-bottom: 16px; display: block; }

    /* Date filter badge */
    .tbk-filter-badge {
        background: var(--brand-lt);
        color: var(--brand);
        border: 1px solid #f0c5b0;
        border-radius: 100px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s;
        white-space: nowrap;
    }
    .tbk-filter-badge:hover { background: #ffe0d0; }
    .tbk-filter-badge.active { background: var(--brand); color: #fff; }

    /* Detail modal */
    .tbk-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
        gap: 16px;
    }
    .tbk-detail-row:last-child { border-bottom: none; }
    .tbk-detail-row .lbl { color: var(--muted); font-weight: 600; white-space: nowrap; }
    .tbk-detail-row .val { color: var(--ink); font-weight: 600; text-align: right; word-break: break-all; }

    @media(max-width:900px) {
        .tbk-table thead th:nth-child(6),
        .tbk-table td:nth-child(6),
        .tbk-table thead th:nth-child(7),
        .tbk-table td:nth-child(7) { display: none; }
    }
</style>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Header -->
      <div class="tbk-header">
        <div>
          <h2><span class="brand-dot"></span>Table Bookings</h2>
          <p>Manage all restaurant table reservations</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <span style="background:rgba(255,255,255,.1);color:#fff;border-radius:100px;padding:6px 16px;font-size:12px;font-weight:700;">
                <i class="fas fa-calendar-check me-1"></i>
                <?= date('d M Y') ?>
            </span>
        </div>
      </div>

      <!-- Stats -->
      <div class="tbk-stats">
        <div class="tbk-stat s1">
          <div class="tbk-stat-val" id="statTotal"><?= $total ?></div>
          <div class="tbk-stat-lbl">Total Bookings</div>
          <div class="tbk-stat-ico"><i class="fas fa-calendar-alt"></i></div>
        </div>
        <div class="tbk-stat s2">
          <div class="tbk-stat-val" id="statToday"><?= $today_ct ?></div>
          <div class="tbk-stat-lbl">Today</div>
          <div class="tbk-stat-ico"><i class="fas fa-clock"></i></div>
        </div>
        <div class="tbk-stat s3">
          <div class="tbk-stat-val">₹<span id="statRevenue"><?= number_format($revenue, 0) ?></span></div>
          <div class="tbk-stat-lbl">Total Revenue</div>
          <div class="tbk-stat-ico"><i class="fas fa-rupee-sign"></i></div>
        </div>
        <div class="tbk-stat s4">
          <div class="tbk-stat-val" id="statUpcoming"><?= $upcoming ?></div>
          <div class="tbk-stat-lbl">Upcoming</div>
          <div class="tbk-stat-ico"><i class="fas fa-arrow-right"></i></div>
        </div>
      </div>

      <!-- Toolbar -->
      <div class="tbk-toolbar">
        <input type="text" id="tbkSearch" placeholder="🔍  Search name, phone, email…">
        <select id="tbkTableFilter">
          <option value="all">All Tables</option>
          <?php
          $tRes = mysqli_query($conn, "SELECT id, name FROM `tables` ORDER BY id ASC");
          while ($t = mysqli_fetch_assoc($tRes)):
          ?>
          <option value="<?= (int)$t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
          <?php endwhile; ?>
        </select>
        <select id="tbkDateFilter">
          <option value="all">All Dates</option>
          <option value="today">Today</option>
          <option value="upcoming">Upcoming</option>
          <option value="past">Past</option>
        </select>
        <span class="tbk-count" id="tbkCount"><?= mysqli_num_rows($result) ?> records</span>
      </div>

      <!-- Table -->
      <div class="tbk-card">
        <div style="overflow-x:auto;">
        <table class="tbk-table" id="tbkTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Guest</th>
              <th>Date &amp; Time</th>
              <th>Table</th>
              <th>Amount</th>
              <th>Menu Picks</th>
              <th>Payment ID</th>
              <th>Booked On</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            mysqli_data_seek($result, 0);
            if (mysqli_num_rows($result) === 0):
            ?>
            <tr>
              <td colspan="9">
                <div class="tbk-empty">
                  <i class="fas fa-calendar-times"></i>
                  No bookings found yet.
                </div>
              </td>
            </tr>
            <?php else: $i = 1; while ($row = mysqli_fetch_assoc($result)):
                $menuItems = [];
                if (!empty($row['selected_menu_items'])) {
                    $decoded = json_decode($row['selected_menu_items'], true);
                    if (is_array($decoded) && count($decoded)) {
                        // Fetch names
                        $ids = implode(',', array_map('intval', $decoded));
                        $mRes = mysqli_query($conn, "SELECT name FROM menu_items WHERE id IN ($ids)");
                        while ($m = mysqli_fetch_assoc($mRes)) $menuItems[] = $m['name'];
                    }
                }
                $bookingDate = $row['booking_date'];
                $isToday  = ($bookingDate === date('Y-m-d'));
                $isPast   = ($bookingDate < date('Y-m-d'));
                $initials = strtoupper(substr($row['name'], 0, 1));
                $timeEnd  = date('h:i A', strtotime($row['booking_time']) + 3600);
            ?>
            <tr id="tbk-row-<?= $row['id'] ?>"
                data-name="<?= strtolower(htmlspecialchars($row['name'])) ?>"
                data-phone="<?= htmlspecialchars($row['phone']) ?>"
                data-email="<?= strtolower(htmlspecialchars($row['email'])) ?>"
                data-table="<?= (int)$row['table_id'] ?>"
                data-date="<?= htmlspecialchars($bookingDate) ?>"
                data-today="<?= $isToday ? '1' : '0' ?>"
                data-past="<?= $isPast ? '1' : '0' ?>">

              <td style="color:var(--muted);font-size:12px;font-weight:600;"><?= $i++ ?></td>

              <!-- Guest -->
              <td>
                <div class="tbk-guest">
                  <div class="tbk-avatar"><?= $initials ?></div>
                  <div>
                    <div class="tbk-name"><?= htmlspecialchars($row['name']) ?></div>
                    <div class="tbk-phone"><?= htmlspecialchars($row['phone']) ?></div>
                    <div class="tbk-phone"><?= htmlspecialchars($row['email']) ?></div>
                  </div>
                </div>
              </td>

              <!-- Date & Time -->
              <td>
                <div class="tbk-dt">
                  <?= date('d M Y', strtotime($bookingDate)) ?>
                  <span><?= date('h:i A', strtotime($row['booking_time'])) ?> – <?= $timeEnd ?></span>
                </div>
                <?php if ($isToday): ?>
                  <span style="font-size:10px;color:var(--brand);font-weight:700;margin-top:4px;display:block;">● TODAY</span>
                <?php elseif ($isPast): ?>
                  <span style="font-size:10px;color:var(--muted);margin-top:4px;display:block;">Past</span>
                <?php endif; ?>
              </td>

              <!-- Table -->
              <td><span class="tbk-tbl-badge">🪑 <?= htmlspecialchars($row['table_label'] ?? 'Table #'.$row['table_id']) ?></span></td>

              <!-- Amount -->
              <td><div class="tbk-amount">₹<?= number_format((float)$row['amount'], 0) ?></div></td>

              <!-- Menu Picks -->
              <td>
                <?php if (!empty($menuItems)): ?>
                  <span class="tbk-menu-pill"><i class="fas fa-utensils me-1"></i><?= count($menuItems) ?> item<?= count($menuItems) > 1 ? 's' : '' ?></span>
                <?php else: ?>
                  <span class="tbk-no-menu">—</span>
                <?php endif; ?>
              </td>

              <!-- Payment ID -->
              <td>
                <div class="tbk-pay-id"
                     title="Click to copy: <?= htmlspecialchars($row['razorpay_payment_id']) ?>"
                     onclick="copyPayId('<?= htmlspecialchars($row['razorpay_payment_id']) ?>')">
                  <?= htmlspecialchars($row['razorpay_payment_id']) ?>
                </div>
              </td>

              <!-- Booked On -->
              <td style="font-size:12px;color:var(--muted);">
                <?= date('d M Y', strtotime($row['created_at'])) ?><br>
                <?= date('h:i A', strtotime($row['created_at'])) ?>
              </td>

              <!-- Actions -->
              <td style="white-space:nowrap;">
                <button class="tbk-view-btn" title="View Details"
                        onclick='viewBooking(<?= json_encode([
                            "id"           => $row["id"],
                            "name"         => $row["name"],
                            "phone"        => $row["phone"],
                            "email"        => $row["email"],
                            "table"        => $row["table_label"] ?? "Table #".$row["table_id"],
                            "date"         => date("d M Y", strtotime($bookingDate)),
                            "time"         => date("h:i A", strtotime($row["booking_time"])) . " – " . $timeEnd,
                            "amount"       => "₹".number_format((float)$row["amount"],0),
                            "menu"         => implode(", ", $menuItems) ?: "No pre-selection",
                            "payment_id"   => $row["razorpay_payment_id"],
                            "order_id"     => $row["razorpay_order_id"],
                            "ip"           => $row["ip_address"],
                            "created_at"   => date("d M Y h:i A", strtotime($row["created_at"])),
                        ]) ?>)'>
                  <i class="fas fa-eye"></i>
                </button>
                <button class="tbk-del-btn" title="Delete Booking"
                        onclick="deleteBooking(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['name'])) ?>')">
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

<script>
// ── Search & Filter ───────────────────────────────────────────────────────────
const searchInput  = document.getElementById('tbkSearch');
const tableFilter  = document.getElementById('tbkTableFilter');
const dateFilter   = document.getElementById('tbkDateFilter');
const countEl      = document.getElementById('tbkCount');
const today        = '<?= date('Y-m-d') ?>';

function applyFilters() {
    const q    = searchInput.value.toLowerCase().trim();
    const tbl  = tableFilter.value;
    const dt   = dateFilter.value;
    let visible = 0;

    document.querySelectorAll('#tbkTable tbody tr[id^="tbk-row-"]').forEach(row => {
        const matchQ = !q ||
            row.dataset.name.includes(q) ||
            row.dataset.phone.includes(q) ||
            row.dataset.email.includes(q);

        const matchT = tbl === 'all' || row.dataset.table === tbl;

        let matchD = true;
        if (dt === 'today')    matchD = row.dataset.today === '1';
        if (dt === 'upcoming') matchD = row.dataset.date >= today;
        if (dt === 'past')     matchD = row.dataset.past  === '1';

        const show = matchQ && matchT && matchD;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    countEl.textContent = visible + ' record' + (visible !== 1 ? 's' : '');
}

searchInput.addEventListener('keyup',  applyFilters);
tableFilter.addEventListener('change', applyFilters);
dateFilter.addEventListener('change',  applyFilters);

// ── View Booking Detail ───────────────────────────────────────────────────────
function viewBooking(b) {
    const rows = [
        ['Guest Name',   b.name],
        ['Phone',        b.phone],
        ['Email',        b.email],
        ['Table',        b.table],
        ['Date',         b.date],
        ['Time Slot',    b.time],
        ['Amount Paid',  b.amount],
        ['Menu Picks',   b.menu],
        ['Payment ID',   b.payment_id],
        ['Order ID',     b.order_id],
        // ['IP Address',   b.ip],
        ['Booked At',    b.created_at],
    ];

    const html = rows.map(([lbl, val]) =>
        `<div class="tbk-detail-row">
            <span class="lbl">${lbl}</span>
            <span class="val">${val || '—'}</span>
         </div>`
    ).join('');

    Swal.fire({
        title: `<span style="font-family:Georgia;font-size:18px;">Booking</span>`,
        html: `<div style="text-align:left;max-height:60vh;overflow-y:auto;padding-right:4px;">${html}</div>`,
        confirmButtonText: 'Close',
        confirmButtonColor: '#c0522a',
        width: '520px',
    });
}

// ── Copy Payment ID ───────────────────────────────────────────────────────────
function copyPayId(id) {
    navigator.clipboard.writeText(id).then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: id,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
        });
    });
}

// ── Delete Booking ────────────────────────────────────────────────────────────
function deleteBooking(id, name) {
    Swal.fire({
        title: 'Delete booking?',
        html: `<p style="color:#555;">This will permanently remove <strong>${name}</strong>'s reservation.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#c62828',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
    }).then(result => {
        if (!result.isConfirmed) return;

        fetch('table_booking_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete&id=' + id
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById('tbk-row-' + id);
                row.style.transition = 'opacity .35s, transform .35s';
                row.style.opacity    = '0';
                row.style.transform  = 'translateX(20px)';
                setTimeout(() => {
                    row.remove();
                    // Update total stat
                    const tot = document.getElementById('statTotal');
                    tot.textContent = Math.max(0, parseInt(tot.textContent) - 1);
                    applyFilters();
                }, 380);

                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2200,
                    timerProgressBar: true,
                });
            } else {
                Swal.fire('Error', data.error || 'Could not delete.', 'error');
            }
        })
        .catch(err => Swal.fire('Network Error', err.message, 'error'));
    });
}
</script>

<?php include "include/footer.php"; ?>