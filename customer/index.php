<?php
require_once __DIR__ . '/../config.php';
include 'partial_headers.php';


// // cek apakah sudah scan meja
// if (empty($_SESSION['table_number'])) {
//     echo '<div class="container py-5">';
//     echo '<div class="alert alert-warning">';
//     echo 'Anda belum scan nomor meja. ';
//     echo '<a href="scan_table.php" class="alert-link">Scan meja sekarang</a>';
//     echo '</div>';
//     echo '</div>';
//     include 'partial_footers.php';
//     exit;
// }

// ambil semua menu
$stmt = $pdo->query("
    SELECT *
    FROM menu
    ORDER BY category ASC, name ASC
");

//bikin logika disini

//bikin logika disini

$menus = $stmt->fetchAll();

// kelompokkan berdasarkan kategori
$groupedMenus = [];

foreach ($menus as $menu) {
    $groupedMenus[$menu['category']][] = $menu;
}
?>



<!doctype html>
<html lang="en">
  <body>
    <div class="container py-4">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Menu Restaurant SIMGROUP</h1>
        <p class="text-muted mb-0">
            Pilih makanan favoritmu
        </p>
    </div>

    <?php if (!$menus): ?>

        <div class="alert alert-warning">
            Belum ada menu tersedia.
        </div>

    <?php endif; ?>

    <?php foreach ($groupedMenus as $category => $items): ?>
    <h3 class="fw-bold text-uppercase mb-4"><?= e($category) ?></h3>

    <?php foreach ($items as $item): ?>
            <div class="card mb-3 shadow-sm border-0">
        <div class="row g-0 align-items-center">

            <!-- gambar -->
            <div class="col-3 col-sm-2 text-center">
                <img
                    src="../uploads/menu/<?= e($item['photo']) ?>"
                    alt="<?= e($item['name']) ?>"
                    class="img-fluid rounded-3"
                    style="object-fit: cover; height: 80px; width: 80px;"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#menuDetail<?= $item['id'] ?>">
            </div>

            <!-- nama + harga -->
            <div class="col-9 col-sm-10 ps-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h5
                        class="fw-semibold mb-0"
                        style="font-size: 1.2rem;"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#menuDetail<?= $item['id'] ?>">
                        <?= e($item['name']) ?>
                    </h5>

                    <h5 class="fw-bold text-end mb-0" style="font-size: 1.2rem;">
                        <?= number_format($item['price'], 0, ',', '.') ?>
                    </h5>
                </div>

                <!-- stok -->
                <div class="mt-1">
                    <?php if ((int)$item['stock'] <= 0): ?>
                        <small class="badge bg-danger">Stok Habis</small>
                    <?php else: ?>
                        <small class="text-muted">Stok: <?= e($item['stock']) ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
        <!-- card menu mobile-friendly di sini -->
    <?php endforeach; ?>

                <!-- offcanvas -->
                <div class="offcanvas offcanvas-bottom rounded-top-4"
                    tabindex="-1"
                    id="menuDetail<?= $item['id'] ?>"
                    style="max-height: 90vh; overflow-y: auto;">

                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title fw-bold"><?= e($item['name']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>

                    <div class="offcanvas-body p-3">
                        <?php if ((int)$item['stock'] <= 0): ?>
                            <!-- Jika stok habis -->
                            <div class="alert alert-danger text-center rounded-3">
                                Stok Habis — menu ini tidak dapat dipesan.
                            </div>
                        <?php else: ?>
                            <!-- Jika stok tersedia -->
                            <form action="cart_add.php" method="POST" class="d-grid gap-3">
                                <input type="hidden" name="menu_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="name" value="<?= e($item['name']) ?>">
                                <input type="hidden" name="price" value="<?= $item['price'] ?>">
                                <input type="hidden" name="photo" value="<?= e($item['photo']) ?>">

                                <img src="../uploads/menu/<?= e($item['photo']) ?>"
                                    class="img-fluid rounded-4"
                                    alt="<?= e($item['name']) ?>">

                                <h4 class="fw-bold mb-1">
                                    Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                </h4>
                                <small class="text-muted mb-3 d-block">
                                    Stok: <?= e($item['stock']) ?>
                                </small>

                                <div>
                                    <label class="form-label">Catatan Pesanan</label>
                                    <textarea class="form-control" name="note" rows="2"
                                            placeholder="Contoh: sambal dipisah"></textarea>
                                </div>

                                <div>
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" name="qty" value="1" min="1" required>
                    </div>
                    <button class="btn btn-dark w-100 py-3 rounded-4" type="submit">
                        Tambahkan ke Keranjang
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php endforeach; ?>


</div>
<?php include 'partial_footers.php' ?>
</html>