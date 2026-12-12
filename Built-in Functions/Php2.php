<?php
// Задание 2. Проверить количество и цену, вычислить стоимость только для чисел.
$quantity = "4";
$price = "125.5";

echo "Числовая цена:" . PHP_EOL;
$quantityIsNumeric = is_numeric($quantity);
$priceIsNumeric = is_numeric($price);
if ($quantityIsNumeric && $priceIsNumeric) {
    $quantity = (int) $quantity;
    $price = (float) $price;
    $cost = $quantity * $price;
    echo "Стоимость: " . $cost . PHP_EOL;
} else {
    echo "Ошибка: количество и цена должны быть числовыми." . PHP_EOL;
}

echo "Ошибочная цена:" . PHP_EOL;
$quantity = "4";
$price = "дорого";
$quantityIsNumeric = is_numeric($quantity);
$priceIsNumeric = is_numeric($price);
if ($quantityIsNumeric && $priceIsNumeric) {
    $quantity = (int) $quantity;
    $price = (float) $price;
    $cost = $quantity * $price;
    echo "Стоимость: " . $cost . PHP_EOL;
} else {
    // Ошибочную цену не преобразуем и предыдущую стоимость не выводим.
    echo "Ошибка: количество и цена должны быть числовыми." . PHP_EOL;
}
