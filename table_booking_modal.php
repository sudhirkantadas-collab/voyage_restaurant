<?php
/*
 * table_booking_modal.php
 * Include just before include 'include/footer.php' in index.php
 * Requires: $conn (MySQLi), Bootstrap 5, Razorpay checkout.js, Font Awesome
 */

$tablesResult = mysqli_query($conn, "SELECT * FROM `tables` ORDER BY id ASC");
$db_tables = [];
while ($row = mysqli_fetch_assoc($tablesResult)) { $db_tables[] = $row; }

$menuResult = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category ASC, name ASC");
$db_menu = [];
while ($row = mysqli_fetch_assoc($menuResult)) { $db_menu[] = $row; }

$menu_by_category = [];
foreach ($db_menu as $item) { $menu_by_category[$item['category']][] = $item; }

$today    = date('Y-m-d');
$csrf_val = htmlspecialchars($_SESSION['csrf_token'] ?? '');
?>
<style>
    #tbl-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.55);
        z-index: 99990;
        align-items: center;
        justify-content: center;
        padding: 16px;
        animation: tblFade .25s ease
    }
    #tbl-modal-overlay.active { display: flex }
    @keyframes tblFade { from { opacity:0 } to { opacity:1 } }
    @keyframes tblUp   { from { transform:translateY(24px);opacity:0 } to { transform:translateY(0);opacity:1 } }

    #tbl-modal-box {
        background: #fff;
        border-radius: 20px;
        width: 100%;
        max-width: 720px;
        max-height: 92vh;
        overflow-y: auto;
        position: relative;
        animation: tblUp .3s ease;
        scrollbar-width: thin;
        scrollbar-color: #d9c4b0 #f5f0eb
    }
    #tbl-modal-box::-webkit-scrollbar { width: 5px }
    #tbl-modal-box::-webkit-scrollbar-thumb { background:#d9c4b0; border-radius:10px }

    #tbl-modal-header {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #fff;
        border-bottom: 1px solid #ede8e0;
        padding: 20px 28px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 20px 20px 0 0
    }
    #tbl-modal-header h4 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        font-weight: 700;
        color: #1a1a18;
        margin: 0
    }
    #tbl-modal-header p { font-size:12px; color:#999; margin:2px 0 0 }

    #tbl-modal-close {
        background: none;
        border: none;
        font-size: 26px;
        cursor: pointer;
        color: #aaa;
        line-height: 1;
        padding: 0 4px;
        transition: color .15s
    }
    #tbl-modal-close:hover { color:#1a1a18 }

    #tbl-modal-body { padding: 24px 28px 32px }

    .tbl-steps {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px
    }
    .tbl-step { display:flex; flex-direction:column; align-items:center; gap:4px }
    .tbl-step-num {
        width:34px; height:34px; border-radius:50%;
        background:#f0ebe5; color:#bbb;
        font-size:13px; font-weight:700;
        display:flex; align-items:center; justify-content:center;
        transition: background .3s, color .3s
    }
    .tbl-step.active .tbl-step-num { background:#c0522a; color:#fff }
    .tbl-step.done   .tbl-step-num { background:#4caf50; color:#fff }
    .tbl-step-label {
        font-size:10px; font-weight:700; letter-spacing:.08em;
        text-transform:uppercase; color:#bbb; white-space:nowrap;
        transition: color .3s
    }
    .tbl-step.active .tbl-step-label { color:#c0522a }
    .tbl-step.done   .tbl-step-label { color:#4caf50 }
    .tbl-step-line {
        height:2px; width:48px; background:#f0ebe5;
        margin:0 6px 16px; flex-shrink:0; transition:background .3s
    }
    .tbl-step-line.done { background:#4caf50 }

    .tbl-sec {
        font-size:12px; font-weight:700; letter-spacing:.14em;
        text-transform:uppercase; color:#c0522a;
        margin-bottom:12px; display:flex; align-items:center; gap:8px
    }
    .tbl-sec::after { content:''; flex:1; height:1px; background:#ede8e0 }

    .tbl-grid2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px }
    .tbl-full  { grid-column:1/-1 }

    @media(max-width:560px) { .tbl-grid2 { grid-template-columns:1fr } }

    .tbl-inp {
        width:100%; padding:11px 14px;
        border:1px solid #dee2e6; border-radius:8px;
        font-size:14px; color:#1a1a18; background:#fff;
        outline:none; transition:border-color .2s, box-shadow .2s;
        box-sizing:border-box
    }
    .tbl-inp:focus { border-color:#c0522a; box-shadow:0 0 0 3px rgba(192,82,42,.1) }
    .tbl-inp.error { border-color:#dc3545 }
    .tbl-inp::-webkit-calendar-picker-indicator { cursor:pointer; opacity:.6 }

    /* Time slots */
    .tbl-time-grid {
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(90px,1fr));
        gap:8px; margin-bottom:4px;
        max-height:220px; overflow-y:auto; padding:2px
    }
    .tbl-time-slot {
        border:1.5px solid #dee2e6; border-radius:8px;
        padding:8px 6px; cursor:pointer; text-align:center;
        font-size:13px; font-weight:600; color:#555;
        transition:border-color .2s,background .2s,color .2s; user-select:none
    }
    .tbl-time-slot:hover   { border-color:#c0522a; background:#fff8f5; color:#c0522a }
    .tbl-time-slot.selected {
        border-color:#c0522a; background:#fff5f0; color:#c0522a;
        box-shadow:0 0 0 3px rgba(192,82,42,.12)
    }
    .tbl-time-slot.disabled {
        border-color:#f0ebe5; background:#fafafa;
        color:#ccc; cursor:not-allowed; pointer-events:none
    }
    .tbl-time-slot.disabled::after { content:'✗'; display:block; font-size:10px; color:#e0a0a0 }

    /* Table cards */
    .tbl-table-grid {
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(130px,1fr));
        gap:10px; margin-bottom:4px
    }
    .tbl-tcard {
        border:1.5px solid #dee2e6; border-radius:12px;
        padding:14px 12px; cursor:pointer;
        transition:border-color .2s,background .2s,transform .15s;
        text-align:center; user-select:none
    }
    .tbl-tcard:hover   { border-color:#c0522a; background:#fff8f5; transform:translateY(-2px) }
    .tbl-tcard.selected { border-color:#c0522a; background:#fff5f0; box-shadow:0 0 0 3px rgba(192,82,42,.12) }
    .tbl-tcard .tbl-tico  { font-size:28px; margin-bottom:6px; display:block }
    .tbl-tcard .tbl-tname { font-size:13px; font-weight:600; color:#1a1a18; margin-bottom:4px }
    .tbl-tcard .tbl-tprice { font-size:14px; font-weight:800; color:#c0522a; font-family:'Playfair Display',serif }
    .tbl-tcard.unavailable {
        border-color:#f0ebe5; background:#fafafa;
        opacity:.55; cursor:not-allowed; pointer-events:none
    }
    .tbl-tcard .tbl-tunavail {
        font-size:10px; color:#e08080; font-weight:600; margin-top:4px
    }

    /* Menu */
    .tbl-cat-label {
        font-size:11px; font-weight:700; letter-spacing:.12em;
        text-transform:uppercase; color:#aaa;
        padding:6px 0 4px; border-bottom:1px solid #f0ebe5;
        margin-bottom:6px; margin-top:10px
    }
    .tbl-mitem {
        display:flex; align-items:center; gap:10px;
        padding:8px 10px; border-radius:8px; cursor:pointer;
        transition:background .15s; user-select:none
    }
    .tbl-mitem:hover    { background:#fff8f5 }
    .tbl-mitem.selected { background:#fff5f0 }
    .tbl-mitem input[type=checkbox] { accent-color:#c0522a; width:16px; height:16px; flex-shrink:0; cursor:pointer }
    .tbl-mimg { width:44px; height:44px; border-radius:8px; object-fit:cover; flex-shrink:0; background:#f5f0eb }
    .tbl-mimg-ph {
        width:44px; height:44px; border-radius:8px;
        background:linear-gradient(135deg,#f5f0eb,#ede8e0);
        display:flex; align-items:center; justify-content:center;
        font-size:20px; flex-shrink:0
    }
    .tbl-minfo { flex:1; min-width:0 }
    .tbl-mname { font-size:13px; font-weight:600; color:#1a1a18; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
    .tbl-mdesc { font-size:11px; color:#aaa; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
    .tbl-mprice { font-size:12px; font-weight:700; color:#888; white-space:nowrap; flex-shrink:0 }
    .tbl-vdot  { width:10px; height:10px; border-radius:50%; flex-shrink:0; border:1.5px solid }
    .tbl-vdot.veg    { background:#2e7d32; border-color:#2e7d32 }
    .tbl-vdot.nonveg { background:#c62828; border-color:#c62828 }
    .tbl-mwrap {
        max-height:260px; overflow-y:auto;
        border:1px solid #dee2e6; border-radius:10px;
        padding:4px 6px; scrollbar-width:thin; scrollbar-color:#d9c4b0 #f5f0eb
    }

    /* Summary */
    .tbl-sum-box {
        background:linear-gradient(135deg,#fff5f0,#ffeee6);
        border:1.5px solid #c0522a; border-radius:12px;
        padding:18px 20px; margin-bottom:20px
    }
    .tbl-sum-row {
        display:flex; justify-content:space-between; align-items:flex-start;
        font-size:13px; color:#555; padding:3px 0; gap:12px
    }
    .tbl-sum-row span:last-child { font-weight:600; color:#1a1a18; text-align:right }
    .tbl-sum-total {
        font-size:18px; font-weight:800; color:#c0522a;
        font-family:'Playfair Display',serif;
        border-top:1px solid #f0c5b0; margin-top:10px; padding-top:10px;
        display:flex; justify-content:space-between; align-items:center
    }
    .tbl-sum-total .lbl { font-size:13px; font-weight:700; color:#888; font-family:inherit }

    .tbl-note {
        background:#f0faf5; border:1px solid #c3e6cb; border-radius:8px;
        padding:10px 14px; font-size:12px; color:#2e7d32;
        margin-bottom:18px; display:flex; align-items:flex-start; gap:8px
    }

    .tbl-slot-badge {
        display:inline-flex; align-items:center; gap:6px;
        background:#fff5f0; border:1.5px solid #f0c5b0; border-radius:100px;
        padding:5px 14px; font-size:12px; font-weight:700; color:#c0522a; margin-top:8px
    }

    .tbl-btn-row { display:flex; gap:10px; justify-content:flex-end; margin-top:20px }
    .tbl-btn {
        padding:11px 26px; border-radius:100px;
        font-size:13px; font-weight:700; letter-spacing:.06em;
        text-transform:uppercase; cursor:pointer; border:none;
        transition:background .2s,transform .1s
    }
    .tbl-btn:active { transform:scale(.97) }
    .tbl-btn.pri { background:#c0522a; color:#fff }
    .tbl-btn.pri:hover { background:#a03d1c }
    .tbl-btn.pri:disabled { background:#e0a88e; cursor:not-allowed; transform:none }
    .tbl-btn.sec { background:#f5f0eb; color:#555 }
    .tbl-btn.sec:hover { background:#ede8e0 }

    #tbl-flash { margin-bottom:14px; display:none }

    @media(max-width:560px) {
        #tbl-modal-header, #tbl-modal-body { padding:16px 18px }
        .tbl-table-grid { grid-template-columns:repeat(2,1fr) }
        .tbl-time-grid  { grid-template-columns:repeat(3,1fr) }
    }
</style>

<!-- ══ MODAL HTML ══ -->
<div id="tbl-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="tbl-modal-title">
    <div id="tbl-modal-box">

        <div id="tbl-modal-header">
            <div>
                <h4 id="tbl-modal-title">Reserve Your Table</h4>
                <p>Book your slot — pay only the table charge</p>
            </div>
            <button id="tbl-modal-close" type="button" aria-label="Close">×</button>
        </div>

        <div id="tbl-modal-body">

            <!-- Steps bar -->
            <div class="tbl-steps">
                <div class="tbl-step active" id="tbl-step-1">
                    <div class="tbl-step-num">1</div><span class="tbl-step-label">Details</span>
                </div>
                <div class="tbl-step-line" id="tbl-line-1"></div>
                <div class="tbl-step" id="tbl-step-2">
                    <div class="tbl-step-num">2</div><span class="tbl-step-label">Table</span>
                </div>
                <div class="tbl-step-line" id="tbl-line-2"></div>
                <div class="tbl-step" id="tbl-step-3">
                    <div class="tbl-step-num">3</div><span class="tbl-step-label">Menu</span>
                </div>
                <div class="tbl-step-line" id="tbl-line-3"></div>
                <div class="tbl-step" id="tbl-step-4">
                    <div class="tbl-step-num">4</div><span class="tbl-step-label">Pay</span>
                </div>
            </div>

            <div id="tbl-flash"></div>

            <!-- ══ STEP 1: Guest Details + Date/Time ══ -->
            <div id="tbl-panel-1">
                <div class="tbl-sec">Your details</div>
                <div class="tbl-grid2">
                    <input type="text"  id="tbl_name"  class="tbl-inp" placeholder="Full Name *"      maxlength="150">
                    <input type="tel"   id="tbl_phone" class="tbl-inp" placeholder="Mobile Number *"  maxlength="15">
                </div>
                <div class="tbl-grid2" style="margin-bottom:20px">
                    <input type="email" id="tbl_email" class="tbl-inp tbl-full" placeholder="Email Address *" maxlength="255">
                </div>

                <div class="tbl-sec">Date &amp; time</div>
                <div class="tbl-grid2" style="margin-bottom:14px">
                    <div>
                        <label style="font-size:12px;color:#888;font-weight:600;display:block;margin-bottom:4px">Booking Date *</label>
                        <input type="date" id="tbl_date" class="tbl-inp" min="<?= $today ?>">
                    </div>
                    <div>
                        <label style="font-size:12px;color:#888;font-weight:600;display:block;margin-bottom:4px">Booking Time *</label>
                        <input type="time" id="tbl_time_direct" class="tbl-inp">
                    </div>
                </div>

                <label style="font-size:12px;color:#888;font-weight:600;display:block;margin-bottom:8px">
                    Quick pick a slot <span style="font-weight:400;color:#bbb">(or use the time field above)</span>
                </label>
                <div class="tbl-time-grid" id="tbl-time-grid">
                    <div style="font-size:13px;color:#bbb;grid-column:1/-1;padding:10px 0;text-align:center">
                        Select a date first to see available slots
                    </div>
                </div>
                <div id="tbl-slot-selected" style="display:none">
                    <div class="tbl-slot-badge">
                        <i class="fas fa-clock"></i>
                        <span id="tbl-slot-text"></span>
                    </div>
                </div>

                <div class="tbl-btn-row">
                    <button type="button" class="tbl-btn pri" onclick="tblGoStep(2)">Next &rarr;</button>
                </div>
            </div>

            <!-- ══ STEP 2: Table Selection ══ -->
            <div id="tbl-panel-2" style="display:none">
                <div class="tbl-sec">Choose your table</div>
                <p id="tbl-table-hint" style="font-size:12px;color:#aaa;margin-bottom:10px;display:none">
                    <i class="fas fa-info-circle"></i> Greyed tables are already booked for your selected time slot.
                </p>
                <?php if (empty($db_tables)): ?>
                <p style="color:#888;font-size:14px;text-align:center;padding:20px 0">No tables available at the moment. Please call us directly.</p>
                <?php else: ?>
                <div class="tbl-table-grid" id="tbl-table-grid">
                    <?php foreach ($db_tables as $t): ?>
                    <div class="tbl-tcard"
                         id="tbl-tcard-<?= (int)$t['id'] ?>"
                         data-id="<?= (int)$t['id'] ?>"
                         data-name="<?= htmlspecialchars($t['name']) ?>"
                         data-price="<?= (float)$t['price'] ?>"
                         onclick="tblSelectTable(this)">
                        <span class="tbl-tico">🪑</span>
                        <div class="tbl-tname"><?= htmlspecialchars($t['name']) ?></div>
                        <div class="tbl-tprice">₹<?= number_format((float)$t['price'], 0) ?></div>
                        <div class="tbl-tunavail" style="display:none">Unavailable</div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p style="font-size:11px;color:#bbb;margin-top:8px">* You pay only the table reservation charge.</p>
                <?php endif; ?>
                <div class="tbl-btn-row">
                    <button type="button" class="tbl-btn sec" onclick="tblGoStep(1)">&larr; Back</button>
                    <button type="button" class="tbl-btn pri" onclick="tblGoStep(3)">Next &rarr;</button>
                </div>
            </div>

            <!-- ══ STEP 3: Menu Pre-selection ══ -->
            <div id="tbl-panel-3" style="display:none">
                <div class="tbl-sec">Pre-select menu items <span style="font-weight:400;color:#bbb;font-size:10px;text-transform:none;letter-spacing:0">(optional)</span></div>
                <?php if (empty($db_menu)): ?>
                <p style="color:#888;font-size:14px;text-align:center;padding:16px 0">Menu not available right now.</p>
                <?php else: ?>
                <div class="tbl-mwrap" id="tbl-menu-list">
                    <?php foreach ($menu_by_category as $cat => $items): ?>
                    <div class="tbl-cat-label"><?= htmlspecialchars($cat) ?></div>
                    <?php foreach ($items as $m):
                        $isVeg  = (int)$m['is_veg'];
                        $mid    = (int)$m['id'];
                        $imgSrc = !empty($m['image']) ? htmlspecialchars($m['image']) : '';
                    ?>
                    <div class="tbl-mitem" id="tbl-mrow-<?= $mid ?>" onclick="tblToggleMenu(event,<?= $mid ?>)">
                        <input type="checkbox" id="tbl_menu_<?= $mid ?>" value="<?= $mid ?>" onclick="event.stopPropagation()">
                        <?php if ($imgSrc): ?>
                        <img class="tbl-mimg" src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($m['name']) ?>" onerror="this.style.display='none'">
                        <?php else: ?>
                        <div class="tbl-mimg-ph"><?= $isVeg ? '🥦' : '🍗' ?></div>
                        <?php endif; ?>
                        <div class="tbl-minfo">
                            <div class="tbl-mname"><?= htmlspecialchars($m['name']) ?></div>
                            <?php if (!empty($m['description'])): ?>
                            <div class="tbl-mdesc"><?= htmlspecialchars($m['description']) ?></div>
                            <?php endif; ?>
                        </div>
                        <span class="tbl-vdot <?= $isVeg ? 'veg' : 'nonveg' ?>"></span>
                        <span class="tbl-mprice">₹<?= number_format((float)$m['price'], 0) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
                <p style="font-size:11px;color:#bbb;margin-top:6px">Menu selection is advisory — no extra charge now.</p>
                <?php endif; ?>
                <div class="tbl-btn-row">
                    <button type="button" class="tbl-btn sec" onclick="tblGoStep(2)">&larr; Back</button>
                    <button type="button" class="tbl-btn pri" onclick="tblGoStep(4)">Review &rarr;</button>
                </div>
            </div>

            <!-- ══ STEP 4: Confirm & Pay ══ -->
            <div id="tbl-panel-4" style="display:none">
                <div class="tbl-sec">Booking summary</div>
                <div class="tbl-sum-box" id="tbl-sum-box"></div>
                <div class="tbl-note">
                    <span>✅</span>
                    <span>You are paying <strong>only the table reservation charge</strong>. Food will be billed separately at the table.</span>
                </div>
                <div class="tbl-btn-row">
                    <button type="button" class="tbl-btn sec" onclick="tblGoStep(3)">&larr; Back</button>
                    <button type="button" class="tbl-btn pri" id="tbl-pay-btn" onclick="tblInitiatePayment()">
                        <i class="fas fa-lock" style="margin-right:6px"></i>Pay &amp; Confirm
                    </button>
                </div>
            </div>

        </div><!-- /modal-body -->
    </div>
</div>

<script>
(function () {

    var csrfToken = '<?= $csrf_val ?>';
    var TODAY     = '<?= $today ?>';

    var state = {
        step: 1,
        name: '', phone: '', email: '',
        date: '', time: '',
        table_id: null, table_name: '', table_price: 0,
        menu_ids: []
    };

    // All 30-min slots 10:00 – 22:00
    var ALL_SLOTS = (function () {
        var s = [];
        for (var h = 10; h <= 22; h++) {
            s.push(pad(h) + ':00');
            if (h < 22) s.push(pad(h) + ':30');
        }
        return s;
    })();

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    // ── Open / Close ──────────────────────────────────────────────────────────
    var overlay = document.getElementById('tbl-modal-overlay');

    function openModal() {
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        tblGoStep(1);
    }
    function closeModal() {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('tbl-modal-close').addEventListener('click', closeModal);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

    setTimeout(openModal, 1800);
    window.openTableBookingModal = openModal;

    // ── Steps ─────────────────────────────────────────────────────────────────
    window.tblGoStep = function (target) {
        if (target > state.step && !tblValidate(state.step)) return;
        state.step = target;
        for (var s = 1; s <= 4; s++) {
            document.getElementById('tbl-panel-' + s).style.display = (s === target) ? '' : 'none';
            var el = document.getElementById('tbl-step-' + s);
            el.classList.remove('active', 'done');
            if (s === target) el.classList.add('active');
            else if (s < target) el.classList.add('done');
            if (s < 4) document.getElementById('tbl-line-' + s).classList.toggle('done', s < target);
        }
        tblClearFlash();
        // When entering Step 2, refresh table availability for the chosen date+time
        if (target === 2 && state.date && state.time) refreshTableAvailability();
        if (target === 4) tblBuildSummary();
        document.getElementById('tbl-modal-box').scrollTop = 0;
    };

    // ── Validate ──────────────────────────────────────────────────────────────
    function tblValidate(s) {
        if (s === 1) {
            var n  = document.getElementById('tbl_name').value.trim();
            var ph = document.getElementById('tbl_phone').value.trim();
            var em = document.getElementById('tbl_email').value.trim();
            var dt = document.getElementById('tbl_date').value.trim();
            var errs = [];
            if (!n)  errs.push('Please enter your name.');
            if (!ph || !/^\+?[\d\s\-]{7,15}$/.test(ph)) errs.push('Please enter a valid mobile number.');
            if (!em || !/\S+@\S+\.\S+/.test(em))          errs.push('Please enter a valid email address.');
            if (!dt)  errs.push('Please select a booking date.');
            if (!state.time) errs.push('Please select a booking time.');
            if (errs.length) { tblFlash('error', errs.join(' ')); return false; }
            state.name  = n;
            state.phone = ph;
            state.email = em;
            state.date  = dt;
        }
        if (s === 2) {
            if (!state.table_id) {
                tblFlash('error', 'Please select a table to continue.');
                return false;
            }
            // Make sure the chosen table is not unavailable
            var card = document.getElementById('tbl-tcard-' + state.table_id);
            if (card && card.classList.contains('unavailable')) {
                tblFlash('error', 'The selected table is not available for this time slot. Please choose another table.');
                state.table_id = null; state.table_name = ''; state.table_price = 0;
                return false;
            }
        }
        return true;
    }

    // ── Date change → reset time, re-render slots (no table_id yet on step 1) ─
    document.getElementById('tbl_date').addEventListener('change', function () {
        state.time = '';
        state.table_id = null; state.table_name = ''; state.table_price = 0;
        document.getElementById('tbl_time_direct').value = '';
        document.getElementById('tbl-slot-selected').style.display = 'none';
        // On step 1 we don't know the table yet, show all non-past slots
        renderTimeSlotsNoTable(this.value);
    });

    // Direct time input sync
    document.getElementById('tbl_time_direct').addEventListener('change', function () {
        var v = this.value;
        if (!v) return;
        state.time = v;
        document.querySelectorAll('.tbl-time-slot.selected').forEach(function (el) { el.classList.remove('selected'); });
        showSlotBadge(v);
    });

    // ── Step 1 slot grid – shows all non-past slots (no table filter yet) ─────
    function renderTimeSlotsNoTable(date) {
        var grid = document.getElementById('tbl-time-grid');
        if (!date) {
            grid.innerHTML = '<div style="font-size:13px;color:#bbb;grid-column:1/-1;padding:10px 0;text-align:center">Select a date first to see available slots</div>';
            return;
        }
        grid.innerHTML = '';
        var isToday  = (date === TODAY);
        var nowMins  = isToday ? (new Date().getHours() * 60 + new Date().getMinutes()) : -1;

        ALL_SLOTS.forEach(function (slot) {
            var div = document.createElement('div');
            div.className = 'tbl-time-slot';
            div.textContent = formatTime12(slot);
            div.dataset.value = slot;
            var slotMins = toMins(slot);
            if (isToday && slotMins <= nowMins) {
                div.classList.add('disabled');
                div.title = 'This slot has passed';
            } else {
                div.addEventListener('click', function () {
                    document.querySelectorAll('.tbl-time-slot').forEach(function (el) { el.classList.remove('selected'); });
                    div.classList.add('selected');
                    state.time = slot;
                    document.getElementById('tbl_time_direct').value = slot;
                    showSlotBadge(slot);
                    tblClearFlash();
                });
            }
            grid.appendChild(div);
        });
    }

    // ── Step 2 – mark which tables are unavailable for chosen date+time ───────
    function refreshTableAvailability() {
        // Show hint
        document.getElementById('tbl-table-hint').style.display = 'block';

        // Reset all cards first
        document.querySelectorAll('.tbl-tcard').forEach(function (c) {
            c.classList.remove('unavailable');
            c.querySelector('.tbl-tunavail').style.display = 'none';
            c.onclick = function () { tblSelectTable(c); };
        });

        // Fetch booked table_ids for this date+time (within 1 hour)
        fetch('table_get_slots.php?date=' + encodeURIComponent(state.date) + '&time=' + encodeURIComponent(state.time))
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var bookedTableIds = data.booked_table_ids || [];
                bookedTableIds.forEach(function (tid) {
                    var card = document.getElementById('tbl-tcard-' + tid);
                    if (!card) return;
                    card.classList.add('unavailable');
                    card.querySelector('.tbl-tunavail').style.display = 'block';
                    card.onclick = null;
                    // If user had this table selected, deselect it
                    if (state.table_id === tid) {
                        state.table_id = null; state.table_name = ''; state.table_price = 0;
                    }
                });
            })
            .catch(function () {
                // If fetch fails, allow all — backend will catch conflicts
            });
    }

    // ── Table select ──────────────────────────────────────────────────────────
    window.tblSelectTable = function (card) {
        if (card.classList.contains('unavailable')) return;
        document.querySelectorAll('.tbl-tcard').forEach(function (c) { c.classList.remove('selected'); });
        card.classList.add('selected');
        state.table_id    = parseInt(card.dataset.id, 10);
        state.table_name  = card.dataset.name;
        state.table_price = parseFloat(card.dataset.price);
        tblClearFlash();
    };

    // ── Menu toggle ───────────────────────────────────────────────────────────
    window.tblToggleMenu = function (e, id) {
        if (e.target.type === 'checkbox') return;
        var cb = document.getElementById('tbl_menu_' + id);
        if (cb) { cb.checked = !cb.checked; tblSyncMenu(id); }
    };
    function tblSyncMenu(id) {
        var cb  = document.getElementById('tbl_menu_' + id);
        var row = document.getElementById('tbl-mrow-' + id);
        if (!cb || !row) return;
        if (cb.checked) {
            row.classList.add('selected');
            if (state.menu_ids.indexOf(id) === -1) state.menu_ids.push(id);
        } else {
            row.classList.remove('selected');
            state.menu_ids = state.menu_ids.filter(function (v) { return v !== id; });
        }
    }
    document.querySelectorAll('#tbl-menu-list input[type=checkbox]').forEach(function (cb) {
        cb.addEventListener('change', function () { tblSyncMenu(parseInt(cb.value, 10)); });
    });

    // ── Build summary ─────────────────────────────────────────────────────────
    function tblBuildSummary() {
        var box = document.getElementById('tbl-sum-box');
        var menuNames = [];
        state.menu_ids.forEach(function (id) {
            var row = document.getElementById('tbl-mrow-' + id);
            if (row) menuNames.push(row.querySelector('.tbl-mname').textContent.trim());
        });
        var price = '₹' + parseFloat(state.table_price).toLocaleString('en-IN', { minimumFractionDigits: 0 });
        box.innerHTML =
            r('Guest',     state.name) +
            r('Mobile',    state.phone) +
            r('Email',     state.email) +
            r('Date',      formatDate(state.date)) +
            r('Time slot', formatTime12(state.time) + ' – ' + formatTime12(addHour(state.time))) +
            r('Table',     state.table_name) +
            (menuNames.length ? r('Menu picks', menuNames.join(', ')) : '') +
            '<div class="tbl-sum-total"><span class="lbl">You pay now (table charge)</span><span>' + price + '</span></div>';
    }
    function r(label, value) {
        return '<div class="tbl-sum-row"><span>' + label + '</span><span>' + esc(value) + '</span></div>';
    }
    function esc(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    function toMins(t) {
        var p = t.split(':');
        return parseInt(p[0], 10) * 60 + parseInt(p[1], 10);
    }
    function formatTime12(t) {
        var p = t.split(':'), h = parseInt(p[0], 10), m = p[1];
        var ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return h + ':' + m + ' ' + ampm;
    }
    function addHour(t) {
        var p = t.split(':'), h = parseInt(p[0], 10) + 1;
        return pad(h > 23 ? 23 : h) + ':' + p[1];
    }
    function formatDate(d) {
        if (!d) return '';
        var p = d.split('-');
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return p[2] + ' ' + months[parseInt(p[1], 10) - 1] + ' ' + p[0];
    }
    function showSlotBadge(t) {
        document.getElementById('tbl-slot-text').textContent = formatTime12(t) + ' – ' + formatTime12(addHour(t));
        document.getElementById('tbl-slot-selected').style.display = 'block';
    }

    // ── Flash ─────────────────────────────────────────────────────────────────
    function tblFlash(type, msg) {
        var el = document.getElementById('tbl-flash');
        el.innerHTML = '<div class="alert alert-' + (type === 'success' ? 'success' : 'danger') +
            ' alert-dismissible fade show" role="alert">' + msg +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        el.style.display = 'block';
        el.scrollIntoView({ behavior:'smooth', block:'nearest' });
    }
    function tblClearFlash() {
        var el = document.getElementById('tbl-flash');
        el.style.display = 'none'; el.innerHTML = '';
    }

    // ── Payment ───────────────────────────────────────────────────────────────
    window.tblInitiatePayment = async function () {
        var btn = document.getElementById('tbl-pay-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing…';

        var payload = new FormData();
        payload.append('csrf_token',   csrfToken);
        payload.append('table_id',     state.table_id);
        payload.append('booking_date', state.date);
        payload.append('booking_time', state.time);

        var orderData;
        try {
            var res = await fetch('table_create_order.php', { method:'POST', body:payload });
            var raw = await res.text();
            try { orderData = JSON.parse(raw); }
            catch (e) {
                console.error('Non-JSON response from table_create_order.php:', raw);
                tblFlash('error', 'Server error — could not start payment. Check console (F12).');
                resetBtn(btn); return;
            }
            if (!res.ok || orderData.error) {
                tblFlash('error', orderData.error || 'Could not initiate payment.');
                resetBtn(btn); return;
            }
        } catch (e) {
            tblFlash('error', 'Could not reach the server. Please try again.');
            resetBtn(btn); return;
        }

        var options = {
            key:         orderData.key_id,
            amount:      orderData.amount,
            currency:    orderData.currency,
            order_id:    orderData.order_id,
            name:        'Voyage Restaurant',
            description: 'Table — ' + state.table_name + ' | ' + formatDate(state.date) + ' ' + formatTime12(state.time),
            prefill:     { name: state.name, email: state.email, contact: state.phone },
            notes:       { table_id: state.table_id, booking_date: state.date, booking_time: state.time },
            theme:       { color: '#c0522a' },

            handler: async function (response) {
                var cp = new FormData();
                cp.append('csrf_token',          csrfToken);
                cp.append('name',                state.name);
                cp.append('phone',               state.phone);
                cp.append('email',               state.email);
                cp.append('table_id',            state.table_id);
                cp.append('booking_date',        state.date);
                cp.append('booking_time',        state.time);
                cp.append('razorpay_order_id',   response.razorpay_order_id);
                cp.append('razorpay_payment_id', response.razorpay_payment_id);
                cp.append('razorpay_signature',  response.razorpay_signature);
                state.menu_ids.forEach(function (mid) { cp.append('menu_ids[]', mid); });

                try {
                    var cr = await fetch('table_confirm_booking.php', { method:'POST', body:cp });
                    var cd = await cr.json();
                    if (cd.success) {
                        tblFlash('success', '🎉 ' + cd.message);
                        btn.style.display = 'none';
                        var backBtn = document.querySelector('#tbl-panel-4 .tbl-btn.sec');
                        if (backBtn) backBtn.style.display = 'none';
                    } else {
                        tblFlash('error', (cd.error || 'Booking save failed.') + '<br><small>Payment ID: ' + response.razorpay_payment_id + '</small>');
                        resetBtn(btn);
                    }
                } catch (e) {
                    tblFlash('error', 'Payment received but confirmation failed. Please call us with Payment ID: <strong>' + response.razorpay_payment_id + '</strong>');
                    resetBtn(btn);
                }
            },

            modal: {
                ondismiss: function () {
                    tblFlash('error', 'Payment cancelled. Your table is not reserved yet.');
                    resetBtn(btn);
                }
            }
        };

        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (r) {
            tblFlash('error', 'Payment failed: ' + (r.error.description || 'Unknown error'));
            resetBtn(btn);
        });
        rzp.open();
    };

    function resetBtn(btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-lock" style="margin-right:6px"></i>Pay &amp; Confirm';
    }

})();
</script>