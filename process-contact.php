<?php

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || isHoneypotFilled() || !verifyCsrf()) {
    flash('error', 'Permintaan tidak valid.');
    header('Location: index.php#kontak');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || strlen($message) < 10) {
    flash('error', 'Nama dan pesan (min. 10 karakter) wajib diisi.');
    header('Location: index.php#kontak');
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Format email tidak valid.');
    header('Location: index.php#kontak');
    exit;
}

$contacts = loadJson('contacts.json', []);
$contacts[] = [
    'id' => uniqid('c_'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'date' => date('d M Y H:i'),
    'read' => false,
];

saveJson('contacts.json', $contacts);
flash('success', 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.');
header('Location: index.php#kontak');
exit;
