<?php
require_once __DIR__ . '/config.php';
require_login();
require_role(['admin']);

$id       = (int)($_POST['id'] ?? 0);
$name     = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$price    = (int)($_POST['price'] ?? 0);
$photo    = null;

// Handle upload foto
if (!empty($_FILES['photo']['name'])) {
    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (in_array($ext, $allowed)) {
        // generate nama unik
        $newName = uniqid('menu_', true) . '.' . $ext;
        $uploadDir = __DIR__ . '/uploads/menu/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $targetPath = $uploadDir . $newName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photo = $newName;
        }
    }
}

if ($id) {
    // Update menu
    if ($photo) {
        $sql = "UPDATE menu SET name=?, category=?, price=?, photo=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $category, $price, $photo, $id]);
    } else {
        $sql = "UPDATE menu SET name=?, category=?, price=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $category, $price, $id]);
    }
} else {
    // Insert menu baru
    $sql = "INSERT INTO menu (name, category, price, photo) VALUES (?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $category, $price, $photo]);
}

header("Location: menu_list.php");
exit;
