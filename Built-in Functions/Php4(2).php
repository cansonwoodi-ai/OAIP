<?php
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];
$byName = $scores;
$byScore = $scores;
ksort($byName, SORT_STRING);
arsort($byScore, SORT_NUMERIC);
echo "По именам:" . PHP_EOL;
foreach ($byName as $name => $score) {
    echo $name . " — " . $score . PHP_EOL;
}
echo "По убыванию оценок:" . PHP_EOL;
foreach ($byScore as $name => $score) {
    echo $name . " — " . $score . PHP_EOL;
}
