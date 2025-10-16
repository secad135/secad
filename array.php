<?php


$books = array(
    "math" => array("writer" => "ali", "year of publish" => "1390"),
    "zaban" => array("writer" => "reza", "year of publish" => "1387"),
    "php" => array("writer" => "sajjad", "year of publish" => "1404"),
    "wordpress" => array("writer" => "qolam", "year of publish" => "1402"),
);

// echo "<pre>" ;
// var_dump($books);
// echo "</pre>" ;

// foreach ($books as $i => $book){
//     echo "✅ the book of: $i <br/>";
//     foreach ($book as $f => $data){
//         echo "&nbsp &nbsp &nbsp &nbsp $f is : $data <br/>";
//     }
//     echo "<br/>";
// }

// echo "<hr/>";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            font-family: Tahoma, sans-serif;
            /* direction: rtl; */
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: center;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <pre>
        <?php print_r($books); ?>
    </pre>
    <table>
        <tr>
            <th>name</th>
            <th>writer</th>
            <th>year of published</th>
        </tr>
        <?php foreach ($books as $i => $book): ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $book["writer"]; ?></td>
                <td><?php echo $book["year of publish"]; ?></td>
            </tr>
        <?php endforeach ?>
    </table>
</body>

</html>