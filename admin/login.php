<?php
require_once __DIR__ . '/../config/config.php';

if (is_admin()) {
    header('Location: ' . url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: ' . url('admin/index.php'));
        exit;
    }

    $error = 'Nama pengguna atau kata sandi tidak sesuai.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | SMK Bangun Nusa Bangsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="login-page">
    <div class="login-aside"><a class="brand brand-light" href="<?= e(url()) ?>"><span class="brand-mark">BNB</span><span class="brand-copy"><strong>SMK Bangun Nusa Bangsa</strong><small>Karadenan · Cibinong</small></span></a><div class="login-message"><span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> RUANG PENGELOLA</span><h1>Setiap cerita<br>punya tempat<br>untuk <em>tumbuh.</em></h1><p>Kelola kabar dan artikel sekolah dalam satu ruang yang sederhana.</p></div><span class="login-aside-foot">© <?= date('Y') ?> SMK Bangun Nusa Bangsa</span></div>
    <main class="login-main"><a class="back-link" href="<?= e(url()) ?>">← Kembali ke website</a><form class="login-form" method="post">
        <span class="form-eyebrow">PANEL ADMIN</span><h2>Selamat datang.</h2><p>Masuk untuk mengelola artikel sekolah.</p>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="username">Nama pengguna</label><input id="username" name="username" type="text" autocomplete="username" required autofocus>
        <label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="button button-dark login-submit" type="submit">Masuk ke panel <span>↗</span></button>
    </form></main>
</body>
</html>
