<?php
// ══ STEP 1: session + logic BEFORE any HTML output ══════════════════════════
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include 'connection.php'; // no HTML, safe here

// ── Handle form submission ───────────────────────────────────────────────────
if (isset($_POST['submit_booking'])) {

    $submitted_token = $_POST['csrf_token'] ?? '';
    $session_token   = $_SESSION['csrf_token'] ?? '';

    if (!hash_equals($session_token, $submitted_token)) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Security token mismatch. Please try again.'];
        header('Location: reservation.php#book-a-table');
        exit;
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $name     = trim(strip_tags($_POST['name']    ?? ''));
    $phone    = trim(strip_tags($_POST['phone']   ?? ''));
    $email    = trim($_POST['email']              ?? '');
    $date     = trim(strip_tags($_POST['date']    ?? ''));
    $time     = trim(strip_tags($_POST['time']    ?? ''));
    $guests   = (int)($_POST['guests']            ?? 0);
    $event_id = (int)($_POST['event_id']          ?? 0);
    $message  = trim(strip_tags($_POST['message'] ?? ''));
    $ip       = $_SERVER['REMOTE_ADDR']           ?? null;

    $errors = [];

    if ($name === '' || mb_strlen($name) > 150)
        $errors[] = 'Please enter a valid name.';

    if ($phone === '' || mb_strlen($phone) > 30)
        $errors[] = 'Please enter a valid phone number.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255)
        $errors[] = 'Please enter a valid email address.';

    if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))
        $errors[] = 'Please select a valid date.';
    elseif (strtotime($date) < strtotime(date('Y-m-d')))
        $errors[] = 'The booking date cannot be in the past.';

    if ($time === '' || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time))
        $errors[] = 'Please select a valid time.';

    if ($guests < 1 || $guests > 9999)
        $errors[] = 'Please enter a valid number of guests (1–9999).';

    $amount = 0;
    if ($event_id <= 0) {
        $errors[] = 'Please select a valid event type.';
    } else {
        $evtStmt = $conn->prepare("SELECT amount FROM events WHERE id = ?");
        $evtStmt->bind_param('i', $event_id);
        $evtStmt->execute();
        $evtRow = $evtStmt->get_result()->fetch_assoc();
        $evtStmt->close();

        if (!$evtRow)
            $errors[] = 'Please select a valid event type.';
        else
            $amount = $evtRow['amount'];
    }

    if (!empty($errors)) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => implode(' ', $errors)];
        header('Location: reservation.php#book-a-table');
        exit;
    }

    // $stmt = $conn->prepare("
    //     INSERT INTO bookings
    //         (name, phone, email, booking_date, booking_time, total_guests, event_id, amount, message, ip_address)
    //     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    // ");
    // $stmt->bind_param('sssssiidss',
    //     $name, $phone, $email, $date, $time,
    //     $guests, $event_id, $amount, $message, $ip
    // );
    $stmt = $conn->prepare("
    INSERT INTO bookings
        (name, phone, email, booking_date, booking_time, total_guests, event_id, amount, message)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
    $stmt->bind_param(
        'sssssiids',
        $name,
        $phone,
        $email,
        $date,
        $time,
        $guests,
        $event_id,
        $amount,
        $message
    );

    if ($stmt->execute()) {
        $ref = $conn->insert_id;
        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => "Thank you, $name! Your reservation  has been received. We'll confirm within 24 hours.",
        ];
    } else {
        error_log('Booking insert error: ' . $conn->error);
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Could not save your reservation. Please try again or call us directly.',
        ];
    }
    $stmt->close();

    header('Location: reservation.php#book-a-table');
    exit;
}

// ── Fetch flash & events — still before HTML ─────────────────────────────────
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$eventsResult = mysqli_query($conn, "SELECT * FROM events ORDER BY id ASC");
$events = [];
while ($row = mysqli_fetch_assoc($eventsResult)) {
    $events[] = $row;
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
        from {
            opacity: 0;
            transform: translateY(-6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #0b0b0b;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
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
<section class="our-menu sec-pad bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center head1 pt-5">
                    <h1 class="page-title" data-aos="fade-up" data-aos-delay="0">Reservations & Events</h1>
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
                        Fill in the details below and our team will get back to you within 24 hours to confirm your reservation.
                    </p>
                </div>
            </div>
        </div>

        <div class="booking-form">
            <form method="POST" action="reservation.php">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="row">

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                        <input type="text" name="name" class="form-control" placeholder="Name"
                            maxlength="150" required
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                        <input type="text" name="phone" class="form-control" placeholder="Phone"
                            maxlength="30" required
                            value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <input type="email" name="email" class="form-control" placeholder="Email"
                            maxlength="255" required
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                        <input type="date" name="date" class="form-control"
                            min="<?= date('Y-m-d') ?>" required
                            value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                        <input type="time" name="time" class="form-control" required
                            value="<?= htmlspecialchars($_POST['time'] ?? '') ?>">
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                        <input type="number" name="guests" class="form-control"
                            placeholder="Total Guests" min="1" max="9999" required
                            value="<?= htmlspecialchars($_POST['guests'] ?? '') ?>">
                    </div>

                    <div class="col-md-12" data-aos="fade-up" data-aos-delay="550">
                        <select name="event_id" id="event_select" class="form-control" required>
                            <option value="" disabled selected>Select Event Type</option>
                            <?php foreach ($events as $ev): ?>
                                <option value="<?= (int)$ev['id'] ?>"
                                    data-amount="<?= (float)$ev['amount'] ?>"
                                    <?= ((int)($_POST['event_id'] ?? 0) === (int)$ev['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ev['name']) ?> — ₹<?= number_format($ev['amount'], 0) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div id="amount-display">
                            <div class="amount-label">Estimated Package Starting Price</div>
                            <div class="amount-value" id="amount-value">₹0</div>
                            <div class="amount-note">Final pricing may vary based on guest count & customisation</div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <textarea name="message" class="form-control mb-0"
                            placeholder="Message / Special Requests" rows="4"
                            data-aos="fade-up" data-aos-delay="600"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>

                        <div style="text-align: center !important;"> <button type="submit" name="submit_booking"
                                class="btn btn-primary btn-wide btn-shine"
                                data-aos="fade-up" data-aos-delay="700">
                                Book Now
                            </button></div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>


<script>
    (function() {
        const sel = document.getElementById('event_select');
        const display = document.getElementById('amount-display');
        const valEl = document.getElementById('amount-value');

        function updateBadge() {
            const amount = sel.options[sel.selectedIndex]?.getAttribute('data-amount');
            if (amount && parseFloat(amount) > 0) {
                valEl.textContent = '₹' + parseFloat(amount).toLocaleString('en-IN', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
                display.style.display = 'block';
            } else {
                display.style.display = 'none';
            }
        }

        sel.addEventListener('change', updateBadge);
        if (sel.value) updateBadge();
    })();

    <?php if ($flash): ?>
        document.getElementById('flash-msg')?.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    <?php endif; ?>
</script>


<?php include 'include/footer.php'; ?>