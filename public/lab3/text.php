<?php
declare(strict_types=1);

// файл, у який пишемо текст
$logFile = __DIR__ . '/log.txt';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'] ?? '';

    if (!is_string($text)) {
        $error = "Дані мають бути текстовими.";
    } else {
        $text = trim($text);

        if ($text === '') {
            $error = "Введіть текст.";
        } elseif (strlen($text) > 1000) {
            $error = "Текст занадто довгий (максимум 1000 символів).";
        } else {
            // переноси рядків замінюємо пробілами, щоб один запис = один рядок
            $text = str_replace(["\r\n", "\r", "\n"], ' ', $text);

            // додаємо дату і текст в кінець файлу
            $line = date('d.m.Y H:i:s') . ' — ' . $text . PHP_EOL;

            // FILE_APPEND дописує в кінець, а не стирає файл
            if (file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX) === false) {
                $error = "Не вдалося записати у файл.";
            } else {
                // перенаправляємо, щоб при оновленні сторінки текст не записався вдруге
                header('Location: text.php?saved=1');
                exit;
            }
        }
    }
}

$saved = ($_GET['saved'] ?? '') === '1';

// читаємо вміст файлу, якщо він існує
$content = '';
if (file_exists($logFile)) {
    $read = file_get_contents($logFile);
    if ($read !== false) {
        $content = $read;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вміст log.txt</title>
</head>
<body>
    <h1>Вміст файлу log.txt</h1>

    <?php if ($saved): ?>
        <p style="color: green;">Текст успішно записано.</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($content === ''): ?>
        <p>Файл поки що порожній.</p>
    <?php else: ?>
        <pre><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php endif; ?>

    <p><a href="index.html">Назад до форми</a></p>
</body>
</html>
