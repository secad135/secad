<?php

$a1 = [32, 12, 45, 96, 70, 9, 23];

echo "original a1: <pre>";
var_dump($a1);
echo "</pre><br/><hr>";

//____________________

echo "تعداد اعضای آرایه هست:" . count($a1) . "<br/> <hr>";

//_________________

sort($a1);
echo "sort: <pre>";
var_dump($a1);
echo "</pre><br/><hr>";

//________________

rsort($a1);
echo "rsort: <pre>";
var_dump($a1);
echo "</pre><br/><hr>";

//______________

$a2 = [23 => 456, 9 => 12, 77 => 1, 223 => 144];

echo "original a2: <pre>";
var_dump($a2);
echo "</pre><br/><hr>";

//___________

asort($a2);
echo "asort: <pre>";
var_dump($a2);
echo "</pre><br/><hr>";

//___________

arsort($a2);
echo "arsort: <pre>";
var_dump($a2);
echo "</pre><br/><hr>";

//___________

ksort($a2);
echo "ksort: <pre>";
var_dump($a2);
echo "</pre><br/><hr>";

//___________

krsort($a2);
echo "krsort: <pre>";
var_dump($a2);
echo "</pre><br/><hr>";

//_____________

require("function2.php");

echo tabdil(3,27);