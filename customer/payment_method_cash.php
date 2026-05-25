<?php
require_once __DIR__ . '/../config.php';
require_login();
include 'partial_headers.php';

$cart = $_SESSION['cart'] ?? [];
if ($cart) {
    foreach ($cart as $item) {
        $stmt = $pdo->prepare("UPDATE menu SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
        $stmt->execute([$item['qty'], $item['menu_id']]);
    }
}
unset($_SESSION['cart']); // kosongkan cart setelah stok dikurangi

$grandTotal = 0;
$itemsText = [];

foreach ($cart as $item) {
    $subtotal = $item['price'] * $item['qty'];
    $grandTotal += $subtotal;
    $itemsText[] = $item['qty'] . 'x ' . $item['name'];
}

// gabungkan semua item jadi satu string
$itemsString = implode(', ', $itemsText);

// nomor meja bisa disimpan di session checkout (misalnya $_SESSION['table_number'])
$tableNumber = $_SESSION['table_number'] ?? '??';

$message = "Halo, aku mau pesan $itemsString, semuanya jadi Rp " . number_format($grandTotal,0,',','.') . ". Mohon ke meja $tableNumber ya";
?>

<div class="container py-4">
    <h3>Metode Pembayaran Tunai</h3>
    <p>Silakan lakukan konfirmasi pemesanan berikut:</p>

    <input type="text" class="form-control mb-3" value="<?= e($message) ?>" disabled>

    <!-- tombol submit ini akan membawa value format pemesanan ke WhatsApp -->
    <?php
    // encode pesan untuk URL WhatsApp
    $waMessage = urlencode($message);
    ?>
    <a href="https://wa.me/+62812345678?text=<?= $waMessage ?>"
       target="_blank"
       id="btnKirim"
       class="btn btn-success mb-3">
        Kirim pesanan via WhatsApp
     </a>
     <!-- tombol konfirmasi setelah kirim WA -->
     <!-- tombol konfirmasi (awal disembunyikan) -->
    <form action="checkout_success.php" method="POST" id="formKonfirmasi" style="display:none;">
        <input type="hidden" name="payment_method" value="tunai">
        <button type="submit" class="btn btn-primary w-100 py-3 rounded-4">
            Saya sudah kirim pesan
        </button>
    </form>


</div>

<script>
// ketika tombol Kirim diklik, sembunyikan tombol itu dan tampilkan tombol konfirmasi
document.getElementById('btnKirim').addEventListener('click', function() {
    this.style.display = 'none';
    document.getElementById('formKonfirmasi').style.display = 'block';
});
</script>

<?php include 'partial_footers.php'; ?>
