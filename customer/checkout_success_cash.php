<?php
require_once __DIR__ . '/../config.php';
require_login();
include 'partial_headers.php';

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
?>

<div class="container py-5 text-center">
    <h1 class="fw-bold mb-4 text-success">Checkout Berhasil 🎉</h1>
    <p class="lead">Pesananmu sudah dikonfirmasi.</p>

    <div class="bg-light rounded-4 shadow-sm p-4 my-4 text-start">
        <h4 class="fw-bold mb-3">Ringkasan Pesanan</h4>
        <ul>
            <?php foreach ($itemsText as $text): ?>
                <li><?= e($text) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="fw-bold">Total: Rp <?= number_format($grandTotal,0,',','.') ?></p>
        <p>Meja: <?= e($tableNumber) ?></p>
    </div>

    <p class="text-muted">Silakan tunggu, pihak kantin akan segera mengantar pesanan ke meja Anda.</p>

    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Menu</a>
</div>

<?php include 'partial_footers.php'; ?>
