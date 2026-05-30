<?php
// ── session + logic BEFORE any HTML output ────────────────────────────────────
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include 'connection.php';

// ── Fetch flash message ───────────────────────────────────────────────────────
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── Fetch events for dropdown ─────────────────────────────────────────────────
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

include 'include/header.php';
?>
<?php include 'table_booking_modal.php'; ?>
<style>
    /* ── Testimonial Section ── */
    .testimonial-section {
        background: #faf7f4;
        position: relative;
        overflow: hidden;
    }

    .testimonial-section::before {
        content: '\201C';
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        font-family: 'Playfair Display', serif;
        font-size: 320px;
        color: #c0522a;
        opacity: 0.04;
        line-height: 1;
        pointer-events: none;
        user-select: none;
    }

    .testimonial-section .section-tag {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #c0522a;
        margin-bottom: 6px;
    }

    .testimonial-section .head-divider {
        width: 48px;
        height: 3px;
        background: #c0522a;
        margin: 8px auto 16px;
        border-radius: 2px;
    }

    .testimonial-carousel .carousel-inner {
        padding-bottom: 10px;
    }

    .testimonial-carousel .carousel-control-prev,
    .testimonial-carousel .carousel-control-next {
        width: 44px;
        height: 44px;
        background: #c0522a;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 1;
        transition: background 0.2s ease;
    }

    .testimonial-carousel .carousel-control-prev { left: -22px; }
    .testimonial-carousel .carousel-control-next { right: -22px; }

    .testimonial-carousel .carousel-control-prev:hover,
    .testimonial-carousel .carousel-control-next:hover {
        background: #a03d1c;
    }

    .testimonial-carousel .carousel-control-prev-icon,
    .testimonial-carousel .carousel-control-next-icon {
        width: 18px;
        height: 18px;
    }

    .testimonial-carousel .carousel-indicators {
        position: static;
        margin-top: 32px;
        justify-content: center;
        gap: 6px;
    }

    .testimonial-carousel .carousel-indicators button {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d9c4b0;
        border: none;
        opacity: 1;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .testimonial-carousel .carousel-indicators button.active {
        background: #c0522a;
        transform: scale(1.3);
    }

    .testi-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px 44px;
        border: 1px solid #ede8e0;
        box-shadow: 0 4px 24px rgba(0,0,0,0.05);
        position: relative;
        transition: box-shadow 0.3s ease;
        max-width: 760px;
        margin: 0 auto;
    }

    .testi-card .quote-icon {
        font-family: 'Playfair Display', serif;
        font-size: 72px;
        line-height: 0.7;
        color: #c0522a;
        opacity: 0.18;
        position: absolute;
        top: 28px;
        left: 36px;
        user-select: none;
    }

    .testi-card .testi-text {
        font-size: 17px;
        line-height: 1.85;
        color: #444;
        font-style: italic;
        margin-bottom: 28px;
        padding-top: 20px;
        position: relative;
        z-index: 1;
    }

    .testi-card .testi-footer {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .testi-card .testi-avatar {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f0e8e0;
        flex-shrink: 0;
    }

    .testi-card .testi-avatar-placeholder {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c0522a, #e8956a);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 700;
        flex-shrink: 0;
        border: 3px solid #f0e8e0;
    }

    .testi-card .testi-name {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 700;
        color: #1a1a18;
        margin-bottom: 2px;
    }

    .testi-card .testi-meta {
        font-size: 12px;
        color: #aaa;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .testi-card .testi-stars {
        margin-left: auto;
        color: #f5a623;
        font-size: 16px;
        letter-spacing: 2px;
    }

    .testi-summary-strip {
        display: flex;
        justify-content: center;
        gap: 48px;
        margin-top: 52px;
        flex-wrap: wrap;
    }

    .testi-summary-strip .strip-item { text-align: center; }

    .testi-summary-strip .strip-number {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
        color: #c0522a;
        line-height: 1;
        margin-bottom: 4px;
    }

    .testi-summary-strip .strip-label {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #aaa;
    }

    @media (max-width: 767px) {
        .testi-card { padding: 32px 28px; }
        .testi-card .testi-text { font-size: 15px; }
        .testimonial-carousel .carousel-control-prev { left: -8px; }
        .testimonial-carousel .carousel-control-next { right: -8px; }
        .testi-summary-strip { gap: 28px; }
    }

    /* ── Hero section ── */
    .hero-section {
        padding: 0 !important;
        margin: 0 !important;
        line-height: 0;
        font-size: 0;
    }

    @media (max-width: 767.98px) {
        .hero-section {
            height: 300px !important;
            min-height: unset !important;
            max-height: 300px !important;
        }
        .hero-mobile-carousel {
            display: block;
            width: 100%;
            height: 300px;
            margin: 0;
            padding: 0;
            line-height: 0;
            font-size: 0;
        }
        .hero-mobile-carousel .carousel,
        .hero-mobile-carousel .carousel-inner,
        .hero-mobile-carousel .carousel-item {
            height: 300px !important;
            max-height: 300px !important;
            margin: 0;
            padding: 0;
        }
        .hero-mobile-carousel .carousel-item img {
            display: block;
            width: 100%;
            height: 300px !important;
            object-fit: cover;
            vertical-align: bottom;
        }
    }

    /* ── Reservation Section ── */
    .reservation-section .event-card {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #ede8e0;
        background: #fff;
        transition: box-shadow 0.25s ease, border-color 0.25s ease;
        height: 100%;
    }

    .reservation-section .event-card:hover {
        box-shadow: 0 6px 24px rgba(0,0,0,0.08);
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

    .reservation-section .event-card .card-body { padding: 20px; }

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
        margin-bottom: 16px;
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

    /* ── Amount badge ── */
    #amount-display-home {
        display: none;
        background: linear-gradient(135deg, #fff5f0, #ffeee6);
        border: 1.5px solid #c0522a;
        border-radius: 10px;
        padding: 14px 20px;
        margin-top: 14px;
        text-align: center;
        animation: fadeInHome 0.3s ease;
    }

    #amount-display-home .amount-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 4px;
    }

    #amount-display-home .amount-value {
        font-size: 26px;
        font-weight: 800;
        color: #c0522a;
        font-family: 'Playfair Display', serif;
    }

    #amount-display-home .amount-note {
        font-size: 11px;
        color: #aaa;
        margin-top: 4px;
    }

    #rzp-pay-note-home {
        display: none;
        margin-top: 8px;
        font-size: 12px;
        color: #c0522a;
        font-weight: 600;
    }

    @keyframes fadeInHome {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ════ PLATTER PICKER ════ */
    .platter-picker-label-home {
        font-size: 13px;
        color: #555;
        font-weight: 600;
        margin: 0 0 6px;
    }

    .platter-picker-label-home span {
        color: #bbb;
        font-weight: 400;
    }

    .platter-count-badge-home {
        font-size: 11px;
        font-weight: 700;
        background: #c0522a;
        color: #fff;
        border-radius: 100px;
        padding: 2px 9px;
        margin-left: 8px;
    }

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
    #platter-summary-home {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .platter-chip-home {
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
        animation: fadeInHome 0.2s ease;
    }

    .chip-remove-home {
        cursor: pointer;
        font-size: 15px;
        line-height: 1;
        opacity: 0.55;
        transition: opacity 0.15s;
        font-weight: 400;
    }

    .chip-remove-home:hover { opacity: 1; }

    /* ── Picker Modal Overlay ── */
    #platter-picker-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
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
        box-shadow: 0 24px 64px rgba(0,0,0,0.22);
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        animation: fadeInHome 0.2s ease;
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
        background: rgba(0,0,0,0.45);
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
        background: rgba(0,0,0,0.7);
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
        background: rgba(0,0,0,0.65);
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
        box-shadow: 0 24px 64px rgba(0,0,0,0.28);
        animation: fadeInHome 0.2s ease;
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
</style>


