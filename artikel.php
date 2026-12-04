<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Artikel & Kabar Sekolah | SMK Bangun Nusa Bangsa';
$activePage = 'artikel';
$articles = db()->query(
    "SELECT title, slug, excerpt, cover_image, category, published_at
     FROM articles WHERE status = 'published'
     ORDER BY published_at DESC"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container page-hero-content"><span class="eyebrow"><span class="eyebrow-dot"></span> CERITA DARI SEKOLAH</span><h1>Kabar baik,<br><em>ide baru.</em></h1><p>Ikuti cerita, kegiatan, dan kabar terbaru dari keluarga besar SMK Bangun Nusa Bangsa.</p></div>
</section>
<section class="section-pad article-list-section">
    <div class="container">
        <?php if ($articles): ?>
            <div class="article-grid article-grid-all">
                <?php foreach ($articles as $index => $article): ?>
                    <a class="article-card" href="<?= e(url('detail-artikel.php?slug=' . urlencode($article['slug']))) ?>">
                        <div class="article-image <?= empty($article['cover_image']) ? 'article-placeholder placeholder-' . (($index % 3) + 1) : '' ?>">
                            <?php if (!empty($article['cover_image'])): ?><img src="<?= e(url($article['cover_image'])) ?>" alt="<?= e($article['title']) ?>"><?php else: ?><span>BNB <b>✳</b></span><?php endif; ?>
                        </div>
                        <div class="article-meta"><span><?= e($article['category']) ?></span><time><?= e(date('d M Y', strtotime($article['published_at']))) ?></time></div>
                        <h3><?= e($article['title']) ?></h3><p><?= e($article['excerpt'] ?: excerpt($article['title'])) ?></p><span class="article-read">Baca cerita <b>↗</b></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-articles"><span class="empty-icon">✳</span><h3>Belum ada artikel.</h3><p>Artikel sekolah akan tampil di halaman ini setelah diterbitkan.</p></div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
