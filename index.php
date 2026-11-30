<?php
require_once __DIR__ . '/config/app.php';
if (!current_user()) redirect(BASE_URL . '/login.php');
$user = current_user();
$page_title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div><p class="eyebrow">NATIONAL ASSESSMENT PLATFORM</p><h1>Welcome, <?= e($user['full_name']) ?></h1>
  <p>Manage examinations, learning institutions, candidates and results from one secure workspace.</p></div>
  <div class="hero-mark">NE</div>
</section>
<div class="grid">
<?php if (in_array($user['role'], ['super_admin','regional_admin','institution_admin'], true)): ?>
  <a class="tile" href="<?= BASE_URL ?>/admin/users.php"><span class="tile-icon">♙</span><h3>User Management</h3><p>Create and manage staff and student accounts.</p></a>
  <a class="tile" href="<?= BASE_URL ?>/admin/exams.php"><span class="tile-icon">▤</span><h3>Examinations</h3><p>Create, publish and close online examinations.</p></a>
  <a class="tile" href="<?= BASE_URL ?>/admin/questions.php"><span class="tile-icon">?</span><h3>Question Bank</h3><p>Prepare and maintain multiple-choice questions.</p></a>
<?php endif; ?>
<?php if ($user['role'] === 'student'): ?>
  <a class="tile" href="<?= BASE_URL ?>/student/exams.php"><span class="tile-icon">✎</span><h3>Available Exams</h3><p>View published examinations and begin an attempt.</p></a>
  <a class="tile" href="<?= BASE_URL ?>/student/results.php"><span class="tile-icon">✓</span><h3>My Results</h3><p>Review results released by your institution.</p></a>
<?php endif; ?>
<?php if ($user['role'] === 'examiner'): ?>
  <a class="tile" href="<?= BASE_URL ?>/admin/questions.php"><span class="tile-icon">?</span><h3>Question Bank</h3><p>Add and maintain examination questions.</p></a>
  <a class="tile" href="<?= BASE_URL ?>/admin/exams.php"><span class="tile-icon">▤</span><h3>Examinations</h3><p>Review examinations assigned to your role.</p></a>
<?php endif; ?>
</div>
<section class="panel"><h2>Account information</h2><p><strong>Name:</strong> <?= e($user['full_name']) ?></p><p><strong>Email:</strong> <?= e($user['email']) ?></p><p><strong>Role:</strong> <?= e(str_replace('_',' ',ucfirst($user['role']))) ?></p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
