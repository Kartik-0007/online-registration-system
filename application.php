<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Form</title><link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script defer src="assets/js/script.js"></script>
</head><body>
<header class="site-header"><div class="container header-inner"><a class="brand" href="index.php">Online<span>Register</span></a><a class="text-link" href="index.php">← Home</a></div></header>
<main class="container page-wrap">
  <div class="page-heading"><p class="eyebrow">REGISTRATION PORTAL</p><h1>Registration Form</h1><p>Fields marked <b>*</b> are required.</p></div>
  <div id="formMessage" class="notice" role="alert" aria-live="polite" hidden></div>
  <form id="RegistrationForm" action="process/submit.php" method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <section class="form-section"><div class="section-title"><span>01</span><div><h2>Personal information</h2><p>Tell us about yourself.</p></div></div>
      <div class="form-grid">
        <label class="field field-wide">Full name *<input name="full_name" required maxlength="120" autocomplete="name"></label>
        <label class="field">Date of birth *<input type="date" name="date_of_birth" required max="<?= date('Y-m-d') ?>"></label>
        <label class="field">Gender *<select name="gender" required><option value="">Select gender</option><option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option></select></label>
        <label class="field">Father's name<input name="father_name" maxlength="120"></label>
        <label class="field">Mother's name<input name="mother_name" maxlength="120"></label>
        <label class="field">Nationality<input name="nationality" value="Indian" maxlength="80"></label>
        <label class="field">Profile photograph (optional)<input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"><small>JPG, PNG or WEBP · Maximum 2 MB</small></label>
      </div>
    </section>
    <section class="form-section"><div class="section-title"><span>02</span><div><h2>Contact information</h2><p>How can we reach you?</p></div></div>
      <div class="form-grid">
        <label class="field">Email address *<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
        <label class="field">Mobile number *<input name="phone" required inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="10-digit Indian mobile number"></label>
        <label class="field">Alternate mobile<input name="alternate_phone" inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10"></label>
        <label class="field field-wide">Address *<textarea name="address" required rows="2" maxlength="500"></textarea></label>
        <label class="field">City *<input name="city" required maxlength="100"></label>
        <label class="field">State *<input name="state" required maxlength="100"></label>
        <label class="field">PIN code *<input name="pin_code" required inputmode="numeric" pattern="[0-9]{6}" maxlength="6"></label>
      </div>
    </section>
    <section class="form-section"><div class="section-title"><span>03</span><div><h2>Educational information</h2><p>Your latest or relevant qualification.</p></div></div>
      <div class="form-grid">
        <label class="field">Qualification *<select name="qualification" required><option value="">Select qualification</option><option>SSLC / 10th</option><option>PUC / 12th</option><option>Diploma</option><option>Undergraduate</option><option>Postgraduate</option><option>Other</option></select></label>
        <label class="field">Institution / college *<input name="institution" required maxlength="180"></label>
        <label class="field">University / board<input name="university" maxlength="180"></label>
        <label class="field">Course / branch<input name="course" maxlength="120"></label>
        <label class="field">Year of passing<input type="number" name="passing_year" min="1950" max="<?= (int)date('Y') + 8 ?>"></label>
        <label class="field">Percentage / CGPA<input type="number" name="score" min="0" max="100" step="0.01" placeholder="Enter percentage (0–100)"></label>
      </div>
    </section>
    <section class="form-section"><div class="section-title"><span>04</span><div><h2>Additional information</h2><p>Help us understand your application.</p></div></div>
      <div class="form-grid">
        <label class="field">Application category *<select name="category" required><option value="">Select category</option><option>General</option><option>Student</option><option>Professional</option><option>Other</option></select></label>
        <label class="field">Purpose of registration *<input name="purpose" required maxlength="200"></label>
        <label class="field field-wide">Skills / interests<textarea name="skills" rows="2" maxlength="1000"></textarea></label>
        <label class="field field-wide">Additional comments<textarea name="comments" rows="3" maxlength="2000"></textarea></label>
      </div>
    </section>
    <section class="declaration">
      <label class="check-row"><input type="checkbox" name="declaration" value="1" required><span>I hereby declare that the information provided above is true and correct to the best of my knowledge. *</span></label>
    </section>
    <div class="form-actions"><button type="reset" class="button button-light">Reset form</button><button type="submit" class="button button-primary" id="submitButton">Submit Application <span aria-hidden="true">→</span></button></div>
    <p class="privacy-note">Your details are used only for this registration demonstration. Configure an appropriate privacy notice before collecting real personal data.</p>
  </form>
</main>
<footer class="site-footer"><div class="container">Online Registration Demo</div></footer>
</body></html>
