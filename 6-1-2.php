<!DOCTYPE html>
<html lang="fa">

<head>
    <meta charset="UTF-8">
    <title>فرم ثبت نام</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background: #f0f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            direction: rtl;
        }

        .form-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #082d2a;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            width: auto;
            margin-left: 6px;
        }

        button {
            background: #082d2a;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 6px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0b4d47;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>فرم ثبت نام</h2>
        <form action="" method="post">
            <label>نام کامل:</label>
            <input type="text" name="fullname" required>

            <label>ایمیل:</label>
            <input type="email" name="email" required>

            <label>رمز عبور:</label>
            <input type="password" name="password" required>

            <label>سن:</label>
            <input type="number" name="age" min="1" max="100">

            <label>جنسیت:</label>
            <input type="radio" name="gender" value="مرد"> مرد
            <input type="radio" name="gender" value="زن"> زن

            <label>علاقه‌مندی‌ها:</label>
            <input type="checkbox" name="hobbies[]" value="ورزش"> ورزش
            <input type="checkbox" name="hobbies[]" value="موسیقی"> موسیقی
            <input type="checkbox" name="hobbies[]" value="کتاب"> کتاب

            <label>شهر:</label>
            <select name="city">
                <option value="تهران">تهران</option>
                <option value="مشهد">مشهد</option>
                <option value="اصفهان">اصفهان</option>
                <option value="شیراز">شیراز</option>
            </select>

            <label>توضیحات:</label>
            <textarea name="about" rows="4"></textarea>

            <button type="submit">ارسال</button>
        </form>


        <?php
        // نمایش مقادیر ارسال شده
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            echo "<h2>اطلاعات وارد شده:</h2>";

            echo "نام کامل: " . htmlspecialchars($_POST["fullname"]) . "<br>";
            echo "ایمیل: " . htmlspecialchars($_POST["email"]) . "<br>";
            echo "سن: " . htmlspecialchars($_POST["age"]) . "<br>";
            echo "جنسیت: " . (isset($_POST["gender"]) ? $_POST["gender"] : "انتخاب نشده") . "<br>";

            if (!empty($_POST["hobbies"])) {
                echo "علاقه‌مندی‌ها: " . implode(", ", $_POST["hobbies"]) . "<br>";
            } else {
                echo "علاقه‌مندی‌ها: انتخاب نشده<br>";
            }

            echo "شهر: " . htmlspecialchars($_POST["city"]) . "<br>";
            echo "توضیحات: " . nl2br(htmlspecialchars($_POST["about"])) . "<br>";
        }
        ?>

    </div>
    <br>

</body>

</html>