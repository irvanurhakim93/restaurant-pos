<?php
require_once __DIR__ . '/../config.php';
// require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['payment_method'] ?? '';

    if ($method === 'transfer') {
        header("Location: payment_method_transfer.php");
        exit;
    } elseif ($method === 'tunai') {
        header("Location: payment_method_cash.php");
        exit;
    } elseif ($method === 'qris') {
        header("Location: payment_method_qris.php");
        exit;
    } else {
        // fallback jika tidak ada metode
        header("Location: checkout.php?error=invalid_method");
        exit;
    }
}
