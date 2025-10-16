<!DOCTYPE html>
<!-- 
کتاب php , mysql آموزش و پرورش
فصل چهارم
صفحه 

-->
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست کتاب‌ها</title>
    <style>
        body {
    direction: rtl;
}

.sub {
    background-color: #eee; /* اصلاح نام ویژگی */
    display: block;
    width: 70px;
    height: 20px;
    padding: 5px;
    margin: 3px;
    float: right;
    text-align: center; /* متن داخل دکمه وسط‌چین شود */
    line-height: 20px;  /* ارتفاع متن با ارتفاع دکمه هماهنگ شود */
    border-radius: 3px; /* گوشه‌های گرد */
    text-decoration: none; /* حذف خط زیر لینک‌ها */
    color: #000; /* رنگ متن */
}

.content {
    background-color: #eee; /* اصلاح نام ویژگی */
    padding: 10px; /* فاصله داخلی */
    overflow: hidden; /* برای جلوگیری از مشکل float */
}

.content .box {
    width: 100px;
    height: 150px;
    background-color: #fff; /* اصلاح نام ویژگی */
    float: right;
    margin: 5px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.content .box img {
    width: 100px;
    height: 100px;
    object-fit: cover; /* تصویر را بدون کشیدگی نمایش می‌دهد */
}

    </style>
</head>
<body>
<?php
// دسته‌بندی کتاب‌ها
$subs = [
    1 => 'سیاسی',
    2 => 'داستانی',
    3 => 'تاریخی',
    4 => 'جغرافیایی'
];

// لیست کتاب‌ها
$books = [
    ['bname' => 'آخرین دقایق',     'cover' => 'a1.jpg'],
    ['bname' => 'آیندۀ کهن',      'cover' => 'a2.jpg'],
    ['bname' => 'شهر زمرد',        'cover' => 'a3.jpg'],
    ['bname' => 'سی شعر خیام',     'cover' => 'a4.jpg'],
    ['bname' => 'نجات دلفین',      'cover' => 'a5.jpg']
];
?>

<!-- نمایش دسته‌بندی‌ها -->
<?php foreach ($subs as $sid => $sname): ?>
    <a class="sub" href="#"><?= htmlspecialchars($sname) ?></a>
<?php endforeach; ?>

<br><br>
<h3>لیست کتاب‌ها</h3>

<div class="content">
    <?php foreach ($books as $book): ?>
        <div class="box">
            <img src="images/<?= htmlspecialchars($book['cover']) ?>" alt="<?= htmlspecialchars($book['bname']) ?>">
            <strong><?= htmlspecialchars($book['bname']) ?></strong>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
