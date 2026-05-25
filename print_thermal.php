<?php
require_once __DIR__ . '/config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT o.*, u.name AS cashier, m.name AS meja FROM orders o LEFT JOIN users u ON u.id=o.cashier_id LEFT JOIN meja m ON m.id=o.meja_id WHERE o.id=?');
$st->execute([$id]); $order = $st->fetch(); if (!$order) die('Order not found');
$sti = $pdo->prepare('SELECT oi.*, menu.name FROM order_items oi JOIN menu ON menu.id=oi.menu_id WHERE oi.order_id=?'); $sti->execute([$id]); $items = $sti->fetchAll();

// build plain text receipt (ESC/POS simple)
$lines = [];
$lines[] = "RESTO ENAK BANGET";
$lines[] = "Jl. Contoh No.1";
$lines[] = "------------------------------";
$lines[] = "No: {$order['order_no']}  " . date('d/m/Y H:i', strtotime($order['order_date']));
$lines[] = "Kasir: {$order['cashier']}  Meja: " . ($order['meja'] ?? '-');
$lines[] = "------------------------------";
foreach ($items as $it) {
    $name = $it['name'];
    $qty = $it['qty'];
    $p = number_format($it['price'],0,',','.');
    $sub = number_format($it['subtotal'],0,',','.');
    $lines[] = "{$name}";
    $lines[] = "{$qty} x {$p}    {$sub}";
}
$lines[] = "------------------------------";
$lines[] = "Subtotal: Rp " . number_format(array_sum(array_map(function($i){return $i['subtotal'];}, $items)),0,',','.'); 
$lines[] = "Diskon: -Rp " . number_format($order['discount_amount'],0,',','.');
$lines[] = "Service: Rp " . number_format($order['service_amount'],0,',','.');
$lines[] = "Pajak: Rp " . number_format($order['tax_amount'],0,',','.');
$lines[] = "------------------------------";
$lines[] = "TOTAL: Rp " . number_format($order['total'],0,',','.');
$lines[] = "Bayar: Rp " . number_format($order['pay_amount'],0,',','.');
$lines[] = "Kembali: Rp " . number_format($order['change_amount'],0,',','.');
$lines[] = "------------------------------";
$lines[] = "Terima kasih";

$txt = implode("\n", $lines);
// save to a temporary file
$fname = 'receipt_'.$order['order_no'].'.txt';
file_put_contents(__DIR__ . '/uploads/' . $fname, $txt);

// offer download
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="' . $fname . '"');
echo $txt;
exit;
