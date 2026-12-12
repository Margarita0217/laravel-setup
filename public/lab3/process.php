<?php
declare(strict_types=1);

// максимальний розмір файлу: 2 МБ у байтах
const MAX_SIZE = 2 * 1024 * 1024;

// які розширення дозволені
$allowedExt = ['png', 'jpg', 'jpeg'];

// які типи (mime) дозволені, їх перевіряємо вже по вмісту файлу
$allowedMime = ['image/png', 'image/jpeg'];

// папка, куди зберігаємо файли
$uploadDir = __DIR__ . '/uploads/';

$errors = [];      // сюди збираємо помилки
$notice = '';      // повідомлення, якщо змінили назву файлу
$result = null;    // сюди запишемо інформацію про файл, якщо все вдалось

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = "Форму потрібно відправити методом POST.";
} elseif (
    !isset($_FILES['userfile'])
    || !is_string($_FILES['userfile']['name'])
    || !is_int($_FILES['userfile']['error'])
) {
    // якщо в $_FILES щось не те (наприклад, масив файлів)
    $errors[] = "Файл не було передано.";
} else {
    $file = $_FILES['userfile'];
    $code = $file['error'];

    // дивимось код помилки, який поставив PHP
    if ($code === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Ви не вибрали файл.";
    } elseif ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
        $errors[] = "Файл занадто великий (максимум 2 МБ).";
    } elseif ($code !== UPLOAD_ERR_OK) {
        $errors[] = "Помилка завантаження файлу (код $code).";
    } elseif (!is_uploaded_file($file['tmp_name'])) {
        // перевіряємо, що файл справді прийшов через форму
        $errors[] = "Файл не був завантажений через форму.";
    } else {
        // прибираємо з імені шлях, лишаємо тільки назву
        $originalName = basename($file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // перевірка розміру
        if ($file['size'] > MAX_SIZE) {
            $errors[] = "Файл занадто великий (максимум 2 МБ).";
        }

        // перевірка розширення
        if (!in_array($ext, $allowedExt, true)) {
            $errors[] = "Дозволені лише файли png, jpg, jpeg.";
        }

        // перевіряємо, що це справді картинка (а не текст з розширенням .png)
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || !in_array($imageInfo['mime'], $allowedMime, true)) {
            $errors[] = "Файл не є коректним зображенням.";
        }

        if (empty($errors)) {
            // робимо безпечне ім'я: тільки літери, цифри, _ і -
            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
            $baseName = preg_replace('/[^\p{L}\p{N}_-]/u', '_', $baseName);
            if ($baseName === null || $baseName === '' || strlen($baseName) > 100) {
                $baseName = 'file';
            }
            $savedName = $baseName . '.' . $ext;

            // створюємо папку uploads, якщо її ще немає
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // якщо файл з таким ім'ям вже є - додаємо до імені дату і випадкове число
            while (file_exists($uploadDir . $savedName)) {
                $savedName = $baseName . '_' . date('Ymd_His') . '_' . random_int(100, 999) . '.' . $ext;
                $notice = "Файл з таким ім'ям уже існував, тому до назви додано унікальний суфікс.";
            }

            // переносимо файл з тимчасової папки в uploads
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $savedName)) {
                $result = [
                    'original' => $originalName,
                    'saved'    => $savedName,
                    'type'     => $imageInfo['mime'],
                    'size_kb'  => round($file['size'] / 1024, 2),
                ];
            } else {
                $errors[] = "Не вдалося зберегти файл на сервері.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат завантаження</title>
</head>
<body>
<?php if ($result !== null): ?>
    <h1>Файл успішно завантажено</h1>

    <?php if ($notice !== ''): ?>
        <p style="color: darkorange;"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <ul>
        <li><b>Ім'я файлу:</b> <?= htmlspecialchars($result['original'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Збережено як:</b> <?= htmlspecialchars($result['saved'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Тип:</b> <?= htmlspecialchars($result['type'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><b>Розмір:</b> <?= $result['size_kb'] ?> КБ</li>
    </ul>

    <!-- атрибут download змушує браузер завантажити файл -->
    <p>
        <a href="uploads/<?= rawurlencode($result['saved']) ?>" download>Завантажити файл</a>
    </p>
    <p>
        <img src="uploads/<?= rawurlencode($result['saved']) ?>" alt="Завантажене зображення" style="max-width: 300px;">
    </p>
<?php else: ?>
    <h1>Помилка завантаження</h1>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>
    <a href="index.html">Назад до форми</a> |
    <a href="list.php">Список файлів</a>
</p>
</body>
</html>
