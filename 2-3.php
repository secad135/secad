<!-- 
کتاب php , mysql آموزش و پرورش
فصل دوم
صفحه 20
تغییر نوع داده متغیر به صورت خودکار
-->
<?php
$m = 5;
echo "data type of \$m is ";
var_dump($m); // m is int
echo "<br/><br/>";

$v = 2.5 ;
echo "data type of \$v is ";
var_dump($v); // v is float
echo "<br/><br/>";

$m = $m * $v ;
echo "\$m = \$m * \$v = $m <br/>";
echo "data type of \$m is ";
var_dump($m); // m became float
echo "<br/><br/>";

?>