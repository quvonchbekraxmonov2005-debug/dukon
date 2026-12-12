<?php
// AJAX: admin amallari (qo'shish, chiqarish, tahrirlash, o'chirish).
require __DIR__ . '/../includes/init.php';

if (!is_admin()) fail("Ruxsat yo'q.", [], 403);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    switch (get('action')) {
        case 'stats':
            json_out(['ok' => true,
                'stats' => q("SELECT (SELECT COUNT(*) FROM products) AS products,
                                     (SELECT COUNT(*) FROM orders) AS orders,
                                     (SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'bekor') AS revenue,
                                     (SELECT COUNT(*) FROM users) AS users")->fetch(),
                'top' => q("SELECT i.product_name AS name, SUM(i.qty) AS qty FROM order_items i
                            JOIN orders o ON o.id = i.order_id WHERE o.status <> 'bekor'
                            GROUP BY i.product_name ORDER BY qty DESC LIMIT 3")->fetchAll(),
            ]);
        case 'products':
            json_out(['ok' => true, 'rows' => find_products(['search' => get('search'), 'sort' => 'new'])]);
        case 'orders':
            $status = get('status');
            json_out(['ok' => true, 'rows' => q(
                "SELECT o.*, u.username, GROUP_CONCAT(CONCAT(i.product_name, ' × ', i.qty) SEPARATOR ', ') AS items
                 FROM orders o
                 LEFT JOIN users u ON u.id = o.user_id
                 JOIN order_items i ON i.order_id = o.id
                 WHERE (? = '' OR o.status = ?)
                 GROUP BY o.id ORDER BY o.id DESC LIMIT 100", [$status, $status])->fetchAll()]);
        case 'users':
            json_out(['ok' => true, 'rows' => q(
                'SELECT u.id, u.full_name, u.username, u.email, u.role, COUNT(o.id) AS orders
                 FROM users u LEFT JOIN orders o ON o.user_id = u.id GROUP BY u.id ORDER BY u.id')->fetchAll()]);
    }
    fail("Noma'lum amal.");
}
require_post();

/** Yuklangan rasmni tekshirib, uploads/ papkasiga saqlaydi. */
function save_image(array &$errors): ?string
{
    $f = $_FILES['image'] ?? null;
    if (!$f || !is_int($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) {
        $errors['image'] = 'Rasm 2 MB dan oshmasin.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (substr((string) file_get_contents($f['tmp_name'], false, null, 4, 8), 0, 8) === 'ftypavif') $mime = 'image/avif';
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif'];
    if (!isset($types[$mime])) {
        $errors['image'] = 'Faqat jpg, png, webp yoki avif rasm yuklang.';
        return null;
    }
    if ($errors) return null; // boshqa xato bo'lsa fayl saqlanmaydi
    $path = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $path)) {
        $errors['image'] = "Rasmni saqlab bo'lmadi.";
        return null;
    }
    return $path;
}

function delete_upload(string $path): void
{
    if (strpos($path, 'uploads/') === 0) @unlink(__DIR__ . '/../uploads/' . basename($path));
}

$id = (int) post('id');

switch (post('action')) {
    case 'product_save':
        $name = post('name');
        $specs = post('specs');
        $desc = post('description');
        $price = post('price');
        $old = post('old_price');
        $warranty = post('warranty_months');
        $stock = post('stock');
        $category = (int) post('category_id');
        $int = function (string $v, int $min, int $max): bool {
            return ctype_digit($v) && (int) $v >= $min && (int) $v <= $max;
        };
        $errors = errors_only([
            'name'            => mb_strlen($name) < 3 || mb_strlen($name) > 120 ? 'Nomi 3-120 belgi.' : null,
            'specs'           => $specs === '' || mb_strlen($specs) > 150 ? 'Xususiyatni kiriting (150 belgigacha).' : null,
            'description'     => mb_strlen($desc) < 5 || mb_strlen($desc) > 1000 ? 'Tavsif 5-1000 belgi.' : null,
            'price'           => !$int($price, 1000, 1000000000) ? "Narx 1 000 dan 1 000 000 000 gacha butun son." : null,
            'old_price'       => $old !== '' && (!$int($old, 1000, 1000000000) || (int) $old <= (int) $price) ? 'Eski narx yangisidan katta bo\'lsin.' : null,
            'warranty_months' => !$int($warranty, 0, 60) ? '0-60 oy.' : null,
            'stock'           => !$int($stock, 0, 10000) ? '0-10000.' : null,
            'category_id'     => !q('SELECT 1 FROM categories WHERE id = ?', [$category])->fetch() ? 'Kategoriyani tanlang.' : null,
        ]);

        $current = null;
        if ($id) {
            $current = q('SELECT image FROM products WHERE id = ?', [$id])->fetch();
            if (!$current) fail('Mahsulot topilmadi.', [], 404);
        }
        $image = save_image($errors);
        if ($errors) fail("Formani to'g'ri to'ldiring.", $errors);

        $data = [$category, $name, $specs, $desc, (int) $price, $old === '' ? null : (int) $old,
                 (int) $warranty, (int) $stock, $image ?? ($current['image'] ?? '')];
        if ($id) {
            q('UPDATE products SET category_id=?, name=?, specs=?, description=?, price=?, old_price=?,
               warranty_months=?, stock=?, image=? WHERE id=?', array_merge($data, [$id]));
            if ($image) delete_upload($current['image']);
            json_out(['ok' => true, 'message' => 'Mahsulot yangilandi.']);
        }
        q('INSERT INTO products (category_id, name, specs, description, price, old_price, warranty_months, stock, image)
           VALUES (?,?,?,?,?,?,?,?,?)', $data);
        json_out(['ok' => true, 'message' => "Mahsulot qo'shildi."]);

    case 'product_delete':
        $p = q('SELECT image FROM products WHERE id = ?', [$id])->fetch();
        if (!$p) fail('Mahsulot topilmadi.', [], 404);
        q('DELETE FROM products WHERE id = ?', [$id]);
        delete_upload($p['image']);
        unset($_SESSION['cart'][$id]);
        json_out(['ok' => true, 'message' => "Mahsulot o'chirildi."]);

    case 'order_status':
        $new = post('status');
        if (!in_array($new, ['yangi', 'jarayonda', 'yetkazildi', 'bekor'], true)) fail("Noto'g'ri holat.");
        db()->beginTransaction();
        $o = q('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$id])->fetch();
        if (!$o) { db()->rollBack(); fail('Buyurtma topilmadi.', [], 404); }
        // bekor qilinsa mahsulot omborga qaytadi, qayta tiklansa ayiriladi
        if ($new === 'bekor' && $o['status'] !== 'bekor') move_stock($id, 1);
        if ($new !== 'bekor' && $o['status'] === 'bekor' && !move_stock($id, -1)) {
            db()->rollBack();
            fail('Omborda mahsulot yetarli emas.');
        }
        q('UPDATE orders SET status = ? WHERE id = ?', [$new, $id]);
        db()->commit();
        json_out(['ok' => true, 'message' => "Buyurtma №$id holati o'zgartirildi."]);

    case 'order_delete':
        db()->beginTransaction();
        $o = q('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$id])->fetch();
        if (!$o) { db()->rollBack(); fail('Buyurtma topilmadi.', [], 404); }
        if ($o['status'] === 'yangi' || $o['status'] === 'jarayonda') move_stock($id, 1);
        q('DELETE FROM orders WHERE id = ?', [$id]);
        db()->commit();
        json_out(['ok' => true, 'message' => "Buyurtma o'chirildi."]);

    case 'user_delete':
        $done = q("DELETE FROM users WHERE id = ? AND role <> 'admin'", [$id])->rowCount();
        $done ? json_out(['ok' => true, 'message' => "Foydalanuvchi o'chirildi."]) : fail("Bu foydalanuvchini o'chirib bo'lmaydi.");
}

fail("Noma'lum amal.");
