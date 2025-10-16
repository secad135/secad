<?php
$adad=12; // در این عدد چندتا مقسوم علیه هست
$taqsim = 4; // عددی که تقسیم میشود
$tedad = 1 ;
while ($taqsim <= $adad ){
    if ($adad % $taqsim == 0 ){
        echo "$tedad ➡ $taqsim <br/>";
        $tedad++;
    }
    $taqsim++ ;
}