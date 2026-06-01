<?php

$pageTitle = 'Form Artikel';
include 'includes/layout-top.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
$article = $id >= 0 ? getArticle($id) : null;
$isEdit = $article !== null;
?>

<h1><?php echo $isEdit ? 'Edit' : 'Tambah'; ?> Artikel</h1>

<form action="save-article.php" method="POST" enctype="multipart/form-data" class="admin-form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="article_id" value="<?php echo $isEdit ? $id : -1; ?>">

    <label>Judul</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($article['title'] ?? ''); ?>" required>

    <label>Isi Artikel</label>
    <textarea name="content" rows="10" required><?php echo htmlspecialchars($article['content'] ?? ''); ?></textarea>

    <label>Gambar</label>
    <input type="file" name="image" accept="image/*" <?php echo $isEdit ? '' : 'required'; ?>>

    <button type="submit" class="admin-btn">Simpan</button>
    <a href="articles.php">Batal</a>
</form>

<?php include 'includes/layout-bottom.php'; ?>
