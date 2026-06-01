<?php

$pageTitle = 'Dashboard';
include 'includes/layout-top.php';

$stats = loadJson('stats.json', ['visits' => 0]);
$products = getProducts();
$articles = getArticles();
$testimonials = getTestimonials();
$contacts = loadJson('contacts.json', []);
$unread = count(array_filter($contacts, fn($c) => empty($c['read'])));
$flash = getFlash();
?>

<?php if ($flash): ?>
<div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
<?php endif; ?>

<h1>Dashboard</h1>
<p class="admin-subtitle">Ringkasan aktivitas website</p>

<div class="admin-stats">
    <div class="stat-card">
        <i class="fa-solid fa-eye"></i>
        <div>
            <strong><?php echo (int) ($stats['visits'] ?? 0); ?></strong>
            <span>Total Kunjungan</span>
        </div>
    </div>
    <div class="stat-card">
        <i class="fa-solid fa-burger"></i>
        <div>
            <strong><?php echo count($products); ?></strong>
            <span>Produk Menu</span>
        </div>
    </div>
    <div class="stat-card">
        <i class="fa-solid fa-newspaper"></i>
        <div>
            <strong><?php echo count($articles); ?></strong>
            <span>Artikel</span>
        </div>
    </div>
    <div class="stat-card">
        <i class="fa-solid fa-envelope"></i>
        <div>
            <strong><?php echo $unread; ?></strong>
            <span>Pesan Belum Dibaca</span>
        </div>
    </div>
</div>

<div class="admin-panel">
    <h2>Aktivitas Terbaru</h2>
    <ul class="activity-list">
        <li>Kunjungan terakhir: <?php echo htmlspecialchars($stats['last_visit'] ?? '-'); ?></li>
        <li>Testimoni aktif: <?php echo count($testimonials); ?> data</li>
        <li><a href="messages.php">Lihat pesan kontak (<?php echo count($contacts); ?>)</a></li>
    </ul>
</div>

<?php include 'includes/layout-bottom.php'; ?>
