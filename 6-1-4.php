            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Document</title>
                <link rel="stylesheet" href="style.css">
            </head>

            <body>
                <form action="" method="get">
                    <label for="entekhab">انتخاب رنگ</label>
                    <select name="rang" id="entekhab">
                        <option value="red">قرمز</option>
                        <option value="blue">آبی</option>
                        <option value="pink">صورتی</option>
                        <option value="green">سبز</option>
                    </select>

                    <input type="submit" value="ارسال">
                </form>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <?php
                    if($_SERVER['REQUEST_METHOD'] == "GET" and !empty($_GET["rang"])){
                        echo $_GET["rang"];
                    } else {
                        echo " ";
                    }
                ?>
            </body>

            </html>