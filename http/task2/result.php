<?php
$name = '';
$city = '';
if (isset($_GET['name'])) {
    $name = trim($_GET['name']);
}
if (isset($_GET['city'])) {
    $city = trim($_GET['city']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат анкеты</title>
</head>
<body>
    <?php
    if ($name !== '' && $city !== '') {
        echo '<p>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ', ваш город — ';
        echo htmlspecialchars($city, ENT_QUOTES, 'UTF-8') . '</p>';
    } else {
        echo '<p>Заполните имя и город</p>';
        echo '<a href="index.php">Вернуться к форме</a>';
    }
    ?>
</body>
</html>
