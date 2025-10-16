<!DOCTYPE html>
<!-- 
کتاب php , mysql آموزش و پرورش
فصل چهارم
صفحه 63
آرایه های تو در تو
حلقه برای آرایه ها و ساخت جدول با html , css
-->
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست کتاب‌ها</title>
    <style>
        table {
            width: 600px;
            border-collapse: collapse; /* جلوگیری از دوبل شدن خطوط */
            margin: 20px auto; /* وسط‌چین کردن جدول */
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #00d836ff; /* رنگ پس‌زمینه برای عنوان ستون‌ها */
            color: azure;
        }
        tr:nth-child(even) {
            background-color: #bebebeff; /* ردیف‌های زوج رنگ متفاوت */
        }
    </style>
</head>
<body>
    <?php
    // آرایه‌ای از کتاب‌ها تعریف می‌کنیم
    // هر کتاب شامل "نام" (name) و "نویسنده" (author) است
    $books = array(
        array('name' => 'PHP', 'author' => 'Mina'),
        array('name' => 'Physics', 'author' => 'Ali'),
        array('name' => 'Math', 'author' => 'Sara')
    );
    ?>
    
    <table>
        <thead>
            <tr>
                <th>نام کتاب</th>
                <th>نویسنده</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // با foreach روی آرایه کتاب‌ها (books) حلقه می‌زنیم
            foreach ($books as $row): ?>
                <tr>
                    <?php 
                    // چاپ مقدار name و author برای هر کتاب
                    // استفاده از htmlspecialchars برای جلوگیری از اجرای کدهای مخرب
                    ?>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                </tr>
            <?php endforeach; // پایان حلقه ?>
        </tbody>
    </table>
</body>
</html>
