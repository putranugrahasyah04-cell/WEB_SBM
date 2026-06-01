<?php
require_once dirname(__DIR__, 2) . '/config.php';
requireLogin();
$settings = getSettings();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Admin'); ?> - Sate Madura</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="admin-body">
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2><i class="fa-solid fa-utensils"></i> Admin</h2>
        <p class="admin-brand"><?php echo htmlspecialchars($settings['business_name'] ?? 'Sate Madura'); ?></p>
        <nav>
            <a href="index.php" class="<?php echo $current === 'index.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="products.php" class="<?php echo str_contains($current, 'product') ? 'active' : ''; ?>"><i class="fa-solid fa-burger"></i> Produk</a>
            <a href="articles.php" class="<?php echo str_contains($current, 'article') ? 'active' : ''; ?>"><i class="fa-solid fa-newspaper"></i> Artikel</a>
            <a href="testimonials.php" class="<?php echo str_contains($current, 'testimonial') ? 'active' : ''; ?>"><i class="fa-solid fa-star"></i> Testimoni</a>
            <a href="settings.php" class="<?php echo $current === 'settings.php' ? 'active' : ''; ?>"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            <a href="messages.php" class="<?php echo $current === 'messages.php' ? 'active' : ''; ?>"><i class="fa-solid fa-envelope"></i> Pesan Kontak</a>
            <a href="../index.php" target="_blank"><i class="fa-solid fa-external-link"></i> Lihat Website</a>
            <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </aside>
    <main class="admin-main">
