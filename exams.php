<?php
require_once __DIR__ . '/../config/app.php';
require_role(['super_admin','regional_admin','institution_admin','examiner']);
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $title=trim($_POST['title']??''); $desc=trim($_POST['description']??'');
 $duration=max(1,min(600,(int)($_POST['duration_minutes']??60)));
 $status=current_user()['role']==='examiner'?'draft':($_POST['status']??'draft');
 if(!in_array($status,['draft','published','closed'],true)) $status='draft';
 if($title===''){flash('danger','Exam title is required.');}
 else {
  $stmt=$pdo->prepare("INSERT INTO exams(title,description,duration_minutes,status,created_by) VALUES(?,?,?,?,?)");
  $stmt->execute([$title,$desc,$duration,$status,current_user()['id']]);
  flash('success','Examination created. Add questions from Question Bank.');
 }
 redirect(BASE_URL.'/admin/exams.php');
}
$exams=$pdo->query("SELECT e.*,u.full_name creator,(SELECT COUNT(*) FROM questions q WHERE q.exam_id=e.id) question_count FROM exams e JOIN users u ON u.id=e.created_by ORDER BY e.id DESC")->fetchAll();
$page_title='Examinations'; require __DIR__.'/../includes/header.php';
?>
<h1>Examinations</h1><p class="muted">Create an exam. Add questions before publishing it to students.</p>
<div class="panel"><h2>New examination</h2><form method="post" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div><label>Examination title</label><input name="title" required maxlength="180"></div>
<div><label>Duration (minutes)</label><input type="number" name="duration_minutes" min="1" max="600" value="60" required></div>
<div class="full"><label>Description</label><textarea name="description" rows="3"></textarea></div>
<?php if(current_user()['role']!=='examiner'): ?><div><label>Status</label><select name="status"><option value="draft">Draft</option><option value="published">Published</option><option value="closed">Closed</option></select></div><?php endif; ?>
<div class="full"><button class="btn">Create examination</button></div>
</form></div>
<div class="panel"><h2>Examination list</h2><div class="table-wrap"><table><tr><th>Title</th><th>Duration</th><th>Questions</th><th>Status</th><th>Created by</th></tr>
<?php foreach($exams as $x): ?><tr><td><?= e($x['title']) ?></td><td><?= (int)$x['duration_minutes'] ?> min</td><td><?= (int)$x['question_count'] ?></td><td><span class="status"><?= e($x['status']) ?></span></td><td><?= e($x['creator']) ?></td></tr><?php endforeach; ?>
</table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
