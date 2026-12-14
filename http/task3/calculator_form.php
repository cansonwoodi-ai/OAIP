<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>
<body>
    <!-- step="any" позволяет вводить дробные числа. -->
    <form action="calculator.php" method="post">
        <p><label>Первое число: <input type="number" name="a" step="any"></label></p>
        <p><label>Второе число: <input type="number" name="b" step="any"></label></p>
        <p><label>Операция:
            <select name="operation">
                <option value="+">Сложение (+)</option>
                <option value="-">Вычитание (-)</option>
                <option value="*">Умножение (*)</option>
                <option value="/">Деление (/)</option>
                <option value="**">Возведение в степень (**)</option>
            </select>
        </label></p>
        <button type="submit">Вычислить</button>
    </form>
    <?php if (isset($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif (isset($result)): ?>
        <p>Результат: <?= htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>
