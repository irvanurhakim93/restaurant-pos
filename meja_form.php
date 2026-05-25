<?php
require_once __DIR__ . '/config.php';
require_login(); require_role(['admin']);
$id = (int)($_GET['id'] ?? 0);
$data = ['name'=>'','note'=>''];
if ($id) { $st = $pdo->prepare('SELECT * FROM meja WHERE id=?'); $st->execute([$id]); $data = $st->fetch(); if (!$data) die('Meja tidak ditemukan'); }
include 'partials_header.php';
?>
<h3><?= $id ? 'Edit' : 'Tambah' ?> Meja</h3>
<form method="post" action="meja_save.php" class="row g-3">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="col-md-6"><label class="form-label">Nama Meja</label><input name="name" class="form-control" required value="<?= e($data['name']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Catatan</label><input name="note" class="form-control" value="<?= e($data['note']) ?>"></div>
  <div class="col-12"><button class="btn btn-primary">Simpan</button> <a href="meja_list.php" class="btn btn-secondary">Batal</a></div>
</form>
<?php include 'partials_footer.php'; ?>
