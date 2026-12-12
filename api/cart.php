<?php
// AJAX: savatcha (sessiyada saqlanadi).
require __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_out(['ok' => true] + cart_data());
}
require_post();

$action = post('action');
$id = (int) post('product_id');
$cart = $_SESSION['cart'] ?? [];

if ($action === 'remove') {
    unset($cart[$id]);
} elseif ($action === 'add' || $action === 'set') {
    $p = q('SELECT stock FROM products WHERE id = ?', [$id])->fetch();
    if (!$p) fail('Mahsulot topilmadi.', [], 404);
    $qty = $action === 'add' ? ($cart[$id] ?? 0) + 1 : (int) post('qty');
    if ($qty < 1) {
        unset($cart[$id]);
    } elseif ($qty > min(10, (int) $p['stock'])) {
        fail("Bu mahsulotdan ko'pi bilan " . min(10, (int) $p['stock']) . " ta olish mumkin.");
    } else {
        $cart[$id] = $qty;
    }
} else {
    fail("Noma'lum amal.");
}

$_SESSION['cart'] = $cart;
json_out(['ok' => true] + cart_data());
