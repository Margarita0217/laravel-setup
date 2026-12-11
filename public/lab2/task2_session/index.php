<?php
declare(strict_types=1);

// без цього $_SESSION не працює
session_start();

// правильні логін і пароль
$validLogin    = 'admin';
$validPassword = '12345';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // вхід
    if ($action === 'login') {
        $login    = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($login) || !is_string($password)) {
            $error = "Дані мають бути текстовими.";
        } elseif ($login === '' || $password === '') {
            $error = "Заповніть логін і пароль.";
        } elseif (hash_equals($validLogin, $login) && hash_equals($validPassword, $password)) {
            // новий id сесії після входу, так безпечніше
            session_regenerate_id(true);

            // зберігаємо інформацію про користувача в сесії
            $_SESSION['user'] = $login;
            $_SESSION['login_time'] = date('d.m.Y H:i:s');

            header('Location: index.php');
            exit;
        } else {
            $error = "Невірний логін або пароль.";
        }
    }

    // вихід: чистимо дані сесії і йдемо на головну
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пункт 2 — $_SESSION</title>
</head>
<body>
    <h1>Робота з $_SESSION</h1>

    <?php if (isset($_SESSION['user'])): ?>
        <!-- сесія активна, користувач уже увійшов -->
        <h2>Вітаю, <?= htmlspecialchars((string)$_SESSION['user'], ENT_QUOTES, 'UTF-8') ?>!</h2>
        <p>Ви увійшли о: <?= htmlspecialchars((string)$_SESSION['login_time'], ENT_QUOTES, 'UTF-8') ?></p>

        <form method="post">
            <input type="hidden" name="action" value="logout">
            <button type="submit">Вихід</button>
        </form>
    <?php else: ?>
        <!-- користувач не увійшов, показуємо форму -->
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
