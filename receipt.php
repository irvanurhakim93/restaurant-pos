<?php
require_once __DIR__ . '/config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT o.*, u.name AS cashier, m.name AS meja FROM orders o LEFT JOIN users u ON u.id=o.cashier_id LEFT JOIN meja m ON m.id=o.meja_id WHERE o.id=?');
$st->execute([$id]); $order = $st->fetch(); if (!$order) die('Order tidak ditemukan');
$sti = $pdo->prepare('SELECT oi.*, menu.name FROM order_items oi JOIN menu ON menu.id=oi.menu_id WHERE oi.order_id=?'); $sti->execute([$id]); $items = $sti->fetchAll();
include 'partials_header.php';
?>
<div class="receipt mx-auto" style="max-width:360px">
  <div class="text-center"><h5 class="mb-0">RESTO ENAK BANGET</h5><div>Jl. Contoh No.1</div></div>
  <div class="line" style="border-top:1px dashed #000;margin:6px 0"></div>
  <div>No: <?= e($order['order_no']) ?> | <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></div>
  <div>Kasir: <?= e($order['cashier']) ?> | Meja: <?= e($order['meja']) ?></div>
  <div class="line" style="border-top:1px dashed #000;margin:6px 0"></div>
  <?php foreach ($items as $it): ?>
    <div><?= e($it['name']) ?></div>
    <div class="d-flex justify-content-between"><div><?= $it['qty'] ?> x <?= number_format($it['price'],0,',','.') ?></div><div>Rp <?= number_format($it['subtotal'],0,',','.') ?></div></div>
  <?php endforeach; ?>
  <div class="line" style="border-top:1px dashed #000;margin:6px 0"></div>
  <div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp <?= number_format(array_sum(array_map(function($i){return $i['subtotal'];}, $items)),0,',','.') ?></span></div>
  <div class="d-flex justify-content-between"><span>Diskon <?= e($order['discount_percent']) ?>%</span><span>- Rp <?= number_format($order['discount_amount'],0,',','.') ?></span></div>
  <div class="d-flex justify-content-between"><span>Service <?= e($order['service_percent']) ?>%</span><span>Rp <?= number_format($order['service_amount'],0,',','.') ?></span></div>
  <div class="d-flex justify-content-between"><span>Pajak <?= e($order['tax_percent']) ?>%</span><span>Rp <?= number_format($order['tax_amount'],0,',','.') ?></span></div>
  <div class="line" style="border-top:1px dashed #000;margin:6px 0"></div>
  <div class="d-flex justify-content-between"><strong>TOTAL</strong><strong>Rp <?= number_format($order['total'],0,',','.') ?></strong></div>
  <div class="d-flex justify-content-between"><span>Bayar</span><span>Rp <?= number_format($order['pay_amount'],0,',','.') ?></span></div>
  <div class="d-flex justify-content-between"><span>Kembali</span><span>Rp <?= number_format($order['change_amount'],0,',','.') ?></span></div>
  <div class="line" style="border-top:1px dashed #000;margin:6px 0"></div>
  <div class="text-center">Terima kasih 🙏</div>
  <div class="text-center mt-2"><button onclick="window.print()" class="btn btn-sm btn-dark">Print</button> <a href="pos.php" class="btn btn-sm btn-secondary">Kembali</a></div>
  <!-- Thermal direct print option: create plain text file for external printing -->
  <div class="mt-2"><a href="print_thermal.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">Buat file untuk Printer Thermal</a></div>
</div>
<?php include 'partials_footer.php'; ?>
