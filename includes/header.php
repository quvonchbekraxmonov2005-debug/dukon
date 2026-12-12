<?php
/** @var string $title  @var string $base */
$base = $base ?? '';
$user = current_user();
$theme = (($_COOKIE['td_theme'] ?? '') === 'dark') ? 'dark' : 'light'; // mavzu kukida saqlanadi
$onHome = !empty($showCart);
$home = $onHome ? '' : $base . 'index.php'; // bosh sahifada faqat #langar, qayta yuklanmaydi
?>
<!doctype html>
<html lang="uz" data-bs-theme="<?= $theme ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf" content="<?= e(csrf_token()) ?>">
  <title><?= e($title ?? 'TexnoDunyo') ?></title>
  <link href="<?= $base ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>bootstrap-icons-1.13.2/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= $base ?>style.css" rel="stylesheet">
</head>
<body data-base="<?= $base ?>">

<header class="sticky-top bg-body shadow-sm">
  <nav id="asosiyMenyu" class="navbar navbar-expand-lg container py-2">
    <a class="navbar-brand d-flex align-items-center fw-bold text-primary" href="<?= $base ?>index.php">
      <img src="<?= $base ?>logo.jpg" data-zaxira="<?= $base ?>img/logo.svg" alt="Logotip" width="50" height="46" class="rounded me-2">
      TexnoDunyo
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTarkibi" aria-label="Menyu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTarkibi">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">
        <li class="nav-item"><a class="nav-link" href="<?= $home ?>#boshsahifa">Bosh sahifa</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Kategoriyalar</a>
          <ul class="dropdown-menu">
            <?php foreach (q('SELECT name, slug, icon FROM categories ORDER BY id') as $c): ?>
              <li><a class="dropdown-item kategoriya-link" data-category="<?= e($c['slug']) ?>" href="<?= $home ?><?= $onHome ? '' : '?category=' . e($c['slug']) ?>#mahsulotlar"><i class="bi <?= e($c['icon']) ?> me-2"></i><?= e($c['name']) ?></a></li>
            <?php endforeach; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= $home ?>#solishtirish"><i class="bi bi-table me-2"></i>Narxlar jadvali</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="<?= $home ?>#video">Video</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $home ?>#bizhaqimizda">Biz haqimizda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $home ?>#aloqa">Buyurtma va Aloqa</a></li>
      </ul>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" class="btn btn-outline-secondary" id="mavzuBtn" aria-label="Tungi rejim" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Tungi / kunduzgi rejim">
          <i class="bi <?= $theme === 'dark' ? 'bi-sun' : 'bi-moon-stars' ?>"></i>
        </button>
        <?php if ($user): ?>
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= e($user['username']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= $base ?>profile.php">Shaxsiy kabinet</a></li>
              <?php if (is_admin()): ?>
                <li><a class="dropdown-item" href="<?= $base ?>admin/index.php">Admin panel</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="post" action="<?= $base ?>logout.php">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <button class="dropdown-item text-danger" type="submit">Chiqish</button>
                </form>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-outline-primary" href="<?= $base ?>login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Kirish</a>
        <?php endif; ?>
        <?php if (!empty($showCart)): ?>
          <button class="btn btn-primary fw-semibold" type="button" data-bs-toggle="offcanvas" data-bs-target="#savatcha">
            <i class="bi bi-cart3 me-1"></i> Savatcha <span class="badge bg-light text-primary ms-1" id="savatchasoni"><?= (int) cart_data()['count'] ?></span>
          </button>
        <?php endif; ?>
      </div>
    </div>
  </nav>
</header>
