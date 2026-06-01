<?php

require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
$article = getArticle($id);

if (!$article) {
    header('Location: articles.php');
    exit;
}

$settings = getSettings();
$pageTitle = $article['title'] . ' - ' . ($settings['business_name'] ?? 'Sate Madura');
$pageDescription = mb_substr($article['content'] ?? '', 0, 160);
$pageImage = imageUrl($article['image'] ?? '', 'uploads');

$shareUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
    . ($_SERVER['REQUEST_URI'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>

<?php include 'components/navbar.php'; ?>

<section class="detail-artikel">
    <img src="<?php echo imageUrl($article['image'] ?? '', 'uploads'); ?>" class="detail-image" alt="">
    <div class="detail-content">
        <span class="artikel-date"><?php echo htmlspecialchars($article['date'] ?? ''); ?></span>
        <h1><?php echo htmlspecialchars($article['title'] ?? ''); ?></h1>
        <p><?php echo nl2br(htmlspecialchars($article['content'] ?? '')); ?></p>

        <div class="share-buttons detail-share">
            <span>Bagikan:</span>
            <a href="https://wa.me/?text=<?php echo rawurlencode($article['title'] . ' - ' . $shareUrl); ?>"
               target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode($shareUrl); ?>"
               target="_blank"><i class="fa-brands fa-facebook"></i></a>
        </div>

        <a href="articles.php" class="btn-artikel">← Kembali ke Artikel</a>
    </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="assets/js/script.js"></script>
</body>
</html>
