<?php

$pageTitle = 'Pesan Kontak';
include 'includes/layout-top.php';

$contacts = loadJson('contacts.json', []);

foreach ($contacts as $i => $c) {
    $contacts[$i]['read'] = true;
}
saveJson('contacts.json', $contacts);

$contacts = array_reverse($contacts);
?>

<h1>Pesan Kontak</h1>

<?php if (empty($contacts)): ?>
<p class="empty-state">Belum ada pesan masuk.</p>
<?php else: ?>
<div class="message-list">
    <?php foreach ($contacts as $c): ?>
    <div class="message-card">
        <strong><?php echo htmlspecialchars($c['name'] ?? ''); ?></strong>
        <span><?php echo htmlspecialchars($c['date'] ?? ''); ?></span>
        <?php if (!empty($c['email'])): ?><p>Email: <?php echo htmlspecialchars($c['email']); ?></p><?php endif; ?>
        <?php if (!empty($c['phone'])): ?><p>Telp: <?php echo htmlspecialchars($c['phone']); ?></p><?php endif; ?>
        <p><?php echo nl2br(htmlspecialchars($c['message'] ?? '')); ?></p>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/layout-bottom.php'; ?>
