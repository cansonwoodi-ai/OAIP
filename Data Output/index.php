<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Пользователи</title>
<h1>Пользователи</h1>
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$connection = mysqli_connect('127.0.0.1', 'oaip_student', '', 'oaip_data_output');
if (!$connection) {
    die('Ошибка подключения к базе данных. Проверьте запуск MySQL.');
}
mysqli_set_charset($connection, 'utf8mb4');
$result = mysqli_query($connection, 'SELECT * FROM users');
if (!$result) {
    die('Ошибка выполнения запроса. Проверьте наличие таблицы users.');
}
echo '<table border="1"><tr><th>Номер</th><th>Имя</th><th>Город</th></tr>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr><td>' . $row['id'] . '</td><td>' . htmlspecialchars($row['name']);
    echo '</td><td>' . htmlspecialchars($row['city']) . '</td></tr>';
}
echo '</table>';
mysqli_close($connection);
?>
</html>
