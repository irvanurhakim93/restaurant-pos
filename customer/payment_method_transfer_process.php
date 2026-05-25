<?php
require_once __DIR__ . '/../config.php';

$orderId      = $_SESSION['order_id'] ?? null;
$customerName = $_SESSION['customer_name'] ?? 'Anonim';
$tableNumber  = $_SESSION['table_number'] ?? '??';
$cart         = $_SESSION['cart'] ?? [];
$token = 'TOKEN'; // ganti dengan token asli dari Fonnte

error_log("DEBUG: Mulai proses upload bukti transfer");
error_log("DEBUG: orderId = " . var_export($orderId, true));
error_log("DEBUG: customerName = " . var_export($customerName, true));
error_log("DEBUG: tableNumber = " . var_export($tableNumber, true));
error_log("DEBUG: cart = " . print_r($cart, true));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['order_attachments'])) {
    $file = $_FILES['order_attachments'];
    error_log("DEBUG: File info = " . print_r($file, true));

    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        error_log("DEBUG: File extension = $ext");

        if (in_array($ext, ['jpg','jpeg','png'])) {
            $targetDir = __DIR__ . '/../uploads/payment_attachments/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
                error_log("DEBUG: Buat folder $targetDir");
            }
            $newName    = uniqid('payment_', true) . '.' . $ext;
            $targetPath = $targetDir . $newName;
            error_log("DEBUG: targetPath = $targetPath");

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                error_log("DEBUG: File berhasil dipindahkan");

                try {
                    $stmt = $pdo->prepare("UPDATE order_items SET order_attachments = ? WHERE order_id = ?");
                    $stmt->execute([$newName, $orderId]);
                    error_log("DEBUG: Update order_items sukses");
                } catch (Exception $e) {
                    error_log("ERROR: Gagal update order_items: " . $e->getMessage());
                }

                // kurangi stok menu
                if ($cart) {
                    foreach ($cart as $item) {
                        try {
                            $stmt = $pdo->prepare("SELECT stock FROM menu WHERE id = ?");
                            $stmt->execute([$item['menu_id']]);
                            $before = $stmt->fetchColumn();
                            error_log("DEBUG: Stok sebelum update id={$item['menu_id']} = $before");

                            $stmt = $pdo->prepare("UPDATE menu SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
                            $stmt->execute([$item['qty'], $item['menu_id']]);

                            $stmt = $pdo->prepare("SELECT stock FROM menu WHERE id = ?");
                            $stmt->execute([$item['menu_id']]);
                            $after = $stmt->fetchColumn();
                            error_log("DEBUG: Stok sesudah update id={$item['menu_id']} = $after");
                        } catch (Exception $e) {
                            error_log("ERROR: Gagal update stok menu: " . $e->getMessage());
                        }
                    }
                }

                unset($_SESSION['cart']);

                // buat pesan WhatsApp
                $message = "Pesanan baru dari $customerName (Meja $tableNumber): "
                         . "Total pesanan Rp " . number_format(array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart)), 0, ',', '.')
                         . ". Bukti transfer: https://kantin.simgroup.co.id/uploads/payment_attachments/$newName";

                // kirim ke Fonnte API
                $ch = curl_init("https://api.fonnte.com/send");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, [
                    'target'      => '08123456789', // ganti dengan nomor tujuan
                    'message'     => $message,
                    'countryCode' => '62'
                ]);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Authorization: TOKEN" // ganti TOKEN dengan token asli dari Fonnte
                ]);

                $response = curl_exec($ch);
                $err      = curl_error($ch);
                curl_close($ch);

                if ($err) {
                    error_log("ERROR: cURL error = " . $err);
                } else {
                    error_log("DEBUG: Fonnte API response = " . $response);
                }
            } else {
                error_log("ERROR: move_uploaded_file gagal");
            }
        } else {
            error_log("ERROR: Ekstensi file tidak valid");
        }
    } else {
        error_log("ERROR: File upload error code = " . $file['error']);
    }
}

header("Location: payment_method_transfer.php?error=upload_failed");
exit;
