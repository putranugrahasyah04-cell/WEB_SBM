<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    flash('error', 'Permintaan tidak valid.');
    header('Location: products.php');
    exit;
}

$id = preg_replace('/[^a-z0-9-]/', '', strtolower(trim($_POST['id'] ?? '')));
$oldId = trim($_POST['old_id'] ?? '');
$name = trim($_POST['name'] ?? '');
$price = (int) ($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');

if ($id === '' || $name === '' || $price <= 0) {
    flash('error', 'Data produk tidak lengkap.');
    header('Location: product-form.php' . ($oldId ? '?id=' . urlencode($oldId) : ''));
    exit;
}

$extras = [];
$names = $_POST['extra_name'] ?? [];
$prices = $_POST['extra_price'] ?? [];
foreach ($names as $i => $n) {
    $n = trim($n);
    if ($n !== '') {
        $extras[] = ['name' => $n, 'price' => (int) ($prices[$i] ?? 0)];
    }
}

$products = getProducts();
$image = null;

foreach ($products as $p) {
    if (($p['id'] ?? '') === $oldId) {
        $image = $p['image'] ?? 'assets/img/hero.jpg';
        break;
    }
}

if (!empty($_FILES['image']['name'])) {
    $uploaded = uploadImage($_FILES['image'], 'products');
    if ($uploaded) {
        $image = $uploaded;
    }
}

$newProduct = [
    'id' => $id,
    'name' => $name,
    'price' => $price,
    'description' => $description,
    'image' => $image ?? 'assets/img/hero.jpg',
    'extras' => $extras,
];

$found = false;
foreach ($products as $i => $p) {
    if (($p['id'] ?? '') === $oldId) {
        $products[$i] = $newProduct;
        $found = true;
        break;
    }
}

if (!$found) {
    $products[] = $newProduct;
}

saveJson('products.json', $products);
flash('success', 'Produk berhasil disimpan.');
header('Location: products.php');
exit;
