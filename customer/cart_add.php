<?php
require_once __DIR__ . '/../config.php';

// require_login();

// hanya menerima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');
    exit;
}

// ambil data dari form
$menu_id = (int) ($_POST['menu_id'] ?? 0);

$name = trim($_POST['name'] ?? '');

$photo = trim($_POST['photo'] ?? '');

$price = (float) ($_POST['price'] ?? 0);

$qty = (int) ($_POST['qty'] ?? 1);

$note = trim($_POST['note'] ?? '');

// validasi sederhana
if (
    $menu_id <= 0 ||
    $price <= 0 ||
    $qty <= 0 ||
    empty($name)
) {

    die('Data tidak valid');
}

// buat cart jika belum ada
if (!isset($_SESSION['cart'])) {

    $_SESSION['cart'] = [];
}

// hitung subtotal
$subtotal = $price * $qty;

// simpan ke session cart
$_SESSION['cart'][] = [

    'menu_id' => $menu_id,

    'name' => $name,

    'photo' => $photo,

    'price' => $price,

    'qty' => $qty,

    'note' => $note,

    'subtotal' => $subtotal
];

// redirect ke checkout
header('Location: checkout.php');
exit;