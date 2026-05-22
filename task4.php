<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з рядками POST</title>
</head>
<body>
    <h2>Завдання 4. Обробка рядків методом POST</h2>

    <form action="task4.php" method="POST">
        <label>Перший рядок (e):</label><br>
        <input type="text" name="str_e" size="40" required><br><br>
        
        <label>Другий рядок (f):</label><br>
        <input type="text" name="str_f" size="40" required><br><br>
        
        <input type="submit" name="submit_strings" value="Обробити рядки">
    </form>

    <hr>

    <?php
    if (isset($_POST['submit_strings'])) {
        // Отримуємо текстові змінні
        $e = $_POST['str_e'];
        $f = $_POST['str_f'];

        echo "<h3>Результат обробки рядків:</h3>";
        
        // Варіант а) Перша, потім друга
        echo "<p><b>а) Виведення в прямому порядку (перша, потім друга):</b><br>";
        echo $e . " " . $f . "</p>";

        // Варіант б) Друга, потім перша
        echo "<p><b>б) Виведення у зворотному порядку (друга, потім перша):</b><br>";
        echo $f . " " . $e . "</p>";
    }
    ?>
</body>
</html>