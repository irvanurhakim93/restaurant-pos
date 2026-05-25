<?php
require_once __DIR__ . '/../config.php';

// require_login();

$action = $_GET['action'] ?? '';

$index = (int) ($_GET['index'] ?? -1);

if (
    !isset($_SESSION['cart']) ||
    !isset($_SESSION['cart'][$index])
) {

    header('Location: checkout.php');
    exit;
}

// item cart
$item = &$_SESSION['cart'][$index];

// tambah qty
if ($action === 'plus') {

    $item['qty']++;

}

// kurangi qty
elseif ($action === 'minus') {

    $item['qty']--;

    // kalau qty <= 0 langsung hapus
    if ($item['qty'] <= 0) {

        unset($_SESSION['cart'][$index]);
    }

}

// hapus item
elseif ($action === 'remove') {

    unset($_SESSION['cart'][$index]);
}

// rapikan index array
$_SESSION['cart'] = array_values($_SESSION['cart']);

// update subtotal tiap item
foreach ($_SESSION['cart'] as &$cartItem) {

    $cartItem['subtotal'] =
        $cartItem['price'] * $cartItem['qty'];
}

header('Location: checkout.php');
exit;