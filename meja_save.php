<?php
require_once __DIR__ . '/config.php';
require_login(); require_role(['admin']);
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$note = trim($_POST['note'] ?? '');
if ($name==='') die('Nama meja kosong');
if ($id) { $st = $pdo->prepare('UPDATE meja SET name=?, note=? WHERE id=?'); $st->execute([$name,$note,$id]); } else { $st = $pdo->prepare('INSERT INTO meja (name,note) VALUES (?,?)'); $st->execute([$name,$note]); }
header('Location: meja_list.php');
