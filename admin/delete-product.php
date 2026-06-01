<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

$id = $_GET['id'] ?? '';
$products = array_values(array_filter(getProducts(), fn($p) => ($p['id'] ?? '') !== $id));
saveJson('products.json', $products);
flash('success', 'Produk dihapus.');
header('Location: products.php');
exit;
