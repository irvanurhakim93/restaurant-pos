<?php
require_once __DIR__ . '/config.php';
require_login(); require_role(['admin']);
$date = $_GET['date'] ?? date('Y-m-d');
$st = $pdo->prepare('SELECT * FROM orders WHERE DATE(order_date)=? ORDER BY id');
$st->execute([$date]); $orders = $st->fetchAll();

$filename = 'report_'.$date.'.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename='.$filename);
$out = fopen('php://output','w');
fputcsv($out, ['No','Order No','Tanggal','Kasir','Meja','Total','Discount','Tax','Service','Pay','Change']);
foreach($orders as $i=>$o){
  $kasir = $pdo->query('SELECT name FROM users WHERE id='.$o['cashier_id'])->fetchColumn();
  $meja = $o['meja_id'] ? $pdo->query('SELECT name FROM meja WHERE id='.$o['meja_id'])->fetchColumn() : '-';
  fputcsv($out, [$i+1,$o['order_no'],$o['order_date'],$kasir,$meja,$o['total'],$o['discount_amount'],$o['tax_amount'],$o['service_amount'],$o['pay_amount'],$o['change_amount']]);
}
fclose($out);
exit;
