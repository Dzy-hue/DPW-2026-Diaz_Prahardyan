<?php
$page_title = "Beranda";
include __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/koneksi.php';

(int) $totalBuku = $pdo->query("SELECT COUNT(*) FROM buku WHERE is_active = TRUE")->fetchColumn();
(int) $totalAnggota = $pdo->query("SELECT COUNT(*) FROM anggota WHERE is_active = TRUE")->fetchColumn();
?>
        <section>
            <h2>Selamat Datang di Sistem Perpustakaan Mini</h2>
            <p>Aplikasi pengelolaan data koleksi buku dan keanggotaan perpustakaan terpadu.</p>
        </section>

        <section>
            <h2>Ringkasan</h2>
            <div class="stats-grid">
                <article class="stat-card">
                    <h3>Total Buku</h3>
                    <p><?php echo (int) $totalBuku; ?></p>
                </article>
                <article class="stat-card">
                    <h3>Total Anggota</h3>
                    <p><?php echo (int) $totalAnggota; ?></p>
                </article>
            </div>
        </section>

        <section>
            <h2>Informasi Perpustakaan</h2>
            <div class="pr-responsive">
                <p style="text-align: justify; line-height: 1.6;">
                    Sehubungan dengan adanya pemeliharaan sistem pencatatan tahunan, layanan peminjaman dan pengembalian buku fisik akan ditutup sementara pada akhir pekan ini.
                </p>
                <p style="text-align: justify; line-height: 1.6;">
                    Bagi mahasiswa yang memiliki buku dengan tenggat waktu pengembalian pada tanggal tersebut, masa pinjam akan otomatis diperpanjang hingga hari Senin berikutnya tanpa dikenakan denda keterlambatan. Harap pastikan kartu anggota Anda dalam status aktif.
                </p>
            </div>
        </section>
<?php include __DIR__ . '/includes/footer.php'; ?>