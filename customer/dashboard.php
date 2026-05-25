<?php echo '<h1 style="color:red">MENU FILE ACTIVE</h1>'; exit; ?>

<?php
require_once __DIR__ . '/../config.php';
include 'partial_headers.php';


// cek apakah sudah scan meja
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

        <div class="mb-5">

            <h3 class="fw-bold text-uppercase mb-4">
                <?= e($category) ?>
            </h3>

            <?php foreach ($items as $item): ?>

                <div class="mb-4">

                    <div class="d-flex align-items-start">

                        <!-- gambar -->
                        <div class="flex-shrink-0">

                            <img
                                src="../uploads/menu/<?= e($item['photo']) ?>"
                                alt="<?= e($item['name']) ?>"
                                style="
                                    width: 95px;
                                    height: 95px;
                                    object-fit: cover;
                                    border-radius: 18px;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#menuDetail<?= $item['id'] ?>">
                        </div>

                        <!-- nama -->
                        <div class="ms-3 flex-grow-1">

                            <h4
                                class="mb-0"
                                style="
                                    font-size: 1.8rem;
                                    font-weight: 500;
                                    line-height: 1.2;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#menuDetail<?= $item['id'] ?>">
                                <?= e($item['name']) ?>
                                
                            </h4>

                        </div>

                        <!-- harga -->
                        <div class="text-end ms-3">

                            <h4
                                class="fw-bold mb-0"
                                style="
                                    font-size: 1.7rem;
                                "
                            >
                                <?= number_format($item['price'], 0, ',', '.') ?>
                            </h4>
                    
                        </div>

                        <!-- stock -->
                        <div class="ms-3 flex-grow-1">
                            <h4
                                class="mb-0"
                                style="font-size: 1.4rem; font-weight: 500;"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#menuDetail<?= $item['id'] ?>">
                                Stok: <?= e($item['stock']) ?>
                            </h4>
                        </div>


                        <!-- offcanvas -->
                        <div
    class="offcanvas offcanvas-bottom rounded-top-4"
    tabindex="-1"
    id="menuDetail<?= $item['id'] ?>"
    style="height: 85vh;"
>

    <div class="offcanvas-header">

        <h5 class="offcanvas-title">
            <?= e($item['name']) ?>
        </h5>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas">
        </button>

    </div>

    <div class="offcanvas-body">

        <form action="cart_add.php" method="POST">

            <!-- hidden data -->
            <input
                type="hidden"
                name="menu_id"
                value="<?= $item['id'] ?>"
            >

            <input
                type="hidden"
                name="name"
                value="<?= e($item['name']) ?>"
            >

            <input
                type="hidden"
                name="price"
                value="<?= $item['price'] ?>"
            >

            <input
            type="hidden"
            name="photo"
            value="<?= e($item['photo']) ?>"
            >

            <!-- gambar -->
            <img
                src="../uploads/menu/<?= e($item['photo']) ?>"
                class="img-fluid rounded-4 mb-3"
                alt="<?= e($item['name']) ?>"
            >

            <!-- harga + stok -->
            <div class="text-end ms-3">
                <h4 class="fw-bold mb-0" style="font-size: 1.7rem;">
                    <?= number_format($item['price'], 0, ',', '.') ?>
                </h4>

                <?php if ((int)$item['stock'] <= 0): ?>
                    <small class="text-danger fw-semibold">Stok Habis</small>
                <?php else: ?>
                    <small class="text-muted">Stok: <?= e($item['stock']) ?></small>
                <?php endif; ?>
            </div>


            <!-- catatan -->
            <div class="mb-3">

                <label class="form-label">
                    Catatan Pesanan
                </label>

                <textarea
                    class="form-control"
                    name="note"
                    rows="3"
                    placeholder="Contoh: sambal dipisah">
                </textarea>

            </div>

            <!-- qty -->
            <div class="mb-4">

                <label class="form-label">
                    Jumlah
                </label>

                <input
                    type="number"
                    class="form-control"
                    name="qty"
                    value="1"
                    min="1"
                    required
                >

            </div>

            <!-- submit -->
            <button
                class="btn btn-dark w-100 py-3 rounded-4"
                type="submit"
            >
                Tambahkan ke Keranjang
            </button>

        </form>

    </div>

</div>
                        <!-- Offcanvas -->

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

</div>
<?php include 'partial_footers.php' ?>
</html>