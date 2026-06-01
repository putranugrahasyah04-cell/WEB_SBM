<?php
$settings = getSettings();
$base = pageBase();
$home = $base === '' ? '#beranda' : 'index.php#beranda';
?>
<nav class="navbar">
    <a href="<?php echo $base === '' ? '#beranda' : 'index.php'; ?>" class="logo">
        <img src="assets/img/logo.png" alt="Logo">
        <span><?php echo htmlspecialchars($settings['business_name'] ?? 'Sate Madura'); ?></span>
    </a>

    <ul class="nav-links">
        <li><a href="<?php echo $home; ?>">Beranda</a></li>
        <li><a href="<?php echo $base; ?>#menu">Menu</a></li>
        <li><a href="<?php echo $base; ?>#tentang-kami">Tentang Kami</a></li>
        <li><a href="<?php echo $base; ?>#lokasi">Lokasi</a></li>
        <li><a href="articles.php">Artikel</a></li>
        <li><a href="<?php echo $base; ?>#testimoni">Testimoni</a></li>
        <li><a href="<?php echo $base; ?>#kontak">Kontak</a></li>
        <li>
            <a href="<?php echo waLink('Halo, saya ingin bertanya tentang menu Sate Madura.'); ?>"
               target="_blank" class="contact-btn">Hubungi Kami</a>
        </li>
    </ul>

    <div class="menu-toggle">
        <i class="fa-solid fa-bars"></i>
    </div>
</nav>
