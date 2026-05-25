<?php
require_once __DIR__ . '/../config.php';

require_login();

include 'partial_headers.php';

$success = $_SESSION['checkout_success'] ?? false;

unset($_SESSION['checkout_success']);

?>

<div class="container py-5">

    <?php if ($success): ?>

        <div class="alert alert-success rounded-4">

            <h4 class="fw-bold mb-2">
                Pembayaran berhasil
            </h4>

            <p class="mb-0">
                Pesananmu sedang diproses restoran.
            </p>

        </div>

        <div class="alert alert-primary rounded-4 mt-3">

            Ingin pesan lagi?

            <a
                href="index.php"
                class="alert-link"
            >
                Kembali ke menu
            </a>

        </div>

    <?php else: ?>

        <div class="alert alert-warning rounded-4">

            Tidak ada transaksi terbaru.

        </div>

    <?php endif; ?>

</div>
<?php include 'partial_footers.php'; ?>