<?php

require_once __DIR__ . '/config.php';

$settings = getSettings();
$products = getProducts();
$testimonials = getTestimonials();
$articles = array_slice(getArticles(), 0, 3);
$visits = recordVisit();
$flash = getFlash();

$pageTitle = ($settings['business_name'] ?? 'Sate Madura') . ' - Sate Khas Madura';
$pageDescription = $settings['hero_text'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>

<div class="loader">
    <div class="spinner"></div>
</div>

<?php include 'components/navbar.php'; ?>

<?php if ($flash): ?>
<div class="flash flash-<?php echo $flash['type']; ?>">
    <?php echo htmlspecialchars($flash['message']); ?>
</div>
<?php endif; ?>

<?php if (!empty($settings['promo_active'])): ?>
<section class="promo-banner">
    <div class="promo-inner">
        <h3><?php echo htmlspecialchars($settings['promo_title'] ?? 'Promo!'); ?></h3>
        <p><?php echo htmlspecialchars($settings['promo_text'] ?? ''); ?></p>
        <a href="<?php echo waLink('Halo, saya ingin info promo hari ini.'); ?>" class="btn primary" target="_blank">Klaim Promo</a>
    </div>
</section>
<?php endif; ?>

<section class="hero" id="beranda">
    <div class="hero-text">
        <h1><?php echo htmlspecialchars($settings['tagline'] ?? ''); ?></h1>
        <p><?php echo htmlspecialchars($settings['hero_text'] ?? ''); ?></p>
        <div class="hero-btn">
            <a href="<?php echo waLink('Halo, saya ingin memesan sate.'); ?>" class="btn primary" target="_blank">Pesan Sekarang</a>
            <a href="#menu" class="btn secondary">Lihat Menu</a>
        </div>
    </div>
    <div class="hero-image">
        <img src="<?php echo imageUrl($settings['hero_image'] ?? 'assets/img/hero.jpg', 'uploads'); ?>" alt="">
    </div>
</section>

<section class="keunggulan-section" id="keunggulan">
    <h2>Keunggulan Kami</h2>
    <div class="keunggulan-container">
        <?php foreach ($settings['keunggulan'] ?? [] as $item): ?>
        <div class="keunggulan-card">
            <i class="fa-solid <?php echo htmlspecialchars($item['icon'] ?? 'fa-star'); ?>"></i>
            <h3><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
            <p><?php echo htmlspecialchars($item['text'] ?? ''); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="menu-section" id="menu">
    <h2>Menu</h2>
    <div class="menu-container">
        <?php foreach ($products as $product): ?>
        <div class="menu-card">
            <img src="<?php echo imageUrl($product['image'] ?? ''); ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p class="menu-desc"><?php echo htmlspecialchars(mb_substr($product['description'] ?? '', 0, 80)); ?>...</p>
            <p class="menu-price"><?php echo formatRupiah((int) $product['price']); ?></p>
            <a href="product-detail.php?id=<?php echo urlencode($product['id']); ?>" class="btn-menu">Detail & Pesan</a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="about" id="tentang-kami">
    <div class="about-image">
        <img src="<?php echo imageUrl($settings['about_image'] ?? 'assets/img/hero.jpg', 'uploads'); ?>" alt="">
    </div>
    <div class="about-text">
        <h2><?php echo htmlspecialchars($settings['about_title'] ?? 'Tentang Kami'); ?></h2>
        <p><?php echo nl2br(htmlspecialchars($settings['about_text'] ?? '')); ?></p>
        <?php if (!empty($settings['history'])): ?>
        <p class="about-history"><strong>Sejarah:</strong> <?php echo htmlspecialchars($settings['history']); ?></p>
        <?php endif; ?>
        <div class="social-btn">
            <a href="<?php echo waLink('Halo, saya ingin bertanya.'); ?>" class="wa" target="_blank">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp
            </a>
            <?php if (!empty($settings['instagram'])): ?>
            <a href="<?php echo htmlspecialchars($settings['instagram']); ?>" class="ig" target="_blank">
                <i class="fa-brands fa-instagram"></i> Instagram
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="lokasi" id="lokasi">
    <h2>Lokasi Kami</h2>
    <div class="lokasi-container">
        <?php foreach ($settings['locations'] ?? [] as $loc): ?>
        <div class="lokasi-card">
            <iframe src="<?php echo htmlspecialchars($loc['maps_embed'] ?? ''); ?>"
                    allowfullscreen loading="lazy"></iframe>
            <h3><?php echo htmlspecialchars($loc['name'] ?? ''); ?></h3>
            <p><?php echo htmlspecialchars($loc['address'] ?? ''); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="artikel" id="artikel">
    <h2>Artikel</h2>
    <div class="artikel-container">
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
    <div class="section-cta">
        <a href="articles.php" class="btn-artikel">Lihat Semua Artikel</a>
    </div>
</section>

<section class="testimoni" id="testimoni">
    <h2>Testimoni Pelanggan</h2>
    <div class="testi-container">
        <?php foreach ($testimonials as $testi): ?>
        <div class="testi-card">
            <?php echo starsHtml((int) ($testi['rating'] ?? 5)); ?>
            <p>"<?php echo htmlspecialchars($testi['text'] ?? ''); ?>"</p>
            <h3>- <?php echo htmlspecialchars($testi['name'] ?? ''); ?></h3>
            <span><?php echo htmlspecialchars($testi['role'] ?? ''); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="kontak-section" id="kontak">
    <h2>Hubungi Kami</h2>
    <div class="kontak-grid">
        <div class="kontak-info">
            <p><i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($settings['phone'] ?? ''); ?></p>
            <p><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($settings['email'] ?? ''); ?></p>
            <a href="<?php echo waLink('Halo, saya ingin menghubungi Sate Madura.'); ?>" class="btn primary" target="_blank">
                Chat WhatsApp
            </a>
        </div>
        <form action="process-contact.php" method="POST" class="contact-form">
            <?php echo csrfField(); ?>
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
            <input type="text" name="name" placeholder="Nama Anda" required>
            <input type="email" name="email" placeholder="Email (opsional)">
            <input type="text" name="phone" placeholder="No. Telepon (opsional)">
            <textarea name="message" rows="5" placeholder="Pesan Anda (min. 10 karakter)" required minlength="10"></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>
    </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="assets/js/script.js"></script>
</body>
</html>
