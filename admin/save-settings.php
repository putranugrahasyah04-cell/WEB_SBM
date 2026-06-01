<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    header('Location: settings.php');
    exit;
}

$s = getSettings();

$fields = [
    'business_name', 'tagline', 'hero_text', 'about_text', 'history',
    'whatsapp', 'phone', 'email', 'instagram', 'footer_text',
    'promo_title', 'promo_text',
];

foreach ($fields as $f) {
    if (isset($_POST[$f])) {
        $s[$f] = trim($_POST[$f]);
    }
}

$s['promo_active'] = isset($_POST['promo_active']);

$locations = json_decode($_POST['locations_json'] ?? '[]', true);
if (is_array($locations)) {
    $s['locations'] = $locations;
}

$keunggulan = json_decode($_POST['keunggulan_json'] ?? '[]', true);
if (is_array($keunggulan)) {
    $s['keunggulan'] = $keunggulan;
}

if (!empty($_FILES['hero_image']['name'])) {
    $up = uploadImage($_FILES['hero_image']);
    if ($up) {
        $s['hero_image'] = $up;
    }
}

if (!empty($_FILES['about_image']['name'])) {
    $up = uploadImage($_FILES['about_image']);
    if ($up) {
        $s['about_image'] = $up;
    }
}

saveJson('settings.json', $s);

$newPass = $_POST['new_password'] ?? '';
if ($newPass !== '') {
    $admin = loadJson('admin.json', []);
    $admin['password'] = password_hash($newPass, PASSWORD_DEFAULT);
    saveJson('admin.json', $admin);
}

flash('success', 'Pengaturan berhasil disimpan.');
header('Location: settings.php');
exit;
