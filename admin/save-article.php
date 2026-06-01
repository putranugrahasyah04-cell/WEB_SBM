<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    flash('error', 'Permintaan tidak valid.');
    header('Location: articles.php');
    exit;
}

$articleId = (int) ($_POST['article_id'] ?? -1);
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($title === '' || $content === '') {
    flash('error', 'Judul dan isi wajib diisi.');
    header('Location: article-form.php');
    exit;
}

$articles = getArticles();
$image = $articleId >= 0 ? ($articles[$articleId]['image'] ?? 'assets/img/hero.jpg') : '';

if (!empty($_FILES['image']['name'])) {
    $uploaded = uploadImage($_FILES['image']);
    if ($uploaded) {
        $image = $uploaded;
    }
}

$item = [
    'title' => $title,
    'content' => $content,
    'image' => $image ?: 'assets/img/hero.jpg',
    'date' => date('d M Y'),
];

if ($articleId >= 0 && isset($articles[$articleId])) {
    $item['date'] = $articles[$articleId]['date'] ?? $item['date'];
    $articles[$articleId] = $item;
} else {
    $articles[] = $item;
}

saveJson('articles.json', $articles);
flash('success', 'Artikel berhasil disimpan.');
header('Location: articles.php');
exit;
