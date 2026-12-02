<?php
function formatPrice($p) {
    return round($p) . " руб.";
}

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$items = explode(",", $data);

$names = [];
$prices = [];

foreach ($items as $item) {
    $parts = explode(":", trim($item));
    $names[] = trim($parts[0]);
    $prices[] = (int)trim($parts[1]);
}

$total = array_sum($prices);
$mostExpensive = max($prices);
$cheapest = min($prices);
$avg = round($total / count($prices));

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой товар: " . formatPrice($mostExpensive) . "<br>";
echo "Самый дешёвый товар: " . formatPrice($cheapest) . "<br>";
echo "Средняя цена: " . formatPrice($avg) . "<br><br>";

sort($names);
echo "Список товаров: " . implode(", ", $names);
?>