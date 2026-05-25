<?php
require_once __DIR__ . '/config.php';
// public page for customers to order via QR (no login)
// They can add items and submit as pending order (stored in qr_orders)
$meja_id = isset($_GET['meja_id']) ? (int)$_GET['meja_id'] : null;
$menu = $pdo->query('SELECT * FROM menu ORDER BY created_at DESC')->fetchAll();
$cart = $_SESSION['public_cart'] ?? [];
if (isset($_POST['add'])) {
    $mid = (int)$_POST['menu_id']; $qty = max(1,(int)$_POST['qty']);
    $st=$pdo->prepare('SELECT * FROM menu WHERE id=?'); $st->execute([$mid]); $m=$st->fetch();
    if ($m) {
        if (!isset($_SESSION['public_cart'][$mid])) $_SESSION['public_cart'][$mid]=['id'=>$m['id'],'name'=>$m['name'],'price'=>$m['price'],'qty'=>0];
        $_SESSION['public_cart'][$mid]['qty'] += $qty;
    }
    header('Location: ' . $_SERVER['REQUEST_URI']); exit;
}
if (isset($_POST['submit_order'])) {
    $cart = $_SESSION['public_cart'] ?? [];
    if (!$cart) { $error='Keranjang kosong'; }
    else {
        $token = bin2hex(random_bytes(8));
        $data = json_encode(array_values($cart));
        $st = $pdo->prepare('INSERT INTO qr_orders (token, meja_id, data) VALUES (?,?,?)');
        $st->execute([$token, $meja_id, $data]);
        $_SESSION['public_cart']=[];
        $success = 'Pesanan terkirim. Kode: ' . $token;
    }
}
include 'partials_header.php';
?>
<h3>Daftar Menu - Meja: <?= $meja_id ? e($pdo->prepare('SELECT name FROM meja WHERE id=?')->execute([$meja_id])?:$meja_id : 'Umum') ?></h3>
<div class="row">
  <div class="col-md-8">
    <div class="row g-2">
    <?php foreach($menu as $m): ?>
      <div class="col-6 col-md-4">
        <div class="border rounded p-2">
          <div class="fw-semibold"><?= e($m['name']) ?></div>
          <div class="small"><?= e($m['category']) ?></div>
          <div class="fw-bold">Rp <?= number_format($m['price'],0,',','.') ?></div>
          <form method="post" class="d-flex gap-2 mt-2">
            <input type="hidden" name="menu_id" value="<?= $m['id'] ?>">
            <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm">
            <button name="add" class="btn btn-sm btn-primary">Tambah</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Keranjang</h5>
        <?php if(empty($_SESSION['public_cart'])): ?><div class="text-muted">Kosong</div><?php else: ?>
          <?php $total=0; foreach($_SESSION['public_cart'] as $c): $total += $c['price']*$c['qty']; ?>
            <div><?= e($c['name']) ?> x <?= $c['qty'] ?> - Rp <?= number_format($c['price']*$c['qty'],0,',','.') ?></div>
          <?php endforeach; ?>
          <hr>
          <form method="post"><button name="submit_order" class="btn btn-success w-100">Kirim Pesanan</button></form>
        <?php endif; ?>
        <?php if(isset($success)): ?><div class="alert alert-success mt-2"><?= e($success) ?></div><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include 'partials_footer.php'; ?>
