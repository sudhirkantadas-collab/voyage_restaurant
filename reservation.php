<?php
// ══ STEP 1: session + logic BEFORE any HTML output ══════════════════════════
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include 'connection.php';

// ── Fetch flash & events — still before HTML ─────────────────────────────────
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$eventsResult = mysqli_query($conn, "SELECT * FROM events ORDER BY id ASC");
$events = [];
while ($row = mysqli_fetch_assoc($eventsResult)) {
    $events[] = $row;
}

// ── Fetch platters from menu_image ────────────────────────────────────────────
$plattersResult = mysqli_query($conn, "SELECT * FROM menu_image ORDER BY id ASC");
$platters = [];
while ($row = mysqli_fetch_assoc($plattersResult)) {
    $row['web_path'] = 'admin/' . $row['path'];
    $platters[] = $row;
}

// ══ STEP 2: NOW include header (HTML output starts HERE) ═════════════════════
include 'include/header.php';
?>

<style>
    .reservation-section .section-tag {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #c0522a;
        margin-bottom: 6px;
    }

    .reservation-section .head-divider {
        width: 48px;
        height: 3px;
        background: #c0522a;
        margin: 8px auto 16px;
        border-radius: 2px;
    }

    .reservation-section .event-card {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #ede8e0;
        background: #fff;
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
        height: 100%;
    }

    .reservation-section .event-card:hover {
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
        border-color: #d9c4b0;
    }

    .reservation-section .event-card .card-img-wrapper {
        height: 200px;
        overflow: hidden;
    }

    .reservation-section .event-card .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .reservation-section .event-card:hover .card-img-wrapper img {
        transform: scale(1.05);
    }

    .reservation-section .event-card .card-body {
        padding: 20px;
    }

    .reservation-section .event-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 12px;
    }

    .reservation-section .event-card .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 600;
        color: #1a1a18;
        margin-bottom: 8px;
    }

    .reservation-section .event-card .card-text {
        font-size: 13px;
        color: #888;
        line-height: 1.65;
        margin-bottom: 10px;
    }

    .reservation-section .event-price {
        font-size: 15px;
        font-weight: 700;
        color: #c0522a;
        margin-bottom: 14px;
    }

    .reservation-section .btn-enquire {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #c0522a;
        border: 1.5px solid #c0522a;
        border-radius: 100px;
        padding: 6px 18px;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .reservation-section .btn-enquire:hover {
        background: #c0522a;
        color: #fff;
    }

    .booking-section-label {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #c0522a;
        margin-bottom: 6px;
    }

    .booking-head-divider {
        width: 48px;
        height: 3px;
        background: #c0522a;
        margin: 8px auto 16px;
        border-radius: 2px;
    }

    #amount-display {
        display: none;
        background: linear-gradient(135deg, #fff5f0, #ffeee6);
        border: 1.5px solid #c0522a;
        border-radius: 10px;
        padding: 14px 20px;
        margin-top: 14px;
        text-align: center;
        animation: fadeIn 0.3s ease;
    }

    #amount-display .amount-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 4px;
    }

    #amount-display .amount-value {
        font-size: 26px;
        font-weight: 800;
        color: #c0522a;
        font-family: 'Playfair Display', serif;
    }

    #amount-display .amount-note {
        font-size: 11px;
        color: #aaa;
        margin-top: 4px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #0b0b0b;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    #rzp-pay-note {
        display: none;
        margin-top: 8px;
        font-size: 12px;
        color: #c0522a;
        font-weight: 600;
    }
    #rzp-pay-note i { margin-right: 4px; }

    /* ════ PLATTER PICKER ════ */
    .platter-picker-label {
        font-size: 13px;
        color: #555;
        font-weight: 600;
        margin: 0 0 6px;
    }

    .platter-picker-label span {
        color: #bbb;
        font-weight: 400;
    }

    .platter-count-badge {
        font-size: 11px;
        font-weight: 700;
        background: #c0522a;
        color: #fff;
        border-radius: 100px;
        padding: 2px 9px;
        margin-left: 8px;
    }

    /* Trigger button */
    #open-platter-modal-btn {
        width: 100%;
        padding: 12px 16px;
        border: 1.5px dashed #d9c4b0;
        border-radius: 8px;
        background: #fff8f5;
        color: #c0522a;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    #open-platter-modal-btn:hover {
        border-color: #c0522a;
        background: #fff0ea;
    }

    /* Chips */
    #platter-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .platter-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fff5f0;
        border: 1px solid #f0c5b0;
        color: #c0522a;
        font-size: 11px;
        font-weight: 600;
        border-radius: 100px;
        padding: 3px 10px 3px 12px;
        animation: fadeIn 0.2s ease;
    }

    .chip-remove {
        cursor: pointer;
        font-size: 15px;
        line-height: 1;
        opacity: 0.55;
        transition: opacity 0.15s;
        font-weight: 400;
    }

    .chip-remove:hover { opacity: 1; }

    /* ── Picker Modal Overlay ── */
    #platter-picker-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 99998;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    #platter-picker-modal-overlay.active {
        display: flex;
    }

    #platter-picker-modal-box {
        background: #fff;
        border-radius: 20px;
        padding: 28px 24px 20px;
        max-width: 540px;
        width: 100%;
        position: relative;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.22);
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        animation: fadeIn 0.2s ease;
    }

    #platter-picker-grid {
        overflow-y: auto;
        flex: 1;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 12px;
        padding-right: 4px;
        scrollbar-width: thin;
        scrollbar-color: #d9c4b0 #f5f0eb;
    }

    #platter-picker-grid::-webkit-scrollbar { width: 5px; }
    #platter-picker-grid::-webkit-scrollbar-track { background: #f5f0eb; }
    #platter-picker-grid::-webkit-scrollbar-thumb { background: #d9c4b0; border-radius: 10px; }

    .platter-grid-card {
        border-radius: 12px;
        border: 2px solid #ede8e0;
        background: #fff;
        overflow: hidden;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        position: relative;
    }

    .platter-grid-card.selected {
        border-color: #c0522a;
        background: #fff5f0;
    }

    .platter-grid-card img {
        width: 100%;
        height: 110px;
        object-fit: cover;
        display: block;
    }

    .platter-grid-card .card-body-inner {
        padding: 8px 10px 10px;
    }

    .platter-grid-card .card-name {
        font-size: 12px;
        font-weight: 600;
        color: #1a1a18;
        line-height: 1.3;
        margin-bottom: 3px;
    }

    .platter-grid-card .card-price {
        font-size: 12px;
        font-weight: 700;
        color: #c0522a;
    }

    .platter-grid-card .check-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: #c0522a;
        color: #fff;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    .platter-grid-card .view-btn-overlay {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(0, 0, 0, 0.45);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        cursor: pointer;
        line-height: 1.5;
        transition: background 0.15s;
    }

    .platter-grid-card .view-btn-overlay:hover {
        background: rgba(0, 0, 0, 0.7);
    }

    /* Picker modal footer */
    #platter-picker-footer {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f0ebe5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    #picker-modal-count {
        font-size: 13px;
        color: #888;
    }

    #picker-done-btn {
        background: #c0522a;
        color: #fff;
        border: none;
        border-radius: 100px;
        padding: 9px 26px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        letter-spacing: 0.04em;
        transition: background 0.2s;
    }

    #picker-done-btn:hover { background: #a03d1c; }

    /* ── Image Viewer Modal ── */
    #platter-img-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    #platter-img-modal-overlay.active {
        display: flex;
    }

    #platter-img-modal-box {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        max-width: 90vw;
        width: auto;
        position: relative;
        text-align: center;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.28);
        animation: fadeIn 0.2s ease;
    }

    #platter-img-modal-box img {
        max-width: 100%;
        width: auto;
        height: auto;
        max-height: 75vh;
        border-radius: 10px;
        margin-bottom: 12px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    #platter-img-modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 600;
        color: #1a1a18;
        margin-bottom: 4px;
    }

    #platter-img-modal-price {
        font-size: 14px;
        font-weight: 700;
        color: #c0522a;
        margin-bottom: 16px;
    }

    #platter-img-modal-close {
        position: absolute;
        top: 12px;
        right: 16px;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #aaa;
        line-height: 1;
        transition: color 0.15s;
    }

    #platter-img-modal-close:hover { color: #1a1a18; }

    #platter-img-modal-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #c0522a;
        border: 1.5px solid #c0522a;
        border-radius: 100px;
        padding: 7px 22px;
        background: none;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
    }

    #platter-img-modal-add-btn.selected {
        background: #c0522a;
        color: #fff;
    }
    /* ════ End Platter Picker ════ */
