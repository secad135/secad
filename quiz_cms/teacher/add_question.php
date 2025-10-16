<?php
// teacher/add_question.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_login();
if (!is_teacher()) {
    die("دسترسی ندارد.");
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $errors[] = "توکن CSRF نامعتبر.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO questions (teacher_id, statement, option_a, option_b, option_c, option_d, correct) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            current_user()['id'],
            $_POST['statement'],
            $_POST['option_a'],
            $_POST['option_b'],
            $_POST['option_c'],
            $_POST['option_d'],
            $_POST['correct']
        ]);
        header('Location: teacher_dashboard.php?added=1');
        exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>افزودن سوال</title></head><body>
<h2>افزودن سوال</h2>
<?php if($errors) foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
<form method="post">
    <textarea name="statement" placeholder="متن سوال" required></textarea><br>
    <input name="option_a" placeholder="گزینه A" required><br>
    <input name="option_b" placeholder="گزینه B" required><br>
    <input name="option_c" placeholder="گزینه C" required><br>
    <input name="option_d" placeholder="گزینه D" required><br>
    <label>گزینه صحیح:
      <select name="correct">
        <option value="a">A</option>
        <option value="b">B</option>
        <option value="c">C</option>
        <option value="d">D</option>
      </select>
    </label><br>
    <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
    <button type="submit">ثبت سوال</button>
</form>
</body></html>
