<?php

$pageTitle = 'Form Testimoni';
include 'includes/layout-top.php';

$id = $_GET['id'] ?? '';
$testimonials = getTestimonials();
$testi = null;

foreach ($testimonials as $t) {
    if (($t['id'] ?? '') === $id) {
        $testi = $t;
        break;
    }
}
?>

<h1><?php echo $testi ? 'Edit' : 'Tambah'; ?> Testimoni</h1>

<form action="save-testimonial.php" method="POST" class="admin-form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="old_id" value="<?php echo htmlspecialchars($testi['id'] ?? ''); ?>">

    <label>ID (unik)</label>
    <input type="text" name="id" value="<?php echo htmlspecialchars($testi['id'] ?? uniqid('t')); ?>" required>

    <label>Nama</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($testi['name'] ?? ''); ?>" required>

    <label>Jabatan / Keterangan</label>
    <input type="text" name="role" value="<?php echo htmlspecialchars($testi['role'] ?? ''); ?>">

    <label>Rating (1-5)</label>
    <input type="number" name="rating" min="1" max="5" value="<?php echo (int) ($testi['rating'] ?? 5); ?>" required>

    <label>Testimoni</label>
    <textarea name="text" rows="4" required><?php echo htmlspecialchars($testi['text'] ?? ''); ?></textarea>

    <button type="submit" class="admin-btn">Simpan</button>
    <a href="testimonials.php">Batal</a>
</form>

<?php include 'includes/layout-bottom.php'; ?>
