<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'SMK Bangun Nusa Bangsa | Sekolah Kejuruan di Cibinong';
$activePage = 'home';
$latestArticles = db()->query(
    "SELECT title, slug, excerpt, cover_image, category, published_at
     FROM articles WHERE status = 'published'
     ORDER BY published_at DESC LIMIT 3"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-glow hero-glow-one"></div>
    <div class="hero-glow hero-glow-two"></div>
    <div class="container hero-layout">
        <div class="hero-content">
            <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Sekolah Kejuruan · Karadenan, Bogor</span>
            <h1>Belajar dengan tujuan.<br><em>Melangkah dengan yakin.</em></h1>
            <p>Temukan potensi terbaikmu, kuasai keterampilan masa depan, dan mulai perjalanan menuju cita-cita bersama keluarga besar SMK Bangun Nusa Bangsa.</p>
            <div class="hero-actions">
                <a class="button button-lime" href="#program">Kenali program kami <span>↗</span></a>
                <a class="button button-ghost" href="#tentang"><span class="play-icon">▶</span> Tentang sekolah</a>
            </div>
            <div class="hero-note"><span class="note-stars">★★★★★</span><span>Belajar, bertumbuh, berdampak.</span></div>
        </div>
        <div class="hero-art" aria-label="Ilustrasi kegiatan belajar dan pengembangan keterampilan">
            <div class="art-backdrop"></div>
            <div class="art-shape art-shape-coral"></div>
            <div class="art-shape art-shape-lime"></div>
            <div class="art-card art-card-main">
                <div class="art-window-bar"><i></i><i></i><i></i><span>masa-depan.exe</span></div>
                <div class="art-window-body">
                    <span class="code-line muted">// setiap langkah berarti</span>
                    <span class="code-line"><b>const</b> mimpi = <i>"besar"</i>;</span>
                    <span class="code-line"><b>const</b> usaha = <i>"hari ini"</i>;</span>
                    <span class="code-line code-result">mimpi + usaha <b>→</b> masa depan</span>
                    <div class="art-progress"><span></span></div>
                    <small>TERUS BERTUMBUH <b>85%</b></small>
                </div>
            </div>
            <div class="art-sticker sticker-top"><span>✦</span> IDE JADI AKSI</div>
            <div class="art-sticker sticker-bottom"><span>↗</span> LANGKAHMU DIMULAI DI SINI</div>
            <div class="art-sparkle sparkle-one">✳</div><div class="art-sparkle sparkle-two">✦</div>
        </div>
    </div>
    <div class="container hero-bottom"><span>01 — BERTUMBUH DENGAN KETERAMPILAN</span><span class="hero-scroll">GULIR UNTUK MENJELAJAHI <b>↓</b></span></div>
</section>

<section class="intro-section section-pad" id="tentang">
    <div class="container intro-layout">
        <div class="section-kicker"><span class="kicker-number">01</span><span>TENTANG KAMI</span></div>
        <div class="intro-copy">
            <h2>Pendidikan yang membuka <span>lebih banyak kemungkinan.</span></h2>
            <p>Di SMK Bangun Nusa Bangsa, pendidikan bukan hanya tentang apa yang dipelajari di kelas. Kami percaya setiap siswa punya potensi unik untuk dikembangkan melalui pengalaman, keterampilan, dan lingkungan yang mendukung.</p>
            <a class="text-link" href="#program">Kenali semangat kami <span>↗</span></a>
        </div>
        <div class="intro-side">
            <div class="mini-stat"><strong>01</strong><span>Belajar dengan<br>pengalaman nyata</span></div>
            <div class="mini-stat"><strong>02</strong><span>Keterampilan relevan<br>untuk masa depan</span></div>
            <div class="mini-stat"><strong>03</strong><span>Lingkungan yang<br>mendorong potensi</span></div>
        </div>
    </div>
</section>

<section class="program-section section-pad" id="program">
    <div class="container">
        <div class="section-heading">
            <div><div class="section-kicker"><span class="kicker-number">02</span><span>RUANG UNTUK BERTUMBUH</span></div><h2>Bekal untuk <span>langkah berikutnya.</span></h2></div>
            <p>Bangun kemampuan, percaya diri, dan cara berpikir yang membantumu berkembang di dunia yang terus berubah.</p>
        </div>
        <div class="program-grid">
            <article class="program-card program-navy"><span class="program-index">A / 01</span><div class="program-icon">⌘</div><h3>Kompetensi<br>yang bermakna</h3><p>Belajar dengan tujuan dan membangun fondasi keterampilan yang berguna dalam kehidupan.</p><span class="program-arrow">↗</span></article>
            <article class="program-card program-lime"><span class="program-index">B / 02</span><div class="program-icon">✳</div><h3>Pengalaman<br>langsung</h3><p>Berani mencoba, berkolaborasi, dan mengubah pengetahuan menjadi karya nyata.</p><span class="program-arrow">↗</span></article>
            <article class="program-card program-coral"><span class="program-index">C / 03</span><div class="program-icon">↗</div><h3>Siap melangkah<br>lebih jauh</h3><p>Menyiapkan diri untuk berkarya, melanjutkan pendidikan, dan meraih kesempatan baru.</p><span class="program-arrow">↗</span></article>
        </div>
        <p class="program-note">Informasi program keahlian dan penerimaan siswa baru dapat ditanyakan langsung melalui kontak sekolah.</p>
    </div>
</section>

<section class="quote-band">
    <div class="container quote-layout"><span class="quote-mark">“</span><blockquote>Masa depan bukan sesuatu yang ditunggu.<br><em>Masa depan adalah sesuatu yang kita bangun.</em></blockquote><span class="quote-credit">SMK BANGUN NUSA BANGSA <span>·</span> CIBINONG</span></div>
</section>

<section class="article-section section-pad">
    <div class="container">
        <div class="section-heading article-heading"><div><div class="section-kicker"><span class="kicker-number">03</span><span>CERITA DARI SEKOLAH</span></div><h2>Kabar baik, <span>ide baru.</span></h2></div><a class="text-link" href="<?= e(url('artikel.php')) ?>">Lihat semua artikel <span>↗</span></a></div>
        <?php if ($latestArticles): ?>
            <div class="article-grid">
                <?php foreach ($latestArticles as $index => $article): ?>
                    <a class="article-card" href="<?= e(url('detail-artikel.php?slug=' . urlencode($article['slug']))) ?>">
                        <div class="article-image <?= empty($article['cover_image']) ? 'article-placeholder placeholder-' . ($index + 1) : '' ?>">
                            <?php if (!empty($article['cover_image'])): ?><img src="<?= e(url($article['cover_image'])) ?>" alt="<?= e($article['title']) ?>"><?php else: ?><span>BNB <b>✳</b></span><?php endif; ?>
                        </div>
                        <div class="article-meta"><span><?= e($article['category']) ?></span><time><?= e(date('d M Y', strtotime($article['published_at']))) ?></time></div>
                        <h3><?= e($article['title']) ?></h3><p><?= e($article['excerpt'] ?: excerpt($article['title'])) ?></p><span class="article-read">Baca cerita <b>↗</b></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-articles"><span class="empty-icon">✳</span><h3>Cerita baru segera hadir.</h3><p>Ikuti kabar dan kegiatan terbaru dari SMK Bangun Nusa Bangsa di sini.</p></div>
        <?php endif; ?>
    </div>
</section>

<section class="contact-cta">
    <div class="container cta-layout"><div><span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> SIAP MEMULAI PERJALANANMU?</span><h2>Langkah besar<br>dimulai dari <em>sini.</em></h2></div><div class="cta-right"><p>Ingin tahu lebih banyak tentang sekolah dan program kami? Kami senang mendengar ceritamu.</p><a class="button button-lime" href="https://maps.google.com/?q=SMK+Bangun+Nusa+Bangsa+Karadenan+Cibinong" target="_blank" rel="noopener noreferrer">Temukan lokasi sekolah <span>↗</span></a></div><span class="cta-decoration">BNB</span></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
