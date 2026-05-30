<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Voyage</title>
    <meta name="description" content="Voyage is a modern resturant, cafés, bistros, and food businesses, banquet hall booking." />
    <meta name="robots" content="index, follow">
    <meta name="author" content="PrettyCodes" />

    <meta property="og:title" content="Voyage" />
    <meta property="og:description" content="A clean restaurant" />
    <meta property="og:image" content="voyagelogo.jpeg" />
    <meta property="og:type" content="website" />

    <link rel="shortcut icon" type="image/png" href="voyagelogo.jpeg" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css" />

    <style>
        /* ===== PRELOADER ===== */
        .loader-wrapper {
            position: fixed;
            inset: 0;
            background: #0d1e2e;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.7s ease, visibility 0.7s ease;
        }

        .loader-wrapper.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .loader-logo {
            animation: loaderFadeUp 0.9s ease 0.1s both;
        }

        .loader-logo img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #c9a84c;
            box-shadow: 0 0 0 6px rgba(201, 168, 76, 0.15);
        }

        .spoon-wrap {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            animation: cutlerySwing 3s ease-in-out infinite;
            transform-origin: center top;
        }

        @keyframes cutlerySwing {
            0% {
                transform: rotate(-25deg);
            }

            50% {
                transform: rotate(25deg);
            }

            100% {
                transform: rotate(-25deg);
            }
        }

        .loader-tagline {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 11px;
            letter-spacing: 4px;
            color: #c9a84c;
            text-transform: uppercase;
            animation: loaderFadeUp 0.9s ease 0.5s both;
        }

        @keyframes loaderFadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dot-trail {
            display: flex;
            gap: 8px;
        }

        .dot-trail span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #c9a84c;
            animation: dotPulse 3s ease-in-out infinite;
        }

        .dot-trail span:nth-child(1) {
            animation-delay: 0s;
        }

        .dot-trail span:nth-child(2) {
            animation-delay: 0.5s;
        }

        .dot-trail span:nth-child(3) {
            animation-delay: 1s;
        }

        @keyframes dotPulse {

            0%,
            100% {
                opacity: 0.2;
                transform: scale(0.8);
            }

            50% {
                opacity: 1;
                transform: scale(1.3);
            }
        }

        /* ===== NAVBAR ===== */
        .nav-logo {
            max-height: 80px;
            border-radius: 50%;
        }

        @media (max-width: 768px) {
            .nav-logo {
                max-height: 70px;
            }
        }

        .nav-link {
            font-size: 16px;
            font-weight: 900;
            color: #31546a;
            transition: color 0.3s ease;
        }
    </style>
    <script>
        var loaderStart = Date.now();
        var minTime = 3500;

        window.addEventListener('load', function() {
            var loader = document.getElementById('loaderWrapper');
            var elapsed = Date.now() - loaderStart;
            var remaining = Math.max(minTime - elapsed, 0);

            setTimeout(function() {
                loader.classList.add('hidden');
            }, remaining);
        });
    </script>
</head>

<body>

    <!-- ===== PRELOADER ===== -->
    <div class="loader-wrapper" id="loaderWrapper">
        <div class="loader-content">

            <div class="loader-logo">
                <img src="voyagelogo.jpeg" alt="Voyage" />
            </div>

            <div class="spoon-wrap">
                <!-- Spoon -->
                <svg width="40" height="100" viewBox="0 0 52 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="26" cy="22" rx="20" ry="20" fill="#c9a84c" />
                    <ellipse cx="26" cy="22" rx="14" ry="14" fill="#e8c96a" opacity="0.3" />
                    <rect x="22.5" y="40" width="7" height="78" rx="3.5" fill="#c9a84c" />
                    <rect x="23.5" y="110" width="5" height="12" rx="2.5" fill="#a07840" />
                </svg>
                <!-- Fork -->
                <svg width="26" height="100" viewBox="0 0 32 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 10 C8 10, 4 30, 6 50 C8 65, 14 70, 14 80 L14 120 C14 123, 18 123, 18 120 L18 80 C18 70, 24 65, 26 50 C28 30, 24 10, 24 10" fill="#c9a84c" />
                    <line x1="8" y1="20" x2="24" y2="20" stroke="#a07840" stroke-width="1.5" stroke-linecap="round" />
                    <line x1="7" y1="30" x2="25" y2="30" stroke="#a07840" stroke-width="1.5" stroke-linecap="round" />
                    <line x1="7" y1="40" x2="25" y2="40" stroke="#a07840" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </div>

            <div class="loader-tagline">Multicuisine Restaurant</div>

            <div class="dot-trail">
                <span></span>
                <span></span>
                <span></span>
            </div>

        </div>
    </div>
    <!-- ===== PRELOADER END ===== -->

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar navbar-theme-light navbar-light">
        <div class="container-fluid">

            <a class="navbar-brand" href="index.php">
                <img class="nav-logo" src="voyagelogo.jpeg" alt="voyage" />
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>
                      <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'menu.php') ? 'active' : ''; ?>" href="menu.php">Menu</a>
                    </li>

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarMenuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarMenuDropdown">
                            <li><a class="dropdown-item" href="#">Menu Classic</a></li>
                            <li><a class="dropdown-item" href="#">Menu Showcase</a></li>
                        </ul>
                    </li> -->

                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarReservationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Reservation
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarReservationDropdown">
                            <li><a class="dropdown-item" href="#">Gallery</a></li>
                            <li><a class="dropdown-item" href="#">Our Chefs</a></li>
                            <li><a class="dropdown-item" href="#">Testimonials</a></li>
                            <li><a class="dropdown-item" href="#">Blog</a></li>
                            <li><a class="dropdown-item" href="#">Blog Details</a></li>
                            <li><a class="dropdown-item" href="#">FAQ</a></li>
                            <li><a class="dropdown-item" href="#">Terms & Conditions</a></li>
                            <li><a class="dropdown-item" href="#">Privacy Policy</a></li>
                        </ul>
                    </li> -->
                
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'reservation.php') ? 'active' : ''; ?>" href="reservation.php">Reservation</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'blog.php') ? 'active' : ''; ?>" href="#">Blog</a>
                    </li> -->

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'gallery.php') ? 'active' : ''; ?>" href="gallery.php">Gallery</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
    <!-- ===== NAVBAR END ===== -->

  