</style>


<!-- ══ Flash Message ══ -->
<?php if ($flash): ?>
    <div class="container mt-3" id="flash-msg">
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>


<!-- ══ Page Title ══ -->
<section class="our-menu sec-pad bg-light" id="page-title-section">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center head1 pt-5">
                    <h1 class="page-title" data-aos="fade-up" data-aos-delay="0">Reservations &amp; Events</h1>
                    <p class="mb-0" data-aos="fade-up" data-aos-delay="100">
                        Whether it's an intimate dinner or a grand celebration, we have the perfect space and team to make every moment extraordinary.
                        Explore our event packages below and reserve your date today.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ Dynamic Event Cards ══ -->
<section class="reservation-section sec-pad">
    <div class="container">
        <div class="row g-4">
            <?php
            $delay = 0;
            foreach ($events as $event):
                $img   = htmlspecialchars($event['image']);
                $ename = htmlspecialchars($event['name']);
                $desc  = htmlspecialchars($event['description']);
                $amt   = number_format($event['amount'], 0);
                $icon  = htmlspecialchars($event['icon']);
                $ibg   = htmlspecialchars($event['icon_bg']);
                $iclr  = htmlspecialchars($event['icon_color']);
            ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                    <div class="event-card">
                        <div class="card-img-wrapper">
                            <img src="<?= $img ?>"
                                onerror="this.src='https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=600&q=80'"
                                alt="<?= $ename ?>">
                        </div>
                        <div class="card-body">
                            <div class="event-icon" style="background:<?= $ibg ?>;">
                                <i class="<?= $icon ?>" style="color:<?= $iclr ?>;"></i>
                            </div>
                            <h5 class="card-title"><?= $ename ?></h5>
                            <p class="card-text"><?= $desc ?></p>
                            <p class="event-price">Starting at ₹<?= $amt ?></p>
                            <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                        </div>
                    </div>
                </div>
            <?php
                $delay = ($delay + 100) % 300;
            endforeach;
            ?>
        </div>
    </div>
