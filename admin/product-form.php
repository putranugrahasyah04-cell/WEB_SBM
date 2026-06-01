<?php

$pageTitle = 'Form Produk';
include 'includes/layout-top.php';

$id = $_GET['id'] ?? '';
$product = $id ? getProduct($id) : null;
$isEdit = $product !== null;

if ($id && !$product) {
    header('Location: products.php');
    exit;
}

$extras = $product['extras'] ?? [['name' => '', 'price' => 0]];
?>

<h1><?php echo $isEdit ? 'Edit' : 'Tambah'; ?> Produk</h1>

<form action="save-product.php" method="POST" enctype="multipart/form-data" class="admin-form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="old_id" value="<?php echo htmlspecialchars($product['id'] ?? ''); ?>">

    <label>ID Produk (slug, tanpa spasi)</label>
    <input type="text" name="id" value="<?php echo htmlspecialchars($product['id'] ?? ''); ?>"
           <?php echo $isEdit ? 'readonly' : 'required'; ?> placeholder="sate-ayam">

    <label>Nama Menu</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>

    <label>Harga (angka)</label>
    <input type="number" name="price" value="<?php echo (int) ($product['price'] ?? 0); ?>" required>

    <label>Deskripsi</label>
    <textarea name="description" rows="4" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>

    <label>Gambar Produk</label>
    <input type="file" name="image" accept="image/*">
    <?php if ($isEdit && !empty($product['image'])): ?>
    <p class="form-hint">Gambar saat ini: <?php echo htmlspecialchars($product['image']); ?></p>
    <?php endif; ?>

    <h3>Pilihan Tambahan</h3>
    <div id="extrasContainer">
        <?php foreach ($extras as $i => $ex): ?>
        <div class="extra-row">
            <input type="text" name="extra_name[]" placeholder="Nama (Lontong)" value="<?php echo htmlspecialchars($ex['name'] ?? ''); ?>">
            <input type="number" name="extra_price[]" placeholder="Harga" value="<?php echo (int) ($ex['price'] ?? 0); ?>">
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="admin-btn secondary" onclick="addExtra()">+ Tambah Extra</button>

    <button type="submit" class="admin-btn">Simpan</button>
    <a href="products.php">Batal</a>
</form>

<script>
function addExtra() {
    const div = document.createElement('div');
    div.className = 'extra-row';
    div.innerHTML = '<input type="text" name="extra_name[]" placeholder="Nama"><input type="number" name="extra_price[]" placeholder="Harga" value="0">';
    document.getElementById('extrasContainer').appendChild(div);
}
</script>

<?php include 'includes/layout-bottom.php'; ?>
