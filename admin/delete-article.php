<?php

require_once dirname(__DIR__) . '/config.php';
requireLogin();

$id = (int) ($_GET['id'] ?? -1);
$articles = getArticles();

if (isset($articles[$id])) {
    array_splice($articles, $id, 1);
    saveJson('articles.json', array_values($articles));
}

flash('success', 'Artikel dihapus.');
header('Location: articles.php');
exit;
