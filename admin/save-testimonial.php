<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    header('Location: testimonials.php');
    exit;
}

$id = trim($_POST['id'] ?? '');
$oldId = trim($_POST['old_id'] ?? '');
$item = [
    'id' => $id,
    'name' => trim($_POST['name'] ?? ''),
    'role' => trim($_POST['role'] ?? ''),
    'rating' => min(5, max(1, (int) ($_POST['rating'] ?? 5))),
    'text' => trim($_POST['text'] ?? ''),
];

$list = getTestimonials();
$found = false;

foreach ($list as $i => $t) {
    if (($t['id'] ?? '') === $oldId) {
        $list[$i] = $item;
        $found = true;
        break;
    }
}

if (!$found) {
    $list[] = $item;
}

saveJson('testimonials.json', $list);
flash('success', 'Testimoni disimpan.');
header('Location: testimonials.php');
exit;
