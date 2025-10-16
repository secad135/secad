<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if (!is_logged_in() || !is_teacher()) {
    die('دسترسی ندارد.');
}

$teacher_id = current_user()['id'];

// لیست سوال‌ها
$stmt = $pdo->prepare("SELECT * FROM questions WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$teacher_id]);
$questions = $stmt->fetchAll();

// لیست آزمون‌ها
$stmt = $pdo->prepare("SELECT * FROM exams WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$teacher_id]);
$exams = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fa">
<head>
  <meta charset="utf-8">
  <title>داشبورد معلم</title>
</head>
<body>
  <h2>داشبورد معلم</h2>
  <p>خوش آمدید <?php echo htmlspecialchars(current_user()['first_name']); ?> —
     <a href="../public/logout.php">خروج</a></p>

  <p>
    <a href="add_question.php">➕ افزودن سوال</a> |
    <a href="create_exam.php">📑 ایجاد آزمون</a>
  </p>

  <h3>سوال‌ها</h3>
  <ul>
  <?php foreach($questions as $q): ?>
    <li><?php echo htmlspecialchars($q['statement']); ?></li>
  <?php endforeach; ?>
  </ul>

  <h3>آزمون‌ها</h3>
  <ul>
  <?php foreach($exams as $e): ?>
    <li><?php echo htmlspecialchars($e['title']); ?> —
        <?php echo $e['is_published'] ? '✅ منتشر شده' : '⏳ پیش‌نویس'; ?>
    </li>
  <?php endforeach; ?>
  </ul>
</body>
</html>
