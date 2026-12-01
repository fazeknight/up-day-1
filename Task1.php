
<?php
$rub = 9350;
$usdRate = 92.5;
$eurRate = 99.8;
$commission = 0.02;

$usdRaw = $rub / $usdRate;
$eurRaw = $rub / $eurRate;

$usd = $usdRaw - $usdRaw * $commission;
$eur = $eurRaw - $eurRaw * $commission;

echo "$rub руб. = " . round($usd, 2) . " долларов (с учётом комиссии )<br>";
echo "$rub руб. = " . round($eur, 2) . " евро (с учётом комиссии )<br>";

if ($usd < 100) {
echo "<b>Сумма слишком мала для обмена.</b>";
} 


