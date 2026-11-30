<?php
require_once __DIR__ . '/config/app.php';
if (current_user()) redirect(BASE_URL . '/index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $record = $stmt->fetch();
    if ($record && $record['status'] === 'active' && password_verify($password, $record['password_hash'])) {
        session_regenerate_id(true);
        unset($record['password_hash'], $record['status']);
        $_SESSION['user'] = $record;
        redirect(BASE_URL . '/index.php');
    }
    $error = 'Email or password is incorrect, or this account is inactive.';
}
$page_title = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
<h1>Sign in</h1><p class="muted">Access your examination workspace.</p>
<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email address</label><input type="email" name="email" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn" type="submit">Sign in</button>
</form>
<p class="muted small">First time? Run <a href="<?= BASE_URL ?>/install.php">the one-time installer</a> to create the database and initial administrator.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
