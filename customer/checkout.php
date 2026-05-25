<?php
require_once __DIR__ . '/../config.php';

// require_login();

include 'partial_headers.php';

$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    echo '<div class="container py-5">';
    echo '
    <div class="alert alert-warning">

        Keranjang masih kosong,
        
        <a href="index.php" class="alert-link">
            kembali ke menu
        </a>
    </div>
    ';  

    include 'partial_footers.php';
    exit;
}

$grandTotal = 0;
?>

<div class="container py-4">

    <div class="d-flex align-items-center mb-4">

        <a
            href="index.php"
            class="btn btn-light rounded-circle me-3"
        >
            ←
        </a>

        <div>

            <h1 class="fw-bold mb-0">
                Ringkasan
            </h1>

            <p class="text-muted mb-0">
                Pastikan pesananmu sudah benar
            </p>

        </div>

    </div>

    <?php foreach ($cart as $index => $item): ?>

        <?php
            $subtotal = $item['price'] * $item['qty'];
            $grandTotal += $subtotal;
        ?>

        <div class="bg-white rounded-4 shadow-sm p-3 mb-4">

            <div class="d-flex">

                <!-- gambar -->
                <div class="flex-shrink-0">

                    <img
                        src="../uploads/menu/<?= e($item['photo'] ?? 'default.png') ?>"
                        alt="<?= e($item['name']) ?>"
                        style="
                            width: 95px;
                            height: 95px;
                            object-fit: cover;
                            border-radius: 18px;">

                </div>
                

                <!-- detail -->
                <div class="ms-3 flex-grow-1">

                    <h4
                        class="fw-semibold mb-1"
                        style="font-size:1.5rem;"
                    >
                        <?= e($item['name']) ?>
                    </h4>
                <!-- tombol hapus item / jumlah -->
                <div class="d-flex align-items-center gap-2 mt-3">
                    <!-- tombol minus -->

                    <!-- hapus -->
                    <a
                        href="cart_update.php?action=remove&index=<?= $index ?>"
                        class="btn btn-outline-danger ms-3"
                    >
                        Hapus
                    </a>

                </div>

                    <?php if (!empty($item['note'])): ?>

                        <div
                            class="bg-light rounded-3 p-2 small text-muted"
                        >
                            <?= e($item['note']) ?>
                        </div>

                    <?php endif; ?>

                </div>
               <!-- Akhir dari hapus jumlah / item -->

                <!-- harga -->
                <div class="text-end">

                    <h4 class="fw-bold">
                        <?= number_format($subtotal,0,',','.') ?>
                    </h4>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <!-- total -->
    <div class="bg-white rounded-4 shadow-sm p-4">

        <div class="d-flex justify-content-between mb-3">

            <h4 class="mb-0">
                Total
            </h4>

            <h3 class="fw-bold mb-0">
                Rp <?= number_format($grandTotal,0,',','.') ?>
            </h3>

        </div>

        <!-- tombol bayar -->
        <button
            class="btn btn-primary w-100 py-3 rounded-4"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#metodePembayaran"
        >
            Bayar
        </button>
        <!-- tombol bayar -->

        <!-- offcanvas Metode pembayaran -->
        <div class="offcanvas offcanvas-bottom rounded-top-4" tabindex="-1" id="metodePembayaran" style="height:60vh;">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Metode Pembayaran</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form action="checkout_final.php" method="POST">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="transfer" required>
                    <label class="form-check-label" for="transfer">Metode Pembayaran Online</label>
                </div>
                <button class="btn btn-success w-100 py-3 rounded-4" type="submit">
                    Konfirmasi Pembayaran
                </button>
            </form>
        </div>
    </div>
        <!-- offcanvas Metode Pembayaran -->

    </div>

</div>

<?php include 'partial_footers.php'; ?>