<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Практична 8 — Завдання 2</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.6; }
        .result-box { background-color: #f4f4f9; padding: 15px; border-left: 5px solid #007bff; margin-top: 15px; }
        .error-box { background-color: #fde8e8; padding: 15px; border-left: 5px solid #e11d48; color: #9f1239; }
    </style>
</head>
<body>

    <h2>Практична робота: Завдання 2 (Метод GET)</h2>

    <?php
    // 1. Перевіряємо за допомогою isset(), чи передані змінні 'a' та 'b' в URL-адресі
    if (isset($_GET['a']) && isset($_GET['b'])) {
        
        // 2. Отримуємо значення з масиву $_GET та примусово приводимо їх до типу Integer (ціле число)
        $a = (int)$_GET['a'];
        $b = (int)$_GET['b'];

        // 3. Виводимо отримані числа на екран
        echo "<div class='result-box'>";
        echo "<p>Отримані числа: <b>a = $a</b>, <b>b = $b</b></p>";
        echo "<hr>";

        // 4. Математичні обчислення та їх виведення
        echo "<p><b>Сума ($a + $b):</b> " . ($a + $b) . "</p>";
        echo "<p><b>Різниця ($a - $b):</b> " . ($a - $b) . "</p>";
        echo "<p><b>Добуток ($a * $b):</b> " . ($a * $b) . "</p>";

        // 5. Логічна перевірка: ділити на нуль не можна!
        if ($b !== 0) {
            echo "<p><b>Частка ($a / $b):</b> " . ($a / $b) . "</p>";
        } else {
            echo "<p><b>Частка:</b> <span style='color: red;'>Помилка! На 0 ділити не можна.</span></p>";
        }
        echo "</div>";

    } else {
        // Якщо користувач просто відкрив сторінку без параметрів, показуємо підказку
        echo "<div class='error-box'>";
        echo "<h4>Параметри не знайдено!</h4>";
        echo "Будь ласка, передайте змінні <b>a</b> та <b>b</b> через адресний рядок.<br>";
        echo "Приклад посилання: <code>http://localhost/пр8/task2.php?a=12&b=4</code>";
        echo "</div>";
    }
    ?>

</body>
</html>