<?php

require_once __DIR__ . '/config.php';

$settings = getSettings();
$articles = getArticles();
$pageTitle = 'Artikel Kuliner - ' . ($settings['business_name'] ?? 'Sate Madura');
$pageDescription = 'Artikel seputar kuliner, tips makanan, dan resep sate Madura.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>

<?php include 'components/navbar.php'; ?>

<section class="artikel-page">
    <div class="artikel-header">
        <h1>Artikel Kuliner</h1>
    </div>

    <div class="artikel-container">
        <?php if (empty($articles)): ?>
        <p class="empty-state">Belum ada artikel.</p>
        <?php endif; ?>

        <?php foreach ($articles as $index => $article): ?>
        <div class="artikel-card">
            <img src="<?php echo imageUrl($article['image'] ?? '', 'uploads'); ?>" alt="">
            <div class="artikel-content">
                <span class="artikel-date">
                    <i class="fa-regular fa-calendar"></i>
                    <?php echo htmlspecialchars($article['date'] ?? ''); ?>
                </span>
                <h3><?php echo htmlspecialchars($article['title'] ?? ''); ?></h3>
                <p><?php echo htmlspecialchars(mb_substr($article['content'] ?? '', 0, 120)); ?>...</p>
                <a href="article-detail.php?id=<?php echo $index; ?>" class="btn-artikel">Baca Selengkapnya</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="assets/js/script.js"></script>
</body>
</html>
