<?php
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
