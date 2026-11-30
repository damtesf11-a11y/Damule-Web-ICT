<?php
require_once __DIR__ . '/../config/app.php'; require_role(['student']);
$st=db()->query("SELECT e.id,e.title,e.description,e.duration_minutes,COUNT(q.id) question_count FROM exams e JOIN questions q ON q.exam_id=e.id WHERE e.status='published' GROUP BY e.id ORDER BY e.id DESC");
$exams=$st->fetchAll();
$done=db()->prepare("SELECT exam_id FROM exam_attempts WHERE student_id=?");$done->execute([current_user()['id']]);$completed=array_column($done->fetchAll(),'exam_id');
$page_title='Available exams';require __DIR__.'/../includes/header.php';
?>
<h1>Available examinations</h1><div class="grid">
<?php foreach($exams as $exam): ?><div class="tile"><h3><?= e($exam['title']) ?></h3><p><?= e($exam['description']) ?></p><p><?= (int)$exam['duration_minutes'] ?> minutes · <?= (int)$exam['question_count'] ?> questions</p>
<?php if(in_array($exam['id'],$completed)): ?><span class="status">Attempt already submitted</span><?php else: ?><a class="btn" href="<?= BASE_URL ?>/student/take_exam.php?id=<?= (int)$exam['id'] ?>">Start examination</a><?php endif; ?></div><?php endforeach; ?>
<?php if(!$exams): ?><div class="panel">There are no published examinations with questions right now.</div><?php endif; ?>
</div><?php require __DIR__.'/../includes/footer.php'; ?>