<!-- ══ Flash Message ══ -->
<?php if ($flash): ?>
<div class="container mt-3" id="flash-msg-home">
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>


<!-- ══ Hero ══ -->
<section class="hero-section theme-light">
    <div class="hero-media-container d-none d-md-block">
        <video autoplay muted loop playsinline poster="./assets/images/banner1.webp" onloadedmetadata="this.muted = true">
            <source src="./assets/videos/new.mp4" type="video/mp4">
        </video>
    </div>
    <div class="d-block d-md-none hero-mobile-carousel">
        <div id="heroMobileCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="./assets/images/banner1.webp" class="d-block w-100" alt="Slide 1">
                </div>
                <div class="carousel-item">
                    <img src="./assets/images/image1.webp" class="d-block w-100" alt="Slide 2">
                </div>
                <div class="carousel-item">
                    <img src="./assets/images/image2.webp" class="d-block w-100" alt="Slide 3">
                </div>
            </div>
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroMobileCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroMobileCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroMobileCarousel" data-bs-slide-to="2"></button>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroMobileCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroMobileCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>


<!-- ══ About ══ -->
<section class="home-about sec-pad">
    <div class="container">
        <div class="row flex align-items-center justify-content-between">
            <div class="col-md-6">
                <div class="img-collage-wrap">
                    <img class="first"  src="./assets/images/v1.jpeg" alt="" data-aos="fade-up" data-aos-delay="0">
                    <img class="second" src="./assets/images/v3.jpeg" alt="" data-aos="fade-up" data-aos-delay="100">
                    <img class="third"  src="./assets/images/v2.jpeg" alt="" data-aos="fade-up" data-aos-delay="200">
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="mb-4 font-heading f-40" data-aos="fade-up" data-aos-delay="0">About Voyage</h2>
                <h4 class="mb-4" data-aos="fade-up" data-aos-delay="100">
                    A Perfect Destination for Multicuisine Dining &amp; Memorable Celebrations Since 30th August 2024
                </h4>
                <p data-aos="fade-up" data-aos-delay="200" style="text-align:justify;">
                    Welcome to Voyage, where flavors from around the world come together under one roof. Since 2024, we have been serving delicious multicuisine dishes that satisfy every taste – from traditional Indian delicacies to popular global cuisines. What started as a small dining space has grown into a favorite destination for families, friends, and food lovers who seek quality, taste, and a warm ambiance.
                </p>
                <p data-aos="fade-up" data-aos-delay="300" style="text-align:justify;">
                    Voyage is not just about food – it's about creating unforgettable moments. We offer table booking and dedicated spaces for all kinds of celebrations, including birthday parties, marriage functions, receptions, and corporate events.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ══ Menu ══ -->
