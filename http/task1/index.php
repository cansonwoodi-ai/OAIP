<?php
$name = '';
if (isset($_GET['name'])) {
    $name = trim($_GET['name']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Приветствие</title>
</head>
<body>
    <p><?php
    if ($name !== '') {
        echo 'Привет, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!';
    } else {
        echo 'Привет, гость!';
    }
    ?></p>
</body>
</html>
