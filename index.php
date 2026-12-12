<?php
require __DIR__ . '/includes/init.php';

$title = 'TexnoDunyo - Telefon va Qurilmalar';
$showCart = true;
$scripts = ['shop.js'];
$products = find_products();
$categories = q('SELECT name, slug FROM categories ORDER BY id')->fetchAll();
$me = current_user();
require __DIR__ . '/includes/header.php';
?>

<!-- SLAYDER -->
<section id="boshsahifa" class="mb-5">
  <div id="asosiySlayder" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#asosiySlayder" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#asosiySlayder" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#asosiySlayder" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active slayder-fon-1 text-white py-5">
        <div class="container py-4"><div class="row"><div class="col-lg-7">
          <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">Yangi kelgan</span>
          <h1 class="display-5 fw-bold mb-3">Yetakchi qurilmalar eng yaxshi narxlarda</h1>
          <p class="lead text-light mb-4">Eng so'nggi rusumdagi telefonlar, aqlli soatlar va aksessuarlarni rasmiy kafolat bilan xarid qiling.</p>
          <a href="#mahsulotlar" class="btn btn-primary btn-lg px-4 me-2"><i class="bi bi-bag-check me-1"></i> Xarid qilish</a>
          <button type="button" class="btn btn-outline-light btn-lg" data-bs-toggle="popover" title="Rasmiy Kafolat"
                  data-bs-content="Smartfonlarga 12 oylik, soat va aksessuarlarga 6 oylik bepul kafolat beriladi.">
            <i class="bi bi-shield-check me-1"></i> Kafolat shartlari
          </button>
        </div></div></div>
      </div>
      <div class="carousel-item slayder-fon-2 text-white py-5">
        <div class="container py-4"><div class="row"><div class="col-lg-7">
          <span class="badge bg-danger rounded-pill px-3 py-2 mb-3">Maxsus chegirma</span>
          <h1 class="display-5 fw-bold mb-3">iPhone 15 Pro Max — 800 000 so'm tejang!</h1>
          <p class="lead text-light mb-4">Titan korpus, A17 Pro chipi va professional kamera tizimi endi yanada hamyonbop narxda.</p>
          <a href="#mahsulotlar" class="btn btn-light text-dark fw-bold btn-lg px-4">Batafsil ko'rish</a>
        </div></div></div>
      </div>
      <div class="carousel-item slayder-fon-3 text-white py-5">
        <div class="container py-4"><div class="row"><div class="col-lg-7">
          <span class="badge bg-success rounded-pill px-3 py-2 mb-3">Bepul yetkazib berish</span>
          <h1 class="display-5 fw-bold mb-3">Samarqand bo'ylab 2 soat ichida yetkazamiz</h1>
          <p class="lead text-light mb-4">Onlayn buyurtma bering va mahsulotni qo'lingizga olganingizdan so'ng to'lov qiling.</p>
          <a href="#aloqa" class="btn btn-success btn-lg px-4">Buyurtma berish</a>
        </div></div></div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#asosiySlayder" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#asosiySlayder" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
  </div>
</section>

