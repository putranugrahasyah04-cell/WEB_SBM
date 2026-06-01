<?php $settings = getSettings(); ?>
<footer id="kontak">
    <div class="footer-grid">
        <div class="footer-content">
            <h3><?php echo htmlspecialchars($settings['business_name'] ?? 'Sate Madura'); ?></h3>
            <p><?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?></p>
            <p><i class="fa-solid fa-location-dot"></i> Kota Jambi</p>
            <p><i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($settings['phone'] ?? ''); ?></p>
            <?php if (!empty($settings['instagram'])): ?>
            <p>
                <a href="<?php echo htmlspecialchars($settings['instagram']); ?>" target="_blank" class="footer-link">
                    <i class="fa-brands fa-instagram"></i> Instagram
                </a>
            </p>
            <?php endif; ?>
        </div>

        <div class="footer-share">
            <h4>Bagikan</h4>
            <div class="share-buttons">
                <a href="https://wa.me/?text=<?php echo rawurlencode('Kunjungi ' . ($settings['business_name'] ?? 'Sate Madura') . ' - ' . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '')); ?>"
                   target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/')); ?>"
                   target="_blank" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>
    </div>

    <div class="copyright">
        © <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['business_name'] ?? 'Sate Madura'); ?>
    </div>
</footer>

<a href="<?php echo waLink('Halo, saya ingin memesan sate.'); ?>" class="floating-wa" target="_blank">
    <i class="fa-brands fa-whatsapp"></i>
</a>