</section>


<!-- ══ Booking Form ══ -->
<section class="book-a-table-classic sec-pad" id="book-a-table">
    <div class="container">

        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center mb-5 head1">
                    <span class="booking-section-label">Make a Reservation</span>
                    <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Book Your Celebration</h2>
                    <div class="booking-head-divider"></div>
                    <p data-aos="fade-up" data-aos-delay="100">
                        Fill in the details below and complete payment to confirm your reservation.
                    </p>
                </div>
            </div>
        </div>

        <div id="js-flash-container"></div>

        <div class="booking-form">
            <form id="booking-form" novalidate>

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="row">

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="0">
                        <input type="text" name="name" class="form-control" placeholder="Name"
                            maxlength="150" required>
                    </div>

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="100">
                        <input type="text" name="phone" class="form-control" placeholder="Phone"
                            maxlength="30" required>
                    </div>

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="200">
                        <input type="email" name="email" class="form-control" placeholder="Email"
                            maxlength="255" required>
                    </div>

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="300">
                        <input type="date" name="date" class="form-control"
                            min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="400">
                        <input type="time" name="time" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="500">
                        <input type="number" name="guests" class="form-control"
                            placeholder="Total Guests" min="1" max="9999" required>
                    </div>

                    <div class="col-md-12 mb-3" data-aos="fade-up" data-aos-delay="550">
                        <select name="event_id" id="event_select" class="form-control" required>
                            <option value="" disabled selected>Select Event Type</option>
                            <?php foreach ($events as $ev): ?>
                                <option value="<?= (int)$ev['id'] ?>"
                                    data-amount="<?= (float)$ev['amount'] ?>">
                                    <?= htmlspecialchars($ev['name']) ?> — ₹<?= number_format($ev['amount'], 0) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div id="amount-display">
                            <div class="amount-label">Package Starting Price</div>
                            <div class="amount-value" id="amount-value">₹0</div>
                            <div class="amount-note">Final pricing may vary based on guest count &amp; customisation</div>
                            <div id="rzp-pay-note">
                                <i class="fa-solid fa-lock"></i> Secure payment via Razorpay
                            </div>
                        </div>
                    </div>

                    <!-- ══ Platter Picker ══ -->
                    <?php if (!empty($platters)): ?>
                    <div class="col-md-12 mb-3" data-aos="fade-up" data-aos-delay="560">
                        <p class="platter-picker-label">
                            Select Platters
                            <span>(optional — choose multiple)</span>
                            <span class="platter-count-badge" id="platter-count-badge" style="display:none;">0 selected</span>
                        </p>

                        <!-- Trigger Button -->
                        <button type="button" id="open-platter-modal-btn" onclick="openPlatterPickerModal()">
                            <i class="fa-solid fa-utensils"></i>
                            <span id="platter-btn-label">Choose Platters</span>
                        </button>

                        <!-- Selected chips shown below button -->
                        <div id="platter-summary"></div>

                        <!-- Hidden checkboxes for form submission -->
                        <div id="platter-hidden-checks" style="display:none;">
                            <?php foreach ($platters as $p): ?>
                            <input type="checkbox"
                                id="platter_<?= (int)$p['id'] ?>"
                                name="platter_ids[]"
                                value="<?= (int)$p['id'] ?>"
                                data-name="<?= htmlspecialchars($p['image_name']) ?>"
                                data-price="<?= (float)$p['price'] ?>"
                                data-path="<?= htmlspecialchars($p['web_path']) ?>">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <!-- ══ End Platter Picker ══ -->

                    <div class="col-md-12 mb-3">
                        <textarea name="message" class="form-control mb-0"
                            placeholder="Message / Special Requests" rows="4"
                            data-aos="fade-up" data-aos-delay="600"></textarea>
                    </div>

                    <div class="col-md-12">
                        <div style="text-align: center;">
                            <button type="button" id="pay-btn"
                                class="btn btn-primary btn-wide btn-shine"
                                data-aos="fade-up" data-aos-delay="700">
                                <i class="fa-solid fa-lock me-2"></i> Book Now &amp; Pay
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>


