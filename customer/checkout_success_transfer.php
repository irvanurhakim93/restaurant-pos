<?php
require_once __DIR__ . '/../config.php';
require_login();

// ambil cart sebelum dihapus
$cart = $_SESSION['cart'] ?? [];
$grandTotal = 0;
$itemsText = [];

foreach ($cart as $item) {
    $subtotal = $item['price'] * $item['qty'];
    $grandTotal += $subtotal;
    $itemsText[] = $item['qty'] . 'x ' . $item['name'];
}

// kosongkan cart setelah checkout sukses
unset($_SESSION['cart']);

// nomor meja dari session
$tableNumber = $_SESSION['table_number'] ?? '??';

include 'partial_headers.php'; 
?>

<div class="container py-5">
    <div class="alert alert-success">
        Pemesanan berhasil 🎉
    </div>

    <h4 class="fw-bold mt-4">Ringkasan Pesanan</h4>
    <ul>
        <?php foreach ($itemsText as $text): ?>
            <li><?= e($text) ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Total: Rp <?= number_format($grandTotal,0,',','.') ?></p>
    <p>Meja: <?= e($tableNumber) ?></p>

    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Menu</a>
</div>

<?php include 'partial_footers.php'; ?>
