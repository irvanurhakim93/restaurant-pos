<?php
require 'config.php'; // pastikan di config.php sudah ada $pdo = new PDO(...)

try {
    // password baru
    $newPassword = password_hash("123456", PASSWORD_BCRYPT);

    // query update dengan PDO prepared statement
    $stmt = $pdo->prepare("UPDATE users SET password_hash = :password WHERE username = :username");
    $stmt->execute([
        ':password' => $newPassword,
        ':username' => 'kasir'
    ]);

    echo "✅ Password kasir berhasil direset ke: 123456";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>