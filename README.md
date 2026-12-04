# Website SMK Bangun Nusa Bangsa

Website sekolah berbasis PHP dan MariaDB, dengan halaman profil, daftar/detail artikel, serta panel admin untuk mengelola artikel.

## Menjalankan di XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\risya.smk`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor `database.sql`.
4. Pastikan pengaturan koneksi di `config/config.php` sesuai instalasi MariaDB/MySQL. Pengaturan bawaan: database `bangun_nusa_bangsa`, pengguna `root`, kata sandi kosong.
5. Buka `http://localhost/risya.smk/`.

## Panel admin

- Alamat: `http://localhost/risya.smk/admin/login.php`
- Nama pengguna awal: `admin`
- Kata sandi awal: `BangunNusa#2026`

Segera ganti kata sandi awal sebelum website digunakan secara publik. Panel admin mendukung pembuatan, penyuntingan, penerbitan/draf, penghapusan artikel, dan unggah gambar sampul (JPG, PNG, WEBP hingga 3 MB). Artikel publik hanya menampilkan status **Terbit**.

## Catatan

Untuk pemasangan di direktori selain `/risya.smk`, sesuaikan `BASE_URL` di `config/config.php` jika deteksi direktori otomatis tidak cocok. Pastikan folder `uploads` dapat ditulisi oleh Apache untuk menyimpan gambar artikel.
