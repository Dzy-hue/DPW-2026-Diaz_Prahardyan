# 🛡️ Checklist Keamanan Aplikasi — SIMPUS-Mini (Jobsheet 11)

> **📋 Ringkasan Eksekutif Audit**  
> **Target Aplikasi:** SIMPUS-Mini (Lanjutan Jobsheet 7–10)  
> **Fokus Evaluasi:** Pertahanan Lapisan Aplikasi (*SQLi, XSS, CSRF, Session Fixation, Validasi Input, Error Handling, & HTTP CSP*)  
> **Status Akhir:** `✅ 7 / 7 Aspek Terverifikasi & Diperkuat`

---

## 📊 Matriks Hasil Audit & Bukti Pengujian

| # | Kerentanan / Aspek | Status | Cakupan Berkas | Kondisi Sebelum | Kondisi Sesudah & Bukti Uji |
| :---: | :--- | :---: | :--- | :--- | :--- |
| **1** | **SQL Injection** | 🟢 **Aman** | Seluruh *query* pada `buku/`, `anggota/`, dan `auth/` | Sejak Jobsheet 8 seluruh *query* telah menggunakan *prepared statement* PDO dengan *named placeholder* (`:param`). | **Terverifikasi aman.** Tidak ditemukan interpolasi `$_POST` maupun `$_GET` ke string SQL. Pengujian *login* dengan *payload* `' OR '1'='1` tetap gagal melakukan *bypass* dan ditolak normal. |
| **2** | **Cross-Site Scripting (XSS)** | 🟢 **Diperbaiki** | `buku/list.php`, `buku/edit.php`, `anggota/list.php`, `anggota/edit.php`, `dashboard_petugas.php`, `auth/login.php`, `auth/register.php`, `includes/header.php` | Nilai dari basis data (`judul`, `pengarang`, `kategori`, `isbn`, `nama`, `no_anggota`, `alamat`, `no_hp`), `$_GET` (*keyword*), sesi pengguna, serta pesan *flash* dicetak tanpa *escaping* seragam. | Diterapkan fungsi *helper* `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) di seluruh titik cetak teks, atribut `value`, dan notifikasi *flash*. Uji input `<script>alert(1)</script>` tampil sebagai teks biasa tanpa mengeksekusi skrip. |
| **3** | **Cross-Site Request Forgery (CSRF)** | 🟢 **Diperbaiki** | Form & pemroses `POST` pada Buku, Anggota, Login, dan Register | Permintaan `POST` belum divalidasi dengan token per-sesi sehingga rawan dipicu dari halaman atau situs lain. | Ditambahkan `includes/csrf.php` (`csrf_token()`, `csrf_field()`, `csrf_verify()`) berbasis `random_bytes(32)` dan `hash_equals()`. Pengujian `POST` tanpa token ke `buku/proses_tambah.php` saat sesi *login* aktif menghasilkan respons **HTTP 403 Forbidden**. |
| **4** | **Validasi & Sanitasi Input** | 🟢 **Diperketat** | Skrip `proses_tambah.php`, `proses_edit.php`, `hapus.php`, dan form Edit pada Buku & Anggota | Validasi wajib isi dan pemeriksaan numerik (`is_numeric`) sudah berjalan sejak Jobsheet 7–9. | **Dipertahankan & diperketat.** Ditambahkan *casting* eksplisit `(int)` pada `id` (baik di *hidden input* form Edit maupun variabel ID pada *handler* edit/hapus) agar nilai non-numerik tidak lolos sebagai *integer*. |
| **5** | **Session Fixation & Keamanan Sesi** | 🟢 **Diperbaiki** | `auth/proses_login.php`, `auth/login.php` | ID sesi tidak diperbarui saat autentikasi berhasil, atribut *cookie* belum diperketat, dan pengecekan *role* redirect belum seragam. | `session_regenerate_id(true)` dipanggil tepat setelah `password_verify()` lolos sebelum variabel `$_SESSION` diatur/dibersihkan. *Cookie* `simpus_token` dilengkapi flag `httponly`, `samesite => 'Lax'`, dan `secure`, serta pengecekan *role* `petugas`/`admin` disamakan di halaman *login*. |
| **6** | **Eksposur Pesan Error Internal** | 🟢 **Diperbaiki** | `auth/proses_login.php`, `auth/proses_register.php` | Blok `catch (PDOException $e)` menampilkan `$e->getMessage()` mentah ke pesan *flash* pengguna. | Detail galat basis data dicatat ke log internal peladen melalui `error_log()`, sementara antarmuka hanya menampilkan pesan kesalahan umum yang aman bagi pengguna. |
| **7** | **Defense-in-Depth (`Content-Security-Policy`)** | 🟢 **Diterapkan** | `includes/header.php` | Belum ada kebijakan pembatasan sumber aset dan eksekusi skrip di tingkat *HTTP response header*. | Diterapkan *header* `Content-Security-Policy` (`default-src 'self'`, `script-src 'self'`, `style-src` & `font-src` khusus origin sendiri serta Google Fonts yang digunakan, `frame-ancestors 'none'`, `form-action 'self'`). Diverifikasi lewat DevTools *Console* & *Issues* tanpa pemblokiran aset sah. |

---

## 📌 Catatan Implementasi & Keputusan Desain

* 🔐 **Urutan *Guard* vs. CSRF:**  
  Pada berkas pemroses, `includes/auth.php` selalu dimuat dan dijalankan **lebih dulu** sebelum `includes/csrf.php`. Dengan begitu, pengunjung yang belum terautentikasi langsung diarahkan ke halaman *login* sebelum pengecekan token CSRF dijalankan.

* 🚫 **Respons Penolakan Token:**  
  Ketika `csrf_verify()` mendeteksi token kosong atau tidak cocok, peladen mengembalikan status **HTTP 403** dan menghentikan eksekusi skrip (`die()`) sebelum operasi tulis/ubah data dijalankan.

* 🔍 **Batasan Metode `GET`:**  
  Form pencarian berbasis `GET` (seperti pada daftar buku dan anggota) sengaja tidak diberi token CSRF karena hanya bersifat membaca data (*read-only*) dan tidak mengubah *state* basis data.

* 🎨 **Penyelarasan Kebijakan CSP:**  
  Konfigurasi `style-src` dan `font-src` disesuaikan setelah pengujian di DevTools mendeteksi pemuatan *stylesheet* dari `fonts.googleapis.com` dan berkas *font* dari `fonts.gstatic.com`, sehingga perlindungan terhadap *inline script* tetap ketat tanpa merusak tipografi antarmuka.

---

## 🚧 Yang Belum Ditangani di Jobsheet Ini

> Bagian berikut mencatat batasan ruang lingkup keamanan yang dapat menjadi bahan penguatan tahap lanjut menuju lingkungan produksi:

1. 🌐 **Enkripsi Transportasi (HTTPS / TLS)**  
   Aplikasi masih dijalankan di lingkungan pengembangan lokal berbasis `http://localhost:8000` sehingga lalu lintas data dan *cookie* sesi belum terenkripsi secara *end-to-end* seperti pada lingkungan produksi ber-HTTPS.