<section class="our-menu sec-pad">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center mb-5 head1">
                    <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Our Menu</h2>
                    <p data-aos="fade-up" data-aos-delay="100">A curated journey through India's rich culinary heritage — from smoky tandoor classics to slow-simmered curries and fragrant biryanis, every dish tells a story of spice, tradition, and love.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="0">
                    <img src="assets/images/panir.png" alt="Paneer Tikka Masala">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Paneer Tikka Masala</h5><span class="price">240</span></div>
                        <p>Cottage cheese cubes grilled in a tandoor, finished in a velvety tomato-cashew gravy with kasuri methi.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/images/bchicken.png" alt="Butter Chicken">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Butter Chicken</h5><span class="price">180</span></div>
                        <p>Rich and creamy tomato-based sauce with tender pieces of chicken, seasoned with a blend of aromatic spices.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="200">
                    <img src="assets/images/lamb.png" alt="Lamb Rogan Josh">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Lamb Rogan Josh</h5><span class="price">220</span></div>
                        <p>Slow-cooked lamb in a rich, aromatic gravy with a perfect balance of spices.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="300">
                    <img src="assets/images/daal.png" alt="Dal Makhani">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Dal Makhani</h5><span class="price">260</span></div>
                        <p>Rich and creamy black lentils slow-cooked with butter, cream, and a blend of aromatic spices.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="0">
                    <img src="assets/images/chickentikka.png" alt="Chicken Tikka Kebab">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Chicken Tikka Kebab</h5><span class="price">320</span></div>
                        <p>Grilled chicken tikka skewers served with a side of mint yogurt sauce and naan bread.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/images/samosa.png" alt="Punjabi Samosa">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Punjabi Samosa</h5><span class="price">29</span></div>
                        <p>Crispy pastry filled with spiced potatoes and peas, served with mint chutney.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="200">
                    <img src="assets/images/naan.png" alt="Garlic Butter Naan">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Garlic Butter Naan</h5><span class="price">170</span></div>
                        <p>Soft and fluffy naan bread infused with garlic and butter, perfect for sharing.</p>
                    </div>
                </div>
                <div class="menu-item-one" data-aos="fade-up" data-aos-delay="300">
                    <img src="assets/images/gulabjamun.png" alt="Gulab Jamun">
                    <div class="content-wrap">
                        <div class="title-wrap"><h5>Gulab Jamun</h5><span class="price">40</span></div>
                        <p>Soft and spongy milk-based dessert soaked in rose-flavored sugar syrup.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ Book A Table (Razorpay) ══ -->
