<?php
require_once __DIR__ . '/config.php';
require_login();

$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    header('Location: pos.php');
    exit;
}

// ambil input
$name              = trim($_POST['name'] ?? '');
$meja_id           = !empty($_POST['meja_id']) ? (int)$_POST['meja_id'] : null;
$discount_percent  = (float)($_POST['discount_percent'] ?? 0);
$tax_percent       = (float)($_POST['tax_percent'] ?? setting($pdo,'tax_percent',10));
$service_percent   = (float)($_POST['service_percent'] ?? setting($pdo,'service_percent',0));
$pay_amount        = (float)($_POST['pay_amount'] ?? 0);

// hitung subtotal
$subtotal = 0;

foreach ($cart as $c) {
    $subtotal += $c['price'] * $c['qty'];
}

// hitung total
$discount_amount = $subtotal * ($discount_percent / 100);
$after_discount  = $subtotal - $discount_amount;
$tax_amount      = $after_discount * ($tax_percent / 100);
$service_amount  = $after_discount * ($service_percent / 100);

$total = $after_discount + $tax_amount + $service_amount;

// hitung kembalian
$change = $pay_amount - $total;

if ($change < 0) {
    $change = 0;
}

$pdo->beginTransaction();

try {

    // simpan order
    $st = $pdo->prepare("
        INSERT INTO orders (
            order_no,
            name,
            meja_id,
            subtotal,
            discount_percent,
            discount_amount,
            tax_percent,
            tax_amount,
            service_percent,
            service_amount,
            total,
            pay_amount,
            change_amount,
            order_date,
            cashier_id
        ) VALUES (
            ?,?,?,?,?,?,?,?,?,?,?,?,?,
            NOW(),
            ?
        )
    ");

    $st->execute([
        $_SESSION['order_no'],
        $name,
        $meja_id,
        $subtotal,
        $discount_percent,
        $discount_amount,
        $tax_percent,
        $tax_amount,
        $service_percent,
        $service_amount,
        $total,
        $pay_amount,
        $change,
        $_SESSION['user']['id']
    ]);

    $order_id = $pdo->lastInsertId();

    // simpan detail order
    $st = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            menu_id,
            name,
            price,
            qty,
            subtotal
        ) VALUES (?,?,?,?,?,?)
    ");

    foreach ($cart as $c) {

        $st->execute([
            $order_id,
            $c['id'],
            $c['name'],
            $c['price'],
            $c['qty'],
            $c['price'] * $c['qty']
        ]);
    }

    $pdo->commit();

    unset($_SESSION['cart']);

    header("Location: pos_invoice.php?id=" . $order_id);
    exit;

} catch (Exception $e) {

    $pdo->rollBack();

    die("Error simpan transaksi: " . $e->getMessage());
}