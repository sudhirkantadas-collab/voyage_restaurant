<?php
include "connection.php";
include 'include/header.php';

$form_success = false;
$form_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
  $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
  $phone   = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
  $message = mysqli_real_escape_string($conn, trim($_POST['message']));

  if (empty($name) || empty($email) || empty($message)) {
    $form_error = "Please fill in all required fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $form_error = "Please enter a valid email address.";
  } else {
    $sql = "INSERT INTO `contact_messages` (name, email, phone, message, submitted_at)
                VALUES ('$name', '$email', '$phone', '$message', NOW())";

    if (mysqli_query($conn, $sql)) {
      $form_success = true;
    } else {
      $form_error = "Something went wrong. Please try again.";
    }
  }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  *,
  *::before,
  *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  :root {
    --gold: #b8892a;
    --gold-light: #d4a843;
    --gold-bg: #fdf6e9;
    --cream: #faf7f2;
    --white: #ffffff;
    --dark: #1a1408;
    --text: #060605;
    --muted: #8a7a5a;
    --border: rgba(184, 137, 42, 0.18);
  }

  body {
    background: var(--cream);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-weight: 300;
  }

  /* ── HERO ── */
  .contact-hero {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 64px 20px 52px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .contact-hero::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 320px;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
  }

  .contact-hero .eyebrow {
    font-size: 10px;
    letter-spacing: 5px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 14px;
  }

  .contact-hero h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(46px, 7vw, 76px);
    font-weight: 600;
    color: var(--dark);
    line-height: 1.05;
  }

  .contact-hero h1 em {
    font-style: italic;
    color: var(--gold);
  }

  .ch-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-top: 22px;
  }

  .ch-divider span {
    width: 48px;
    height: 1px;
    background: var(--gold-light);
    opacity: 0.6;
  }

  .ch-divider i {
    color: var(--gold-light);
    font-size: 9px;
  }

  /* ── BODY GRID ── */
  .contact-body {
    max-width: 1080px;
    margin: 0 auto;
    padding: 80px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: start;
  }

  @media (max-width: 768px) {
    .contact-body {
      grid-template-columns: 1fr;
      gap: 48px;
    }
  }

  /* ── LEFT INFO ── */
  .contact-info h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 400;
    font-style: italic;
    color: var(--text);
    line-height: 1.65;
    margin-bottom: 38px;
    padding-bottom: 28px;
    border-bottom: 1px solid var(--border);
  }

  .info-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px 0;
    border-bottom: 1px solid var(--border);
  }

  .info-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid rgba(184, 137, 42, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--gold);
    font-size: 16px;
    background: var(--gold-bg);
  }

  .info-content .label {
    font-size: 9px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 5px;
  }

  .info-content .value {
    font-size: 14.5px;
    color: var(--text);
    line-height: 1.75;
  }

  .info-content .value a {
    color: var(--text);
    text-decoration: none;
  }

  .info-content .value a:hover {
    color: var(--gold);
  }

  .social-row {
    display: flex;
    gap: 8px;
    margin-top: 7px;
    flex-wrap: wrap;
  }

  .social-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(184, 137, 42, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--muted);
    font-size: 14px;
    text-decoration: none;
    transition: all 0.25s;
    background: var(--white);
  }

  .social-btn:hover {
    background: var(--gold);
    color: var(--white);
    border-color: var(--gold);
  }

  /* ── FORM CARD ── */
  .contact-form-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 44px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 40px rgba(184, 137, 42, 0.08);
  }

  .contact-form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
  }

  .form-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 30px;
  }

  .cf-group {
    margin-bottom: 20px;
  }

  .cf-group label {
    display: block;
    font-size: 9px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 8px;
  }

  .cf-group input,
  .cf-group textarea {
    width: 100%;
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 3px;
    padding: 13px 15px;
    color: var(--dark);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 300;
    outline: none;
    transition: border-color 0.25s, background 0.25s;
  }

  .cf-group input::placeholder,
  .cf-group textarea::placeholder {
    color: var(--muted);
    opacity: 0.7;
  }

  .cf-group input:focus,
  .cf-group textarea:focus {
    border-color: var(--gold-light);
    background: var(--white);
  }

  .cf-group textarea {
    resize: none;
    height: 118px;
  }

  .cf-submit {
    width: 100%;
    padding: 15px;
    background: var(--dark);
    border: none;
    border-radius: 3px;
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--white);
    cursor: pointer;
    transition: background 0.25s, transform 0.2s;
  }

  .cf-submit:hover {
    background: var(--gold);
    transform: translateY(-1px);
  }

  /* ── MAP ── */
  .contact-map-section {
    border-top: 1px solid var(--border);
    background: var(--white);
  }

  .map-eyebrow {
    text-align: center;
    padding: 28px 20px 0;
    font-size: 10px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
  }

  .contact-map-section iframe {
    display: block;
    width: 100%;
    height: 440px;
    border: none;
    margin-top: 20px;
    filter: sepia(0.12) saturate(0.9);
  }

  /* ── ANIMATIONS ── */
  @keyframes fadeUp {
    from {
      opacity: 0;
      transform: translateY(22px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .contact-hero {
    animation: fadeUp 0.5s ease both;
  }

  .contact-info {
    animation: fadeUp 0.5s ease 0.1s both;
  }

  .contact-form-card {
    animation: fadeUp 0.5s ease 0.2s both;
  }
</style>

<!-- SweetAlert Trigger -->
<?php if ($form_success): ?>
  <script>
    window.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        icon: 'success',
        title: 'Message Sent!',
        html: 'Thank you for reaching out.<br>We will get back to you shortly.',
        confirmButtonText: 'OK',
        confirmButtonColor: '#b8892a',
        timer: 5000,
        timerProgressBar: true,
      });
    });
  </script>
