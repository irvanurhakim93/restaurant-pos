<?php
require_once __DIR__ . '/config.php';
require_login(); require_role(['admin']);
$id = (int)($_GET['id'] ?? 0);
if ($id) { $st = $pdo->prepare('DELETE FROM meja WHERE id=?'); $st->execute([$id]); }
header('Location: meja_list.php');
