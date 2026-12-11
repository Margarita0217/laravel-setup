<?php
declare(strict_types=1);

$error = '';

// дивимось, чи натиснули кнопку на формі
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // кнопка "Зберегти" - записуємо ім'я в cookie
    if ($action === 'save') {
        $name = $_POST['username'] ?? '';

        if (!is_string($name)) {
            $error = "Дані мають бути текстовими.";
        } else {
            $name = trim($name);

            if ($name === '') {
                $error = "Введіть ім'я.";
            } elseif (strlen($name) > 100) {
                // кирилична літера займає 2 байти, тому 100 байтів це десь 50 літер
                $error = "Ім'я занадто довге.";
            } elseif (!preg_match("/^[\p{L}\s'’ʼ-]+$/u", $name)) {
                $error = "Ім'я може містити лише літери.";
            } else {
                // cookie на 7 днів: поточний час + 7 * 24 години * 60 хв * 60 сек
                setcookie('username', $name, time() + 7 * 24 * 60 * 60);

                // перезавантажуємо сторінку, щоб cookie одразу з'явилась
                header('Location: index.php');
                exit;
            }
        }
    }

    // кнопка "Видалити cookie" - ставимо час у минуле, браузер її видаляє
    if ($action === 'delete') {
        setcookie('username', '', time() - 3600);
        header('Location: index.php');
        exit;
    }
}

// беремо ім'я з cookie, якщо воно там є
$savedName = $_COOKIE['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пункт 1 — $_COOKIE</title>
</head>
<body>
    <h1>Робота з $_COOKIE</h1>

    <?php if (is_string($savedName) && $savedName !== ''): ?>
        <!-- cookie вже є, тому вітаємо користувача -->
        <h2>Вітаю знову, <?= htmlspecialchars($savedName, ENT_QUOTES, 'UTF-8') ?>!</h2>

        <form method="post">
            <input type="hidden" name="action" value="delete">
            <button type="submit">Видалити cookie</button>
        </form>
        <hr>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="action" value="save">
        <p>
            <label for="username">Ваше ім'я:</label><br>
            <input type="text" id="username" name="username">
        </p>
        <button type="submit">Зберегти</button>
    </form>
</body>
</html>
