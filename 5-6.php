<?php
$z = 30 ;
function add($x, &$y)
{
    $x = $x + 2;
    $y = $y + 3;
}

$a = 10;
$b = 10;
add($a, $b);
echo "A= $a , B=$b";
