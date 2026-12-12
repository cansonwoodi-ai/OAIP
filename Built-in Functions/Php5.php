<?php
// Задание 5. Сложить только положительные числовые элементы массива.
$values = ["100", "ошибка", 250, "75.5", null, -10];
$sum = 0.0;
foreach ($values as $value) {
    if (!is_numeric($value)) {
        continue;
    }
    $number = (float) $value;
    if ($number <= 0) {
        continue;
    }
    $sum += $number;
}
echo "Сумма положительных чисел: " . $sum . PHP_EOL;
