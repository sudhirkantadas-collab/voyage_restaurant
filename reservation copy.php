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

    // Correct image path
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

    /* Payment badge shown inside amount display */
    #rzp-pay-note {
        display: none;
        margin-top: 8px;
        font-size: 12px;
        color: #c0522a;
        font-weight: 600;
    }
    #rzp-pay-note i { margin-right: 4px; }

    /* ── Platter Picker ──────────────────────────────────────────────────── */
    .platter-picker-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .platter-picker-label {
        font-size: 13px;
        color: #555;
        font-weight: 600;
        margin: 0;
    }

    .platter-picker-label span {
        color: #bbb;
        font-weight: 400;
    }

    .platter-count-badge {
        display: none;
        font-size: 11px;
        font-weight: 700;
        background: #c0522a;
        color: #fff;
        border-radius: 100px;
        padding: 2px 9px;
    }

    .platter-picker-wrap {
        border: 1px solid #0b0b0b;
        border-radius: 8px;
        background: #fff;
        max-height: 260px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #d9c4b0 #f5f0eb;
    }

    .platter-picker-wrap::-webkit-scrollbar { width: 5px; }
    .platter-picker-wrap::-webkit-scrollbar-track { background: #f5f0eb; }
    .platter-picker-wrap::-webkit-scrollbar-thumb { background: #d9c4b0; border-radius: 10px; }

    .platter-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-bottom: 1px solid #f5f0eb;
        cursor: pointer;
        transition: background 0.15s ease;
        user-select: none;
    }

    .platter-item:last-child { border-bottom: none; }
    .platter-item:hover { background: #fff8f5; }
    .platter-item.is-checked { background: #fff5f0; }

    .platter-item input[type="checkbox"] {
        accent-color: #c0522a;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        cursor: pointer;
        margin: 0;
    }

    .platter-item-name {
        flex: 1;
        font-size: 14px;
        font-weight: 500;
        color: #1a1a18;
        pointer-events: none;
    }

    .platter-item-price {
        font-size: 13px;
        font-weight: 700;
        color: #c0522a;
        white-space: nowrap;
        pointer-events: none;
    }

    .platter-view-btn {
        background: none;
        border: 1.5px solid #e0d5cc;
        border-radius: 6px;
        padding: 4px 9px;
        font-size: 11px;
        color: #888;
        cursor: pointer;
        transition: border-color 0.2s, color 0.2s, background 0.2s;
        white-space: nowrap;
        flex-shrink: 0;
        line-height: 1.4;
    }

    .platter-view-btn:hover {
        border-color: #c0522a;
        color: #c0522a;
        background: #fff5f0;
    }

    /* Selected platter chips */
    #platter-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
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

    /* Platter image modal */
    #platter-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    #platter-modal-overlay.active { display: flex; }

    #platter-modal-box {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        max-width: 420px;
        width: 100%;
        position: relative;
        text-align: center;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.25);
        animation: fadeIn 0.25s ease;
    }

    #platter-modal-img {
        width: 100%;
        border-radius: 10px;
        max-height: 300px;
        object-fit: cover;
        margin-bottom: 14px;
        background: #f5f0eb;
    }

    #platter-modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 600;
        color: #1a1a18;
        margin-bottom: 4px;
    }

    #platter-modal-price {
        font-size: 15px;
        font-weight: 700;
        color: #c0522a;
        margin-bottom: 16px;
    }

    #platter-modal-close {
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

    #platter-modal-close:hover { color: #1a1a18; }

    .platter-modal-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #c0522a;
        border: 1.5px solid #c0522a;
        border-radius: 100px;
        padding: 7px 20px;
        background: none;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
    }

    .platter-modal-add-btn:hover,
    .platter-modal-add-btn.selected {
        background: #c0522a;
        color: #fff;
    }
    /* ── End Platter Picker ──────────────────────────────────────────────── */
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
                    <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Book A Table</h2>
                    <div class="booking-head-divider"></div>
                    <p data-aos="fade-up" data-aos-delay="100">
                        Fill in the details below and complete payment to confirm your reservation.
                    </p>
                </div>
            </div>
        </div>

        <!-- Flash injected by JS appears here -->
        <div id="js-flash-container"></div>

        <div class="booking-form">
            <!-- NOTE: no action/method needed — JS handles submission -->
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
                                <i class="fas fa-lock"></i> Secure payment via Razorpay
                            </div>
                        </div>
                    </div>

                    <!-- ══ Platter Picker ══ -->
                    <?php if (!empty($platters)): ?>
                    <div class="col-md-12 mb-3" data-aos="fade-up" data-aos-delay="560">
                        <div class="platter-picker-header">
                            <p class="platter-picker-label">
                                Select Platters
                                <span>(optional — choose multiple)</span>
                            </p>
                            <span class="platter-count-badge" id="platter-count-badge">0 selected</span>
                        </div>
                        <div class="platter-picker-wrap" id="platter-picker-wrap">
                            <?php foreach ($platters as $p):
                                $pid   = (int)$p['id'];
                                $pname = htmlspecialchars($p['image_name']);
                                $pprice = (float)$p['price'];
                               $ppath = htmlspecialchars($p['web_path']);
                                // For JS attributes we need addslashes to avoid quote-breaking
                                $pname_js  = addslashes($p['image_name']);
                                $ppath_js = addslashes($p['web_path']);
                            ?>
                                <div class="platter-item" id="platter-row-<?= $pid ?>"
                                     onclick="togglePlatter(event, <?= $pid ?>)">
                                    <input type="checkbox"
                                           id="platter_<?= $pid ?>"
                                           name="platter_ids[]"
                                           value="<?= $pid ?>"
                                           data-name="<?= $pname ?>"
                                           data-price="<?= $pprice ?>"
                                           data-path="<?= $ppath ?>"
                                           onclick="event.stopPropagation()">
                                    <span class="platter-item-name"><?= $pname ?></span>
                                    <span class="platter-item-price">₹<?= number_format($pprice, 0) ?></span>
                                    <button type="button" class="platter-view-btn"
                                            onclick="event.stopPropagation(); openPlatterModal(<?= $pid ?>, '<?= $pname_js ?>', <?= $pprice ?>, '<?= $ppath_js ?>')">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Selected platter chips appear here -->
                        <div id="platter-summary"></div>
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
                                <i class="fas fa-lock me-2"></i> Book Now &amp; Pay
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>


