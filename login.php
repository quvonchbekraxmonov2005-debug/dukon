<?php
require __DIR__ . '/includes/init.php';
if (current_user()) { header('Location: ' . (is_admin() ? 'admin/index.php' : 'profile.php')); exit; }
$title = 'Kirish - TexnoDunyo';
$scripts = ['auth.js'];
require __DIR__ . '/includes/header.php';
?>
<main class="container my-5">
  <div class="row justify-content-center"><div class="col-12 col-md-6 col-lg-5">
    <div class="card shadow border-0"><div class="card-body p-4">
      <h3 class="fw-bold mb-3">Tizimga kirish</h3>
      <div class="alert alert-danger d-none" id="xato"></div>
      <form id="loginForma" method="post" novalidate>
        <div class="mb-3">
          <label class="form-label" for="username">Login yoki email</label>
          <input class="form-control" id="username" name="username" maxlength="120" autocomplete="username" value="<?= e($_COOKIE['td_login'] ?? '') ?>">
          <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Parol</label>
          <div class="input-group has-validation">
            <input type="password" class="form-control" id="password" name="password" autocomplete="current-password">
            <button type="button" class="btn btn-outline-secondary parol-korish" aria-label="Parolni ko'rsatish"><i class="bi bi-eye"></i></button>
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
          <label class="form-check-label" for="remember">Meni eslab qol (30 kun)</label>
        </div>
        <button class="btn btn-primary w-100" type="submit">Kirish</button>
      </form>
      <p class="mt-3 mb-0 text-center">Hisobingiz yo'qmi? <a href="register.php">Ro'yxatdan o'ting</a></p>
    </div></div>
  </div></div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
