<?php
// Задание 6. Отобрать числовые цены, преобразовать в float и отсортировать.
// Дополнительно исключить неположительные цены и проверить пустой массив.
$prices = ["Хлеб" => "50", "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => 120];
$numericPrices = [];
foreach ($prices as $name => $price) {
    if (is_numeric($price)) {
        $numericPrices[$name] = (float) $price;
    }
}
asort($numericPrices, SORT_NUMERIC);
echo "Основной вариант:" . PHP_EOL;
foreach ($numericPrices as $name => $price) {
    echo $name . " — " . $price . PHP_EOL;
}
echo "Количество: " . count($numericPrices) . PHP_EOL;

echo "Дополнительный вариант: только положительные цены" . PHP_EOL;
$extraPrices = ["Хлеб" => "50", "Бесплатный товар" => 0, "Отрицательная цена" => -10,
    "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => 120];
$positivePrices = [];
foreach ($extraPrices as $name => $price) {
    if (!is_numeric($price)) {
        continue;
    }
    $number = (float) $price;
    if ($number > 0) {
        $positivePrices[$name] = $number;
    }
}
asort($positivePrices, SORT_NUMERIC);
foreach ($positivePrices as $name => $price) {
    echo $name . " — " . $price . PHP_EOL;
}
echo "Количество: " . count($positivePrices) . PHP_EOL;

echo "Пустой массив:" . PHP_EOL;
$emptyPrices = [];
$filteredEmpty = [];
foreach ($emptyPrices as $name => $price) {
    if (is_numeric($price) && (float) $price > 0) {
        $filteredEmpty[$name] = (float) $price;
    }
}
asort($filteredEmpty, SORT_NUMERIC);
foreach ($filteredEmpty as $name => $price) {
    echo $name . " — " . $price . PHP_EOL;
}
echo "Количество: " . count($filteredEmpty) . PHP_EOL;
