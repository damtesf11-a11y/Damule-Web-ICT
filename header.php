<?php
$user = current_user();
$notice = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/index.php">National<span>Exam</span></a>
  <nav>
    <?php if ($user): ?>
      <a href="<?= BASE_URL ?>/index.php">Dashboard</a>
      <?php if (in_array($user['role'], ['super_admin','regional_admin','institution_admin'], true)): ?>
        <a href="<?= BASE_URL ?>/admin/users.php">Users</a>
        <a href="<?= BASE_URL ?>/admin/exams.php">Exams</a>
        <a href="<?= BASE_URL ?>/admin/questions.php">Questions</a>
      <?php endif; ?>
      <?php if ($user['role'] === 'student'): ?><a href="<?= BASE_URL ?>/student/exams.php">My Exams</a><?php endif; ?>
      <a href="<?= BASE_URL ?>/logout.php">Sign out</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/login.php">Sign in</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($notice): ?><div class="alert <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endif; ?>
