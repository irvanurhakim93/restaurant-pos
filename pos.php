<?php
require_once __DIR__ . '/config.php';
require_login();

// load settings
$tax_percent = (float)setting($pdo,'tax_percent',10);
$service_percent = (float)setting($pdo,'service_percent',0);

// === Fungsi buat nomor order otomatis ===
function generate_order_number($pdo) {
    $today = date('Ymd');
    $prefix = "ORD{$today}-";
    $st = $pdo->prepare("SELECT order_no FROM orders WHERE order_no LIKE ? ORDER BY order_no DESC LIMIT 1");
    $st->execute([$prefix.'%']);
    $last = $st->fetchColumn();
    if ($last) {
        $num = (int)substr($last, -4) + 1;
    } else {
        $num = 1;
    }
    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
}

// === Mulai transaksi baru ===
if (isset($_GET['new'])) {
    $_SESSION['cart'] = [];
    $_SESSION['order_no'] = generate_order_number($pdo);
    header("Location: pos.php");
    exit;
}

// init cart in session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['order_no'])) {
    $_SESSION['order_no'] = generate_order_number($pdo);
}

// add to cart
if (isset($_POST['add'])) {
    $menu_id = (int)$_POST['menu_id'];
    $qty = max(1,(int)$_POST['qty']);
    $st = $pdo->prepare('SELECT * FROM menu WHERE id=?'); 
    $st->execute([$menu_id]); 
    $m = $st->fetch();
    if ($m) {
        if (!isset($_SESSION['cart'][$menu_id])) {
            $_SESSION['cart'][$menu_id] = [
                'id'=>$m['id'],
                'name'=>$m['name'],
                'price'=>$m['price'],
                'photo' => $m['photo'],
                'qty'=>0
            ];
        }
        $_SESSION['cart'][$menu_id]['qty'] += $qty;
    }
    header('Location: pos.php'); exit;
}

// update qty
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $q) {
        $id=(int)$id; $q=(int)$q;
        if ($q<=0) unset($_SESSION['cart'][$id]); 
        else $_SESSION['cart'][$id]['qty']=$q;
    }
    header('Location: pos.php'); exit;
}

// remove item
if (isset($_POST['remove'])) {
    $id = (int)$_POST['remove'];
    unset($_SESSION['cart'][$id]);
    header('Location: pos.php'); exit;
}

$menu_rows = $pdo->query('SELECT * FROM menu ORDER BY created_at DESC')->fetchAll();
$meja_rows = $pdo->query('SELECT * FROM meja ORDER BY id ASC')->fetchAll();
$cart = $_SESSION['cart'];
$total = 0; 
foreach ($cart as $c) $total += $c['price']*$c['qty'];

include 'partials_header.php';
?>
<div class="row g-3">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5>Pilih Menu</h5>
          <a href="pos.php?new=1" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Transaksi Baru
          </a>
        </div>
        <div class="row g-2">
          <?php foreach ($menu_rows as $m): ?>
          <div class="col-6 col-md-4">
            <div class="border rounded p-2 h-100">
              <div class="d-flex gap-2">
                <?php if ($m['photo']): ?>
                  <img src="uploads/menu/<?= e($m['photo']) ?>" class="menu-thumb">
                <?php endif; ?>
                <div>
                  <div class="fw-semibold"><?= e($m['name']) ?></div>
                  <div class="small text-muted"><?= e($m['category']) ?></div>
                  <div class="fw-bold">Rp <?= number_format($m['price'],0,',','.') ?></div>
                </div>
              </div>
              <form method="post" class="mt-2 d-flex gap-2">
                <input type="hidden" name="menu_id" value="<?= $m['id'] ?>">
                <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm">
                <button name="add" class="btn btn-sm btn-primary">Tambah</button>
              </form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Keranjang</h5>
        <div class="mb-2"><strong>No. Order:</strong> <?= e($_SESSION['order_no']) ?></div>
        <form method="post">
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Item</th>
                <th class="text-end">Harga</th>
                <th style="width:90px" class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
            <?php if (!$cart): ?>
              <tr><td colspan="5" class="text-center text-muted">Belum ada item</td></tr>
            <?php else: foreach($cart as $id=>$c): $sub=$c['price']*$c['qty']; ?>
              <tr>
                <td>
                  <?php if (!empty($c['photo'])): ?>
                    <img src="uploads/menu/<?= e($c['photo']) ?>" width="40" class="rounded me-2">
                  <?php endif; ?>
                  <?= e($c['name']) ?>
                </td>
                <td class="text-end">Rp <?= number_format($c['price'],0,',','.') ?></td>
                <td class="text-center">
                  <input type="number" name="qty[<?= $id ?>]" value="<?= $c['qty'] ?>" 
                         class="form-control form-control-sm text-center" min="0">
                </td>
                <td class="text-end">Rp <?= number_format($sub,0,',','.') ?></td>
                <td class="text-center">
                  <button type="submit" name="remove" value="<?= $id ?>" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <button name="update" class="btn btn-sm btn-outline-secondary">Update</button>
          <div class="fw-bold">Subtotal: Rp <?= number_format($total,0,',','.') ?></div>
        </div>
        </form>

        <form method="post" action="pos_save.php">
          <div class="mb-2">
            <label class="form-label">Meja (opsional)</label>
            <select name="meja_id" class="form-select">
              <option value="">- Tanpa Meja -</option>
              <?php foreach($meja_rows as $m): ?>
                <option value="<?= $m['id'] ?>"><?= e($m['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Diskon (%)</label>
            <input type="number" name="discount_percent" step="0.01" min="0" class="form-control" value="0">
          </div>
          <div class="mb-2">
            <label class="form-label">Pajak (%)</label>
            <input type="number" name="tax_percent" step="0.01" min="0" class="form-control" value="<?= e($tax_percent) ?>">
          </div>
          <div class="mb-2">
            <label class="form-label">Service (%)</label>
            <input type="number" name="service_percent" step="0.01" min="0" class="form-control" value="<?= e($service_percent) ?>">
          </div>
          <div class="mb-2">
            <label class="form-label">Bayar (Rp)</label>
            <input type="number" name="pay_amount" step="100" min="0" class="form-control" required>
          </div>
          <button class="btn btn-success w-100" <?= $total<=0?'disabled':'' ?>>Simpan & Cetak Struk</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'partials_footer.php'; ?>
