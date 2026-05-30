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
    $platters[] = $row;
}

include 'include/header.php';
?>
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

    /* ── Carousel overrides ── */
    .testimonial-carousel .carousel-inner { padding-bottom: 10px; }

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
    .testimonial-carousel .carousel-control-next:hover { background: #a03d1c; }
    .testimonial-carousel .carousel-control-prev-icon,
    .testimonial-carousel .carousel-control-next-icon { width: 18px; height: 18px; }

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

    /* ── Testimonial Card ── */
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

    /* ── Summary strip ── */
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
    .reservation-section .event-card .card-img-wrapper { height: 200px; overflow: hidden; }
    .reservation-section .event-card .card-img-wrapper img {
        width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;
    }
    .reservation-section .event-card:hover .card-img-wrapper img { transform: scale(1.05); }
    .reservation-section .event-card .card-body { padding: 20px; }
    .reservation-section .event-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; margin-bottom: 12px;
    }
    .reservation-section .event-card .card-title {
        font-family: 'Playfair Display', serif; font-size: 17px;
        font-weight: 600; color: #1a1a18; margin-bottom: 8px;
    }
    .reservation-section .event-card .card-text {
        font-size: 13px; color: #888; line-height: 1.65; margin-bottom: 16px;
    }
    .reservation-section .btn-enquire {
        display: inline-block; font-size: 12px; font-weight: 700;
        letter-spacing: 0.08em; text-transform: uppercase; color: #c0522a;
        border: 1.5px solid #c0522a; border-radius: 100px; padding: 6px 18px;
        text-decoration: none; transition: background 0.2s ease, color 0.2s ease;
    }
    .reservation-section .btn-enquire:hover { background: #c0522a; color: #fff; }
    .reservation-section .section-tag {
        display: inline-block; font-size: 12px; font-weight: 700;
        letter-spacing: 0.2em; text-transform: uppercase; color: #c0522a; margin-bottom: 6px;
    }
    .reservation-section .head-divider {
        width: 48px; height: 3px; background: #c0522a;
        margin: 8px auto 16px; border-radius: 2px;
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
        font-size: 12px; font-weight: 700; letter-spacing: 0.12em;
        text-transform: uppercase; color: #888; margin-bottom: 4px;
    }
    #amount-display-home .amount-value {
        font-size: 26px; font-weight: 800; color: #c0522a;
        font-family: 'Playfair Display', serif;
    }
    #amount-display-home .amount-note { font-size: 11px; color: #aaa; margin-top: 4px; }
    #rzp-pay-note-home {
        display: none; margin-top: 8px; font-size: 12px;
        color: #c0522a; font-weight: 600;
    }
    @keyframes fadeInHome {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ════════════════════════════════════════════════════════════
       PLATTER PICKER — home page (all IDs suffixed with -home)
    ════════════════════════════════════════════════════════════ */
    .platter-picker-header-home {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .platter-picker-label-home {
        font-size: 13px;
        color: #555;
        font-weight: 600;
        margin: 0;
    }

    .platter-picker-label-home span {
        color: #bbb;
        font-weight: 400;
    }

    .platter-count-badge-home {
        display: none;
        font-size: 11px;
        font-weight: 700;
        background: #c0522a;
        color: #fff;
        border-radius: 100px;
        padding: 2px 9px;
    }

    .platter-picker-wrap-home {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background: #fff;
        max-height: 220px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #d9c4b0 #f5f0eb;
    }

    .platter-picker-wrap-home::-webkit-scrollbar { width: 5px; }
    .platter-picker-wrap-home::-webkit-scrollbar-track { background: #f5f0eb; }
    .platter-picker-wrap-home::-webkit-scrollbar-thumb { background: #d9c4b0; border-radius: 10px; }

    .platter-item-home {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 14px;
        border-bottom: 1px solid #f5f0eb;
        cursor: pointer;
        transition: background 0.15s ease;
        user-select: none;
    }

    .platter-item-home:last-child { border-bottom: none; }
    .platter-item-home:hover { background: #fff8f5; }
    .platter-item-home.is-checked { background: #fff5f0; }

    .platter-item-home input[type="checkbox"] {
        accent-color: #c0522a;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        cursor: pointer;
        margin: 0;
    }

    .platter-item-name-home {
        flex: 1;
        font-size: 13px;
        font-weight: 500;
        color: #1a1a18;
        pointer-events: none;
    }

    .platter-item-price-home {
        font-size: 12px;
        font-weight: 700;
        color: #c0522a;
        white-space: nowrap;
        pointer-events: none;
    }

    .platter-view-btn-home {
        background: none;
        border: 1.5px solid #e0d5cc;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        color: #888;
        cursor: pointer;
        transition: border-color 0.2s, color 0.2s, background 0.2s;
        white-space: nowrap;
        flex-shrink: 0;
        line-height: 1.4;
    }

    .platter-view-btn-home:hover {
        border-color: #c0522a;
        color: #c0522a;
        background: #fff5f0;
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

    /* Platter image modal — home (separate ID to avoid conflicts if both pages load) */
    #platter-modal-overlay-home {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    #platter-modal-overlay-home.active { display: flex; }

    #platter-modal-box-home {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        max-width: 400px;
        width: 100%;
        position: relative;
        text-align: center;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.25);
        animation: fadeInHome 0.25s ease;
    }

    #platter-modal-img-home {
        width: 100%;
        border-radius: 10px;
        max-height: 260px;
        object-fit: cover;
        margin-bottom: 12px;
        background: #f5f0eb;
    }

    #platter-modal-title-home {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        font-weight: 600;
        color: #1a1a18;
        margin-bottom: 4px;
    }

    #platter-modal-price-home {
        font-size: 14px;
        font-weight: 700;
        color: #c0522a;
        margin-bottom: 14px;
    }

    #platter-modal-close-home {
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

    #platter-modal-close-home:hover { color: #1a1a18; }

    .platter-modal-add-btn-home {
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
        padding: 6px 18px;
        background: none;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
    }

    .platter-modal-add-btn-home:hover,
    .platter-modal-add-btn-home.selected {
        background: #c0522a;
        color: #fff;
    }
    /* ════ End Platter Picker ════ */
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
                    <img class="first" src="./assets/images/v1.jpeg" alt="" data-aos="fade-up" data-aos-delay="0">
                    <img class="second" src="./assets/images/v3.jpeg" alt="" data-aos="fade-up" data-aos-delay="100">
                    <img class="third" src="./assets/images/v2.jpeg" alt="" data-aos="fade-up" data-aos-delay="200">
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="mb-4 font-heading f-40" data-aos="fade-up" data-aos-delay="0">About Voyage</h2>
                <h4 class="mb-4" data-aos="fade-up" data-aos-delay="100">
                    A Perfect Destination for Multicuisine Dining & Memorable Celebrations Since 30th August 2024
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
                        <h2 class="font-heading" data-aos="fade-up" data-aos-delay="0">Book A Table</h2>
                    </div>

                    <!-- JS flash container for homepage -->
                    <div id="js-flash-home"></div>

                    <!-- form — no action/method; JS + Razorpay handles it -->
                    <form id="booking-form-home" novalidate>

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="row">

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="0">
                                <input type="text" name="name" class="form-control"
                                       placeholder="Name" maxlength="150" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <input type="text" name="phone" class="form-control"
                                       placeholder="Phone" maxlength="30" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                                <input type="email" name="email" class="form-control"
                                       placeholder="Email" maxlength="255" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                                <input type="date" name="date" class="form-control"
                                       min="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                                <input type="time" name="time" class="form-control" required>
                            </div>

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                                <input type="number" name="guests" class="form-control"
                                       placeholder="Party Size" min="1" max="9999" required>
                            </div>

                            <!-- Dynamic Event Dropdown -->
                            <div class="col-md-12" data-aos="fade-up" data-aos-delay="550">
                                <select name="event_id" id="event_select_home" class="form-control" required>
                                    <option value="" disabled selected>Select Event Type</option>
                                    <?php foreach ($events as $ev): ?>
                                    <option value="<?= (int)$ev['id'] ?>"
                                            data-amount="<?= (float)$ev['amount'] ?>">
                                        <?= htmlspecialchars($ev['name']) ?> — ₹<?= number_format($ev['amount'], 0) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Live price badge -->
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
                                <div class="platter-picker-header-home">
                                    <p class="platter-picker-label-home">
                                        Select Platters
                                        <span>(optional — choose multiple)</span>
                                    </p>
                                    <span class="platter-count-badge-home" id="platter-count-badge-home">0 selected</span>
                                </div>
                                <div class="platter-picker-wrap-home" id="platter-picker-wrap-home">
                                    <?php foreach ($platters as $p):
                                        $pid      = (int)$p['id'];
                                        $pname    = htmlspecialchars($p['image_name']);
                                        $pprice   = (float)$p['price'];
                                        $ppath    = htmlspecialchars($p['path']);
                                        $pname_js = addslashes($p['image_name']);
                                        $ppath_js = addslashes($p['path']);
                                    ?>
                                        <div class="platter-item-home" id="platter-row-home-<?= $pid ?>"
                                             onclick="togglePlatterHome(event, <?= $pid ?>)">
                                            <input type="checkbox"
                                                   id="platter_home_<?= $pid ?>"
                                                   name="platter_ids[]"
                                                   value="<?= $pid ?>"
                                                   data-name="<?= $pname ?>"
                                                   data-price="<?= $pprice ?>"
                                                   data-path="<?= $ppath ?>"
                                                   onclick="event.stopPropagation()">
                                            <span class="platter-item-name-home"><?= $pname ?></span>
                                            <span class="platter-item-price-home">₹<?= number_format($pprice, 0) ?></span>
                                            <button type="button" class="platter-view-btn-home"
                                                    onclick="event.stopPropagation(); openPlatterModalHome(<?= $pid ?>, '<?= $pname_js ?>', <?= $pprice ?>, '<?= $ppath_js ?>')">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <!-- Selected platter chips -->
                                <div id="platter-summary-home"></div>
                            </div>
                            <?php endif; ?>
                            <!-- ══ End Platter Picker ══ -->

                            <div class="col-md-12">
                                <textarea name="message" class="form-control mb-0"
                                    placeholder="Message / Special Requests" rows="4"
                                    data-aos="fade-up" data-aos-delay="600"></textarea>

                                <div style="text-align: center;">
                                    <button type="button" id="pay-btn-home"
                                        class="btn btn-dark mt-4 btn-wide btn-shine"
                                        data-aos="fade-up" data-aos-delay="700">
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


<!-- ══ Platter View Modal — Home ══ -->
<div id="platter-modal-overlay-home" onclick="closePlatterModalHome()">
    <div id="platter-modal-box-home" onclick="event.stopPropagation()">
        <button id="platter-modal-close-home" type="button"
                onclick="closePlatterModalHome()" aria-label="Close">×</button>
        <img id="platter-modal-img-home" src="" alt="Platter Image"
             onerror="this.src='https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80'">
        <div id="platter-modal-title-home"></div>
        <div id="platter-modal-price-home"></div>
        <button type="button" class="platter-modal-add-btn-home" id="platter-modal-add-btn-home"
                onclick="toggleFromModalHome()">
            <i class="fas fa-plus" id="platter-modal-add-icon-home"></i>
            <span id="platter-modal-add-text-home">Add to Selection</span>
        </button>
    </div>
</div>


<!-- ══ Reservation / Events Section ══ -->
<section class="reservation-section sec-pad">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="text-center mb-5 head1">
                    <span class="section-tag">Private Events & Functions</span>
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
                        <img src="./assets/images/event-corporate.webp"
                             onerror="this.src='https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&q=80'"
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
                    <div class="card-img-wrapper"><img src="./assets/images/haldi.png" alt="Haldi Function"></div>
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
                    <div class="card-img-wrapper"><img src="./assets/images/bh.png" alt="Wedding Reception"></div>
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
                                        <div class="testi-name">Deepak & Sunita Rath</div>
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

    /* ── Amount badge ─────────────────────────────────────────── */
    const sel      = document.getElementById('event_select_home');
    const display  = document.getElementById('amount-display-home');
    const valEl    = document.getElementById('amount-value-home');
    const payNote  = document.getElementById('rzp-pay-note-home');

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

    /* ── Flash helper ─────────────────────────────────────────── */
    function showFlash(type, msg) {
        const container = document.getElementById('js-flash-home');
        container.innerHTML = `
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show mt-3" role="alert">
                ${msg}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ── Button state ─────────────────────────────────────────── */
    const payBtn = document.getElementById('pay-btn-home');

    function setLoading(loading) {
        payBtn.disabled = loading;
        payBtn.innerHTML = loading
            ? '<span class="spinner-border spinner-border-sm me-2"></span> Processing…'
            : '<i class="fas fa-lock me-2"></i> Book Now &amp; Pay';
    }

    /* ── Validate ─────────────────────────────────────────────── */
    function validateForm(form) {
        const errors  = [];
        const name    = form.name.value.trim();
        const phone   = form.phone.value.trim();
        const email   = form.email.value.trim();
        const date    = form.date.value.trim();
        const time    = form.time.value.trim();
        const guests  = parseInt(form.guests.value, 10);
        const eventId = form.event_id.value;

        if (!name)                                        errors.push('Please enter your name.');
        if (!phone)                                       errors.push('Please enter your phone number.');
        if (!email || !/\S+@\S+\.\S+/.test(email))       errors.push('Please enter a valid email address.');
        if (!date)                                        errors.push('Please select a booking date.');
        if (!time)                                        errors.push('Please select a booking time.');
        if (!guests || guests < 1)                        errors.push('Please enter the number of guests.');
        if (!eventId)                                     errors.push('Please select an event type.');

        return errors;
    }

    /* ── Pay Button ───────────────────────────────────────────── */
    payBtn.addEventListener('click', async function () {

        const form = document.getElementById('booking-form-home');

        const errors = validateForm(form);
        if (errors.length) {
            showFlash('error', errors.join('<br>'));
            return;
        }

        setLoading(true);
        const formData = new FormData(form);

        /* Step 1 — Create Razorpay order */
        let orderData;
        try {
            const res     = await fetch('create_order.php', { method: 'POST', body: formData });
            const rawText = await res.text();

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
        const options = {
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
                booking_date: formData.get('date'),
                booking_time: formData.get('time'),
                total_guests: formData.get('guests'),
                event_id:     formData.get('event_id'),
            },
            theme: { color: '#2a219d' },

            /* Step 3 — On payment success, confirm & save booking */
            handler: async function (response) {
                const confirmData = new FormData(form);
                confirmData.append('razorpay_order_id',   response.razorpay_order_id);
                confirmData.append('razorpay_payment_id', response.razorpay_payment_id);
                confirmData.append('razorpay_signature',  response.razorpay_signature);

                try {
                    const cRes  = await fetch('confirm_booking.php', { method: 'POST', body: confirmData });
                    const cData = await cRes.json();

                    if (cData.success) {
                        showFlash('success', cData.message);
                        form.reset();
                        display.style.display = 'none';
                        // Clear platter chips & badge on success
                        const summary = document.getElementById('platter-summary-home');
                        if (summary) summary.innerHTML = '';
                        const badge = document.getElementById('platter-count-badge-home');
                        if (badge) { badge.style.display = 'none'; badge.textContent = '0 selected'; }
                        document.querySelectorAll('.platter-item-home.is-checked').forEach(function(el) {
                            el.classList.remove('is-checked');
                        });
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

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response) {
            showFlash('error',
                'Payment failed: ' + (response.error.description || 'Unknown error') +
                '. Please try again or use a different payment method.');
            setLoading(false);
        });
        rzp.open();
    });

    /* ── Scroll PHP session flash into view ───────────────────── */
    <?php if ($flash): ?>
    document.getElementById('flash-msg-home')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    <?php endif; ?>

    /* ════════════════════════════════════════════════════════════
       PLATTER PICKER LOGIC — HOME PAGE
       All function names & IDs suffixed with "Home" so they never
       clash if reservation.php JS is ever loaded on the same page.
    ════════════════════════════════════════════════════════════ */

    /* ── Toggle row checkbox when clicking anywhere on the row ── */
    window.togglePlatterHome = function(e, id) {
        if (e.target.classList.contains('platter-view-btn-home') ||
            e.target.closest('.platter-view-btn-home') ||
            e.target.type === 'checkbox') {
            return;
        }
        const cb = document.getElementById('platter_home_' + id);
        if (cb) {
            cb.checked = !cb.checked;
            updatePlatterUIHome();
        }
    };

    /* ── Rebuild chips & badge after any state change ─────────── */
    function updatePlatterUIHome() {
        const checkboxes = document.querySelectorAll('#booking-form-home [name="platter_ids[]"]');
        const summary    = document.getElementById('platter-summary-home');
        const badge      = document.getElementById('platter-count-badge-home');
        let   count      = 0;

        if (!summary) return;
        summary.innerHTML = '';

        checkboxes.forEach(function(cb) {
            const row = document.getElementById('platter-row-home-' + cb.value);
            if (cb.checked) {
                count++;
                if (row) row.classList.add('is-checked');

                const chip = document.createElement('div');
                chip.className = 'platter-chip-home';
                chip.innerHTML =
                    '<span>' + cb.dataset.name + ' — ₹' +
                    parseFloat(cb.dataset.price).toLocaleString('en-IN', {minimumFractionDigits: 0}) +
                    '</span>' +
                    '<span class="chip-remove-home" onclick="removePlatterHome(' + cb.value + ')" title="Remove">×</span>';
                summary.appendChild(chip);
            } else {
                if (row) row.classList.remove('is-checked');
            }
        });

        syncModalButtonHome();

        if (badge) {
            if (count > 0) {
                badge.style.display = 'inline-block';
                badge.textContent   = count + ' selected';
            } else {
                badge.style.display = 'none';
            }
        }
    }

    /* ── Remove via chip × ────────────────────────────────────── */
    window.removePlatterHome = function(id) {
        const cb = document.getElementById('platter_home_' + id);
        if (cb) { cb.checked = false; updatePlatterUIHome(); }
    };

    /* ── Bind change events ───────────────────────────────────── */
    document.querySelectorAll('#booking-form-home [name="platter_ids[]"]').forEach(function(cb) {
        cb.addEventListener('change', updatePlatterUIHome);
    });

    /* ── Modal logic ──────────────────────────────────────────── */
    var _currentModalIdHome = null;

    window.openPlatterModalHome = function(id, name, price, path) {
        _currentModalIdHome = id;
        document.getElementById('platter-modal-img-home').src              = path;
        document.getElementById('platter-modal-title-home').textContent    = name;
        document.getElementById('platter-modal-price-home').textContent    =
            '₹' + parseFloat(price).toLocaleString('en-IN', {minimumFractionDigits: 0});
        document.getElementById('platter-modal-overlay-home').classList.add('active');
        syncModalButtonHome();
    };

    window.closePlatterModalHome = function() {
        document.getElementById('platter-modal-overlay-home').classList.remove('active');
        _currentModalIdHome = null;
    };

    window.toggleFromModalHome = function() {
        if (_currentModalIdHome === null) return;
        const cb = document.getElementById('platter_home_' + _currentModalIdHome);
        if (cb) {
            cb.checked = !cb.checked;
            updatePlatterUIHome();
        }
    };

    function syncModalButtonHome() {
        if (_currentModalIdHome === null) return;
        const cb    = document.getElementById('platter_home_' + _currentModalIdHome);
        const btn   = document.getElementById('platter-modal-add-btn-home');
        const icon  = document.getElementById('platter-modal-add-icon-home');
        const txtEl = document.getElementById('platter-modal-add-text-home');
        if (!cb || !btn) return;
        if (cb.checked) {
            btn.classList.add('selected');
            icon.className    = 'fas fa-check';
            txtEl.textContent = 'Added';
        } else {
            btn.classList.remove('selected');
            icon.className    = 'fas fa-plus';
            txtEl.textContent = 'Add to Selection';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePlatterModalHome();
    });

})();
</script>


<?php include 'include/footer.php'; ?>