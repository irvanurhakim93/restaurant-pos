<?php
require_once __DIR__.'/config.php';
require_login();
require_role(['admin','cashier']);

// Ambil keyword pencarian (kalau ada)
$keyword = $_GET['q'] ?? '';

// Pagination
$limit = 10; // tampil per halaman
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
if ($keyword) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM menu WHERE name LIKE :kw OR category LIKE :kw");
    $stmt->execute([':kw' => "%$keyword%"]);
    $total = $stmt->fetchColumn();

    $st = $pdo->prepare("SELECT * FROM menu 
                         WHERE name LIKE :kw OR category LIKE :kw 
                         ORDER BY id DESC 
                         LIMIT :limit OFFSET :offset");
    $st->bindValue(':kw', "%$keyword%", PDO::PARAM_STR);
    $st->bindValue(':limit', $limit, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();
} else {
    $stmt = $pdo->query("SELECT COUNT(*) FROM menu");
    $total = $stmt->fetchColumn();

    $st = $pdo->prepare("SELECT * FROM menu 
                         ORDER BY id DESC 
                         LIMIT :limit OFFSET :offset");
    $st->bindValue(':limit', $limit, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();
}
$menus = $st->fetchAll();

$totalPages = ceil($total / $limit);

// include header berdasarkan role
$role = $_SESSION['user']['role'] ?? null;

if (in_array($role, ['admin', 'cashier'])) {

    include 'partials_header.php';

} elseif ($role === 'customer') {

    include 'partial_headers.php';

} else {

    die('Role tidak dikenali');
}
?>

<h3>Daftar Menu</h3>

<div class="d-flex justify-content-between mb-3">
    <a href="menu_form.php" class="btn btn-primary">+ Tambah Menu</a>

    <form class="d-flex" method="get" action="menu_list.php">
        <input type="text" name="q" class="form-control me-2" 
               placeholder="Cari nama/kategori..." 
               value="<?= e($keyword) ?>">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
        <?php if ($keyword): ?>
            <a href="menu_list.php" class="btn btn-link">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stock</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
<?php if ($menus): ?>
    <?php 
    $no = $offset + 1; // supaya lanjut sesuai halaman
    foreach($menus as $m): 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <?php if (!empty($m['photo'])): ?>
                <img src="uploads/menu/<?= e($m['photo']) ?>" alt="foto" width="80" class="rounded shadow-sm">
            <?php else: ?>
                <span class="text-muted">-</span>
            <?php endif; ?>
        </td>
        <td><?= e($m['name']) ?></td>
        <td><?= e($m['category']) ?></td>
        <td>Rp <?= number_format($m['price'],0,',','.') ?></td>
        <td><input type="number" name="stock" id="" class="form-control"></td>
        <td>
            <a href="menu_form.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="menu_delete.php?id=<?= $m['id'] ?>" 
               onclick="return confirm('Yakin hapus menu ini?')" 
               class="btn btn-sm btn-danger">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan</td></tr>
<?php endif; ?>
</tbody>

</table>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<nav>
  <ul class="pagination justify-content-center">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <li class="page-item <?= $p == $page ? 'active' : '' ?>">
            <a class="page-link" 
               href="?page=<?= $p ?><?= $keyword ? '&q='.urlencode($keyword) : '' ?>">
               <?= $p ?>
            </a>
        </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php include 'partials_footer.php'; ?>
