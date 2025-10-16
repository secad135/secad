<?php
// teacher/create_exam.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_login();
if (!is_teacher()) die("دسترسی ندارد.");

$teacher_id = current_user()['id'];

// گرفتن سوال‌های این معلم
$stmt = $pdo->prepare("SELECT * FROM questions WHERE teacher_id = ?");
$stmt->execute([$teacher_id]);
$questions = $stmt->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) $errors[] = "CSRF invalid";
    else {
        $title = $_POST['title'];
        $desc = $_POST['description'] ?? null;
        $start = $_POST['start_time'] ? date('Y-m-d H:i:s', strtotime($_POST['start_time'])) : null;
        $duration = (int)($_POST['duration'] ?? 0);
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO exams (teacher_id,title,description,start_time,duration_minutes) VALUES (?,?,?,?,?)");
        $stmt->execute([$teacher_id,$title,$desc,$start,$duration]);
        $exam_id = $pdo->lastInsertId();

        $qids = $_POST['questions'] ?? [];
        $stmt = $pdo->prepare("INSERT INTO exam_questions (exam_id, question_id) VALUES (?,?)");
        foreach($qids as $qid) {
            $stmt->execute([$exam_id, (int)$qid]);
        }
        $pdo->commit();
        header('Location: teacher_dashboard.php?exam_created=1');
        exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>ایجاد آزمون</title></head><body>
<h2>ایجاد آزمون</h2>
<?php if($errors) foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
<form method="post">
  <input name="title" placeholder="عنوان آزمون" required><br>
  <textarea name="description" placeholder="توضیحات"></textarea><br>
  <label>زمان شروع (اختیاری): <input name="start_time" type="datetime-local"></label><br>
  <label>مدت (دقیقه): <input name="duration" type="number" value="30"></label><br>
  <h3>انتخاب سوال‌ها</h3>
  <?php foreach($questions as $q): ?>
    <label>
      <input type="checkbox" name="questions[]" value="<?php echo $q['id']; ?>"> <?php echo htmlspecialchars($q['statement']); ?>
    </label><br>
  <?php endforeach; ?>
  <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
  <button type="submit">ایجاد آزمون</button>
</form>
</body></html>
