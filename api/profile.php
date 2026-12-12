<?php
// AJAX: shaxsiy kabinet (faqat tizimga kirgan foydalanuvchi).
require __DIR__ . '/../includes/init.php';

$me = current_user();
if (!$me) fail('Avval tizimga kiring.', [], 401);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $orders = q("SELECT o.id, o.total, o.status, o.created_at,
                        GROUP_CONCAT(CONCAT(i.product_name, ' × ', i.qty) SEPARATOR ', ') AS items
                 FROM orders o JOIN order_items i ON i.order_id = o.id
                 WHERE o.user_id = ? GROUP BY o.id ORDER BY o.id DESC", [$me['id']])->fetchAll();
    json_out(['ok' => true, 'orders' => $orders]);
}
require_post();

if (post('action') === 'cancel') {
    $id = (int) post('id');
    db()->beginTransaction();
    // faqat o'zining va hali "yangi" holatdagi buyurtmasini bekor qila oladi
    $done = q("UPDATE orders SET status = 'bekor' WHERE id = ? AND user_id = ? AND status = 'yangi'", [$id, $me['id']])->rowCount();
    if ($done) move_stock($id, 1);
    db()->commit();
    $done ? json_out(['ok' => true, 'message' => 'Buyurtma bekor qilindi.']) : fail("Bu buyurtmani bekor qilib bo'lmaydi.");
}

if (post('action') === 'update') {
    $name = post('full_name');
    $email = post('email');
    $phone = post('phone');
    $pass = raw('password');
    $errors = errors_only([
        'full_name' => v_name($name),
        'email'     => v_email($email),
        'phone'     => v_phone($phone),
        'password'  => $pass === '' ? null : v_password($pass),
    ]);
    if (!isset($errors['email']) && q('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$email, $me['id']])->fetch()) {
        $errors['email'] = "Bu email band.";
    }
    if ($errors) fail("Formani to'g'ri to'ldiring.", $errors);

    q('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?', [$name, $email, $phone, $me['id']]);
    if ($pass !== '') {
        q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $me['id']]);
        q('DELETE FROM remember_tokens WHERE user_id = ?', [$me['id']]);
    }
    json_out(['ok' => true, 'message' => "Ma'lumotlar saqlandi.", 'full_name' => $name]);
}

fail("Noma'lum amal.");
