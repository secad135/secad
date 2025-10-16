
<?php
// تعریف ثابت برای عدد پی
define("PI", 3.14);

// محاسبه محیط و مساحت دایره
$radius = 5; // شعاع دایره

$perimeter = 2 * PI * $radius;   // محیط = ۲ × پی × شعاع
$area = PI * $radius * $radius; // مساحت = پی × شعاع^۲

echo "شعاع دایره: $radius <br>";
echo "محیط دایره: $perimeter <br>";
echo "مساحت دایره: $area <br>";
?>
