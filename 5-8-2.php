<?php

$str1 = "hi secad";
echo strlen($str1) . "<br/>"; // مقدار طول یک رشته متنی

$str2 = " Hello Dear Class ";
echo strpos($str2 , "dear") . "<br/>"; // پیدا کردن مکان کلمه مورد نظر در متن

echo substr($str2 , 12 , 5 ) . "<br/>";
echo $str2 . "<br/>";
echo strtolower($str2) . "<br/>"; // حروف کوچک
echo strtoupper($str2) . "<br/>"; // حروف بزرگ

echo "<hr>";

$str3 = "ali.mohammad.reza";
$arraystr3 = explode(".", $str3); // تفکیک کردن مقدار یک متغیر به اعضای آرایه
echo $str3 . "<br>";
var_dump($arraystr3);

echo "<hr>";

$arr = array('A','B','C');
$str4 = implode("_" , $arr); // ادغام کردن عناصر یک آرایه در یک متغیر به صورت متنی
echo "<br> $str4 <br>";