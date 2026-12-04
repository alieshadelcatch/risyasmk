<?php
require_once __DIR__ . '/config/config.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$statement = db()->prepare(
    "SELECT title, slug, excerpt, body, cover_image, category, published_at
     FROM articles WHERE slug = :slug AND status = 'published' LIMIT 1"
);
$statement->execute(['slug' => $slug]);
$article = $statement->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel tidak ditemukan | SMK Bangun Nusa Bangsa';
} else {
    $pageTitle = $article['title'] . ' | SMK Bangun Nusa Bangsa';
}
$activePage = 'artikel';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero article-detail-hero">
    <div class="container page-hero-content">
        <a class="back-link" href="<?= e(url('artikel.php')) ?>">← Kembali ke artikel</a>
        <?php if ($article): ?>
            <span class="eyebrow"><span class="eyebrow-dot"></span> <?= e($article['category']) ?> <span class="meta-separator">·</span> <?= e(date('d M Y', strtotime($article['published_at']))) ?></span>
            <h1><?= e($article['title']) ?></h1>
            <?php if ($article['excerpt']): ?><p><?= e($article['excerpt']) ?></p><?php endif; ?>
        <?php else: ?>
            <span class="eyebrow"><span class="eyebrow-dot"></span> 404 · CERITA TIDAK DITEMUKAN</span><h1>Halaman ini<br><em>belum tersedia.</em></h1><p>Artikel yang kamu cari tidak ditemukan atau sudah tidak diterbitkan.</p>
        <?php endif; ?>
    </div>
</section>
<?php if ($article): ?>
    <article class="container article-detail">
        <?php if ($article['cover_image']): ?><img class="detail-cover" src="<?= e(url($article['cover_image'])) ?>" alt="<?= e($article['title']) ?>"><?php endif; ?>
        <div class="article-body"><?= nl2br(e($article['body'])) ?></div>
        <a class="text-link" href="<?= e(url('artikel.php')) ?>">← Jelajahi artikel lainnya</a>
    </article>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
