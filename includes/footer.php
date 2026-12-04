</main>
<footer class="site-footer" id="kontak">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="brand brand-light" href="<?= e(url()) ?>">
                <span class="brand-mark">BNB</span>
                <span class="brand-copy"><strong>SMK Bangun Nusa Bangsa</strong><small>Belajar hari ini, memimpin esok hari.</small></span>
            </a>
            <p>Mendampingi generasi muda untuk menemukan potensi, membangun keterampilan, dan melangkah percaya diri ke masa depan.</p>
        </div>
        <div>
            <h3>Jelajahi</h3>
            <a href="<?= e(url()) ?>#tentang">Tentang sekolah</a>
            <a href="<?= e(url()) ?>#program">Program keahlian</a>
            <a href="<?= e(url('artikel.php')) ?>">Berita & artikel</a>
        </div>
        <div>
            <h3>Kunjungi Kami</h3>
            <p>Karadenan, Cibinong<br>Bogor, Jawa Barat</p>
            <a href="https://maps.google.com/?q=SMK+Bangun+Nusa+Bangsa+Karadenan+Cibinong" target="_blank" rel="noopener noreferrer">Lihat lokasi <span>↗</span></a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> SMK Bangun Nusa Bangsa. Berkarya untuk masa depan.</span>
        <a href="<?= e(url('admin/login.php')) ?>">Admin</a>
    </div>
</footer>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
