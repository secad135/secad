<?php
// public/login.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // می‌تواند email یا national_id
    $pass = $_POST['password'] ?? '';

    if (!$identifier /* || !$pass */) $errors[] = "همه فیلدها لازم است.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR national_id = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();
        if ($user && password_verify($pass, $user['password_hash'])) {
            // موفق -> نشست
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            // ریدایرکت براساس نقش
            if ($user['role'] === 'teacher') {
                header('Location: /quiz_cms/teacher/teacher_dashboard.php');
            } else {
                header('Location: student_dashboard.php');
            }
            exit;
        } else {
            $errors[] = "نام کاربری یا کلمهٔ عبور نادرست است.";
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>ورود</title></head><body>
<h2>ورود</h2>
<?php if($errors) foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
<form method="post">
    <input name="identifier" placeholder="کد ملی یا ایمیل"><br>
    <input name="password" type="password" placeholder="رمز عبور"><br>
    <button type="submit">ورود</button>
</form>
</body></html>
