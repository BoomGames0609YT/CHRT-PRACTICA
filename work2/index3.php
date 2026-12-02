<?php
$login = "nedouchka";

$prefix = mb_strtoupper(mb_substr($login, 0, 3));
$number = rand(100, 999);
$symbols = ["!", "#", "$", "%"];
$symbol = $symbols[rand(0, count($symbols) - 1)];

$password = $prefix . $number . $symbol;

echo "Пароль: $password<br>";
echo "Длина: " . mb_strlen($password) . " символов<br>";

if (mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!", STR_PAD_RIGHT);
    echo "Пароль дополнен до 8 символов: $password<br>";
}

$visible = mb_substr($password, 0, 2);
$hidden = str_repeat("*", mb_strlen($password) - 2);
$masked = $visible . $hidden;

echo "Замаскированный пароль: $masked";
?>