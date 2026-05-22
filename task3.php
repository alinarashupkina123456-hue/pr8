<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Математичні обчислення POST</title>
</head>
<body>
    <h2>Завдання 3. Обчислення методом POST з форми</h2>

    <form action="task3.php" method="POST">
        <label>Введіть число C:</label>
        <input type="number" name="c" required><br><br>
        
        <label>Введіть число D:</label>
        <input type="number" name="d" required><br><br>
        
        <input type="submit" name="calculate" value="Обчислити">
    </form>

    <hr>

    <?php
    // Перевіряємо, чи була натиснута кнопка "Обчислити"
    if (isset($_POST['calculate'])) {
        $c = (int)$_POST['c'];
        $d = (int)$_POST['d'];

        echo "<h3>Результати обчислень для C = $c, D = $d:</h3>";
        echo "Сума (C + D): " . ($c + $d) . "<br>";
        echo "Різниця (C - D): " . ($c - $d) . "<br>";
        echo "Добуток (C * D): " . ($c * $d) . "<br>";

        if ($d != 0) {
            echo "Частка (C / D): " . ($c / $d) . "<br>";
        } else {
            echo "Частка: Помилка! Ділення на нуль.<br>";
        }
    }
    ?>
</body>
</html>