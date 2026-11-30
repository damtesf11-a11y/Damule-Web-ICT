<?php
require_once __DIR__ . '/../config/app.php';require_role(['student']);
$st=db()->prepare("SELECT a.score,a.submitted_at,e.title,e.id,(SELECT COALESCE(SUM(q.marks),0) FROM questions q WHERE q.exam_id=e.id) total_marks FROM exam_attempts a JOIN exams e ON e.id=a.exam_id WHERE a.student_id=? AND a.status IN ('submitted','graded') ORDER BY a.submitted_at DESC");
$st->execute([current_user()['id']]);$rows=$st->fetchAll();
$page_title='My results';require __DIR__.'/../includes/header.php';
?>
<h1>My examination results</h1><div class="panel"><div class="table-wrap"><table><tr><th>Examination</th><th>Score</th><th>Total marks</th><th>Submitted</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= e((string)$r['score']) ?></td><td><?= e((string)$r['total_marks']) ?></td><td><?= e($r['submitted_at']) ?></td></tr><?php endforeach; ?>
</table></div><?php if(!$rows): ?><p>No results are available yet.</p><?php endif; ?></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
