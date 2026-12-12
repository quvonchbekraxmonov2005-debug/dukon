<?php
require __DIR__ . '/includes/init.php';
if (current_user()) { header('Location: profile.php'); exit; }
$title = "Ro'yxatdan o'tish - TexnoDunyo";
$scripts = ['auth.js'];
require __DIR__ . '/includes/header.php';
?>
<main class="container my-5">
  <div class="row justify-content-center"><div class="col-12 col-md-7 col-lg-6">
    <div class="card shadow border-0"><div class="card-body p-4">
      <h3 class="fw-bold mb-3">Ro'yxatdan o'tish</h3>
      <div class="alert alert-danger d-none" id="xato"></div>
      <form id="registerForma" method="post" novalidate>
        <div class="mb-3">
          <label class="form-label" for="full_name">Ism va familiya</label>
          <input class="form-control" id="full_name" name="full_name" maxlength="80">
          <div class="invalid-feedback"></div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label" for="username">Login</label>
            <input class="form-control tekshir" id="username" name="username" maxlength="30" autocomplete="username">
            <div class="invalid-feedback"></div><div class="valid-feedback">Login bo'sh</div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="phone">Telefon</label>
            <input type="tel" class="form-control" id="phone" name="phone" data-telefon placeholder="+998 90 123 45 67">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input type="email" class="form-control tekshir" id="email" name="email" maxlength="120" autocomplete="email">
          <div class="invalid-feedback"></div><div class="valid-feedback">Email bo'sh</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Parol</label>
          <div class="input-group has-validation">
            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
            <button type="button" class="btn btn-outline-secondary parol-korish" aria-label="Parolni ko'rsatish"><i class="bi bi-eye"></i></button>
            <div class="invalid-feedback"></div>
          </div>
          <div class="progress mt-2" style="height:6px"><div class="progress-bar" id="parolKuchi" style="width:0"></div></div>
          <div class="form-text" id="parolMatni">Kamida 8 belgi, harf va raqam.</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="password2">Parolni takrorlang</label>
          <input type="password" class="form-control" id="password2" name="password2" autocomplete="new-password">
          <div class="invalid-feedback"></div>
        </div>
        <button class="btn btn-primary w-100" type="submit">Ro'yxatdan o'tish</button>
      </form>
      <p class="mt-3 mb-0 text-center">Hisobingiz bormi? <a href="login.php">Kirish</a></p>
    </div></div>
  </div></div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
