<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = $rub / $usdRate;
$eur = $rub / $eurRate;

$usdAfter = $usd - ($usd * 0.02);
$eurAfter = $eur - ($eur * 0.02);

echo "$rub руб. = " . round($usdAfter, 2) . " долларов (с учётом комиссии)<br>";
echo "$rub руб. = " . round($eurAfter, 2) . " евро (с учётом комиссии)<br>";

if ($usdAfter < 100) {
    echo "Сумма слишком мала для обмена";
}
?>
