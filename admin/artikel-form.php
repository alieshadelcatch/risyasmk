<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$article = ['title' => '', 'slug' => '', 'category' => 'Kabar Sekolah', 'excerpt' => '', 'body' => '', 'cover_image' => '', 'status' => 'draft'];
$error = '';

if ($id) {
    $statement = db()->prepare('SELECT * FROM articles WHERE id = :id');
    $statement->execute(['id' => $id]);
    $existing = $statement->fetch();
    if (!$existing) {
        http_response_code(404);
        exit('Artikel tidak ditemukan.');
    }
    $article = $existing;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', $slug), '-');
    $category = trim((string) ($_POST['category'] ?? ''));
    $excerptText = trim((string) ($_POST['excerpt'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';
    $article = array_merge($article, [
        'title' => $title, 'slug' => $slug, 'category' => $category,
        'excerpt' => $excerptText, 'body' => $body, 'status' => $status,
    ]);

    if ($title === '' || $slug === '' || $category === '' || $body === '') {
        $error = 'Judul, slug, kategori, dan isi artikel wajib diisi.';
    } else {
        $uploadedCover = null;
        $hasNewUpload = isset($_FILES['cover_image'])
            && ($_FILES['cover_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $previousCover = $article['cover_image'] ?: null;
        try {
            $uploadedImage = upload_article_image($_FILES['cover_image'] ?? null);
            $article['cover_image'] = $uploadedImage ?: $previousCover;
            if ($hasNewUpload) {
                $uploadedCover = $uploadedImage;
            }
            if ($id) {
                $statement = db()->prepare(
                    "UPDATE articles SET title = :title, slug = :slug, category = :category,
                     excerpt = :excerpt, body = :body, cover_image = :cover_image, status = :status,
                     published_at = CASE WHEN :published = 'published' AND published_at IS NULL THEN NOW() ELSE published_at END
                     WHERE id = :id"
                );
                $statement->execute([
                    'title' => $title, 'slug' => $slug, 'category' => $category,
                    'excerpt' => $excerptText ?: null, 'body' => $body,
                    'cover_image' => $article['cover_image'], 'status' => $status,
                    'published' => $status, 'id' => $id,
                ]);
            } else {
                $statement = db()->prepare(
                    "INSERT INTO articles (title, slug, category, excerpt, body, cover_image, status, published_at)
                     VALUES (:title, :slug, :category, :excerpt, :body, :cover_image, :status,
                     CASE WHEN :published = 'published' THEN NOW() ELSE NULL END)"
                );
                $statement->execute([
                    'title' => $title, 'slug' => $slug, 'category' => $category,
                    'excerpt' => $excerptText ?: null, 'body' => $body,
                    'cover_image' => $article['cover_image'], 'status' => $status,
                    'published' => $status,
                ]);
            }
            if ($uploadedCover && $previousCover !== $uploadedCover) {
                delete_article_image($previousCover);
            }
            $_SESSION['flash_message'] = $id ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil dibuat.';
            header('Location: ' . url('admin/index.php'));
            exit;
        } catch (RuntimeException $exception) {
            if ($uploadedCover) {
                delete_article_image($uploadedCover);
            }
            $error = $exception->getMessage();
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                if ($uploadedCover) {
                    delete_article_image($uploadedCover);
                }
                $error = 'Slug sudah digunakan. Pilih slug yang berbeda.';
            } else {
                if ($uploadedCover) {
                    delete_article_image($uploadedCover);
                }
                throw $exception;
            }
        }
    }
}

$pageHeading = $id ? 'Perbarui cerita.' : 'Ceritakan sesuatu.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($id ? 'Edit Artikel' : 'Tulis Artikel') ?> | Admin BNB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-page">
    <aside class="admin-sidebar"><a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">BNB</span><span class="brand-copy"><strong>SMK Bangun Nusa Bangsa</strong><small>Panel pengelola</small></span></a><div class="sidebar-label">MENU UTAMA</div><a class="sidebar-link active" href="<?= e(url('admin/index.php')) ?>"><span>▤</span> Artikel</a><div class="sidebar-bottom"><a class="sidebar-link" href="<?= e(url()) ?>" target="_blank" rel="noopener noreferrer"><span>↗</span> Lihat website</a><a class="sidebar-link" href="<?= e(url('admin/logout.php')) ?>"><span>⇥</span> Keluar</a></div></aside>
    <main class="admin-main"><header class="admin-topbar"><div><a class="back-link" href="<?= e(url('admin/index.php')) ?>">← Kembali ke artikel</a><h1><?= e($pageHeading) ?></h1></div><div class="admin-user"><span class="admin-avatar"><?= e(strtoupper(substr($_SESSION['admin_username'], 0, 1))) ?></span><span><?= e($_SESSION['admin_username']) ?></span></div></header>
        <div class="admin-content"><form class="editor-form" method="post" enctype="multipart/form-data">
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="editor-grid"><div class="editor-main">
                <label for="title">Judul artikel</label><input class="editor-title-input" id="title" name="title" type="text" value="<?= e($article['title']) ?>" maxlength="180" required placeholder="Contoh: Serunya belajar hal baru bersama...">
                <label for="slug">Slug URL</label><input id="slug" name="slug" type="text" value="<?= e($article['slug']) ?>" maxlength="190" required placeholder="judul-artikel">
                <label for="excerpt">Ringkasan <span class="optional-label">Opsional</span></label><textarea id="excerpt" name="excerpt" rows="3" maxlength="500" placeholder="Ringkasan pendek untuk ditampilkan di daftar artikel..."><?= e($article['excerpt']) ?></textarea>
                <label for="body">Isi artikel</label><textarea id="body" name="body" rows="16" required placeholder="Tulis cerita dan kabar sekolah di sini..."><?= e($article['body']) ?></textarea>
            </div><aside class="editor-side"><div class="editor-box"><h3>Publikasi</h3><label for="status">Status artikel</label><select id="status" name="status"><option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>Simpan sebagai draf</option><option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>Terbitkan sekarang</option></select><button class="button button-dark editor-save" type="submit"><?= $id ? 'Simpan perubahan' : 'Simpan artikel' ?> <span>↗</span></button></div>
                <div class="editor-box"><h3>Detail artikel</h3><label for="category">Kategori</label><input id="category" name="category" type="text" value="<?= e($article['category']) ?>" maxlength="80" required placeholder="Kabar Sekolah"><label class="file-label" for="cover_image">Gambar sampul</label><input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp"><small class="field-help">JPG, PNG, atau WEBP · Maks. 3 MB</small><?php if ($article['cover_image']): ?><img class="editor-preview" src="<?= e(url($article['cover_image'])) ?>" alt="Gambar sampul saat ini"><?php endif; ?></div></aside></div>
        </form></div>
    </main>
</body>
</html>
