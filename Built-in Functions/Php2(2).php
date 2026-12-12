<?php
// Задание 2. Отсортировать две копии цен в разных направлениях, сохранив оригинал.
$prices = [450, 100, 700, 250, 50];
$ascending = $prices;
$descending = $prices;
sort($ascending, SORT_NUMERIC);
rsort($descending, SORT_NUMERIC);
echo "По возрастанию: " . implode(", ", $ascending) . PHP_EOL;
echo "По убыванию: " . implode(", ", $descending) . PHP_EOL;
echo "Исходный массив: " . implode(", ", $prices) . PHP_EOL;
