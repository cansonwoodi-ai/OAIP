<?php
// Задание 4. Сложить числовые элементы массива, включая отрицательные.
$values = ["100", "ошибка", 250, "75.5", null, -10];
$sum = 0.0;
foreach ($values as $value) {
    if (!is_numeric($value)) {
        continue;
    }
    $sum += (float) $value;
}
echo "Сумма: " . $sum . PHP_EOL;
