<?php
// Задание 4. Упорядочить копии оценок по именам и по убыванию оценок.
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];
$byName = $scores;
$byScore = $scores;
// ksort() сортирует по ключам (именам), сохраняя связь имени с оценкой.
ksort($byName, SORT_STRING);
// arsort() сортирует значения по убыванию и сохраняет ключи.
arsort($byScore, SORT_NUMERIC);
// sort() заменяет ключи числовыми индексами, поэтому имена были бы потеряны.
echo "По именам:" . PHP_EOL;
foreach ($byName as $name => $score) {
    echo $name . " — " . $score . PHP_EOL;
}
echo "По убыванию оценок:" . PHP_EOL;
foreach ($byScore as $name => $score) {
    echo $name . " — " . $score . PHP_EOL;
}