2. 🔑 **Kebijakan Kompleksitas Kata Sandi & Pemulihan Akun**  
   Registrasi saat ini hanya memvalidasi panjang minimal 6 karakter tanpa mewajibkan kombinasi huruf besar, angka, atau simbol, serta belum tersedia mekanisme *reset password* yang aman berbasis token sekali pakai.

3. ⏱️ **Rate Limiting Tingkat IP / Penyimpanan Persisten**  
   Pembatasan percobaan *login* masih bergantung pada variabel `$_SESSION` per peramban, sehingga penyerang yang menghapus *cookie* atau mengganti sesi dapat memulai ulang hitungan percobaan tanpa pembatasan berbasis alamat IP atau basis data.

4. 🍪 **Token *Remember Me* Berbasis Selector/Validator**  
   Meskipun *cookie* `simpus_token` sudah diperkuat dengan atribut `HttpOnly` dan `SameSite`, nilainya masih merujuk langsung pada *username* pengguna dan belum menggunakan pasangan token acak ter-hash di basis data yang dapat dicabut (*revoked*) sewaktu-waktu.

5. 🧹 **Penghapusan `'unsafe-inline'` pada `style-src` CSP**  
   Kebijakan CSP masih mengizinkan `'unsafe-inline'` untuk *stylesheet* agar gaya bawaan pada elemen tabel dan paginasi tetap berjalan; idealnya seluruh *inline style* dipindahkan ke berkas CSS eksternal agar kebijakan CSP dapat diperketat sepenuhnya.