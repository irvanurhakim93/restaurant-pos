<?php
require_once __DIR__ . '/../config.php';
include 'partial_headers.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simpan nama dan nomor meja ke session
    $_SESSION['customer_name'] = $_POST['customer_name'] ?? '';
    $_SESSION['table_number']  = $_POST['table_number'] ?? '';

    // tampilkan hasil untuk memastikan
    // echo "<div class='alert alert-info'>";
    // echo "Pesanan Terkonfirmasi:<br>";
    // echo "Nama: " . e($_SESSION['customer_name']) . "<br>";
    // echo "Nomor Meja: " . e($_SESSION['table_number']);
    // echo "</div>";
}
?>

<div class="container">
    <h3>Masukkan Nama dan Nomor Meja sebelum melakukan penyelesaian order</h3>
    <form action="" method="post">
        <label for="customer_name">Nama</label>
        <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Masukkan nama" value="<?= ($_SESSION['customer_name']) ?>" required>

        <label for="table_number">Nomor Meja</label>
        <input type="text" name="table_number" id="table_number" placeholder="Nomor Meja" class="form-control" value="<?= ($_SESSION['table_number']) ?>" required>

        <br>
        <?php if (empty($_SESSION['customer_name']) || empty($_SESSION['table_number'])): ?>
            <button class="btn btn-success" type="submit">Simpan</button>
        <?php endif; ?>
    </form>

    <?php if (!empty($_SESSION['customer_name']) && !empty($_SESSION['table_number'])): ?>
        <a href="payment_method_transfer.php" class="btn btn-success">Lanjut ke Pembayaran</a>
    <?php endif; ?>
</div>
