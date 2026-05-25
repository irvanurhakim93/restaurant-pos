<?php
require_once __DIR__ . '/config.php';
require_login();
require_role(['admin']);

$st = $pdo->query('SELECT * FROM meja ORDER BY id DESC');
$rows = $st->fetchAll();
include 'partials_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Meja</h3>
  <a href="meja_form.php" class="btn btn-primary">+ Tambah Meja</a>
</div>
<div class="table-responsive">
<table class="table table-striped">
<thead><tr><th>#</th><th>Nama</th><th>Catatan</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $i => $r): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= e($r['name']) ?></td>
<td><?= e($r['note']) ?></td>
<td>
  <a href="meja_form.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
  <a href="meja_delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus meja?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php include 'partials_footer.php'; ?>
