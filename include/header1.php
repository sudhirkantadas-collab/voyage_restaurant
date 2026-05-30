<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- For SEO -->
    <!-- Primary SEO -->
    <title>Voyage</title>
    <meta name="description" content="Voyage is a modern resturant, cafés, bistros, and food businesses,banquet hall booking." />
    <meta name="robots" content="index, follow">
    <meta name="author" content="PrettyCodes" />

    <!-- Canonical (template placeholder) -->
    <!-- <link rel="canonical" href="https://www.DinePro.com/index.php" /> -->

    <!-- Open Graph (Social Sharing) -->
    <meta property="og:title" content="voyage" />
    <meta property="og:description" content="A clean resturant" />
    <meta property="og:image" content="voyagelogo.jpeg" />
    <meta property="og:type" content="website" />

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="voyagelogo.jpeg" />

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<body>

    <!-- Loader -->

    <div class="loader-wrapper">
        <div class="spinner"></div>
    </div>

    <!-- Loader End -->

    <!-- Navbar -->
<style>
    /* Default (Laptop / Desktop view) */
.nav-logo {
    max-height: 80px;
    border-radius: 50%;
}

/* Mobile view */
@media (max-width: 768px) {
    .nav-logo {
        max-height: 70px;
        border-radius: 50%;
    }
}
.nav-link {
    font-size: 16px;
    font-weight: 900;
    color: #f5f2f2;
    transition: color 0.3s ease;
}
</style>
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar navbar-theme-light navbar-light">
        <div class="container-fluid">

            <!-- Logo -->
            <a class="navbar-brand" href="index.html">
                <img class="nav-logo" src="voyagelogo.jpeg" alt="voyage" />
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav items -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    <!-- Home -->
                    <li class="nav-item ">
                        <a class="nav-link  active" href="index.php" id="navbarHome" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Home
                        </a>
                           

                        <!-- <ul class="dropdown-menu" aria-labelledby="navbarHome">
                            <li><a class="dropdown-item" href="index.html">Home Carousel</a></li>
                            <li><a class="dropdown-item" href="home-image.html">Home Image</a></li>
                            <li><a class="dropdown-item" href="index.php">Home Video</a></li>
                        </ul> -->
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>

                    <!-- Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarMenuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarMenuDropdown">
                            <li><a class="dropdown-item" href="#">Menu Classic</a></li>
                            <li><a class="dropdown-item" href="#">Menu Showcase</a></li>
                        </ul>
                    </li>

                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">Reservation</a>
                    </li> -->
                     <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarPagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Reservation
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarPagesDropdown">
                            <li><a class="dropdown-item" href="gallery.html">Gallery</a></li>
                            <li><a class="dropdown-item" href="our-chefs.html">Our Chefs</a></li>
                            <li><a class="dropdown-item" href="testimonials.html">Testimonials</a></li>
                            <li><a class="dropdown-item" href="blog.html">Blog</a></li>
                            <li><a class="dropdown-item" href="blog-details.html">Blog Details</a></li>
                            <li><a class="dropdown-item" href="faq.html">FAQ</a></li>
                            <li><a class="dropdown-item" href="terms-and-conditions.html">Terms & Conditions</a></li>
                            <li><a class="dropdown-item" href="privacy-policy.html">Privacy Policy</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Gallery</a>
                    </li>

                    <!-- Pages -->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarPagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Pages
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarPagesDropdown">
                            <li><a class="dropdown-item" href="gallery.html">Gallery</a></li>
                            <li><a class="dropdown-item" href="our-chefs.html">Our Chefs</a></li>
                            <li><a class="dropdown-item" href="testimonials.html">Testimonials</a></li>
                            <li><a class="dropdown-item" href="blog.html">Blog</a></li>
                            <li><a class="dropdown-item" href="blog-details.html">Blog Details</a></li>
                            <li><a class="dropdown-item" href="faq.html">FAQ</a></li>
                            <li><a class="dropdown-item" href="terms-and-conditions.html">Terms & Conditions</a></li>
                            <li><a class="dropdown-item" href="privacy-policy.html">Privacy Policy</a></li>
                        </ul>
                    </li> -->

                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>

                </ul>
            </div>
            <!-- Nav items end -->

        </div>
    </nav>

    <!-- Navbar End -->
 <!-- Spoon Preloader -->
<div class="loader-wrapper" id="loaderWrapper">
  <div class="loader-content">

    <!-- Logo -->
    <div class="loader-logo">
      <img src="voyagelogo.jpeg" alt="Voyage" />
    </div>

    <!-- Spoon + Fork -->
    <div class="spoon-wrap">
      <!-- Spoon SVG -->
      <svg width="40" height="100" viewBox="0 0 52 130" fill="none" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="26" cy="22" rx="20" ry="20" fill="#c9a84c"/>
        <ellipse cx="26" cy="22" rx="14" ry="14" fill="#e8c96a" opacity="0.3"/>
        <rect x="22.5" y="40" width="7" height="78" rx="3.5" fill="#c9a84c"/>
        <rect x="23.5" y="110" width="5" height="12" rx="2.5" fill="#a07840"/>
      </svg>
      <!-- Fork SVG -->
      <svg width="26" height="100" viewBox="0 0 32 130" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M8 10 C8 10, 4 30, 6 50 C8 65, 14 70, 14 80 L14 120 C14 123, 18 123, 18 120 L18 80 C18 70, 24 65, 26 50 C28 30, 24 10, 24 10" fill="#c9a84c"/>
        <line x1="8" y1="20" x2="24" y2="20" stroke="#a07840" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="7" y1="30" x2="25" y2="30" stroke="#a07840" stroke-width="1.5" stroke-linecap="round"/>
        <line x1="7" y1="40" x2="25" y2="40" stroke="#a07840" stroke-width="1.5" stroke-linecap="round"/>
      </svg>
    </div>

    <!-- Tagline -->
    <div class="loader-tagline">Multicuisine Restaurant</div>

    <!-- Dots -->
    <div class="dot-trail">
      <span></span>
      <span></span>
      <span></span>
    </div>

  </div>
</div>
<!-- Preloader End -->
<!-- Preloader End -->
 <style>
    /* ===== SPOON PRELOADER ===== */
/* ===== SPOON PRELOADER ===== */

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

/* Logo */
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

/* Spoon + Fork swing */
.spoon-wrap {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  animation: cutlerySwing 1.4s ease-in-out infinite;
  transform-origin: center top;
}

@keyframes cutlerySwing {
  0%   { transform: rotate(-25deg); }
  50%  { transform: rotate(25deg);  }
  100% { transform: rotate(-25deg); }
}

/* Tagline */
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

/* Dot trail */
.dot-trail {
  display: flex;
  gap: 8px;
}

.dot-trail span {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #c9a84c;
  animation: dotPulse 1.4s ease-in-out infinite;
}

.dot-trail span:nth-child(1) { animation-delay: 0s;   }
.dot-trail span:nth-child(2) { animation-delay: 0.2s; }
.dot-trail span:nth-child(3) { animation-delay: 0.4s; }

@keyframes dotPulse {
  0%, 100% {
    opacity: 0.2;
    transform: scale(0.8);
  }
  50% {
    opacity: 1;
    transform: scale(1.3);
  }
}

/* ===== END PRELOADER ===== */
 </style>

   <script>
  window.addEventListener('load', function () {
    var loader = document.getElementById('loaderWrapper');
    setTimeout(function () {
      loader.classList.add('hidden');
    }, 2600);
  });
</script>