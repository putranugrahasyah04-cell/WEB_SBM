<?php

require_once __DIR__ . '/config.php';

$id = $_GET['id'] ?? '';
$product = getProduct($id);

if (!$product) {
    header('Location: index.php#menu');
    exit;
}

$settings = getSettings();
$pageTitle = $product['name'] . ' - ' . ($settings['business_name'] ?? 'Sate Madura');
$pageDescription = $product['description'] ?? '';
$pageImage = imageUrl($product['image'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'components/head.php'; ?>
</head>
<body>

<?php include 'components/navbar.php'; ?>

<section class="product-detail">
    <div class="product-detail-grid">
        <div class="product-gallery">
            <img src="<?php echo imageUrl($product['image'] ?? ''); ?>"
                 alt="<?php echo htmlspecialchars($product['name']); ?>" class="detail-image">
        </div>

        <div class="product-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-price"><?php echo formatRupiah((int) $product['price']); ?></p>
            <p class="product-desc"><?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?></p>

            <form class="order-form" id="orderForm">
                <input type="hidden" id="productName" value="<?php echo htmlspecialchars($product['name']); ?>">
                <input type="hidden" id="productPrice" value="<?php echo (int) $product['price']; ?>">

                <label>Nama Pemesan</label>
                <input type="text" id="customerName" placeholder="Masukkan nama Anda" required>

                <label>Jumlah Porsi</label>
                <input type="number" id="quantity" min="1" value="1" required>

                <?php if (!empty($product['extras'])): ?>
                <label>Pilihan Tambahan</label>
                <div class="extras-list">
                    <?php foreach ($product['extras'] as $i => $extra): ?>
                    <label class="extra-item">
                        <input type="checkbox" class="extra-check"
                               data-name="<?php echo htmlspecialchars($extra['name']); ?>"
                               data-price="<?php echo (int) $extra['price']; ?>">
                        <?php echo htmlspecialchars($extra['name']); ?>
                        (+<?php echo formatRupiah((int) $extra['price']); ?>)
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <p class="order-total">Estimasi: <strong id="orderTotal"><?php echo formatRupiah((int) $product['price']); ?></strong></p>

                <a href="#" id="waOrderBtn" class="btn primary full-width" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i> Pesan via WhatsApp
                </a>
                <a href="index.php#menu" class="btn secondary-outline">Kembali ke Menu</a>
            </form>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>

<script>
const waBase = <?php echo json_encode(waLink('')); ?>;
const productName = document.getElementById('productName').value;
const basePrice = parseInt(document.getElementById('productPrice').value, 10);
const qtyInput = document.getElementById('quantity');
const totalEl = document.getElementById('orderTotal');
const waBtn = document.getElementById('waOrderBtn');

function formatRp(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
}

function updateTotal() {
    let qty = parseInt(qtyInput.value, 10) || 1;
    let total = basePrice * qty;
    document.querySelectorAll('.extra-check:checked').forEach(el => {
        total += parseInt(el.dataset.price, 10) * qty;
    });
    totalEl.textContent = formatRp(total);
    return { qty, total };
}

function buildMessage() {
    const name = document.getElementById('customerName').value.trim() || 'Pelanggan';
    const { qty } = updateTotal();
    let extras = [];
    document.querySelectorAll('.extra-check:checked').forEach(el => {
        extras.push(el.dataset.name);
    });
    let msg = `Halo, saya ${name} ingin memesan:\n\n`;
    msg += `Menu: ${productName}\n`;
    msg += `Jumlah: ${qty} porsi\n`;
    if (extras.length) msg += `Tambahan: ${extras.join(', ')}\n`;
    msg += `\nMohon konfirmasi pesanan. Terima kasih!`;
    return msg;
}

qtyInput.addEventListener('input', updateTotal);
document.querySelectorAll('.extra-check').forEach(el => el.addEventListener('change', updateTotal));

waBtn.addEventListener('click', function(e) {
    const name = document.getElementById('customerName').value.trim();
    if (!name) {
        e.preventDefault();
        alert('Mohon isi nama pemesan terlebih dahulu.');
        return;
    }
    const base = waBase.split('?')[0];
    this.href = base + '?text=' + encodeURIComponent(buildMessage());
});
</script>
<script src="assets/js/script.js"></script>
</body>
</html>
