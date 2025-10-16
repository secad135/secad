<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            direction: rtl;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: large;
            text-align: center;
        }
        .content {
            background-color: aquamarine;
            
        }

    </style>
</head>

<body>
    <div class="content">
        <h1>تاریخ به حروف</h1>
        <p>ماه و روز را به عدد وارد کنید برنامه آن را به حروف تبدیل میکند</p>
        <form action="" method="post">
            <label for="m">ماه را وارد کنید</label>
            <input type="number" name="m" id="m"><br>

            <label for="d">روز را وارد کنید</label>
            <input type="number" name="d" id="d"><br>


            <input type="submit" value="ارسال">

        </form>
        <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            require("function2.php");
            echo tabdil($_POST["m"] , $_POST["d"]);
            echo $_POST["rang"];
        }
        ?>
    </div>
</body>

</html>