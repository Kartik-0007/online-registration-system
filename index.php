<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Online Registration</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script defer src="assets/js/script.js"></script>
</head>
<body>
<header class="site-header"><div class="container header-inner">
  <a class="brand" href="index.php">Online<span>Register</span></a>
  <span class="header-note">Simple • Secure • Paperless</span>
</div></header>
<main class="container">
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow">ONLINE REGISTRATION PORTAL</p>
      <h1>Your registration, made simple.</h1>
      <p>Complete the form with accurate details. After successful submission, you can review and print your formatted application.</p>
      <a class="button button-primary" href="application.php">Start Registration <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-card"><div class="hero-icon">✓</div><h2>Before you begin</h2><ul><li>Keep your education details ready.</li><li>Use an active email and mobile number.</li><li>Optional photo: JPG, PNG or WEBP, up to 2 MB.</li><li>Review your details before submitting.</li></ul></div>
  </section>
  <section class="feature-grid">
    <article><span>01</span><h3>Fill in your details</h3><p>Enter personal, contact and educational information.</p></article>
    <article><span>02</span><h3>Submit securely</h3><p>Your application is validated and saved by the server.</p></article>
    <article><span>03</span><h3>Print your copy</h3><p>View the formatted application and print it on A4 paper.</p></article>
  </section>
</main>
<footer class="site-footer"><div class="container">Online Registration Demo · Configure your organization details before publishing.</div></footer>
</body></html>
