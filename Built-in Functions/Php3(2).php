<?php
$products = ["Хлеб" => 50, "Сок" => 120, "Молоко" => 90];
arsort($products, SORT_NUMERIC);
foreach ($products as $name => $price) {
    echo $name . " — " . $price . PHP_EOL;
}
