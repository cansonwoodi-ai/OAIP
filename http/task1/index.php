<?php
// Получаем имя и удаляем пробелы по краям.
$name = isset($_GET['name']) && is_string($_GET['name']) ? trim($_GET['name']) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Приветствие</title>
</head>
<body>
    <p><?php
    // Экранируем имя, чтобы HTML отображался как обычный текст.
    if ($name !== '') {
        echo 'Привет, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!';
    } else {
        echo 'Привет, гость!';
    }
    ?></p>
</body>
</html>
