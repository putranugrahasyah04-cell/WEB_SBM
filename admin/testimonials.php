<?php

$pageTitle = 'Manajemen Testimoni';
include 'includes/layout-top.php';

$testimonials = getTestimonials();
$flash = getFlash();
?>

<h1>Manajemen Testimoni</h1>
<?php if ($flash): ?><div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div><?php endif; ?>

<a href="testimonial-form.php" class="admin-btn"><i class="fa-solid fa-plus"></i> Tambah Testimoni</a>

<table class="admin-table">
    <thead>
        <tr><th>Nama</th><th>Rating</th><th>Isi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($testimonials as $t): ?>
        <tr>
            <td><?php echo htmlspecialchars($t['name']); ?></td>
            <td><?php echo (int) ($t['rating'] ?? 5); ?>/5</td>
            <td><?php echo htmlspecialchars(mb_substr($t['text'] ?? '', 0, 60)); ?>...</td>
            <td>
                <a href="testimonial-form.php?id=<?php echo urlencode($t['id']); ?>">Edit</a>
                <a href="delete-testimonial.php?id=<?php echo urlencode($t['id']); ?>"
                   onclick="return confirm('Hapus testimoni?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/layout-bottom.php'; ?>
