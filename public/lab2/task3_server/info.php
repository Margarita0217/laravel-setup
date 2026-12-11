<?php
declare(strict_types=1);

// якщо метод запиту не POST - перенаправляємо на іншу сторінку
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?from=redirect');
    exit;
}

// беремо потрібні змінні з $_SERVER (якщо чогось немає - пишемо "невідомо")
$ip        = $_SERVER['REMOTE_ADDR'] ?? 'невідомо';
$browser   = $_SERVER['HTTP_USER_AGENT'] ?? 'невідомо';
$phpSelf   = $_SERVER['PHP_SELF'] ?? 'невідомо';
$method    = $_SERVER['REQUEST_METHOD'];
$filePath  = $_SERVER['SCRIPT_FILENAME'] ?? 'невідомо';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Інформація про сервер і запит</title>
</head>
<body>
    <h1>Інформація про сервер і запит</h1>

    <ul>
        <li><b>IP-адреса клієнта:</b> <?= htmlspecialchars($ip, ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Браузер (HTTP_USER_AGENT):</b> <?= htmlspecialchars($browser, ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Назва скрипта (PHP_SELF):</b> <?= htmlspecialchars($phpSelf, ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Метод запиту:</b> <?= htmlspecialchars($method, ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Шлях до файлу на сервері:</b> <?= htmlspecialchars($filePath, ENT_QUOTES, 'UTF-8') ?></li>
    </ul>

    <p><a href="index.php">Назад</a></p>
</body>
</html>
