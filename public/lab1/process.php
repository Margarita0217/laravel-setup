<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
</head>
<body>
<?php
// дані мають прийти з форми методом POST, інакше показуємо помилку
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Помилка: форму потрібно відправити методом POST.</p>";
    echo '<p><a href="index.html">Повернутися до форми</a></p>';
    exit;
}

// беремо дані з форми, якщо поля немає — буде порожній рядок
$firstRaw = $_POST['first_name'] ?? '';
$lastRaw  = $_POST['last_name'] ?? '';

$errors = [];     // сюди збираємо всі помилки
$firstName = '';
$lastName  = '';

// спочатку перевіряємо, що це текст (а не масив чи щось інше)
// робимо це до trim(), бо trim() на масиві видасть помилку
if (!is_string($firstRaw) || !is_string($lastRaw)) {
    $errors[] = "Дані мають бути текстовими.";
} else {
    // прибираємо пробіли на початку і в кінці
    $firstName = trim($firstRaw);
    $lastName  = trim($lastRaw);

    // перевіряємо, чи поля не порожні
    if ($firstName === '') {
        $errors[] = "Поле «Ім'я» не заповнене.";
    }
    if ($lastName === '') {
        $errors[] = "Поле «Прізвище» не заповнене.";
    }

    // дозволяємо тільки літери, пробіл, дефіс і апостроф
    $pattern = "/^[\p{L}\s'’ʼ-]+$/u";
    if ($firstName !== '' && !preg_match($pattern, $firstName)) {
        $errors[] = "Ім'я може містити лише літери.";
    }
    if ($lastName !== '' && !preg_match($pattern, $lastName)) {
        $errors[] = "Прізвище може містити лише літери.";
    }
}

if (!empty($errors)) {
    // якщо є помилки — виводимо їх списком
    echo "<h1>Помилка введення</h1><ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
    echo '<p><a href="index.html">Повернутися до форми</a></p>';
} else {
    // замінюємо спецсимволи, щоб в ім'я не можна було вставити html-код
    $safeFirst = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
    $safeLast  = htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8');

    // якщо все гаразд — вітаємо користувача
    echo "<h1>Вітаю, $safeFirst $safeLast!</h1>";
    echo '<p><a href="index.html">Назад</a></p>';
}
?>
</body>
</html>
