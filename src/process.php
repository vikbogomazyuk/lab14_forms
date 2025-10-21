<?php
require __DIR__ . '/../vendor/autoload.php';
use Respect\Validation\Validator as v;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $errors = [];


    // !!! ЦЕ МІСЦЕ, ДЕ ТИ ЗАМІНЮЄШ СТАРУ ЛОГІКУ !!!

    // НОВА ЛОГІКА: Перевірка, що ім'я - це рядок і він не порожній
    if (!v::stringType()->notEmpty()->validate($name)) {
        $errors[] = "Поле 'Ім'я' не може бути порожнім.";
    }

    // НОВА ЛОГІКА: Перевірка коректності email
    if (!v::email()->validate($email)) {
        $errors[] = "Введіть коректний email.";
    }

    // ----------------------------------------------------
    
    if ($errors) {
        echo "<p class='error'>Виникли помилки:</p><ul>";
        foreach ($errors as $err) {
            echo "<li>" . htmlspecialchars($err) . "</li>";
        }
        // Примітка: змінено посилання назад на коректний шлях
        echo "</ul><a href='../public/form.html'>Назад до форми</a>";
    } 
    else {
        echo "<p>Дякуємо, <b>" . htmlspecialchars($name) . "</b>!</p>";
        echo "<p>Ми зв'яжемося з вами на <b>" . htmlspecialchars($email) . "</b>.</p>";
    }
} 
else {
    // Примітка: змінено посилання назад на коректний шлях
    echo "Будь ласка, відкрийте <a href='../public/form.html'>форму</a>";
}
?>