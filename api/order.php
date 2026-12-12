<?php
// AJAX: buyurtmani qabul qilish, tekshirish va bazaga yozish.
require __DIR__ . '/../includes/init.php';
require_post();

$name = post('name');
$phone = post('phone');
$note = post('note');
$choice = post('product');
$delivery = post('delivery') === '1' ? 1 : 0;

$errors = errors_only([
    'name'  => v_name($name),
    'phone' => v_phone($phone),
    'note'  => mb_strlen($note) > 300 ? "Izoh 300 belgidan oshmasin."
             : ($delivery && mb_strlen($note) < 5 ? "Yetkazib berish uchun manzilni yozing." : null),
]);

// Nima buyurtma qilinyapti: savatchami yoki tanlangan bitta qurilmami
$lines = $choice === 'cart' ? ($_SESSION['cart'] ?? []) : [(int) $choice => 1];
if (!$lines) $errors['product'] = "Savatcha bo'sh.";
if ($errors) fail("Formani to'g'ri to'ldiring.", $errors);

$pdo = db();
$pdo->beginTransaction(); // hammasi yoziladi yoki hech narsa yozilmaydi
try {
    $items = [];
    $total = 0;
    foreach ($lines as $productId => $qty) {
        $p = q('SELECT id, name, price, stock FROM products WHERE id = ? FOR UPDATE', [$productId])->fetch();
        if (!$p || $p['stock'] < $qty) {
            $pdo->rollBack();
            fail($p ? "\"{$p['name']}\" omborda yetarli emas." : 'Mahsulot topilmadi.');
        }
        $items[] = [$p, $qty];
        $total += $p['price'] * $qty;
    }

    q('INSERT INTO orders (user_id, customer_name, phone, note, delivery, total) VALUES (?, ?, ?, ?, ?, ?)',
        [current_user()['id'] ?? null, $name, $phone, $note, $delivery, $total]);
    $orderId = (int) $pdo->lastInsertId();

    foreach ($items as [$p, $qty]) {
        q('INSERT INTO order_items (order_id, product_id, product_name, price, qty) VALUES (?, ?, ?, ?, ?)',
            [$orderId, $p['id'], $p['name'], $p['price'], $qty]);
        q('UPDATE products SET stock = stock - ?, popularity = popularity + ? WHERE id = ?', [$qty, $qty, $p['id']]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    fail('Buyurtmani saqlashda xatolik yuz berdi.', [], 500);
}

if ($choice === 'cart') unset($_SESSION['cart']);
json_out(['ok' => true, 'message' => "Buyurtma №$orderId qabul qilindi. Jami: " . money($total)] + ['cart' => cart_data()]);
