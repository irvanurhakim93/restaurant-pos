
<?php
require_once __DIR__ . '/../config.php';
include 'partial_headers.php';


// cek apakah sudah scan meja
if (empty($_SESSION['table_number'])) {
    echo '<div class="container py-5">';
    echo '<div class="alert alert-warning">';
    echo 'Anda belum scan nomor meja. ';
    echo '<a href="scan_table.php" class="alert-link">Scan meja sekarang</a>';
    echo '</div>';
    echo '</div>';
    include 'partial_footers.php';
    exit;
}

// ambil semua menu
$stmt = $pdo->query("
    SELECT *
    FROM menu
    ORDER BY category ASC, name ASC
");

//bikin logika disini

//bikin logika disini

$menus = $stmt->fetchAll();

// kelompokkan berdasarkan kategori
$groupedMenus = [];

foreach ($menus as $menu) {
    $groupedMenus[$menu['category']][] = $menu;
}
?>