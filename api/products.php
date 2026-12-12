<?php
// AJAX: mahsulotlar ro'yxati (filtr, qidiruv, saralash) va bitta mahsulot.
require __DIR__ . '/../includes/init.php';

if (get('action') === 'show') {
    $p = q('SELECT p.*, c.name AS category, c.placeholder FROM products p
            JOIN categories c ON c.id = p.category_id WHERE p.id = ?', [(int) get('id')])->fetch();
    if (!$p) fail('Mahsulot topilmadi.', [], 404);
    $p['image_url'] = image_url($p['image'] ?: $p['placeholder']);
    $p['price_text'] = money($p['price']);
    json_out(['ok' => true, 'product' => $p]);
}

$rows = find_products([
    'search'   => get('search'),
    'category' => get('category'),
    'sort'     => get('sort'),
    'discount' => get('discount') === '1',
]);
json_out(['ok' => true, 'count' => count($rows), 'html' => implode('', array_map('product_card', $rows))]);
