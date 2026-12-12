<?php
// Mahsulot va savatcha bilan ishlovchi umumiy funksiyalar.

/** Qidiruv, kategoriya, chegirma va saralash bo'yicha mahsulotlar. */
function find_products(array $filter = []): array
{
    $sql = 'SELECT p.*, c.name AS category, c.slug, c.placeholder
            FROM products p JOIN categories c ON c.id = p.category_id WHERE 1=1';
    $params = [];

    if (!empty($filter['search'])) {
        // % va _ belgilarini oddiy matn sifatida qidirish
        $like = '%' . addcslashes(mb_substr($filter['search'], 0, 60), '%_\\') . '%';
        $sql .= ' AND (p.name LIKE ? OR p.specs LIKE ? OR c.name LIKE ?)';
        array_push($params, $like, $like, $like);
    }
    if (!empty($filter['category'])) {
        $sql .= ' AND c.slug = ?';
        $params[] = $filter['category'];
    }
    if (!empty($filter['discount'])) {
        $sql .= ' AND p.old_price IS NOT NULL AND p.old_price > p.price';
    }

    // ORDER BY ga faqat oldindan belgilangan qiymatlar qo'yiladi (oq ro'yxat)
    $orders = [
        'popular' => 'p.popularity DESC, p.id',
        'cheap'   => 'p.price ASC, p.id',
        'exp'     => 'p.price DESC, p.id',
        'new'     => 'p.id DESC',
    ];
    $sql .= ' ORDER BY ' . ($orders[$filter['sort'] ?? ''] ?? $orders['popular']);

    return q($sql, $params)->fetchAll();
}

/** Rasm manzilini URL ko'rinishiga keltirish (nomdagi bo'shliqlar uchun). */
function image_url(string $path): string
{
    return implode('/', array_map('rawurlencode', explode('/', $path)));
}

/** Bitta mahsulot kartasi (HTML). Sahifa va AJAX bir xil shablondan foydalanadi. */
function product_card(array $p): string
{
    $discount = $p['old_price'] && $p['old_price'] > $p['price'];
    ob_start(); ?>
    <div class="col-12 col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm border-0 mahsulot-karta position-relative">
        <?php if ($discount): ?>
          <span class="badge bg-danger position-absolute top-0 start-0 m-3">-<?= round(100 - $p['price'] / $p['old_price'] * 100) ?>% Chegirma</span>
        <?php endif; ?>
        <button type="button" class="btn btn-light btn-sm rounded-circle position-absolute top-0 end-0 m-2 sevimli-btn"
                data-id="<?= (int) $p['id'] ?>" aria-label="Sevimlilarga qo'shish"><i class="bi bi-heart"></i></button>
        <div class="rasm-qutisi p-3 d-flex align-items-center justify-content-center">
          <img src="<?= e(image_url($p['image'] ?: $p['placeholder'])) ?>" data-zaxira="<?= e($p['placeholder']) ?>"
               class="img-fluid" alt="<?= e($p['name']) ?>">
        </div>
        <div class="card-body d-flex flex-column">
          <small class="text-uppercase text-muted fw-semibold"><?= e($p['category']) ?></small>
          <h5 class="card-title mt-1"><?= e($p['name']) ?></h5>
          <div class="mt-auto pt-2">
            <span class="fs-5 fw-bold d-block"><?= e(money($p['price'])) ?></span>
            <?php if ($discount): ?>
              <small class="text-decoration-line-through text-muted"><?= e(money($p['old_price'])) ?></small>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 pb-3 d-grid gap-2">
          <button type="button" class="btn btn-outline-primary fw-semibold savatcha-btn" data-id="<?= (int) $p['id'] ?>"
                  <?= $p['stock'] < 1 ? 'disabled' : '' ?>>
            <i class="bi bi-cart-plus me-1"></i> <?= $p['stock'] < 1 ? "Sotuvda yo'q" : "Savatchaga qo'shish" ?>
          </button>
          <button type="button" class="btn btn-link btn-sm korish-btn" data-id="<?= (int) $p['id'] ?>">
            <i class="bi bi-eye me-1"></i> Tezkor ko'rish
          </button>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}

/** Sessiyadagi savatchani bazadagi narxlar bilan hisoblash. */
function cart_data(): array
{
    $cart = $_SESSION['cart'] ?? [];
    $items = [];
    $total = 0;
    $count = 0;
    if ($cart) {
        $marks = implode(',', array_fill(0, count($cart), '?'));
        foreach (q("SELECT id, name, price, stock FROM products WHERE id IN ($marks)", array_keys($cart)) as $p) {
            $qty = min($cart[$p['id']], (int) $p['stock']);
            if ($qty < 1) continue;
            $items[] = ['id' => (int) $p['id'], 'name' => $p['name'], 'price' => (int) $p['price'],
                        'qty' => $qty, 'sum' => $p['price'] * $qty];
            $total += $p['price'] * $qty;
            $count += $qty;
        }
    }
    return ['items' => $items, 'total' => $total, 'count' => $count];
}

/** Buyurtma mahsulotlarini omborga qaytarish ($sign = 1) yoki ombordan ayirish ($sign = -1). */
function move_stock(int $orderId, int $sign): bool
{
    foreach (q('SELECT product_id, qty FROM order_items WHERE order_id = ? AND product_id IS NOT NULL', [$orderId])->fetchAll() as $i) {
        if ($sign > 0) {
            q('UPDATE products SET stock = stock + ? WHERE id = ?', [$i['qty'], $i['product_id']]);
        } elseif (q('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                [$i['qty'], $i['product_id'], $i['qty']])->rowCount() === 0) {
            return false;
        }
    }
    return true;
}
