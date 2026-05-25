<?php
require_once __DIR__ . '/config.php';
require_login();
require_role(['admin']);

$date = $_GET['date'] ?? date('Y-m-d');
$st = $pdo->prepare('SELECT * FROM orders WHERE DATE(order_date)=? ORDER BY id DESC');
$st->execute([$date]); $orders = $st->fetchAll();
$total = 0; foreach ($orders as $o) $total += $o['total'];
include 'partials_header.php';
?>
<h3>Laporan Penjualan Harian</h3>
<form class="row g-2 mb-3">
  <div class="col-auto"><input type="date" name="date" class="form-control" value="<?= e($date) ?>"></div>
  <div class="col-auto">
    <button class="btn btn-primary">Terapkan</button>
    <a href="report_export.php?date=<?= e($date) ?>" class="btn btn-success">Export CSV</a>
    <button type="button" onclick="window.print()" class="btn btn-outline-dark">Print</button>
  </div>
</form>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead><tr><th>#</th><th>No Transaksi</th><th>Waktu</th><th>Kasir</th><th>Meja</th><th class="text-end">Total</th></tr></thead>
<tbody>
<?php foreach($orders as $i=>$o): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= e($o['order_no']) ?></td>
<td><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
<td><?= e($pdo->prepare('SELECT name FROM users WHERE id=?')->execute([$o['cashier_id']]) ? $pdo->query('SELECT name FROM users WHERE id='.$o['cashier_id'])->fetchColumn() : '') ?></td>
<td><?= e($o['meja_id'] ? $pdo->query('SELECT name FROM meja WHERE id='.$o['meja_id'])->fetchColumn() : '-') ?></td>
<td class="text-end">Rp <?= number_format($o['total'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot><tr><th colspan="5" class="text-end">Grand Total</th><th class="text-end">Rp <?= number_format($total,0,',','.') ?></th></tr></tfoot>
</table>
</div>
<?php include 'partials_footer.php'; ?>
