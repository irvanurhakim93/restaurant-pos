<?php
require_once __DIR__.'/config.php';
require_login();
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE resto SET name=?, address=?, phone=? WHERE id=1");
    $stmt->execute([$_POST['name'], $_POST['address'], $_POST['phone']]);
    header("Location: resto.php?success=1");
    exit;
}

$stmt = $pdo->query("SELECT * FROM resto WHERE id=1");
$data = $stmt->fetch();
?>
<?php include 'partials_header.php'; ?>

<h3>Profil Restoran</h3>
<form method="post" class="row g-3">
    <div class="col-md-6">
        <label>Nama Restoran</label>
        <input name="name" class="form-control" value="<?= e($data['name']) ?>" required>
    </div>
    <div class="col-md-6">
        <label>No. Telp</label>
        <input name="phone" class="form-control" value="<?= e($data['phone']) ?>">
    </div>
    <div class="col-12">
        <label>Alamat</label>
        <textarea name="address" class="form-control"><?= e($data['address']) ?></textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Simpan</button>
    </div>
</form>

<?php include 'partials_footer.php'; ?>
