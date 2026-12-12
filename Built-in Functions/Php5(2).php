<?php
$names = ["Анна", "Иван", "Мария", "Олег", "Елена"];
$shuffled = $names;
shuffle($shuffled);
echo "Исходный список: " . implode(", ", $names) . PHP_EOL;
echo "Перемешанный список: " . implode(", ", $shuffled) . PHP_EOL;
if (count($names) === count($shuffled)) {
    echo "Количество участников не изменилось: " . count($shuffled) . PHP_EOL;
} else {
    echo "Ошибка: количество участников изменилось." . PHP_EOL;
}
