<?php
$page_title = "اطلاعات دانش آموز";
require("files/db.php");

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("شناسه نامعتبر است");
}

$id = (int) $_GET["id"];

$sql = "SELECT * FROM class304 WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($result === false) {
    echo mysqli_error($conn);
    exit;
}

$student = mysqli_fetch_assoc($result);

require("files/header.php");
?>

<?php if (!$student): ?>
    <p>دانش‌آموز مورد نظر یافت نشد.</p>
<?php else: ?>

    <div style="text-align:center; margin-bottom:2rem;">
        <h2><?= htmlspecialchars($student["full_name"]); ?></h2>
        <p style="color:#666;">شماره دانش‌آموزی: <?= $student["id"]; ?></p>
    </div>

    <table style="width:100%; border-collapse:collapse; text-align:center;">
        <thead>
            <tr style="background-color:#0a9396; color:white;">
                <th style="padding:10px;">درس</th>
                <th style="padding:10px;">نمره</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color:#f0f4f8;">
                <td style="padding:10px;">PHP</td>
                <td style="padding:10px;"><?= $student["php_nomre"] ?? '-'; ?></td>
            </tr>
            <tr style="background-color:#ffffff;">
                <td style="padding:10px;">وردپرس</td>
                <td style="padding:10px;"><?= $student["wordpress_nomre"] ?? '-'; ?></td>
            </tr>
            <tr style="background-color:#f0f4f8;">
                <td style="padding:10px;">فارسی</td>
                <td style="padding:10px;"><?= $student["farsi_nomre"] ?? '-'; ?></td>
            </tr>
            <tr style="background-color:#ffffff;">
                <td style="padding:10px;">عربی</td>
                <td style="padding:10px;"><?= $student["arabi_nomre"] ?? '-'; ?></td>
            </tr>
            <tr style="background-color:#f0f4f8;">
                <td style="padding:10px;">اخلاق حرفه ای</td>
                <td style="padding:10px;"><?= $student["akhlagh_nomre"] ?? '-'; ?></td>
            </tr>
        </tbody>
    </table>

    <div style="text-align:center; margin-top:2rem;">
        <a href="index.php" style="
            display:inline-block;
            padding:0.6rem 1.2rem;
            background-color:#0a9396;
            color:white;
            text-decoration:none;
            border-radius:8px;
            transition:0.3s;
        ">بازگشت به لیست</a>
    </div>

<?php endif; ?>

<?php require("files/footer.php"); ?>
