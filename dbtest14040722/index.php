<?php
$page_title = "لیست کلاس 304";
require("files/db.php");

if (mysqli_connect_error()) {
    echo mysqli_connect_error();
}

$sql = "SELECT * FROM class304 ";

$result = mysqli_query($conn, $sql);

if ($result === false) {
    echo mysqli_error($conn);
} else {
    $class304 = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
// echo "<pre>";
// var_dump($class304);
// echo "</pre>";
require("files/header.php");

?>

<?php
if (empty($class304))
    echo "هیج موردی یافت نشد";
else ?>
<ul>
    <?php
    foreach ($class304 as $daneshamooz): ?>
        <li>
            <h3><a href="student.php?id=<?= $daneshamooz["id"] ?>">
                    <?= $daneshamooz["full_name"]; ?></a></h3>
            <!-- <p>نمره درس پی اچ پی :<?= $daneshamooz["php_nomre"] ?></p> -->
        </li>
    <?php endforeach; ?>
</ul>

<?php
require("files/footer.php");
?>