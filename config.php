<?php
date_default_timezone_set('Asia/Jakarta');
$db_host = 'localhost';
$db_name = 'restaurant_pos';
$db_user = 'root';
$db_pass = 'pkp123';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

session_start();

function is_logged_in() { return isset($_SESSION['user']); }
function require_login() { if (!is_logged_in()) { header('Location: login.php'); exit; } }
function require_role($roles = []) { if (!is_logged_in() || !in_array($_SESSION['user']['role'], $roles)) { http_response_code(403); echo '<h3>Akses ditolak</h3>'; exit; } }
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// helpers to read settings
function setting($pdo, $key, $default=null){
    $st = $pdo->prepare('SELECT value_text FROM settings WHERE key_name = ? LIMIT 1');
    $st->execute([$key]);
    $v = $st->fetchColumn();
    return $v === false ? $default : $v;
}
?>
