<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Суперглобальні змінні PHP</title>
</head>
<body>

    <h2>Завдання 1. Суперглобальні змінні PHP</h2>

    <table border="1">
        <tr>
            <th>Суперглобальна змінна</th>
            <th>Поточне значення на сервері</th>
        </tr>
        <tr>
            <td>$_SERVER['PHP_SELF']</td>
            <td><?php echo $_SERVER['PHP_SELF']; ?></td> // Виводить шлях до поточного скрипта відносно кореня веб-сервера
        </tr>
        <tr>
            <td>$_SERVER['SERVER_NAME']</td>
            <td><?php echo $_SERVER['SERVER_NAME']; ?></td>// Виводить ім'я сервера (наприклад, localhost або доменне ім'я)
        </tr>
        <tr>
            <td>$_SERVER['HTTP_HOST']</td>
            <td><?php echo $_SERVER['HTTP_HOST']; ?></td>// Виводить ім'я хоста, яке було використано для доступу до сторінки (може включати порт)
        </tr>
        <tr>
            <td>$_SERVER['HTTP_USER_AGENT']</td>
            <td><?php echo $_SERVER['HTTP_USER_AGENT']; ?></td>// Виводить інформацію про браузер користувача та його операційну систему
        </tr>
        <tr>
            <td>$_SERVER['SCRIPT_NAME']</td>
            <td><?php echo $_SERVER['SCRIPT_NAME']; ?></td>// Виводить шлях до поточного скрипта відносно кореня веб-сервера (без параметрів)
        </tr>
        <tr>
            <td>$_SERVER['SERVER_SOFTWARE']</td>
            <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>// Виводить інформацію про веб-сервер, який обробляє запит (наприклад, Apache/2.4.41)
        </tr>
        <tr>
            <td>$_SERVER['REMOTE_ADDR']</td>
            <td><?php echo $_SERVER['REMOTE_ADDR']; ?></td>// Виводить IP-адресу клієнта, який робить запит до сервера
        </tr>
        <tr>
            <td>$_SERVER['REQUEST_METHOD']</td>
            <td><?php echo $_SERVER['REQUEST_METHOD']; ?></td>// Виводить метод HTTP, який був використаний для доступу до сторінки (наприклад, GET або POST)
        </tr>
    </table>

</body>
</html>