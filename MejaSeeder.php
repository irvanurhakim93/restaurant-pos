<?php
require_once __DIR__ . '/config.php';

$namaMeja = [
    'meja_01',
    'meja_02',
    'meja_03',
    'meja_04',
    'meja_05'
];


$stmt = $pdo->prepare("
    INSERT INTO meja (name)
    VALUES (?)
");

foreach ($namaMeja as $meja) {
    $stmt->execute([$meja]);
}

echo "Meja berhasil ditambahkan";