<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

$id = $_GET['id'] ?? '';
$list = array_values(array_filter(getTestimonials(), fn($t) => ($t['id'] ?? '') !== $id));
saveJson('testimonials.json', $list);
flash('success', 'Testimoni dihapus.');
header('Location: testimonials.php');
exit;
