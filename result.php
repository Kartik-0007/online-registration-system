<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
function e(?string $value): string { return htmlspecialchars($value ?? '—', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$id = trim((string)($_GET['id'] ?? ''));
if ($id === '') { http_response_code(400); exit('Application ID is required.'); }
$stmt = $pdo->prepare('SELECT * FROM applications WHERE application_id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$app = $stmt->fetch();
if (!$app) { http_response_code(404); exit('Application not found.'); }
$sections = [
 'Personal information' => ['Full name'=>'full_name','Date of birth'=>'date_of_birth','Gender'=>'gender',"Father's name"=>'father_name',"Mother's name"=>'mother_name','Nationality'=>'nationality'],
 'Contact information' => ['Email address'=>'email','Mobile number'=>'phone','Alternate mobile'=>'alternate_phone','Address'=>'address','City'=>'city','State'=>'state','PIN code'=>'pin_code'],
 'Educational information' => ['Qualification'=>'qualification','Institution / college'=>'institution','University / board'=>'university','Course / branch'=>'course','Year of passing'=>'passing_year','Percentage'=>'score'],
 'Additional information' => ['Application category'=>'category','Purpose'=>'purpose','Skills / interests'=>'skills','Additional comments'=>'comments']
];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Application <?= e($app['application_id']) ?></title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="assets/css/print.css"></head><body class="result-body">
<header class="site-header no-print"><div class="container header-inner"><a class="brand" href="index.php">Online<span>Register</span></a><a class="text-link" href="index.php">Home</a></div></header>
<main class="container result-wrap">
  <div class="result-actions no-print"><a class="button button-light" href="application.php">New application</a><button class="button button-primary" onclick="window.print()">Print Application</button></div>
  <article class="application-paper" id="printArea">
    <div class="paper-top"><div class="logo-placeholder">LOGO</div><div class="org-heading"><p class="eyebrow">ORGANIZATION / INSTITUTION NAME</p><h1>ONLINE APPLICATION / REGISTRATION FORM</h1><p>Application acknowledgement copy</p></div></div>
    <div class="application-meta"><div><strong>Application ID</strong><span><?= e($app['application_id']) ?></span></div><div><strong>Submitted on</strong><span><?= e(date('d M Y, h:i A', strtotime($app['created_at']))) ?></span></div></div>
    <?php if ($app['photo_path']): ?><div class="photo-wrap"><img src="<?= e($app['photo_path']) ?>" alt="Applicant photograph"></div><?php endif; ?>
    <?php foreach ($sections as $heading => $fields): ?>
      <section class="paper-section"><h2><?= e($heading) ?></h2><div class="paper-grid">
        <?php foreach ($fields as $label => $column): ?><div class="paper-field"><span><?= e($label) ?></span><strong><?= nl2br(e((string)($app[$column] ?? '—'))) ?></strong></div><?php endforeach; ?>
      </div></section>
    <?php endforeach; ?>
    <section class="paper-section"><h2>Declaration</h2><p class="declaration-copy">I hereby declare that the information provided above is true and correct to the best of my knowledge.</p><div class="signature-row"><div><span>Applicant signature</span><div class="signature-line"></div></div><div><span>Date</span><div class="signature-line"></div></div></div></section>
    <p class="paper-footnote">This is a computer-generated application acknowledgement.</p>
  </article>
</main><footer class="site-footer no-print"><div class="container">Keep this application copy for your records.</div></footer></body></html>
