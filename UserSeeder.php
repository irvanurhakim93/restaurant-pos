<?php
require_once __DIR__ . '/config.php';
$name = 'Tommy Hendrawan';
$username = 'tommyganteng';
$password = 'oranglaper';
$role = 'customer';

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// insert ke database
$stmt = $pdo->prepare("
    INSERT INTO users (name, username, password_hash, role)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([
    $name,
    $username,
    $passwordHash,
    $role
]);

echo "User berhasil dibuat";