<?php
require_once __DIR__ . '/../config/app.php';
require_role(['super_admin','regional_admin','institution_admin']);
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $allowed = ['regional_admin','institution_admin','examiner','student'];
    if (current_user()['role'] !== 'super_admin') $allowed = ['examiner','student'];
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10 || !in_array($role,$allowed,true)) {
        flash('danger','Check the form. Password must be at least 10 characters.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users(full_name,email,password_hash,role,status) VALUES(?,?,?,?, 'active')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            flash('success','User account created.');
        } catch (PDOException $e) { flash('danger','Could not create user. The email may already exist.'); }
    }
    redirect(BASE_URL.'/admin/users.php');
}
$users = $pdo->query("SELECT id,full_name,email,role,status,created_at FROM users ORDER BY id DESC LIMIT 200")->fetchAll();
$page_title='User management';
require __DIR__.'/../includes/header.php';
?>
<h1>User management</h1><p class="muted">Create accounts. Give each person only the role they need.</p>
<div class="panel"><h2>Create user</h2><form method="post" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div><label>Full name</label><input name="full_name" required maxlength="150"></div>
<div><label>Email</label><input type="email" name="email" required></div>
<div><label>Temporary password (10+ characters)</label><input type="password" name="password" minlength="10" required></div>
<div><label>Role</label><select name="role"><?php $roles=current_user()['role']==='super_admin'?['regional_admin','institution_admin','examiner','student']:['examiner','student']; foreach($roles as $r): ?><option value="<?= e($r) ?>"><?= e(ucwords(str_replace('_',' ',$r))) ?></option><?php endforeach; ?></select></div>
<div class="full"><button class="btn">Create account</button></div>
</form></div>
<div class="panel"><h2>Registered users</h2><div class="table-wrap"><table><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>
<?php foreach($users as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['status']) ?></td></tr><?php endforeach; ?>
</table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
