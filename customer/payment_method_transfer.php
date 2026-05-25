<?php
require_once __DIR__ . '/../config.php';
include 'partial_headers.php';
?>



<div class="container">
    <h3>Metode Pembayaran Transfer</h3>
    <p>
        Silakan anda melakukan pembayaran sejumlah pada No Rekening 
        <b>BCA 12345678 a/n entahlah siapa orangnya</b>, 
        lalu lampirkan mutasi / resi pembayarannya di bawah ini.
    </p>

    <form action="payment_method_transfer_process.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="order_attachments" class="form-label">Lampirkan Bukti Transfer</label>
            <input type="file" name="order_attachments" id="order_attachments" class="form-control" accept=".jpg,.jpeg,.png" required>
            <small class="text-danger">Pastikan file berformat gambar JPG / PNG</small>
        </div>

        <p>
            Setelah konfirmasi, kami akan memberitahukan pihak kantin terkait pesanan anda.
        </p>

        <button type="submit" class="btn btn-success">Konfirmasi</button>
    </form>
</div>

<?php include 'partial_footers.php'; ?>
