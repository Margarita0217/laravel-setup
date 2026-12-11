<?php
declare(strict_types=1);

session_start();

// скільки секунд можна бути неактивним (5 хвилин = 300 секунд)
// для перевірки можна тимчасово поставити 10
$timeout = 300;

$validLogin    = 'admin';
$validPassword = '12345';

$error = '';

// перевіряємо час активності при кожному завантаженні сторінки
if (isset($_SESSION['user'])) {
    if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > $timeout) {
        // користувач мовчав занадто довго - завершуємо сесію
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?expired=1');
        exit;
    }
    // оновлюємо час останньої активності
    $_SESSION['last_activity'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $login    = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($login) || !is_string($password)) {
            $error = "Дані мають бути текстовими.";
        } elseif (hash_equals($validLogin, $login) && hash_equals($validPassword, $password)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $login;
            // запам'ятовуємо час входу як першу активність
            $_SESSION['last_activity'] = time();
            header('Location: index.php');
            exit;
        } else {
            $error = "Невірний логін або пароль.";
        }
    }

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

$expired = ($_GET['expired'] ?? '') === '1';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пункт 5 — Час активності сесії</title>
</head>
<body>
    <h1>Автоматичне завершення сесії</h1>

    <?php if ($expired): ?>
        <p style="color: red;">Сесію завершено, бо ви були неактивні більше <?= (int)($timeout / 60) ?> хв. Увійдіть знову.</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user'])): ?>
        <h2>Вітаю, <?= htmlspecialchars((string)$_SESSION['user'], ENT_QUOTES, 'UTF-8') ?>!</h2>
        <p>Сесія завершиться, якщо ви не оновлюватимете сторінку
           більше <?= (int)($timeout / 60) ?> хв (це <?= $timeout ?> секунд).</p>
        <p>Оновіть сторінку (F5), щоб обнулити таймер.</p>

        <form method="post">
            <input type="hidden" name="action" value="logout">
            <button type="submit">Вихід</button>
        </form>
    <?php else: ?>
        <?php if ($error !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="action" value="login">
            <p>
                <label for="login">Логін:</label><br>
                <input type="text" id="login" name="login">
            </p>
            <p>
                <label for="password">Пароль:</label><br>
                <input type="password" id="password" name="password">
            </p>
            <button type="submit">Увійти</button>
        </form>
        <p><small>Для перевірки: логін <b>admin</b>, пароль <b>12345</b></small></p>
    <?php endif; ?>
</body>
</html>