<section class="book-a-table-split sec-pad pb-0 pt-0" id="book-a-table">
    <div class="container">
        <div class="row g-0">

            <!-- Left: Image -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="book-table-img-wrap">
                    <img src="./assets/images/image3.webp" alt="Restaurant Interior" class="book-table-img">
                </div>
            </div>

            <!-- Right: Form -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="booking-form-wrap pb-5">
                    <div class="text-center mb-3">
                        <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Book Your Celebration</h2>
                    </div>

                    <div id="js-flash-home"></div>

                    <form id="booking-form-home" novalidate>

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="row">

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="0">
                                <input type="text" name="name" class="form-control" placeholder="Name" maxlength="150" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <input type="text" name="phone" class="form-control" placeholder="Phone" maxlength="30" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                                <input type="email" name="email" class="form-control" placeholder="Email" maxlength="255" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                                <input type="date" name="date" class="form-control" min="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                                <input type="time" name="time" class="form-control" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                                <input type="number" name="guests" class="form-control" placeholder="Party Size" min="1" max="9999" required>
                            </div>

                            <!-- Event Dropdown -->
                            <div class="col-md-12" data-aos="fade-up" data-aos-delay="550">
                                <select name="event_id" id="event_select_home" class="form-control" required>
                                    <option value="" disabled selected>Select Event Type</option>
                                    <?php foreach ($events as $ev): ?>
                                    <option value="<?= (int)$ev['id'] ?>" data-amount="<?= (float)$ev['amount'] ?>">
                                        <?= htmlspecialchars($ev['name']) ?> — ₹<?= number_format($ev['amount'], 0) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>

                                <div id="amount-display-home">
                                    <div class="amount-label">Estimated Package Starting Price</div>
                                    <div class="amount-value" id="amount-value-home">₹0</div>
                                    <div class="amount-note">Final pricing may vary based on guest count &amp; customisation</div>
                                    <div id="rzp-pay-note-home">
                                        <i class="fas fa-lock"></i> Secure payment via Razorpay
                                    </div>
                                </div>
                            </div>

                            <!-- ══ Platter Picker ══ -->
                            <?php if (!empty($platters)): ?>
                            <div class="col-md-12" data-aos="fade-up" data-aos-delay="560">
                                <p class="platter-picker-label-home">
                                    Select Platters
                                    <span>(optional — choose multiple)</span>
                                    <span class="platter-count-badge-home" id="platter-count-badge-home" style="display:none;">0 selected</span>
                                </p>

                                <!-- Trigger Button -->
                                <button type="button" id="open-platter-modal-btn" onclick="openPlatterPickerModal()">
                                    <i class="fas fa-utensils"></i>
                                    <span id="platter-btn-label">Choose Platters</span>
                                </button>

                                <!-- Selected chips shown below button -->
                                <div id="platter-summary-home"></div>

                                <!-- Hidden checkboxes for form submission -->
                                <div id="platter-hidden-checks" style="display:none;">
                                    <?php foreach ($platters as $p): ?>
                                    <input type="checkbox"
                                        id="platter_home_<?= (int)$p['id'] ?>"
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

                            <div class="col-md-12">
                                <textarea name="message" class="form-control mb-0" placeholder="Message / Special Requests" rows="4" data-aos="fade-up" data-aos-delay="600"></textarea>

                                <div style="text-align:center;">
                                    <button type="button" id="pay-btn-home" class="btn btn-dark mt-4 btn-wide btn-shine" data-aos="fade-up" data-aos-delay="700">
                                        <i class="fas fa-lock me-2"></i> Book Now &amp; Pay
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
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


<!-- ══ Reservation / Events Section ══ -->
<section class="reservation-section sec-pad">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center mb-5 head1">
                    <span class="section-tag">Private Events &amp; Functions</span>
                    <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Reserve Your Celebration</h2>
                    <div class="head-divider"></div>
                    <p data-aos="fade-up" data-aos-delay="100">From intimate gatherings to grand celebrations, our banquet spaces are crafted to make every occasion truly unforgettable.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="event-card">
                    <div class="card-img-wrapper"><img src="./assets/images/v7.jpeg" alt="Banquet Hall"></div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#faeeda;"><i class="bi bi-building" style="color:#854f0b;"></i></div>
                        <h5 class="card-title">Banquet Hall</h5>
                        <p class="card-text">Grand venue for 50–500 guests. Full AV setup, stage, and fully customisable décor packages to match your vision.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="event-card">
                    <div class="card-img-wrapper"><img src="./assets/images/v4.jpeg" alt="Birthday Party"></div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#fbeaf0;"><i class="bi bi-cake2" style="color:#993556;"></i></div>
                        <h5 class="card-title">Birthday Party</h5>
                        <p class="card-text">Personalised themed setups, custom cakes, live music, and curated menus for all ages.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="event-card">
                    <div class="card-img-wrapper">
                        <img src="./assets/images/corporate.jpeg"
                             <!-- onerror="this.src='https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&q=80'" -->
                             alt="Corporate Party">
                    </div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#e6f1fb;"><i class="bi bi-briefcase" style="color:#185fa5;"></i></div>
                        <h5 class="card-title">Corporate Party</h5>
                        <p class="card-text">Professional setups for annual dinners, team outings, product launches, and client entertainment events.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="event-card">
                    <div class="card-img-wrapper"><img src="./assets/images/voyagehaldi.jpeg" alt="Haldi Function"></div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#faeeda;"><i class="bi bi-flower1" style="color:#854f0b;"></i></div>
                        <h5 class="card-title">Haldi Function</h5>
                        <p class="card-text">Traditional yellow-themed décor, marigold floral arrangements, dhol performers, and authentic Indian festive catering.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="event-card">
                    <div class="card-img-wrapper"><img src="./assets/images/reception.jpeg" alt="Wedding Reception"></div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#fbeaf0;"><i class="bi bi-heart" style="color:#993556;"></i></div>
                        <h5 class="card-title">Wedding Reception</h5>
                        <p class="card-text">Elegant floral setups, premium multi-cuisine buffet, and dedicated event planners for your dream reception.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="event-card">
                    <div class="card-img-wrapper"><img src="./assets/images/v9.jpeg" alt="Anniversary Dinner"></div>
                    <div class="card-body">
                        <div class="event-icon" style="background:#e1f5ee;"><i class="bi bi-stars" style="color:#0f6e56;"></i></div>
                        <h5 class="card-title">Anniversary Dinner</h5>
                        <p class="card-text">Intimate candlelit setups, curated fine-dining menus, floral centrepieces, and live acoustic music on request.</p>
                        <a href="#book-a-table" class="btn-enquire">Enquire Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══ Testimonials Section ══ -->
