<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета</title>
</head>
<body>
    <!-- Анкета отправляется методом GET. -->
    <form action="result.php" method="get">
        <p><label>Имя: <input type="text" name="name"></label></p>
        <p><label>Город: <input type="text" name="city"></label></p>
        <button type="submit">Показать</button>
    </form>
</body>
</html>
