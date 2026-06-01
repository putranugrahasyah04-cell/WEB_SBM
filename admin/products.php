<?php

$pageTitle = 'Manajemen Produk';
include 'includes/layout-top.php';

$products = getProducts();
$flash = getFlash();
?>

<h1>Manajemen Produk</h1>
<?php if ($flash): ?><div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div><?php endif; ?>

<a href="product-form.php" class="admin-btn"><i class="fa-solid fa-plus"></i> Tambah Produk</a>

<table class="admin-table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><img src="../<?php echo imageUrl($p['image'] ?? ''); ?>" class="table-thumb" alt=""></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo formatRupiah((int) $p['price']); ?></td>
            <td>
                <a href="product-form.php?id=<?php echo urlencode($p['id']); ?>">Edit</a>
                <a href="delete-product.php?id=<?php echo urlencode($p['id']); ?>"
                   onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/layout-bottom.php'; ?>
