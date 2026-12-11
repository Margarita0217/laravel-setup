<?php
declare(strict_types=1);

session_start();

// список товарів: id => назва і ціна
$products = [
    1 => ['name' => 'Ноутбук',    'price' => 25000],
    2 => ['name' => 'Мишка',      'price' => 500],
    3 => ['name' => 'Клавіатура', 'price' => 1200],
    4 => ['name' => 'Навушники',  'price' => 1500],
];

// корзина зберігається в сесії
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// попередні покупки беремо з cookie (вони зберігаються як json)
$history = [];
if (isset($_COOKIE['history']) && is_string($_COOKIE['history'])) {
    $decoded = json_decode($_COOKIE['history'], true);
    if (is_array($decoded)) {
        foreach ($decoded as $id => $qty) {
            // залишаємо тільки існуючі товари з нормальною кількістю
            if (isset($products[(int)$id]) && is_numeric($qty) && (int)$qty > 0) {
                $history[(int)$id] = (int)$qty;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // додати товар в корзину (сесія)
    if ($action === 'add') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id !== false && isset($products[$id])) {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        }
    }

    // очистити корзину
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
    }

    // оформити покупку: переносимо корзину в cookie як "попередні покупки"
    if ($action === 'checkout' && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id => $qty) {
            $history[$id] = ($history[$id] ?? 0) + $qty;
        }
        // cookie на 30 днів
        setcookie('history', json_encode($history), time() + 30 * 24 * 60 * 60);
        $_SESSION['cart'] = [];
    }

    // видалити історію покупок (cookie)
    if ($action === 'clear_history') {
        setcookie('history', '', time() - 3600);
    }

    header('Location: index.php');
    exit;
}

// рахуємо суму корзини
$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    if (isset($products[$id])) {
        $total += $products[$id]['price'] * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Пункт 4 — Корзина покупок</title>
</head>
<body>
    <h1>Корзина покупок</h1>

    <h2>Товари</h2>
    <ul>
        <?php foreach ($products as $id => $product): ?>
            <li>
                <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                — <?= $product['price'] ?> грн
                <form method="post" style="display: inline;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit">Додати</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Моя корзина (сесія)</h2>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Корзина порожня.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION['cart'] as $id => $qty): ?>
                <?php if (isset($products[$id])): ?>
                    <li><?= htmlspecialchars($products[$id]['name'], ENT_QUOTES, 'UTF-8') ?> × <?= (int)$qty ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <p><b>Разом: <?= $total ?> грн</b></p>

        <form method="post" style="display: inline;">
            <input type="hidden" name="action" value="checkout">
            <button type="submit">Оформити покупку</button>
        </form>
        <form method="post" style="display: inline;">
            <input type="hidden" name="action" value="clear">
            <button type="submit">Очистити корзину</button>
        </form>
    <?php endif; ?>

    <h2>Попередні покупки (cookie)</h2>
    <?php if (empty($history)): ?>
        <p>Поки що покупок немає.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($history as $id => $qty): ?>
                <li><?= htmlspecialchars($products[$id]['name'], ENT_QUOTES, 'UTF-8') ?> × <?= $qty ?></li>
            <?php endforeach; ?>
        </ul>
        <form method="post">
            <input type="hidden" name="action" value="clear_history">
            <button type="submit">Видалити історію</button>
        </form>
    <?php endif; ?>
</body>
</html>
