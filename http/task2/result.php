<?php
// Проверяем наличие строковых параметров перед обработкой.
$name = isset($_GET['name']) && is_string($_GET['name']) ? trim($_GET['name']) : '';
$city = isset($_GET['city']) && is_string($_GET['city']) ? trim($_GET['city']) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат анкеты</title>
</head>
<body>
    <?php if ($name !== '' && $city !== ''): ?>
        <!-- Выводим пользовательские данные безопасно. -->
        <p><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>, ваш город — <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p>Заполните имя и город</p>
        <a href="index.php">Вернуться к форме</a>
    <?php endif; ?>
</body>
</html>
