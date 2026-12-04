<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Artikel tidak valid.');
}

$statement = db()->prepare('SELECT cover_image FROM articles WHERE id = :id');
$statement->execute(['id' => $id]);
$article = $statement->fetch();
if ($article) {
    $delete = db()->prepare('DELETE FROM articles WHERE id = :id');
    $delete->execute(['id' => $id]);
    delete_article_image($article['cover_image']);
    $_SESSION['flash_message'] = 'Artikel berhasil dihapus.';
}

header('Location: ' . url('admin/index.php'));
exit;
