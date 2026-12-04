<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$articles = db()->query(
    'SELECT id, title, slug, category, status, published_at, updated_at FROM articles ORDER BY updated_at DESC'
)->fetchAll();
$publishedCount = 0;
$draftCount = 0;
foreach ($articles as $article) {
    if ($article['status'] === 'published') {
        $publishedCount++;
    } else {
        $draftCount++;
    }
}
$message = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Artikel | Admin BNB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-page">
    <aside class="admin-sidebar">
        <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">BNB</span><span class="brand-copy"><strong>SMK Bangun Nusa Bangsa</strong><small>Panel pengelola</small></span></a>
        <div class="sidebar-label">MENU UTAMA</div><a class="sidebar-link active" href="<?= e(url('admin/index.php')) ?>"><span>▤</span> Artikel</a>
        <div class="sidebar-bottom"><a class="sidebar-link" href="<?= e(url()) ?>" target="_blank" rel="noopener noreferrer"><span>↗</span> Lihat website</a><a class="sidebar-link" href="<?= e(url('admin/logout.php')) ?>"><span>⇥</span> Keluar</a></div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar"><div><span class="admin-breadcrumb">PANEL / ARTIKEL</span><h1>Ruang cerita.</h1></div><div class="admin-user"><span class="admin-avatar"><?= e(strtoupper(substr($_SESSION['admin_username'], 0, 1))) ?></span><span><?= e($_SESSION['admin_username']) ?></span></div></header>
        <div class="admin-content">
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <div class="admin-welcome"><div><span class="form-eyebrow">DASHBOARD</span><h2>Halo, <?= e($_SESSION['admin_username']) ?> 👋</h2><p>Kelola cerita dan kabar dari SMK Bangun Nusa Bangsa.</p></div><a class="button button-dark" href="<?= e(url('admin/artikel-form.php')) ?>">＋ Tulis artikel</a></div>
            <div class="admin-stats"><div><span>JUMLAH ARTIKEL</span><strong><?= count($articles) ?></strong><small>Semua artikel</small></div><div><span>DITERBITKAN</span><strong><?= $publishedCount ?></strong><small>Tampil di website</small></div><div><span>DRAF</span><strong><?= $draftCount ?></strong><small>Belum dipublikasikan</small></div></div>
            <section class="admin-panel"><div class="panel-heading"><div><h2>Semua artikel</h2><p>Atur, perbarui, atau terbitkan cerita sekolah.</p></div><span><?= count($articles) ?> artikel</span></div>
                <?php if ($articles): ?>
                    <div class="table-wrap"><table class="article-table"><thead><tr><th>JUDUL</th><th>KATEGORI</th><th>STATUS</th><th>DIPERBARUI</th><th></th></tr></thead><tbody>
                    <?php foreach ($articles as $article): ?><tr><td><strong><?= e($article['title']) ?></strong><small><?= e($article['slug']) ?></small></td><td><?= e($article['category']) ?></td><td><span class="status-pill status-<?= e($article['status']) ?>"><?= $article['status'] === 'published' ? 'Terbit' : 'Draf' ?></span></td><td><?= e(date('d M Y', strtotime($article['updated_at']))) ?></td><td><div class="table-actions"><a href="<?= e(url('admin/artikel-form.php?id=' . $article['id'])) ?>">Edit</a><?php if ($article['status'] === 'published'): ?><a href="<?= e(url('detail-artikel.php?slug=' . urlencode($article['slug']))) ?>" target="_blank" rel="noopener noreferrer">Lihat</a><?php endif; ?><form method="post" action="<?= e(url('admin/hapus-artikel.php')) ?>" onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $article['id'] ?>"><button type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?>
                    </tbody></table></div>
                <?php else: ?><div class="empty-admin"><span>✳</span><h3>Mulai dengan cerita pertamamu.</h3><p>Tulis artikel untuk membagikan kabar sekolah kepada semua orang.</p><a class="button button-dark" href="<?= e(url('admin/artikel-form.php')) ?>">＋ Tulis artikel</a></div><?php endif; ?>
            </section>
        </div>
    </main>
</body>
</html>