<!-- ══ Platter Picker Modal ══ -->
<div id="platter-picker-modal-overlay" onclick="closePlatterPickerModal()">
    <div id="platter-picker-modal-box" onclick="event.stopPropagation()">

        <!-- Header -->
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-shrink:0;">
            <div>
                <h5 style="font-family:'Playfair Display',serif;font-size:18px;color:#1a1a18;margin:0 0 2px;">Select Platters</h5>
                <p style="font-size:12px;color:#aaa;margin:0;">Tap a card to select · Eye icon to preview image</p>
            </div>
            <button type="button" onclick="closePlatterPickerModal()"
                style="background:none;border:none;font-size:24px;cursor:pointer;color:#aaa;line-height:1;padding:4px 8px;">×</button>
        </div>

        <!-- Grid (rendered by JS) -->
        <div id="platter-picker-grid"></div>

        <!-- Footer -->
        <div id="platter-picker-footer">
            <span id="picker-modal-count">0 selected</span>
            <button type="button" id="picker-done-btn" onclick="closePlatterPickerModal()">Done</button>
        </div>

    </div>
</div>


<!-- ══ Platter Image Viewer Modal ══ -->
<div id="platter-img-modal-overlay" onclick="closePlatterImgModal()">
    <div id="platter-img-modal-box" onclick="event.stopPropagation()">
        <button type="button" id="platter-img-modal-close" onclick="closePlatterImgModal()" aria-label="Close">×</button>
        <img id="platter-img-modal-src" src="" alt="Platter"
             onerror="this.src='https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80'">
        <div id="platter-img-modal-title"></div>
        <div id="platter-img-modal-price"></div>
        <button type="button" id="platter-img-modal-add-btn" onclick="toggleFromImgModal()">
            <i class="fa-solid fa-plus" id="platter-img-modal-add-icon"></i>
            <span id="platter-img-modal-add-text">Add to Selection</span>
        </button>
    </div>
</div>


