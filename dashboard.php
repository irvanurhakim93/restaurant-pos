<?php
require_once __DIR__ . '/config.php';
require_login();
include 'partials_header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Kasir</h5>
        <p class="card-text">Buat transaksi penjualan.</p>
        <a href="pos.php" class="btn btn-primary">Masuk Kasir</a>
      </div>
    </div>
  </div>
  <?php if ($_SESSION['user']['role'] === 'admin'): ?>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Kelola Menu</h5>
        <p class="card-text">Tambah/Edit/Hapus menu makanan.</p>
        <a href="menu_list.php" class="btn btn-primary">Kelola Menu</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Laporan Harian</h5>
        <p class="card-text">Lihat total penjualan harian dan export.</p>
        <a href="report_daily.php" class="btn btn-primary">Lihat Laporan</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php include 'partials_footer.php'; ?>
