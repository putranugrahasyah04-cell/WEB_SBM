<?php

$pageTitle = 'Pengaturan Website';
include 'includes/layout-top.php';

$s = getSettings();
$flash = getFlash();
?>

<h1>Pengaturan Website</h1>
<?php if ($flash): ?><div class="flash flash-<?php echo $flash['type']; ?>"><?php echo htmlspecialchars($flash['message']); ?></div><?php endif; ?>

<form action="save-settings.php" method="POST" enctype="multipart/form-data" class="admin-form">
    <?php echo csrfField(); ?>

    <h3>Profil Usaha</h3>
    <label>Nama Usaha</label>
    <input type="text" name="business_name" value="<?php echo htmlspecialchars($s['business_name'] ?? ''); ?>" required>

    <label>Tagline Hero</label>
    <input type="text" name="tagline" value="<?php echo htmlspecialchars($s['tagline'] ?? ''); ?>">

    <label>Teks Hero</label>
    <textarea name="hero_text" rows="3"><?php echo htmlspecialchars($s['hero_text'] ?? ''); ?></textarea>

    <label>Tentang Kami</label>
    <textarea name="about_text" rows="4"><?php echo htmlspecialchars($s['about_text'] ?? ''); ?></textarea>

    <label>Sejarah Singkat</label>
    <input type="text" name="history" value="<?php echo htmlspecialchars($s['history'] ?? ''); ?>">

    <label>Gambar Hero (upload baru opsional)</label>
    <input type="file" name="hero_image" accept="image/*">

    <label>Gambar Tentang (upload baru opsional)</label>
    <input type="file" name="about_image" accept="image/*">

    <h3>Kontak</h3>
    <label>WhatsApp (angka)</label>
    <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($s['whatsapp'] ?? ''); ?>" required>

    <label>Telepon Tampilan</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($s['phone'] ?? ''); ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($s['email'] ?? ''); ?>">

    <label>Link Instagram</label>
    <input type="url" name="instagram" value="<?php echo htmlspecialchars($s['instagram'] ?? ''); ?>">

    <label>Teks Footer</label>
    <input type="text" name="footer_text" value="<?php echo htmlspecialchars($s['footer_text'] ?? ''); ?>">

    <h3>Promo / Landing CTA</h3>
    <label>
        <input type="checkbox" name="promo_active" value="1" <?php echo !empty($s['promo_active']) ? 'checked' : ''; ?>>
        Tampilkan banner promo
    </label>
    <label>Judul Promo</label>
    <input type="text" name="promo_title" value="<?php echo htmlspecialchars($s['promo_title'] ?? ''); ?>">
    <label>Deskripsi Promo</label>
    <textarea name="promo_text" rows="2"><?php echo htmlspecialchars($s['promo_text'] ?? ''); ?></textarea>

    <h3>Lokasi (JSON embed maps)</h3>
    <textarea name="locations_json" rows="8"><?php echo htmlspecialchars(json_encode($s['locations'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></textarea>
    <p class="form-hint">Format: array dengan name, address, maps_embed</p>

    <h3>Keunggulan (JSON)</h3>
    <textarea name="keunggulan_json" rows="6"><?php echo htmlspecialchars(json_encode($s['keunggulan'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></textarea>

    <h3>Ubah Password Admin</h3>
    <label>Password Baru (kosongkan jika tidak diubah)</label>
    <input type="password" name="new_password" autocomplete="new-password">

    <button type="submit" class="admin-btn">Simpan Pengaturan</button>
</form>

<?php include 'includes/layout-bottom.php'; ?>
