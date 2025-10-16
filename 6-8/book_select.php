<!DOCTYPE html>
<html>
<head>
</head>
<body>
    <?php
    $books = array(
        array('name' => 'php', 'author' => 'Mina'),
        array('name' => 'Physics', 'author' => 'Ali'),
        array('name' => 'Math', 'author' => 'Sara')
    );
    ?>
    <form action="book-search2.php" method="post">
        <table width="600" border="1" cellspacing="0" cellpadding="5">
            <tr>
                <th></th>
                <th>Name</th>
                <th>Author</th>
            </tr>
            <?php foreach ($books as $book) { ?>
                <tr>
                    <td>
                        <input type="checkbox" name="books[]" value="<?= $book['name'] ?>" />
                    </td>
                    <td><?= $book['name'] ?></td>
                    <td><?= $book['author'] ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td colspan="3" style="text-align:center;">
                    <input type="submit" value="Send">
                </td>
            </tr>
        </table>
    </form>
</body>

</html>