<!-- ══ Platter View Modal ══ -->
<div id="platter-modal-overlay" onclick="closePlatterModal()">
    <div id="platter-modal-box" onclick="event.stopPropagation()">
        <button id="platter-modal-close" type="button" onclick="closePlatterModal()" aria-label="Close">×</button>
        <img id="platter-modal-img" src="" alt="Platter Image"
             onerror="this.src='https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80'">
        <div id="platter-modal-title"></div>
        <div id="platter-modal-price"></div>
        <button type="button" class="platter-modal-add-btn" id="platter-modal-add-btn"
                onclick="toggleFromModal()">
            <i class="fas fa-plus" id="platter-modal-add-icon"></i>
            <span id="platter-modal-add-text">Add to Selection</span>
        </button>
    </div>
</div>


<!-- ══ Razorpay SDK ══ -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
(function () {

    /* ─── Amount badge ─────────────────────────────────────────────── */
    const sel      = document.getElementById('event_select');
    const display  = document.getElementById('amount-display');
    const valEl    = document.getElementById('amount-value');
    const payNote  = document.getElementById('rzp-pay-note');

    function updateBadge() {
        const amount = sel.options[sel.selectedIndex]?.getAttribute('data-amount');
        if (amount && parseFloat(amount) > 0) {
            valEl.textContent = '₹' + parseFloat(amount).toLocaleString('en-IN', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
            display.style.display = 'block';
            payNote.style.display = 'block';
        } else {
            display.style.display = 'none';
        }
    }
    sel.addEventListener('change', updateBadge);

    /* ─── Flash helper ─────────────────────────────────────────────── */
    function showFlash(type, msg) {
        const container = document.getElementById('js-flash-container');
        container.innerHTML = `
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
                ${msg}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ─── Button state ─────────────────────────────────────────────── */
    const payBtn = document.getElementById('pay-btn');

    function setLoading(loading) {
        payBtn.disabled = loading;
        payBtn.innerHTML = loading
            ? '<span class="spinner-border spinner-border-sm me-2"></span> Processing…'
            : '<i class="fas fa-lock me-2"></i> Book Now &amp; Pay';
    }

    /* ─── Validate form manually ───────────────────────────────────── */
    function validateForm(form) {
        const errors = [];
        const name   = form.name.value.trim();
        const phone  = form.phone.value.trim();
        const email  = form.email.value.trim();
        const date   = form.date.value.trim();
        const time   = form.time.value.trim();
        const guests = parseInt(form.guests.value, 10);
        const event  = form.event_id.value;

        if (!name)                          errors.push('Please enter your name.');
        if (!phone)                         errors.push('Please enter your phone number.');
        if (!email || !/\S+@\S+\.\S+/.test(email)) errors.push('Please enter a valid email address.');
        if (!date)                          errors.push('Please select a booking date.');
        if (!time)                          errors.push('Please select a booking time.');
        if (!guests || guests < 1)          errors.push('Please enter a valid number of guests.');
        if (!event)                         errors.push('Please select an event type.');

        return errors;
    }

    /* ─── Main Pay Button click ────────────────────────────────────── */
    payBtn.addEventListener('click', async function () {

        const form = document.getElementById('booking-form');

        // Client-side validation
        const errors = validateForm(form);
        if (errors.length) {
            showFlash('error', errors.join('<br>'));
            return;
        }

        setLoading(true);

        const formData = new FormData(form);

        /* ── Step 1: Create Razorpay order (server-side) ─── */
        let orderData;
        try {
            const res = await fetch('create_order.php', {
                method: 'POST',
                body: formData,
            });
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

        /* ── Step 2: Open Razorpay Checkout modal ─── */
        const options = {
            key:         orderData.key_id,
            amount:      orderData.amount,     // in paise
            currency:    orderData.currency,
            order_id:    orderData.order_id,
            name:        'Voyage',         // ← update
            description: 'Table / Event Reservation',
            image:    'voyagelogo.jpeg',      // ← optional: your logo URL
            prefill: {
                name:    formData.get('name'),
                email:   formData.get('email'),
                contact: formData.get('phone'),
            },
            notes: {
                booking_date:  formData.get('date'),
                booking_time:  formData.get('time'),
                total_guests:  formData.get('guests'),
                event_id:      formData.get('event_id'),
            },
            theme: { color: '#2b24a1' },

            /* ── Step 3: Payment success → confirm & save booking ── */
            handler: async function (response) {
                const confirmData = new FormData(form);
                confirmData.append('razorpay_order_id',   response.razorpay_order_id);
                confirmData.append('razorpay_payment_id', response.razorpay_payment_id);
                confirmData.append('razorpay_signature',  response.razorpay_signature);

                try {
                    const cRes  = await fetch('confirm_booking.php', {
                        method: 'POST',
                        body: confirmData,
                    });
                    const cData = await cRes.json();

                    if (cData.success) {
                        showFlash('success', cData.message);
                        form.reset();
                        display.style.display = 'none';
                        // Clear platter chips & badges on success
                        const summary = document.getElementById('platter-summary');
                        if (summary) summary.innerHTML = '';
                        const badge = document.getElementById('platter-count-badge');
                        if (badge) { badge.style.display = 'none'; badge.textContent = '0 selected'; }
                        document.querySelectorAll('.platter-item.is-checked').forEach(function(el) {
                            el.classList.remove('is-checked');
                        });
                    } else {
                        // Payment went through but DB save failed — show payment ID so admin can trace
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
                    // User closed the modal without paying
                    showFlash('error', 'Payment was cancelled. Your booking has not been confirmed.');
                    setLoading(false);
                }
            }
        };

        const rzp = new Razorpay(options);

        rzp.on('payment.failed', function (response) {
            showFlash('error',
                'Payment failed: ' + (response.error.description || 'Unknown error') +
                '. Please try again or use a different payment method.'
            );
            setLoading(false);
        });

        rzp.open();
    });

    /* ─── Scroll flash from PHP session into view ──────────────────── */
    <?php if ($flash): ?>
    document.getElementById('flash-msg')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    <?php endif; ?>

    /* ════════════════════════════════════════════════════════════════
       PLATTER PICKER LOGIC
    ════════════════════════════════════════════════════════════════ */

    /* ─── Toggle platter checkbox when clicking the row ─────────────── */
    window.togglePlatter = function(e, id) {
        // If click came from the view button or checkbox itself, skip
        if (e.target.classList.contains('platter-view-btn') ||
            e.target.closest('.platter-view-btn') ||
            e.target.type === 'checkbox') {
            return;
        }
        const cb  = document.getElementById('platter_' + id);
        if (cb) {
            cb.checked = !cb.checked;
            updatePlatterUI();
        }
    };

    /* ─── Sync row highlight & chips & badge ────────────────────────── */
    function updatePlatterUI() {
        const checkboxes = document.querySelectorAll('[name="platter_ids[]"]');
        const summary    = document.getElementById('platter-summary');
        const badge      = document.getElementById('platter-count-badge');
        let   count      = 0;

        if (!summary) return;
        summary.innerHTML = '';

        checkboxes.forEach(function(cb) {
            const row = document.getElementById('platter-row-' + cb.value);
            if (cb.checked) {
                count++;
                if (row) row.classList.add('is-checked');

                // Build chip
                const chip = document.createElement('div');
                chip.className = 'platter-chip';
                chip.id = 'chip-' + cb.value;
                chip.innerHTML =
                    '<span>' + cb.dataset.name + ' — ₹' +
                    parseFloat(cb.dataset.price).toLocaleString('en-IN', {minimumFractionDigits: 0}) +
                    '</span>' +
                    '<span class="chip-remove" onclick="removePlatter(' + cb.value + ')" title="Remove">×</span>';
                summary.appendChild(chip);
            } else {
                if (row) row.classList.remove('is-checked');
            }
        });

        // Update modal add-button state if modal is open
        syncModalButton();

        // Update badge
        if (badge) {
            if (count > 0) {
                badge.style.display = 'inline-block';
                badge.textContent   = count + ' selected';
            } else {
                badge.style.display = 'none';
            }
        }
    }

    /* ─── Remove a platter via chip × button ────────────────────────── */
    window.removePlatter = function(id) {
        const cb = document.getElementById('platter_' + id);
        if (cb) { cb.checked = false; updatePlatterUI(); }
    };

    /* ─── Bind change events on checkboxes ─────────────────────────── */
    document.querySelectorAll('[name="platter_ids[]"]').forEach(function(cb) {
        cb.addEventListener('change', updatePlatterUI);
    });

    /* ════════════════════════════════════════════════════════════════
       PLATTER MODAL
    ════════════════════════════════════════════════════════════════ */
    var _currentModalId = null;

    window.openPlatterModal = function(id, name, price, path) {
        _currentModalId = id;
        document.getElementById('platter-modal-img').src     = path;
        document.getElementById('platter-modal-title').textContent = name;
        document.getElementById('platter-modal-price').textContent =
            '₹' + parseFloat(price).toLocaleString('en-IN', {minimumFractionDigits: 0});
        document.getElementById('platter-modal-overlay').classList.add('active');
        syncModalButton();
    };

    window.closePlatterModal = function() {
        document.getElementById('platter-modal-overlay').classList.remove('active');
        _currentModalId = null;
    };

    /* Toggle add/remove from within the modal */
    window.toggleFromModal = function() {
        if (_currentModalId === null) return;
        const cb = document.getElementById('platter_' + _currentModalId);
        if (cb) {
            cb.checked = !cb.checked;
            updatePlatterUI();
            syncModalButton();
        }
    };

    /* Keep the modal button text in sync */
    function syncModalButton() {
        if (_currentModalId === null) return;
        const cb      = document.getElementById('platter_' + _currentModalId);
        const btn     = document.getElementById('platter-modal-add-btn');
        const icon    = document.getElementById('platter-modal-add-icon');
        const txtEl   = document.getElementById('platter-modal-add-text');
        if (!cb || !btn) return;
        if (cb.checked) {
            btn.classList.add('selected');
            icon.className  = 'fas fa-check';
            txtEl.textContent = 'Added';
        } else {
            btn.classList.remove('selected');
            icon.className  = 'fas fa-plus';
            txtEl.textContent = 'Add to Selection';
        }
    }

    /* Close modal on Escape key */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePlatterModal();
    });

})();
</script>


<?php include 'include/footer.php'; ?>