<!-- MAHSULOTLAR: bazadan olinadi, filtrlar AJAX bilan ishlaydi -->
<main class="container my-5" id="mahsulotlar">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
      <h2 class="fw-bold mb-0">Ommabop mahsulotlar</h2>
      <p class="text-muted mb-0">Topildi: <span id="topildi"><?= count($products) ?></span> ta mahsulot</p>
    </div>
    <div class="btn-group">
      <button type="button" class="btn btn-outline-primary" id="saralashNomi"><i class="bi bi-funnel me-1"></i> Saralash: Ommabop</button>
      <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
        <span class="visually-hidden">Menyuni ochish</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><button type="button" class="dropdown-item saralash" data-sort="popular">Ommabop</button></li>
        <li><button type="button" class="dropdown-item saralash" data-sort="cheap">Arzonidan qimmatiga</button></li>
        <li><button type="button" class="dropdown-item saralash" data-sort="exp">Qimmatidan arzoniga</button></li>
        <li><button type="button" class="dropdown-item saralash" data-sort="new">Yangi qo'shilganlar</button></li>
      </ul>
    </div>
  </div>

  <div class="row g-2 mb-4 align-items-center">
    <div class="col-12 col-md-4">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" class="form-control" id="qidiruv" maxlength="60" placeholder="Mahsulot qidirish...">
      </div>
    </div>
    <div class="col-12 col-md-8 d-flex flex-wrap gap-2 align-items-center justify-content-md-end">
      <button type="button" class="btn btn-sm btn-primary kategoriya-btn" data-category="">Barchasi</button>
      <?php foreach ($categories as $c): ?>
        <button type="button" class="btn btn-sm btn-outline-primary kategoriya-btn" data-category="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button>
      <?php endforeach; ?>
      <div class="form-check form-switch ms-md-2">
        <input class="form-check-input" type="checkbox" id="chegirma">
        <label class="form-check-label" for="chegirma">Chegirma</label>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="faqatSevimli">
        <label class="form-check-label" for="faqatSevimli">Sevimlilar (<span id="sevimliSoni">0</span>)</label>
      </div>
    </div>
  </div>

  <div class="row g-4" id="mahsulotRoyxati">
    <?php foreach ($products as $p) echo product_card($p); ?>
  </div>
  <p class="text-center text-muted py-4 d-none" id="boshXabar">Hech narsa topilmadi.</p>
</main>

<!-- JADVAL VA RO'YXAT -->
<section class="container my-5" id="solishtirish">
  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-primary text-white fw-bold"><i class="bi bi-table me-2"></i> Qurilmalar texnik ko'rsatkichlari va narxlari</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-dark"><tr><th>#</th><th>Qurilma nomi</th><th>Xotira / Xususiyat</th><th>Kafolat</th><th>Narxi</th></tr></thead>
              <tbody>
              <?php foreach ($products as $i => $p): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td class="fw-semibold"><?= e($p['name']) ?></td>
                  <td><?= e($p['specs']) ?></td>
                  <td><span class="badge <?= $p['warranty_months'] >= 12 ? 'bg-success' : 'bg-info text-dark' ?>"><?= (int) $p['warranty_months'] ?> oy</span></td>
                  <td><?= e(money($p['price'])) ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-dark text-white fw-bold"><i class="bi bi-list-check me-2"></i> Xarid afzalliklari</div>
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-patch-check-fill text-primary me-2"></i>100% Original mahsulot</span><span class="badge bg-primary rounded-pill">IMEI</span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-truck text-success me-2"></i>Tezkor yetkazib berish</span><span class="badge bg-success rounded-pill">Bepul</span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-credit-card text-warning me-2"></i>Bo'lib to'lash imkoniyati</span><span class="badge bg-warning text-dark rounded-pill">12 oy</span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-headset text-info me-2"></i>24/7 Qo'llab-quvvatlash</span><span class="badge bg-info text-dark rounded-pill">Onlayn</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- VIDEO VA BIZ HAQIMIZDA -->
<section class="py-5 border-top border-bottom" id="bizhaqimizda">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-12 col-md-6 text-center" id="video">
        <div class="ratio ratio-16x9 rounded shadow overflow-hidden bg-dark">
          <video controls poster="logo.jpg">
            <source src="video.05.mp4" type="video/mp4">
            Brauzeringiz ushbu videoni qo'llab-quvvatlamaydi.
          </video>
        </div>
        <small class="text-muted d-block mt-2"><i class="bi bi-play-circle me-1"></i> TexnoDunyo video taqdimoti</small>
      </div>
      <div class="col-12 col-md-6">
        <h2 class="fw-bold mb-3">Biz haqimizda</h2>
        <p class="text-muted">TexnoDunyo — original telefon va qurilmalarni rasmiy kafolat bilan sotadigan do'kon. Biz mijozlarga qulay narx, tez yetkazib berish va sifatli xizmat taqdim etamiz.</p>
        <div class="accordion" id="malumotPanellari">
          <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panel1"><i class="bi bi-award text-primary me-2"></i> Nega aynan TexnoDunyo?</button></h2>
            <div id="panel1" class="accordion-collapse collapse show" data-bs-parent="#malumotPanellari"><div class="accordion-body">Barcha smartfonlar rasmiy UzIMEI tizimidan ro'yxatdan o'tgan va zavod qadog'ida muhrlangan holda taqdim etiladi.</div></div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panel2"><i class="bi bi-cash-coin text-success me-2"></i> To'lov turlari qanday?</button></h2>
            <div id="panel2" class="accordion-collapse collapse" data-bs-parent="#malumotPanellari"><div class="accordion-body">Naqd pul, Uzcard, Humo, Visa kartalari hamda Click va Payme ilovalari orqali to'lov qilishingiz mumkin.</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BUYURTMA FORMASI -->
