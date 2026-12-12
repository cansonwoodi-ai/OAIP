<?php
// Задание 1. Создать значения разных типов, вывести их типы и значения.
$number = 25;
$text = "25";
$fraction = 25.5;
$flag = true;
$empty = null;
$numbers = [1, 2];

foreach ([$number, $text, $fraction, $flag, $empty, $numbers] as $value) {
    echo "Тип: " . gettype($value) . PHP_EOL;
    var_dump($value);
}
// 25 — целое число, а "25" — строка из двух символов.
// Они могут одинаково выглядеть при выводе, но имеют разные типы.
