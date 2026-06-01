<?php

$pageTitle = 'Manajemen Artikel';
include 'includes/layout-top.php';

$articles = getArticles();
$flash = getFlash();
?>

<h1>Manajemen Artikel</h1>
<?php if ($flash): ?><div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div><?php endif; ?>

<a href="article-form.php" class="admin-btn"><i class="fa-solid fa-plus"></i> Tambah Artikel</a>

<table class="admin-table">
    <thead>
        <tr><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $i => $a): ?>
        <tr>
            <td><?php echo htmlspecialchars($a['title']); ?></td>
            <td><?php echo htmlspecialchars($a['date'] ?? ''); ?></td>
            <td>
                <a href="article-form.php?id=<?php echo $i; ?>">Edit</a>
                <a href="delete-article.php?id=<?php echo $i; ?>"
                   onclick="return confirm('Hapus artikel ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/layout-bottom.php'; ?>
