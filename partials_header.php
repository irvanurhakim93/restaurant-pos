<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kantin SIMGROUP HO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .container-narrow { max-width: 1100px; }
    .menu-thumb{ width:60px;height:60px;object-fit:cover;border-radius:8px }
    .receipt{ font-family: monospace; font-size:12px; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container container-narrow">
    <a class="navbar-brand fw-bold" href="dashboard.php">Master Kantin SIMGROUP HO</a>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="menu_list.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="meja_list.php">Meja</a></li>
            <li class="nav-item"><a class="nav-link" href="report_daily.php">Laporan</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="pos.php">Kasir</a></li>
          <!--<li class="nav-item"><a class="nav-link" href="qr_list.php">QR Order</a></li>-->
        <?php endif; ?>
      </ul>
      <div class="d-flex">
        <?php if (is_logged_in()): ?>
          <span class="me-3">Halo, <?= e($_SESSION['user']['name']) ?> (<?= e($_SESSION['user']['role']) ?>)</span>
          <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container container-narrow mt-3">
