<?php 
require_once __DIR__.'/config.php'; 
require_login(); 
require_role(['admin']); 

$id = (int)($_GET['id'] ?? 0); 
$data = ['name'=>'','category'=>'Makanan','price'=>'','photo'=>'']; 

if($id){
    $st = $pdo->prepare('SELECT * FROM menu WHERE id=?');
    $st->execute([$id]);
    $data = $st->fetch();
} 

include 'partials_header.php'; 
?>

<h3><?php if($id) echo 'Edit'; else echo 'Tambah'; ?> Menu</h3>

<form method="post" action="menu_save.php" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="col-md-6">
        <label>Nama</label>
        <input name="name" class="form-control" required value="<?= e($data['name']) ?>">
    </div>

    <div class="col-md-3">
        <label>Kategori</label>
        <select name="category" class="form-select">
            <?php foreach(['Makanan','Minuman','Snack'] as $opt): ?>
                <option <?= $data['category']===$opt?'selected':'' ?>><?= $opt ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label>Harga</label>
        <input name="price" type="number" step="100" class="form-control" required value="<?= e($data['price']) ?>">
    </div>

    <div class="col-md-6">
        <label>Foto Menu</label>
        <input type="file" name="photo" accept="image/*" class="form-control">
        <?php if(!empty($data['photo'])): ?>
            <div class="mt-2">
                <img src="uploads/menu/<?= e($data['photo']) ?>" alt="Foto Menu" width="120" class="rounded shadow">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <button class="btn btn-primary">Simpan</button> 
        <a href="menu_list.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php include 'partials_footer.php'; ?>
