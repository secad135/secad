<?php
// public/register.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $nid = trim($_POST['national_id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = 'student'; // این فرم برای دانش‌آموز

    if (!$first || !$last || !$nid || !$pass) {
        $errors[] = "تمام فیلدها لازم است.";
    }

    if (empty($errors)) {
        // بررسی تکراری نبودن national id یا email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE national_id = ? OR email = ? LIMIT 1");
        $stmt->execute([$nid, $email]);
        if ($stmt->fetch()) {
            $errors[] = "کاربری با این کد ملی یا ایمیل وجود دارد.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name,last_name,national_id,email,password_hash,role) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$first,$last,$nid,$email,$hash,$role]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!-- فرم HTML ساده -->
<!doctype html>
<html>
<head><meta charset="utf-8"><title>ثبت نام</title></head>
<body>
<h2>ثبت نام دانش‌آموز</h2>
<?php if($errors) foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>
<form method="post">
    <input name="first_name" placeholder="نام" required><br>
    <input name="last_name" placeholder="نام خانوادگی" required><br>
    <input name="national_id" placeholder="کد ملی" required><br>
    <input name="email" placeholder="ایمیل (اختیاری)"><br>
    <input name="password" type="password" placeholder="رمز عبور" required><br>
    <button type="submit">ثبت نام</button>
</form>
</body>
</html>
