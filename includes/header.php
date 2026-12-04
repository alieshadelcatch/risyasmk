<?php
$pageTitle = $pageTitle ?? 'SMK Bangun Nusa Bangsa';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102a43">
    <meta name="description" content="SMK Bangun Nusa Bangsa, sekolah kejuruan di Karadenan, Cibinong, Bogor. Siap berkarya, siap kerja, siap melanjutkan.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url()) ?>" aria-label="SMK Bangun Nusa Bangsa - Beranda">
            <span class="brand-mark">BNB</span>
            <span class="brand-copy"><strong>SMK Bangun Nusa Bangsa</strong><small>Karadenan · Cibinong</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(url()) ?>">Beranda</a>
            <a href="<?= e(url()) ?>#tentang">Tentang</a>
            <a href="<?= e(url()) ?>#program">Program</a>
            <a class="<?= $activePage === 'artikel' ? 'active' : '' ?>" href="<?= e(url('artikel.php')) ?>">Artikel</a>
            <a href="<?= e(url()) ?>#kontak">Hubungi Kami</a>
            <a class="nav-cta" href="<?= e(url('admin/login.php')) ?>">Panel Admin <span>↗</span></a>
        </nav>
    </div>
</header>
<main>
