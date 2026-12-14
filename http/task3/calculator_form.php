<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>
<body>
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
    <?php
    if (isset($error)) {
        echo '<p>' . $error . '</p>';
    } elseif (isset($result)) {
        echo '<p>Результат: ' . $result . '</p>';
    }
    ?>
</body>
</html>
