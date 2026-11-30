<?php
require_once __DIR__ . '/../config/app.php'; require_role(['student']);
$pdo=db();$student=current_user()['id'];$examId=(int)($_GET['id']??$_POST['exam_id']??0);
$ex=$pdo->prepare("SELECT * FROM exams WHERE id=? AND status='published'");$ex->execute([$examId]);$exam=$ex->fetch();
if(!$exam){http_response_code(404);exit('Examination not found or not published.');}
$attemptQ=$pdo->prepare("SELECT * FROM exam_attempts WHERE exam_id=? AND student_id=?");$attemptQ->execute([$examId,$student]);$attempt=$attemptQ->fetch();
if($attempt && $attempt['status']!=='in_progress') exit('You have already submitted this examination.');
if(!$attempt){
 $pdo->prepare("INSERT INTO exam_attempts(exam_id,student_id,started_at) VALUES(?,?,NOW())")->execute([$examId,$student]);
 $attemptId=(int)$pdo->lastInsertId();
}else{$attemptId=(int)$attempt['id'];}
$questionsQ=$pdo->prepare("SELECT id,question_text,option_a,option_b,option_c,option_d,marks FROM questions WHERE exam_id=? ORDER BY id");$questionsQ->execute([$examId]);$questions=$questionsQ->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit_exam'])){
 verify_csrf();$answers=$_POST['answers']??[];$score=0;
 $pdo->beginTransaction();
 try{
  foreach($questions as $q){
   $selected=$answers[$q['id']]??null;
   if(!in_array($selected,['A','B','C','D'],true))$selected=null;
   $correctQ=$pdo->prepare("SELECT correct_option,marks FROM questions WHERE id=? AND exam_id=?");$correctQ->execute([$q['id'],$examId]);$key=$correctQ->fetch();
   $isCorrect=($selected!==null && $selected===$key['correct_option'])?1:0;
   $awarded=$isCorrect?(float)$key['marks']:0;$score+=$awarded;
   $ins=$pdo->prepare("INSERT INTO student_answers(attempt_id,question_id,selected_option,is_correct,awarded_marks) VALUES(?,?,?,?,?)");
   $ins->execute([$attemptId,$q['id'],$selected,$isCorrect,$awarded]);
  }
  $pdo->prepare("UPDATE exam_attempts SET score=?,submitted_at=NOW(),status='graded' WHERE id=? AND student_id=?")->execute([$score,$attemptId,$student]);
  $pdo->commit();redirect(BASE_URL.'/student/results.php');
 }catch(Throwable $e){$pdo->rollBack();throw $e;}
}
$page_title='Take examination';require __DIR__.'/../includes/header.php';
?>
<h1><?= e($exam['title']) ?></h1><div class="alert warning">You have <?= (int)$exam['duration_minutes'] ?> minutes. Submit when finished. Do not refresh or close the browser during the exam.</div>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="exam_id" value="<?= $examId ?>">
<?php foreach($questions as $i=>$q): ?><div class="panel question"><h3><?= $i+1 ?>. <?= e($q['question_text']) ?> <small>(<?= e((string)$q['marks']) ?> marks)</small></h3>
<?php foreach(['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'] as $letter=>$field): ?><label class="choice"><input type="radio" name="answers[<?= (int)$q['id'] ?>]" value="<?= $letter ?>"> <strong><?= $letter ?>.</strong> <?= e($q[$field]) ?></label><?php endforeach; ?></div><?php endforeach; ?>
<button class="btn danger-btn" type="submit" name="submit_exam" value="1" onclick="return confirm('Submit your answers now? You cannot attempt this exam again.');">Submit examination</button></form>
<?php require __DIR__.'/../includes/footer.php'; ?>
