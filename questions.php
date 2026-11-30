<?php
require_once __DIR__ . '/../config/app.php';
require_role(['super_admin','regional_admin','institution_admin','examiner']);
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $exam=(int)($_POST['exam_id']??0); $q=trim($_POST['question_text']??'');
 $opts=[trim($_POST['option_a']??''),trim($_POST['option_b']??''),trim($_POST['option_c']??''),trim($_POST['option_d']??'')];
 $correct=$_POST['correct_option']??'A'; $marks=max(0.25,min(100,(float)($_POST['marks']??1)));
 $check=$pdo->prepare("SELECT id FROM exams WHERE id=?");$check->execute([$exam]);
 if(!$check->fetch()||$q===''||in_array('', $opts, true)||!in_array($correct,['A','B','C','D'],true)){flash('danger','Complete every question field.');}
 else {$st=$pdo->prepare("INSERT INTO questions(exam_id,question_text,option_a,option_b,option_c,option_d,correct_option,marks) VALUES(?,?,?,?,?,?,?,?)");$st->execute([$exam,$q,...$opts,$correct,$marks]);flash('success','Question added.');}
 redirect(BASE_URL.'/admin/questions.php');
}
$exams=$pdo->query("SELECT id,title,status FROM exams ORDER BY id DESC")->fetchAll();
$questions=$pdo->query("SELECT q.*,e.title exam_title FROM questions q JOIN exams e ON e.id=q.exam_id ORDER BY q.id DESC LIMIT 100")->fetchAll();
$page_title='Question bank';require __DIR__.'/../includes/header.php';
?>
<h1>Question bank</h1><div class="panel"><h2>Add multiple-choice question</h2>
<?php if(!$exams): ?><p>Create an examination first.</p><?php else: ?>
<form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="full"><label>Examination</label><select name="exam_id" required><?php foreach($exams as $x): ?><option value="<?= (int)$x['id'] ?>"><?= e($x['title']) ?> (<?= e($x['status']) ?>)</option><?php endforeach; ?></select></div>
<div class="full"><label>Question</label><textarea name="question_text" required rows="3"></textarea></div>
<div><label>Option A</label><input name="option_a" required></div><div><label>Option B</label><input name="option_b" required></div>
<div><label>Option C</label><input name="option_c" required></div><div><label>Option D</label><input name="option_d" required></div>
<div><label>Correct option</label><select name="correct_option"><option>A</option><option>B</option><option>C</option><option>D</option></select></div>
<div><label>Marks</label><input type="number" step="0.25" min="0.25" name="marks" value="1"></div>
<div class="full"><button class="btn">Save question</button></div></form><?php endif; ?></div>
<div class="panel"><h2>Recent questions</h2><div class="table-wrap"><table><tr><th>Exam</th><th>Question</th><th>Marks</th></tr><?php foreach($questions as $q): ?><tr><td><?= e($q['exam_title']) ?></td><td><?= e($q['question_text']) ?></td><td><?= e((string)$q['marks']) ?></td></tr><?php endforeach; ?></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
