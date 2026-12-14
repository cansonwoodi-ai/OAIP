<?php
// Выполняем выбранную операцию над проверенными числами.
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

// Получаем и проверяем данные только после отправки формы.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!isset($_POST['a'], $_POST['b'], $_POST['operation'])) {
        $error = 'Ошибка: передайте оба числа и операцию.';
    } elseif (!is_string($_POST['a']) || !is_string($_POST['b']) || !is_string($_POST['operation'])) {
        $error = 'Ошибка: некорректный формат данных.';
    } else {
        $a = trim($_POST['a']);
        $b = trim($_POST['b']);
        $operation = $_POST['operation'];

        if ($a === '' || $b === '') {
            $error = 'Ошибка: заполните оба числовых поля.';
        } elseif (!is_numeric($a) || !is_numeric($b)) {
            $error = 'Ошибка: введите корректные числа.';
        } elseif (!in_array($operation, ['+', '-', '*', '/', '**'], true)) {
            $error = 'Ошибка: неподдерживаемая операция.';
        } else {
            $a = (float) $a;
            $b = (float) $b;
            // Сравнение после преобразования учитывает и 0, и 0.0.
            if ($operation === '/' && $b == 0) {
                $error = 'Ошибка: деление на ноль невозможно.';
            } elseif ($operation === '**' && $a == 0 && $b < 0) {
                $error = 'Ошибка: ноль нельзя возвести в отрицательную степень.';
            } else {
                $result = calculator($a, $b, $operation);
                if (!is_finite($result)) {
                    $error = 'Ошибка: результат не является конечным числом.';
                }
            }
        }
    }
}

require __DIR__ . '/calculator_form.php';
