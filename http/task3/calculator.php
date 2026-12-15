<?php
function calculator($a, $b, $operation)
{
    switch ($operation) {
        case '+':
            return $a + $b;
        case '-':
            return $a - $b;
        case '*':
            return $a * $b;
        case '/':
            return $a / $b;
        case '**':
            return $a ** $b;
    }
}
if (!isset($_POST['a'], $_POST['b'], $_POST['operation'])) {
    $error = 'Ошибка: передайте оба числа и операцию.';
} else {
    $a = trim($_POST['a']);
    $b = trim($_POST['b']);
    $operation = $_POST['operation'];

    if ($a === '' || $b === '') {
        $error = 'Ошибка: заполните оба числовых поля.';
    } elseif (!is_numeric($a) || !is_numeric($b)) {
        $error = 'Ошибка: введите корректные числа.';
    } elseif (!in_array($operation, ['+', '-', '*', '/', '**'])) {
        $error = 'Ошибка: неподдерживаемая операция.';
    } elseif ($operation === '/' && $b == 0) {
        $error = 'Ошибка: деление на ноль невозможно.';
    } else {
        $result = calculator((float) $a, (float) $b, $operation);
    }
}

require 'calculator_form.php';
