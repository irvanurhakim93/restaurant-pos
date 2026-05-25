<?php
require_once __DIR__ . '/config.php';
require_login();
require_role(['admin']);
$meja = $pdo->query('SELECT * FROM meja ORDER BY id')->fetchAll();
include 'partials_header.php';
?>
<h3>QR Order Per Meja</h3>
<p>Scan QR ini agar customer bisa pesan langsung.</p>
<div class="row">
<?php foreach($meja as $m): 
  $token = rawurlencode('meja-'.$m['id']);
  // use Google Chart API for QR image
  $url = 'order_public.php?meja_id=' . $m['id'];
  $qr = 'https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=' . urlencode((isset($_SERVER['HTTPS'])&&$_SERVER['HTTPS']? 'https://':'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/' . $url);
?>
  <div class="col-md-3 mb-3">
    <div class="card p-3 text-center">
      <h6><?= e($m['name']) ?></h6>
      <img src="<?= $qr ?>" alt="QR">
      <div class="mt-2"><a href="<?= $qr ?>" target="_blank" class="btn btn-sm btn-outline-primary">Buka URL</a></div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include 'partials_footer.php'; ?>