<section class="testimonial-section sec-pad">
    <div class="container">

        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center mb-5 head1">
                    <span class="section-tag">Guest Voices</span>
                    <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">What Our Guests Say</h2>
                    <div class="head-divider"></div>
                    <p data-aos="fade-up" data-aos-delay="100">
                        Every meal is a memory. Here's what some of our cherished guests have to say about their experience at Voyage.
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 offset-md-1" data-aos="fade-up" data-aos-delay="150">
                <div id="testimonialCarousel" class="carousel slide testimonial-carousel" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="testi-card">
                                <div class="quote-icon">&ldquo;</div>
                                <p class="testi-text">Voyage completely exceeded our expectations. We hosted our daughter's wedding reception here and every single detail was perfect — the décor, the food, the service. Our guests are still talking about the biryani!</p>
                                <div class="testi-footer">
                                    <div class="testi-avatar-placeholder">R</div>
                                    <div>
                                        <div class="testi-name">Ramesh Pattnaik</div>
                                        <div class="testi-meta">Wedding Reception · Bhubaneswar</div>
                                    </div>
                                    <div class="testi-stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testi-card">
                                <div class="quote-icon">&ldquo;</div>
                                <p class="testi-text">We celebrated our company's annual dinner at Voyage and it was exceptional. The team handled everything professionally — from the AV setup to the curated menu. Will definitely book again for our next corporate event.</p>
                                <div class="testi-footer">
                                    <div class="testi-avatar-placeholder">P</div>
                                    <div>
                                        <div class="testi-name">Priya Mohanty</div>
                                        <div class="testi-meta">Corporate Dinner · Cuttack</div>
                                    </div>
                                    <div class="testi-stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testi-card">
                                <div class="quote-icon">&ldquo;</div>
                                <p class="testi-text">Came for a birthday dinner and stayed for two hours just enjoying the atmosphere. The Butter Chicken and Dal Makhani were absolutely divine. The staff treated us like family from the moment we walked in.</p>
                                <div class="testi-footer">
                                    <div class="testi-avatar-placeholder">S</div>
                                    <div>
                                        <div class="testi-name">Sneha Das</div>
                                        <div class="testi-meta">Birthday Dinner · Bhubaneswar</div>
                                    </div>
                                    <div class="testi-stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testi-card">
                                <div class="quote-icon">&ldquo;</div>
                                <p class="testi-text">The Haldi function we hosted here was magical. The marigold decorations, the dhol, and the authentic Odia dishes made it truly unforgettable. The entire extended family was thoroughly impressed.</p>
                                <div class="testi-footer">
                                    <div class="testi-avatar-placeholder">A</div>
                                    <div>
                                        <div class="testi-name">Anita Behera</div>
                                        <div class="testi-meta">Haldi Function · Puri</div>
                                    </div>
                                    <div class="testi-stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testi-card">
                                <div class="quote-icon">&ldquo;</div>
                                <p class="testi-text">Celebrated our 25th anniversary here and it was perfect in every way. Candlelit table, rose petals, a personalised menu — the team thought of everything. Voyage has a customer for life.</p>
                                <div class="testi-footer">
                                    <div class="testi-avatar-placeholder">D</div>
                                    <div>
                                        <div class="testi-name">Deepak &amp; Sunita Rath</div>
                                        <div class="testi-meta">Anniversary Dinner · Bhubaneswar</div>
                                    </div>
                                    <div class="testi-stars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"></button>
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="3"></button>
                        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="4"></button>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="testi-summary-strip" data-aos="fade-up" data-aos-delay="200">
            <div class="strip-item">
                <div class="strip-number">500+</div>
                <div class="strip-label">Happy Families</div>
            </div>
            <div class="strip-item">
                <div class="strip-number">4.9</div>
                <div class="strip-label">Average Rating</div>
            </div>
            <div class="strip-item">
                <div class="strip-number">200+</div>
                <div class="strip-label">Events Hosted</div>
            </div>
            <div class="strip-item">
                <div class="strip-number">98%</div>
                <div class="strip-label">Would Recommend</div>
            </div>
        </div>

    </div>
