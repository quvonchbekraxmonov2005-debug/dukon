<?php
require __DIR__ . '/includes/init.php';
$me = current_user();
if (!$me) { header('Location: login.php'); exit; }
$title = 'Shaxsiy kabinet - TexnoDunyo';
$scripts = ['profile.js'];
require __DIR__ . '/includes/header.php';
?>
<main class="container my-4">
  <h2 class="fw-bold mb-3">Salom, <span id="ismSarlavha"><?= e($me['full_name']) ?></span>!</h2>
  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <div class="card shadow-sm border-0"><div class="card-body">
        <h5 class="fw-bold">Ma'lumotlarim</h5>
        <form id="profilForma" method="post" novalidate>
          <div class="mb-2"><label class="form-label" for="full_name">Ism</label>
            <input class="form-control" id="full_name" name="full_name" value="<?= e($me['full_name']) ?>"><div class="invalid-feedback"></div></div>
          <div class="mb-2"><label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($me['email']) ?>"><div class="invalid-feedback"></div></div>
          <div class="mb-2"><label class="form-label" for="phone">Telefon</label>
            <input type="tel" class="form-control" id="phone" name="phone" data-telefon value="<?= e($me['phone']) ?>"><div class="invalid-feedback"></div></div>
          <div class="mb-3"><label class="form-label" for="password">Yangi parol (ixtiyoriy)</label>
            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password"><div class="invalid-feedback"></div></div>
          <button class="btn btn-primary w-100" type="submit">Saqlash</button>
        </form>
      </div></div>
    </div>
    <div class="col-12 col-lg-8">
      <div class="card shadow-sm border-0"><div class="card-body">
        <h5 class="fw-bold">Buyurtmalarim</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>№</th><th>Mahsulotlar</th><th>Jami</th><th>Holat</th><th>Sana</th><th></th></tr></thead>
            <tbody id="buyurtmalarim"></tbody>
          </table>
        </div>
      </div></div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
