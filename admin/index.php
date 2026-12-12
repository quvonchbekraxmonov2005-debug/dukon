<?php
require __DIR__ . '/../includes/init.php';
if (!current_user()) { header('Location: ../login.php'); exit; }
if (!is_admin()) {
    http_response_code(403);
    exit("Bu sahifa faqat administrator uchun. <a href='../index.php'>Bosh sahifa</a>");
}
$base = '../';
$title = 'Admin panel - TexnoDunyo';
$scripts = ['admin.js'];
$categories = q('SELECT id, name FROM categories ORDER BY id')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<main class="container my-4">
  <h2 class="fw-bold mb-3"><i class="bi bi-speedometer2 me-2"></i>Admin panel</h2>

  <div class="row g-3 mb-4" id="statistika"></div>
  <p class="text-muted" id="topSotuv"></p>

  <ul class="nav nav-tabs mb-3">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMahsulot" type="button">Mahsulotlar</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabBuyurtma" type="button">Buyurtmalar</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabUser" type="button">Foydalanuvchilar</button></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="tabMahsulot">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="btn btn-success" id="yangiMahsulot"><i class="bi bi-plus-lg me-1"></i>Mahsulot qo'shish</button>
        <input type="search" class="form-control w-auto" id="adminQidiruv" placeholder="Qidirish...">
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>ID</th><th>Nomi</th><th>Kategoriya</th><th>Narxi</th><th>Omborda</th><th class="text-end">Amallar</th></tr></thead>
          <tbody id="mahsulotJadval"></tbody>
        </table>
      </div>
    </div>

    <div class="tab-pane fade" id="tabBuyurtma">
      <select class="form-select w-auto mb-3" id="holatFiltr">
        <option value="">Barcha holatlar</option><option value="yangi">Yangi</option><option value="jarayonda">Jarayonda</option>
        <option value="yetkazildi">Yetkazildi</option><option value="bekor">Bekor qilingan</option>
      </select>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>№</th><th>Mijoz</th><th>Mahsulotlar</th><th>Jami</th><th>Holat</th><th></th></tr></thead>
          <tbody id="buyurtmaJadval"></tbody>
        </table>
      </div>
    </div>

    <div class="tab-pane fade" id="tabUser">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead><tr><th>ID</th><th>Ism</th><th>Login</th><th>Email</th><th>Rol</th><th>Buyurtmalar</th><th></th></tr></thead>
          <tbody id="userJadval"></tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<div class="modal fade" id="mahsulotModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="mahsulotForma" method="post" enctype="multipart/form-data" novalidate>
        <div class="modal-header"><h5 class="modal-title" id="modalSarlavha">Mahsulot</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Yopish"></button></div>
        <div class="modal-body row g-3">
          <input type="hidden" name="id">
          <div class="col-md-8"><label class="form-label">Nomi</label><input class="form-control" name="name" maxlength="120"><div class="invalid-feedback"></div></div>
          <div class="col-md-4"><label class="form-label">Kategoriya</label>
            <select class="form-select" name="category_id">
              <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
            </select><div class="invalid-feedback"></div></div>
          <div class="col-12"><label class="form-label">Xususiyat</label><input class="form-control" name="specs" maxlength="150"><div class="invalid-feedback"></div></div>
          <div class="col-12"><label class="form-label">Tavsif</label><textarea class="form-control" name="description" rows="3" maxlength="1000"></textarea><div class="invalid-feedback"></div></div>
          <div class="col-md-3"><label class="form-label">Narxi (so'm)</label><input type="number" class="form-control" name="price"><div class="invalid-feedback"></div></div>
          <div class="col-md-3"><label class="form-label">Eski narxi</label><input type="number" class="form-control" name="old_price"><div class="invalid-feedback"></div></div>
          <div class="col-md-3"><label class="form-label">Kafolat (oy)</label><input type="number" class="form-control" name="warranty_months" value="12"><div class="invalid-feedback"></div></div>
          <div class="col-md-3"><label class="form-label">Omborda</label><input type="number" class="form-control" name="stock" value="10"><div class="invalid-feedback"></div></div>
          <div class="col-12"><label class="form-label">Rasm (jpg, png, webp, avif; 2 MB gacha)</label><input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,.webp,.avif"><div class="invalid-feedback"></div></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button><button type="submit" class="btn btn-primary">Saqlash</button></div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