<section class="container my-5" id="aloqa">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow border-0">
        <div class="card-header bg-dark text-white text-center py-3"><h4 class="mb-0"><i class="bi bi-envelope-paper me-2"></i>Tezkor buyurtma qoldirish</h4></div>
        <div class="card-body p-4">
          <form id="buyurtmaForma" method="post" novalidate>
            <div class="mb-3">
              <label for="ismInput" class="form-label fw-semibold">Ismingiz</label>
              <input type="text" class="form-control" id="ismInput" name="name" maxlength="80" placeholder="Masalan: Quvonchbek" value="<?= e($me['full_name'] ?? '') ?>" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label for="telInput" class="form-label fw-semibold">Telefon raqamingiz</label>
              <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <input type="tel" class="form-control" id="telInput" name="phone" data-telefon placeholder="+998 90 123 45 67" value="<?= e($me['phone'] ?? '') ?>" required>
                <div class="invalid-feedback"></div>
              </div>
            </div>
            <div class="mb-3">
              <label for="qurilmaSelect" class="form-label fw-semibold">Qurilmani tanlang</label>
              <select class="form-select" id="qurilmaSelect" name="product">
                <option value="cart" id="savatOption" hidden disabled>Savatchadagi mahsulotlar</option>
                <?php foreach ($products as $p): ?>
                  <option value="<?= (int) $p['id'] ?>"><?= e($p['name']) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label for="izohTextarea" class="form-label fw-semibold">Manzil yoki qo'shimcha izoh</label>
              <textarea class="form-control" id="izohTextarea" name="note" rows="2" maxlength="300" placeholder="Samarqand shahri..."></textarea>
              <div class="invalid-feedback"></div>
              <div class="form-text text-end"><span id="belgiSoni">0</span>/300</div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="yetkazishCheck" name="delivery" value="1" checked>
              <label class="form-check-label" for="yetkazishCheck">Kuryer orqali yetkazib berish kerak</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="bi bi-send me-1"></i> Buyurtmani yuborish</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SAVATCHA PANELI -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="savatcha">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title"><i class="bi bi-cart3 me-2"></i>Savatcha</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Yopish"></button>
  </div>
  <div class="offcanvas-body" id="savatTarkibi"></div>
  <div class="border-top p-3">
    <div class="d-flex justify-content-between fw-bold mb-2"><span>Jami:</span><span id="savatJami">0 so'm</span></div>
    <button type="button" class="btn btn-primary w-100" id="rasmiylashtirish">Rasmiylashtirish</button>
  </div>
</div>

<!-- TEZKOR KO'RISH OYNASI -->
<div class="modal fade" id="korishModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="korishNomi"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Yopish"></button></div>
      <div class="modal-body" id="korishTana"></div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
