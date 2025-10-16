<?php
// public/index.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

$stmt = $pdo->prepare("SELECT e.*, u.first_name, u.last_name FROM exams e JOIN users u ON e.teacher_id = u.id WHERE e.is_published = 1 ORDER BY e.start_time DESC");
$stmt->execute();
$exams = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>آزمون‌ها</title></head><body>
<h2>آزمون‌های منتشر شده</h2>
<?php if(!is_logged_in()): ?>
  <p><a href="login.php">ورود</a> | <a href="register.php">ثبت نام</a></p>
<?php else: ?>
  <p>خوش آمدید، <?php echo htmlspecialchars(current_user()['first_name']); ?> — <a href="logout.php">خروج</a></p>
<?php endif; ?>

<ul>
<?php foreach($exams as $e): ?>
  <li>
    <strong><?php echo htmlspecialchars($e['title']); ?></strong> — مدرس: <?php echo htmlspecialchars($e['first_name'].' '.$e['last_name']); ?>
    <br><?php echo htmlspecialchars($e['description']); ?>
    <?php if(is_logged_in() && current_user()['role'] === 'student'): ?>
      <br><a href="take_exam.php?exam_id=<?php echo $e['id']; ?>">شرکت در آزمون</a>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
</body></html>