<?php endif; ?>

<?php if (!empty($form_error)): ?>
  <script>
    window.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        icon: 'error',
        title: 'Oops!',
        text: '<?= addslashes($form_error) ?>',
        confirmButtonText: 'Try Again',
        confirmButtonColor: '#dc3545',
      });
    });
  </script>
<?php endif; ?>

<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<div class="contact-hero">
  <!-- <div class="eyebrow">Our Chefs Restaurant</div> -->
  <h1>Contact <em>Us</em></h1>
  <div class="ch-divider">
    <span></span>
    <i class="bi bi-star-fill"></i>
    <span></span>
  </div>
</div>

<!-- ══════════════════════════════════════
     CONTACT BODY
══════════════════════════════════════ -->
<section style="background: var(--cream);">
  <div class="contact-body">

    <!-- LEFT — Info -->
    <div class="contact-info">
      <h4>We love hearing from our guests. Whether it's a special celebration or a quick inquiry, Our Chefs is here to help.</h4>

      <!-- Phone -->
      <div class="info-item">
        <div class="info-icon"><i class="bi bi-telephone"></i></div>
        <div class="info-content">
          <div class="label">Phone</div>
          <div class="value">
            <a href="tel:9337593090">+91 93375 93090</a><br>
            <a href="tel:7735955915">+91 77359 55915</a>
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="info-item">
        <div class="info-icon"><i class="bi bi-envelope"></i></div>
        <div class="info-content">
          <div class="label">Email</div>
          <div class="value">
            <a href="mailto:info@dinepro.com">info@dinepro.com</a>
          </div>
        </div>
      </div>

      <!-- Address -->
      <div class="info-item">
        <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
        <div class="info-content">
          <div class="label">Address</div>
          <div class="value">
            Above SBI Bank, Paika Sahi<br>
            Gopalpur, Cuttack, Odisha &ndash; 753002
          </div>
        </div>
      </div>

      <!-- Social -->
      <div class="info-item">
        <div class="info-icon"><i class="bi bi-share"></i></div>
        <div class="info-content">
          <div class="label">Follow Us</div>
          <div class="social-row">
            <a href="https://www.facebook.com/profile.php?id=61572021385840" class="social-btn"><i class="bi bi-facebook"></i></a>
            <a href="https://www.instagram.com/voyage_multicuisine_restaurant/" class="social-btn"><i class="bi bi-instagram"></i></a>
            <!-- <a href="#" class="social-btn"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="social-btn"><i class="bi bi-linkedin"></i></a> -->
            <a href="https://www.youtube.com/@VoyageMulticuisineRestaurant" class="social-btn"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT — Form -->
    <div class="contact-form-card">
      <div class="form-title">Send a Message</div>
      <form action="" method="POST">

        <div class="cf-group">
          <label for="cf-name">Your Name <span style="color:red">*</span></label>
          <input type="text" id="cf-name" name="name"
            placeholder="e.g. Rahul Sharma"
            value="<?= isset($_POST['name']) && !$form_success ? htmlspecialchars($_POST['name']) : '' ?>"
            required>
        </div>

        <div class="cf-group">
          <label for="cf-email">Email Address <span style="color:red">*</span></label>
          <input type="email" id="cf-email" name="email"
            placeholder="you@example.com"
            value="<?= isset($_POST['email']) && !$form_success ? htmlspecialchars($_POST['email']) : '' ?>"
            required>
        </div>

        <div class="cf-group">
          <label for="cf-phone">Phone Number</label>
          <input type="tel" id="cf-phone" name="phone"
            placeholder="+91 00000 00000"
            value="<?= isset($_POST['phone']) && !$form_success ? htmlspecialchars($_POST['phone']) : '' ?>">
        </div>

        <div class="cf-group">
          <label for="cf-msg">Your Message <span style="color:red">*</span></label>
          <textarea id="cf-msg" name="message"
            placeholder="Tell us about your reservation or inquiry..."
            required><?= isset($_POST['message']) && !$form_success ? htmlspecialchars($_POST['message']) : '' ?></textarea>
        </div>

        <button type="submit" class="cf-submit">
          <i class="bi bi-send me-2"></i> Send Message
        </button>

      </form>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════
     MAP
══════════════════════════════════════ -->
<div class="contact-map-section">
  <div class="map-eyebrow">Find Us Here</div>
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3742.36!2d85.8777!3d20.4512!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjDCsDI3JzA0LjMiTiA4NcKwNTInMzkuNyJF!5e0!3m2!1sen!2sin!4v1234567890"
    width="100%" height="440" frameborder="0"
    style="border:0;" allowfullscreen="" loading="lazy">
  </iframe>
</div>

<?php include 'include/footer.php'; ?>