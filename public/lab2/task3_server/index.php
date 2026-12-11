<?php
declare(strict_types=1);

// якщо сюди перекинуло з info.php, покажемо повідомлення
$redirected = ($_GET['from'] ?? '') === 'redirect';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пункт 3 — $_SERVER</title>
</head>
<body>
    <h1>Робота з $_SERVER</h1>

    <?php if ($redirected): ?>
        <p style="color: red;">Вас перенаправило сюди, бо info.php відкрили не методом POST.</p>
    <?php endif; ?>

    <p>Натисніть кнопку, щоб побачити інформацію про сервер і запит.</p>

    <!-- кнопка відправляє POST-запит на info.php -->
    <form action="info.php" method="post">
        <button type="submit">Показати інформацію</button>
    </form>

    <p>Якщо відкрити <a href="info.php">info.php</a> простим посиланням (це GET),
       то нас автоматично поверне назад сюди.</p>
</body>
</html>
