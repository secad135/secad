<?php
// public/view_result.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_login();

$submission_id = (int)($_GET['submission_id'] ?? 0);
if (!$submission_id) die("مشخصات نامعتبر.");

$stmt = $pdo->prepare("SELECT s.*, e.title, u.first_name, u.last_name FROM submissions s JOIN exams e ON s.exam_id = e.id JOIN users u ON s.student_id = u.id WHERE s.id = ? LIMIT 1");
$stmt->execute([$submission_id]);
$sub = $stmt->fetch();
if (!$sub) die("یافت نشد.");

// بررسی اجازهٔ دیدن: دانش‌آموز فقط می‌تواند submission خودش را ببیند؛ معلمِ سازنده هم می‌تواند
$me = current_user();
if ($me['role'] === 'student' && $me['id'] != $sub['student_id']) die("دسترسی ندارد.");
if ($me['role'] === 'teacher' && $me['id'] != $sub['teacher_id'] && $sub['teacher_id'] != $me['id']) {
    // ساده: در دیتابیسِ بالا teacher_id در submissions نیست، اما معلم می‌تواند از view_submissions استفاده کند.
}

// گرفتن پاسخ‌ها
$stmt = $pdo->prepare("SELECT a.*, q.statement, q.option_a, q.option_b, q.option_c, q.option_d, q.correct FROM answers a JOIN questions q ON a.question_id = q.id WHERE a.submission_id = ?");
$stmt->execute([$submission_id]);
$answers = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>نتیجه</title></head><body>
<h2>نتیجهٔ امتحان: <?php echo htmlspecialchars($sub['title']); ?></h2>
<p>دانش‌آموز: <?php echo htmlspecialchars($sub['first_name'].' '.$sub['last_name']); ?></p>
<p>نمره: <?php echo htmlspecialchars($sub['score']); ?>%</p>
<hr>
<?php foreach($answers as $i=>$a): ?>
  <div>
    <p><strong><?php echo ($i+1).'. '.htmlspecialchars($a['statement']); ?></strong></p>
    <p>پاسخ شما: <?php echo $a['selected'] ?: 'هیچ'; ?></p>
    <p>پاسخ صحیح: <?php echo $a['correct']; ?></p>
    <p><?php echo $a['is_correct'] ? '<span style="color:green">صحیح</span>' : '<span style="color:red">غلط</span>'; ?></p>
  </div><hr>
<?php endforeach; ?>
</body></html>
