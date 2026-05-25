<?php
require_once __DIR__ . '/config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// ambil setting restoran
$st = $pdo->query("SELECT * FROM resto WHERE id=1");
$resto = $st->fetch();

$st = $pdo->prepare("SELECT o.*, u.username, m.name AS meja_name 
                     FROM orders o 
                     LEFT JOIN users u ON o.cashier_id=u.id
                     LEFT JOIN meja m ON o.meja_id=m.id
                     WHERE o.id=?");
$st->execute([$id]);
$order = $st->fetch();
if (!$order) {
    die("Transaksi tidak ditemukan");
}

$st = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
$st->execute([$id]);
$items = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk #<?= $order['id'] ?></title>
  <style>
    body {
      font-family: "Courier New", monospace;
      font-size: 13px;
      margin: 0;
      padding: 10px;
    }
    .invoice {
      max-width: 420px; /* cocok thermal 80mm */
      margin: auto;
    }
    h2,h3,p { margin: 0; padding: 0; }
    .center { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th, td { padding: 3px; font-size: 13px; }
    .right { text-align: right; }
    .total { font-weight: bold; border-top: 1px dashed #000; border-bottom: 1px dashed #000; }
    .line { border-top: 1px dashed #000; margin: 6px 0; }
    @media print {
      body { margin: 0; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>
<div class="invoice">
  <div class="center">
    <h2><?= $resto['name'] ?></h2>
    <p><?= $resto['address'] ?><br><?= $resto['phone'] ?></p>
    <div class="line"></div>
  </div>

  <p>No. Struk : <?= $order['order_no'] ?><br>
     Tanggal   : <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?><br>
     Kasir     : <?= e($order['username']) ?><br>
     Meja      : <?= $order['meja_name'] ?: '-' ?></p>

  <table>
    <thead>
      <tr>
        <th>Item</th>
        <th class="right">Qty</th>
        <th class="right">Harga</th>
        <th class="right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= e($it['name']) ?></td>
        <td class="right"><?= $it['qty'] ?></td>
        <td class="right"><?= number_format($it['price'],0,',','.') ?></td>
        <td class="right"><?= number_format($it['subtotal'],0,',','.') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <div class="line"></div>
  <table>
    <tr><td>Subtotal</td><td class="right">Rp <?= number_format($order['subtotal'],0,',','.') ?></td></tr>
    <?php if ($order['discount_amount']>0): ?>
      <tr><td>Diskon (<?= $order['discount_percent'] ?>%)</td><td class="right">- Rp <?= number_format($order['discount_amount'],0,',','.') ?></td></tr>
    <?php endif; ?>
    <?php if ($order['tax_amount']>0): ?>
      <tr><td>Pajak (<?= $order['tax_percent'] ?>%)</td><td class="right">Rp <?= number_format($order['tax_amount'],0,',','.') ?></td></tr>
    <?php endif; ?>
    <?php if ($order['service_amount']>0): ?>
      <tr><td>Service (<?= $order['service_percent'] ?>%)</td><td class="right">Rp <?= number_format($order['service_amount'],0,',','.') ?></td></tr>
    <?php endif; ?>
    <tr class="total"><td>Total</td><td class="right">Rp <?= number_format($order['total'],0,',','.') ?></td></tr>
    <tr><td>Bayar</td><td class="right">Rp <?= number_format($order['pay_amount'],0,',','.') ?></td></tr>
    <tr><td>Kembali</td><td class="right">Rp <?= number_format($order['change_amount'],0,',','.') ?></td></tr>
  </table>

  <div class="center">
    <div class="line"></div>
    <p>Terima kasih telah berkunjung<br>Selamat menikmati!</p>
    <div class="line"></div>
  </div>

  <div class="no-print center" style="margin-top:10px;">
    <button onclick="window.print()">🖨 Cetak</button>
    <a href="pos.php">⬅ Kembali ke POS</a>
  </div>
</div>
</body>
</html>
