<?php
declare(strict_types=1);

// папка з завантаженими файлами
$uploadDir = __DIR__ . '/uploads/';

$files = [];

if (is_dir($uploadDir)) {
    // scandir повертає всі елементи папки
    foreach (scandir($uploadDir) as $item) {
        // пропускаємо ".", ".." та приховані файли (наприклад, .gitkeep)
        if ($item[0] === '.') {
            continue;
        }
        // беремо тільки файли, папки нам не потрібні
        if (is_file($uploadDir . $item)) {
            $files[] = $item;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список файлів</title>
</head>
<body>
    <h1>Список завантажених файлів</h1>

    <?php if (empty($files)): ?>
        <p>У папці uploads поки що немає файлів.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($files as $name): ?>
                <li>
                    <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                    (<?= round(filesize($uploadDir . $name) / 1024, 2) ?> КБ)
                    — <a href="uploads/<?= rawurlencode($name) ?>" download>Завантажити</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><a href="index.html">Назад до форми</a></p>
</body>
</html>