</section>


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

    /* Render all platter cards inside the picker modal grid */
    function renderPlatterGrid() {
        var grid = document.getElementById('platter-picker-grid');
        if (!grid) return;
        grid.innerHTML = '';

        _platters.forEach(function(p) {
            var cb      = document.getElementById('platter_home_' + p.id);
            var checked = cb && cb.checked;

            var card = document.createElement('div');
            card.className = 'platter-grid-card' + (checked ? ' selected' : '');
            card.id = 'platter-card-' + p.id;

            card.innerHTML =
                '<div style="position:relative;">' +
                    '<img src="' + p.path + '" alt="' + escHtml(p.name) + '" ' +
                         'onerror="this.src=\'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&q=70\'">' +
                    /* Eye/View button — stops propagation so clicking it doesn't toggle selection */
                    '<button type="button" class="view-btn-overlay" ' +
                            'onclick="event.stopPropagation(); openPlatterImgModal(' + p.id + ')" ' +
                            'title="View image">' +
                        '<i class="fas fa-eye"></i>' +
                    '</button>' +
                    /* Checkmark badge when selected */
                    (checked
                        ? '<div class="check-badge"><i class="fas fa-check"></i></div>'
                        : '') +
                '</div>' +
                '<div class="card-body-inner">' +
                    '<div class="card-name">' + escHtml(p.name) + '</div>' +
                    '<div class="card-price">₹' + fmtPrice(p.price) + '</div>' +
                '</div>';

            /* Clicking the card toggles selection */
            card.addEventListener('click', function() {
                togglePlatterHome(p.id);
            });

            grid.appendChild(card);
        });

        updatePickerCount();
    }

    /* Open picker modal */
    window.openPlatterPickerModal = function() {
        renderPlatterGrid();
        document.getElementById('platter-picker-modal-overlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    /* Close picker modal */
    window.closePlatterPickerModal = function() {
        document.getElementById('platter-picker-modal-overlay').classList.remove('active');
        document.body.style.overflow = '';
        updateChips();        /* Refresh chips outside the modal */
        updateTriggerBtn();   /* Refresh trigger button label */
    };

    /* Update count label inside picker modal */
    function updatePickerCount() {
        var el    = document.getElementById('picker-modal-count');
        var count = selectedCount();
        if (el) el.textContent = count > 0
            ? count + ' platter' + (count > 1 ? 's' : '') + ' selected'
            : 'None selected';
    }

    /* Toggle a platter checkbox and refresh UI */
    window.togglePlatterHome = function(id) {
        var cb = document.getElementById('platter_home_' + id);
        if (!cb) return;
        cb.checked = !cb.checked;

        /* Re-render the card in the grid so check-badge appears/disappears */
        var card = document.getElementById('platter-card-' + id);
        if (card) {
            if (cb.checked) {
                card.classList.add('selected');
                /* Add check badge if missing */
                if (!card.querySelector('.check-badge')) {
                    var imgWrap = card.querySelector('div');
                    var badge   = document.createElement('div');
                    badge.className = 'check-badge';
                    badge.innerHTML = '<i class="fas fa-check"></i>';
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

    /* Remove a platter (called from chip × button) */
    window.removePlatterHome = function(id) {
        var cb = document.getElementById('platter_home_' + id);
        if (cb) cb.checked = false;
        updateChips();
        updateTriggerBtn();
    };

    /* Rebuild chips shown below the trigger button */
    function updateChips() {
        var summary = document.getElementById('platter-summary-home');
        var badge   = document.getElementById('platter-count-badge-home');
        if (!summary) return;
        summary.innerHTML = '';
        var count = 0;

        _platters.forEach(function(p) {
            var cb = document.getElementById('platter_home_' + p.id);
            if (cb && cb.checked) {
                count++;
                var chip = document.createElement('div');
                chip.className = 'platter-chip-home';
                chip.innerHTML =
                    '<span>' + escHtml(p.name) + ' — ₹' + fmtPrice(p.price) + '</span>' +
                    '<span class="chip-remove-home" onclick="removePlatterHome(' + p.id + ')" title="Remove">×</span>';
                summary.appendChild(chip);
            }
        });

        if (badge) {
            badge.style.display  = count > 0 ? 'inline-block' : 'none';
            badge.textContent    = count + ' selected';
        }
    }

    /* Update the trigger button label */
    function updateTriggerBtn() {
        var lbl   = document.getElementById('platter-btn-label');
        var count = selectedCount();
        if (lbl) lbl.textContent = count > 0
            ? 'Edit Platters (' + count + ' selected)'
            : 'Choose Platters';
    }

    /* Count checked platters */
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

        document.getElementById('platter-img-modal-src').src   = p.path;
        document.getElementById('platter-img-modal-title').textContent = p.name;
        document.getElementById('platter-img-modal-price').textContent = '₹' + fmtPrice(p.price);
        document.getElementById('platter-img-modal-overlay').classList.add('active');
        syncImgModal();
    };

    window.closePlatterImgModal = function() {
        document.getElementById('platter-img-modal-overlay').classList.remove('active');
        _imgModalCurrentId = null;
    };

    /* Add/Remove from inside the image viewer */
    window.toggleFromImgModal = function() {
        if (_imgModalCurrentId === null) return;
        togglePlatterHome(_imgModalCurrentId);
        syncImgModal();
    };

    /* Sync the Add/Added button state in the image viewer */
    function syncImgModal() {
        if (_imgModalCurrentId === null) return;
        var cb   = document.getElementById('platter_home_' + _imgModalCurrentId);
        var btn  = document.getElementById('platter-img-modal-add-btn');
        var icon = document.getElementById('platter-img-modal-add-icon');
        var txt  = document.getElementById('platter-img-modal-add-text');
        if (!cb || !btn) return;

        if (cb.checked) {
            btn.classList.add('selected');
            icon.className    = 'fas fa-check';
            txt.textContent   = 'Added';
        } else {
            btn.classList.remove('selected');
            icon.className    = 'fas fa-plus';
            txt.textContent   = 'Add to Selection';
        }
    }

    /* ════════════════════════════════════════════════════════════
       RESET after successful booking
    ════════════════════════════════════════════════════════════ */
    function resetPlattersHome() {
        _platters.forEach(function(p) {
            var cb = document.getElementById('platter_home_' + p.id);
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

    /* Close modals with Escape key */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePlatterImgModal();
            closePlatterPickerModal();
        }
    });

    /* ════════════════════════════════════════════════════════════
       AMOUNT BADGE
    ════════════════════════════════════════════════════════════ */
    var sel     = document.getElementById('event_select_home');
    var display = document.getElementById('amount-display-home');
    var valEl   = document.getElementById('amount-value-home');
    var payNote = document.getElementById('rzp-pay-note-home');

    function updateBadge() {
        var amount = sel.options[sel.selectedIndex]?.getAttribute('data-amount');
        if (amount && parseFloat(amount) > 0) {
            valEl.textContent   = '₹' + fmtPrice(amount);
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
        var container = document.getElementById('js-flash-home');
        container.innerHTML =
            '<div class="alert alert-' + (type === 'success' ? 'success' : 'danger') +
            ' alert-dismissible fade show mt-3" role="alert">' +
            msg +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ════════════════════════════════════════════════════════════
       PAY BUTTON STATE
    ════════════════════════════════════════════════════════════ */
    var payBtn = document.getElementById('pay-btn-home');

    function setLoading(loading) {
        payBtn.disabled = loading;
        payBtn.innerHTML = loading
            ? '<span class="spinner-border spinner-border-sm me-2"></span> Processing…'
            : '<i class="fas fa-lock me-2"></i> Book Now &amp; Pay';
    }

    /* ════════════════════════════════════════════════════════════
       FORM VALIDATION
    ════════════════════════════════════════════════════════════ */
    function validateForm(form) {
        var errors = [];
        var name    = form.name.value.trim();
        var phone   = form.phone.value.trim();
        var email   = form.email.value.trim();
        var date    = form.date.value.trim();
        var time    = form.time.value.trim();
        var guests  = parseInt(form.guests.value, 10);
        var eventId = form.event_id.value;

        if (!name)                              errors.push('Please enter your name.');
        if (!phone)                             errors.push('Please enter your phone number.');
        if (!email || !/\S+@\S+\.\S+/.test(email)) errors.push('Please enter a valid email address.');
        if (!date)                              errors.push('Please select a booking date.');
        if (!time)                              errors.push('Please select a booking time.');
        if (!guests || guests < 1)              errors.push('Please enter the number of guests.');
        if (!eventId)                           errors.push('Please select an event type.');

        return errors;
    }

    /* ════════════════════════════════════════════════════════════
       PAY BUTTON CLICK
    ════════════════════════════════════════════════════════════ */
    payBtn.addEventListener('click', async function () {

        var form   = document.getElementById('booking-form-home');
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
            var res     = await fetch('create_order.php', { method: 'POST', body: formData });
            var rawText = await res.text();
            try {
                orderData = JSON.parse(rawText);
            } catch (e) {
                console.error('create_order.php raw response:', rawText);
                showFlash('error', 'Server error — could not start payment.<br><small>Check browser console (F12) for details.</small>');
                setLoading(false);
                return;
            }
            if (!res.ok || orderData.error) {
                showFlash('error', orderData.error || 'Could not initiate payment. Please try again.');
                setLoading(false);
                return;
            }
        } catch (err) {
            console.error('Fetch error:', err);
            showFlash('error', 'Could not reach the server. Please try again.');
            setLoading(false);
            return;
        }

        /* Step 2 — Open Razorpay modal */
        var options = {
            key:         orderData.key_id,
            amount:      orderData.amount,
            currency:    orderData.currency,
            order_id:    orderData.order_id,
            name:        'Voyage Restaurant',
            description: 'Table / Event Reservation',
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
            theme: { color: '#2a219d' },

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
                        resetPlattersHome();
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
    document.getElementById('flash-msg-home')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    <?php endif; ?>

})();
</script>
<!-- ══ WhatsApp Floating Button ══ -->
<style>
    .whatsapp-float {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        animation: waBounce 2s infinite;
    }

    .whatsapp-float .wa-tooltip {
        background: #fff;
        color: #1a1a18;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 100px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        white-space: nowrap;
        opacity: 0;
        transform: translateX(10px);
        transition: opacity 0.25s ease, transform 0.25s ease;
        pointer-events: none;
    }

    .whatsapp-float:hover .wa-tooltip {
        opacity: 1;
        transform: translateX(0);
    }

    .whatsapp-float .wa-icon {
        width: 58px;
        height: 58px;
        background: #25D366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 24px rgba(37,211,102,0.45);
        flex-shrink: 0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .whatsapp-float:hover .wa-icon {
        transform: scale(1.1);
        box-shadow: 0 10px 32px rgba(37,211,102,0.55);
    }

    .whatsapp-float .wa-icon svg {
        width: 30px;
        height: 30px;
        fill: #fff;
    }

    /* Pulse ring */
    .wa-icon::after {
        content: '';
        position: absolute;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: rgba(37,211,102,0.35);
        animation: waPulse 2s ease-out infinite;
    }

    @keyframes waPulse {
        0%   { transform: scale(1);   opacity: 0.7; }
        100% { transform: scale(1.7); opacity: 0; }
    }

    @keyframes waBounce {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-5px); }
    }

    @media (max-width: 575px) {
        .whatsapp-float { bottom: 18px; right: 18px; }
        .whatsapp-float .wa-icon { width: 50px; height: 50px; }
        .whatsapp-float .wa-icon svg { width: 26px; height: 26px; }
        .whatsapp-float .wa-tooltip { display: none; }
    }
</style>

<a href="https://wa.me/917735955915?text=Hello%2C%20I%20would%20like%20to%20enquire%20about%20a%20booking%20at%20Voyage%20Restaurant."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp">
    <span class="wa-tooltip">Chat with us!</span>
    <div class="wa-icon" style="position:relative;">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 0C7.163 0 0 7.163 0 16c0 2.833.738 5.49 2.027 7.797L0 32l8.418-2.007A15.93 15.93 0 0016 32c8.837 0 16-7.163 16-16S24.837 0 16 0zm0 29.333a13.27 13.27 0 01-6.77-1.853l-.486-.29-4.997 1.192 1.263-4.858-.317-.5A13.268 13.268 0 012.667 16C2.667 8.636 8.636 2.667 16 2.667S29.333 8.636 29.333 16 23.364 29.333 16 29.333zm7.27-9.87c-.398-.2-2.355-1.163-2.72-1.295-.366-.133-.632-.2-.898.2-.266.398-1.03 1.295-1.264 1.562-.233.266-.466.3-.864.1-.398-.2-1.682-.62-3.204-1.978-1.184-1.057-1.983-2.363-2.216-2.76-.233-.4-.025-.616.175-.814.18-.178.398-.466.597-.698.2-.233.266-.4.4-.665.133-.266.066-.5-.033-.698-.1-.2-.898-2.163-1.23-2.96-.324-.778-.654-.673-.898-.686l-.765-.013c-.266 0-.698.1-1.063.5-.366.398-1.397 1.363-1.397 3.326s1.43 3.86 1.63 4.127c.2.266 2.815 4.298 6.82 6.027.953.412 1.697.658 2.277.842.956.305 1.826.262 2.514.159.767-.114 2.355-.963 2.688-1.894.332-.93.332-1.727.233-1.894-.1-.166-.366-.266-.765-.466z"/>
        </svg>
    </div>
</a>

<?php include 'include/footer.php'; ?>