<!-- ══ Razorpay SDK ══ -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
(function () {

    /* ════════════════════════════════════════════════════════════
       PLATTER DATA — passed from PHP
    ════════════════════════════════════════════════════════════ */
    var _platters = <?php echo json_encode(array_map(function($p) {
        return [
            'id'    => (int)$p['id'],
            'name'  => $p['image_name'],
            'price' => (float)$p['price'],
            'path'  => $p['web_path'],
        ];
    }, $platters)); ?>;

    var _imgModalCurrentId = null;

    /* ════════════════════════════════════════════════════════════
       PLATTER PICKER MODAL
    ════════════════════════════════════════════════════════════ */

    function renderPlatterGrid() {
        var grid = document.getElementById('platter-picker-grid');
        if (!grid) return;
        grid.innerHTML = '';

        _platters.forEach(function(p) {
            var cb      = document.getElementById('platter_' + p.id);
            var checked = cb && cb.checked;

            var card = document.createElement('div');
            card.className = 'platter-grid-card' + (checked ? ' selected' : '');
            card.id = 'platter-card-' + p.id;

            card.innerHTML =
                '<div style="position:relative;">' +
                    '<img src="' + p.path + '" alt="' + escHtml(p.name) + '" ' +
                         'onerror="this.src=\'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&q=70\'">' +
                    '<button type="button" class="view-btn-overlay" ' +
                            'onclick="event.stopPropagation(); openPlatterImgModal(' + p.id + ')" ' +
                            'title="View image">' +
                        '<i class="fa-solid fa-eye fa-xl"></i>' +
                    '</button>' +
                    (checked ? '<div class="check-badge"><i class="fa-solid fa-check"></i></div>' : '') +
                '</div>' +
                '<div class="card-body-inner">' +
                    '<div class="card-name">' + escHtml(p.name) + '</div>' +
                    '<div class="card-price">₹' + fmtPrice(p.price) + '</div>' +
                '</div>';

            card.addEventListener('click', function() {
                togglePlatterHome(p.id);
            });

            grid.appendChild(card);
        });

        updatePickerCount();
    }

    window.openPlatterPickerModal = function() {
        renderPlatterGrid();
        document.getElementById('platter-picker-modal-overlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    window.closePlatterPickerModal = function() {
        document.getElementById('platter-picker-modal-overlay').classList.remove('active');
        document.body.style.overflow = '';
        updateChips();
        updateTriggerBtn();
    };

    function updatePickerCount() {
        var el    = document.getElementById('picker-modal-count');
        var count = selectedCount();
        if (el) el.textContent = count > 0
            ? count + ' platter' + (count > 1 ? 's' : '') + ' selected'
            : 'None selected';
    }

    window.togglePlatterHome = function(id) {
        var cb = document.getElementById('platter_' + id);
        if (!cb) return;
        cb.checked = !cb.checked;

        var card = document.getElementById('platter-card-' + id);
        if (card) {
            if (cb.checked) {
                card.classList.add('selected');
                if (!card.querySelector('.check-badge')) {
                    var imgWrap = card.querySelector('div');
                    var badge   = document.createElement('div');
                    badge.className = 'check-badge';
                    badge.innerHTML = '<i class="fa-solid fa-check"></i>';
                    imgWrap.appendChild(badge);
                }
            } else {
                card.classList.remove('selected');
                var b = card.querySelector('.check-badge');
                if (b) b.remove();
            }
        }

        updatePickerCount();
        syncImgModal();
    };

    window.removePlatter = function(id) {
        var cb = document.getElementById('platter_' + id);
        if (cb) cb.checked = false;
        updateChips();
        updateTriggerBtn();
    };

    function updateChips() {
        var summary = document.getElementById('platter-summary');
        var badge   = document.getElementById('platter-count-badge');
        if (!summary) return;
        summary.innerHTML = '';
        var count = 0;

        _platters.forEach(function(p) {
            var cb = document.getElementById('platter_' + p.id);
            if (cb && cb.checked) {
                count++;
                var chip = document.createElement('div');
                chip.className = 'platter-chip';
                chip.innerHTML =
                    '<span>' + escHtml(p.name) + ' — ₹' + fmtPrice(p.price) + '</span>' +
                    '<span class="chip-remove" onclick="removePlatter(' + p.id + ')" title="Remove">×</span>';
                summary.appendChild(chip);
            }
        });

        if (badge) {
            badge.style.display  = count > 0 ? 'inline-block' : 'none';
            badge.textContent    = count + ' selected';
        }
    }

    function updateTriggerBtn() {
        var lbl   = document.getElementById('platter-btn-label');
        var count = selectedCount();
        if (lbl) lbl.textContent = count > 0
            ? 'Edit Platters (' + count + ' selected)'
            : 'Choose Platters';
    }

    function selectedCount() {
        return document.querySelectorAll('#platter-hidden-checks input:checked').length;
    }

    /* ════════════════════════════════════════════════════════════
       PLATTER IMAGE VIEWER MODAL
    ════════════════════════════════════════════════════════════ */

    window.openPlatterImgModal = function(id) {
        var p = _platters.find(function(x) { return x.id === id; });
        if (!p) return;
        _imgModalCurrentId = id;
        document.getElementById('platter-img-modal-src').src = p.path;
        document.getElementById('platter-img-modal-title').textContent = p.name;
        document.getElementById('platter-img-modal-price').textContent = '₹' + fmtPrice(p.price);
        document.getElementById('platter-img-modal-overlay').classList.add('active');
        syncImgModal();
    };

    window.closePlatterImgModal = function() {
        document.getElementById('platter-img-modal-overlay').classList.remove('active');
        _imgModalCurrentId = null;
    };

    window.toggleFromImgModal = function() {
        if (_imgModalCurrentId === null) return;
        togglePlatterHome(_imgModalCurrentId);
        syncImgModal();
    };

    function syncImgModal() {
        if (_imgModalCurrentId === null) return;
        var cb   = document.getElementById('platter_' + _imgModalCurrentId);
        var btn  = document.getElementById('platter-img-modal-add-btn');
        var icon = document.getElementById('platter-img-modal-add-icon');
        var txt  = document.getElementById('platter-img-modal-add-text');
        if (!cb || !btn) return;

        if (cb.checked) {
            btn.classList.add('selected');
            icon.className  = 'fa-solid fa-check';
            txt.textContent = 'Added';
        } else {
            btn.classList.remove('selected');
            icon.className  = 'fa-solid fa-plus';
            txt.textContent = 'Add to Selection';
        }
    }

    /* ════════════════════════════════════════════════════════════
       RESET after successful booking
    ════════════════════════════════════════════════════════════ */
    function resetPlatters() {
        _platters.forEach(function(p) {
            var cb = document.getElementById('platter_' + p.id);
            if (cb) cb.checked = false;
        });
        updateChips();
        updateTriggerBtn();
    }

    /* ════════════════════════════════════════════════════════════
       HELPERS
    ════════════════════════════════════════════════════════════ */
    function fmtPrice(v) {
        return parseFloat(v).toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePlatterImgModal();
            closePlatterPickerModal();
        }
    });

    /* ════════════════════════════════════════════════════════════
       AMOUNT BADGE
    ════════════════════════════════════════════════════════════ */
    var sel     = document.getElementById('event_select');
    var display = document.getElementById('amount-display');
    var valEl   = document.getElementById('amount-value');
    var payNote = document.getElementById('rzp-pay-note');

    function updateBadge() {
        var amount = sel.options[sel.selectedIndex] && sel.options[sel.selectedIndex].getAttribute('data-amount');
        if (amount && parseFloat(amount) > 0) {
            valEl.textContent     = '₹' + fmtPrice(amount);
            display.style.display = 'block';
            payNote.style.display = 'block';
        } else {
            display.style.display = 'none';
        }
    }
    sel.addEventListener('change', updateBadge);

    /* ════════════════════════════════════════════════════════════
       FLASH HELPER
    ════════════════════════════════════════════════════════════ */
    function showFlash(type, msg) {
        var container = document.getElementById('js-flash-container');
        container.innerHTML =
            '<div class="alert alert-' + (type === 'success' ? 'success' : 'danger') +
            ' alert-dismissible fade show" role="alert">' +
            msg +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ════════════════════════════════════════════════════════════
       PAY BUTTON STATE
    ════════════════════════════════════════════════════════════ */
    var payBtn = document.getElementById('pay-btn');

    function setLoading(loading) {
        payBtn.disabled  = loading;
        payBtn.innerHTML = loading
            ? '<span class="spinner-border spinner-border-sm me-2"></span> Processing…'
            : '<i class="fa-solid fa-lock me-2"></i> Book Now &amp; Pay';
    }

    /* ════════════════════════════════════════════════════════════
       FORM VALIDATION
    ════════════════════════════════════════════════════════════ */
    function validateForm(form) {
        var errors  = [];
        var name    = form.name.value.trim();
        var phone   = form.phone.value.trim();
        var email   = form.email.value.trim();
        var date    = form.date.value.trim();
        var time    = form.time.value.trim();
        var guests  = parseInt(form.guests.value, 10);
        var eventId = form.event_id.value;

        if (!name)                                  errors.push('Please enter your name.');
        if (!phone)                                 errors.push('Please enter your phone number.');
        if (!email || !/\S+@\S+\.\S+/.test(email)) errors.push('Please enter a valid email address.');
        if (!date)                                  errors.push('Please select a booking date.');
        if (!time)                                  errors.push('Please select a booking time.');
        if (!guests || guests < 1)                  errors.push('Please enter a valid number of guests.');
        if (!eventId)                               errors.push('Please select an event type.');

        return errors;
    }

    /* ════════════════════════════════════════════════════════════
       PAY BUTTON CLICK
    ════════════════════════════════════════════════════════════ */
    payBtn.addEventListener('click', async function () {

        var form   = document.getElementById('booking-form');
        var errors = validateForm(form);
        if (errors.length) {
            showFlash('error', errors.join('<br>'));
            return;
        }

        setLoading(true);
        var formData = new FormData(form);

        /* Step 1 — Create Razorpay order */
        var orderData;
        try {
            var res = await fetch('create_order.php', { method: 'POST', body: formData });
            orderData = await res.json();
            if (!res.ok || orderData.error) {
                showFlash('error', orderData.error || 'Could not initiate payment. Please try again.');
                setLoading(false);
                return;
            }
        } catch (err) {
            showFlash('error', 'Network error. Please check your connection and try again.');
            setLoading(false);
            return;
        }

        /* Step 2 — Open Razorpay Checkout modal */
        var options = {
            key:         orderData.key_id,
            amount:      orderData.amount,
            currency:    orderData.currency,
            order_id:    orderData.order_id,
            name:        'Voyage',
            description: 'Table / Event Reservation',
            image:       'voyagelogo.jpeg',
            prefill: {
                name:    formData.get('name'),
                email:   formData.get('email'),
                contact: formData.get('phone'),
            },
            notes: {
                booking_date: formData.get('date'),
                booking_time: formData.get('time'),
                total_guests: formData.get('guests'),
                event_id:     formData.get('event_id'),
            },
            theme: { color: '#2b24a1' },

            /* Step 3 — Payment success → confirm & save booking */
            handler: async function (response) {
                var confirmData = new FormData(form);
                confirmData.append('razorpay_order_id',   response.razorpay_order_id);
                confirmData.append('razorpay_payment_id', response.razorpay_payment_id);
                confirmData.append('razorpay_signature',  response.razorpay_signature);

                try {
                    var cRes  = await fetch('confirm_booking.php', { method: 'POST', body: confirmData });
                    var cData = await cRes.json();

                    if (cData.success) {
                        showFlash('success', cData.message);
                        form.reset();
                        display.style.display = 'none';
                        resetPlatters();
                    } else {
                        showFlash('error',
                            (cData.error || 'Booking save failed.') +
                            '<br><small>Payment ID: ' + response.razorpay_payment_id + '</small>');
                    }
                } catch (err) {
                    showFlash('error',
                        'Payment received but confirmation failed. Please call us with your Payment ID: <strong>' +
                        response.razorpay_payment_id + '</strong>');
                }
                setLoading(false);
            },

            modal: {
                ondismiss: function () {
                    showFlash('error', 'Payment was cancelled. Your booking has not been confirmed.');
                    setLoading(false);
                }
            }
        };

        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response) {
            showFlash('error',
                'Payment failed: ' + (response.error.description || 'Unknown error') +
                '. Please try again or use a different payment method.');
            setLoading(false);
        });
        rzp.open();
    });

    /* ── Scroll PHP session flash into view ── */
    <?php if ($flash): ?>
    document.getElementById('flash-msg') && document.getElementById('flash-msg').scrollIntoView({ behavior: 'smooth', block: 'center' });
    <?php endif; ?>

})();
</script>


<?php include 'include/footer.php'; ?>