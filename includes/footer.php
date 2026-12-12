<?php /** @var string $base  @var string[] $scripts */ ?>
<footer class="bg-dark text-light pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row g-4 pb-4 border-bottom border-secondary">
      <div class="col-12 col-md-4">
        <h5 class="fw-bold text-white mb-3">TexnoDunyo</h5>
        <p class="text-secondary small">Samarqanddagi ishonchli gadjetlar va smartfonlar do'koni. Sifat va mijozlar ishonchi — bizning ustuvor vazifamiz.</p>
      </div>
      <div class="col-12 col-md-4">
        <h5 class="fw-bold text-white mb-3">Aloqa</h5>
        <p class="mb-1 text-secondary"><i class="bi bi-telephone-fill text-primary me-2"></i> +998 93 979 13 66</p>
        <p class="mb-0 text-secondary"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Samarqand shahri</p>
      </div>
      <div class="col-12 col-md-4">
        <h5 class="fw-bold text-white mb-3">Ish vaqti</h5>
        <p class="mb-1 text-secondary"><i class="bi bi-calendar-week text-primary me-2"></i> Dushanba – Yakshanba</p>
        <p class="mb-0 text-secondary"><i class="bi bi-clock text-primary me-2"></i> 09:00 – 21:00</p>
      </div>
    </div>
    <p class="text-center text-secondary small pt-3 mb-0">&copy; <?= date('Y') ?> TexnoDunyo. Barcha huquqlar himoyalangan.</p>
  </div>
</footer>

<button type="button" class="btn btn-primary rounded-circle shadow" id="yuqoriga" aria-label="Yuqoriga chiqish"><i class="bi bi-arrow-up"></i></button>
<div class="toast-container position-fixed bottom-0 start-0 p-3" id="toastJoyi"></div>

<script src="<?= $base ?>js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>js/app.js"></script>
<?php foreach (($scripts ?? []) as $s): ?>
<script src="<?= $base ?>js/<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
