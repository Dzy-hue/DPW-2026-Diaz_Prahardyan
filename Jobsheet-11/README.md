# 🛡️ Jobsheet 11 — Keamanan Web Dasar

## 🎯 Informasi Jobsheet

**Sub-CPMK:** Menerapkan prinsip keamanan web dasar, melakukan audit kerentanan menyeluruh pada aplikasi web, serta membangun mekanisme pertahanan berlapis (*defense-in-depth*) terhadap ancaman umum pada aplikasi web.

## 📚 SIMPUS-Mini (Sistem Perpustakaan Mini)

Proyek ini melanjutkan pengembangan **SIMPUS-Mini** dari Jobsheet 10 dengan memfokuskan pada penguatan aspek keamanan aplikasi. Seluruh alur transaksi data dan manajemen sesi yang sebelumnya telah dibangun kini diaudit secara menyeluruh dan diperkuat menggunakan fungsi sanitasi *output* (`e()`), token verifikasi anti-CSRF, regenerasi ID sesi pasca-autentikasi, pembatasan kebocoran detail *error*, serta kebijakan *header* HTTP **Content-Security-Policy (CSP)**.

## 👨‍💻 Identitas Mahasiswa

| Keterangan | Detail |
| --- | --- |
| **Nama** | Diaz Prahardyan |
| **Kelas** | TI-2F |
| **NIM** | 254107020119 |
| **Program Studi** | D4-Teknik Informatika, Politeknik Negeri Malang |

## 🚀 Perkembangan Proyek (Jobsheet 11)

Repositori ini memperbarui proyek SIMPUS-Mini dengan komponen pertahanan dan hasil audit keamanan berikut:

1. **Pencegahan Cross-Site Scripting (XSS) dengan `e()`:**
   Penambahan berkas `includes/helpers.php` yang menyediakan fungsi *helper* `e()` berbasis `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Seluruh *output* dinamis dari basis data (`judul`, `pengarang`, `kategori`, `isbn`, `nama`, `no_anggota`, `alamat`, `no_hp`), parameter pencarian `$_GET['q']`, identitas pengguna pada *navbar* dan dasbor, serta notifikasi *flash* telah dibungkus dengan fungsi `e()`.
2. **Proteksi Cross-Site Request Forgery (CSRF):**
   Penambahan berkas `includes/csrf.php` yang mengelola siklus token per-sesi melalui `csrf_token()`, `csrf_field()`, dan `csrf_verify()` menggunakan `random_bytes(32)` dan perbandingan aman `hash_equals()`. Token tersembunyi disematkan ke seluruh formulir `POST` (Tambah/Edit/Hapus Buku & Anggota, Login, Register) dan divalidasi sebelum eksekusi *query* basis data.
3. **Mitigasi Session Fixation & Penguatan Sesi:**
   Pemanggilan `session_regenerate_id(true)` pada `auth/proses_login.php` tepat setelah `password_verify()` berhasil untuk mengganti ID sesi lama dengan yang baru. Selain itu, atribut *cookie* `simpus_token` diperkuat dengan flag `httponly`, `samesite => 'Lax'`, dan `secure`, serta pengecekan *role* (`petugas` dan `admin`) diselaraskan pada `auth/login.php`.
4. **Audit SQL Injection & Pengetatan Validasi Input:**
   Seluruh *query* pada modul `buku/`, `anggota/`, dan `auth/` telah diaudit ulang dan dipastikan aman menggunakan *prepared statement* PDO (`:parameter`). Validasi input diperketat dengan menambahkan *type casting* eksplisit `(int)` pada nilai `id` di form *edit* maupun skrip pemroses (`proses_edit.php` dan `hapus.php`).
5. **Pengendalian Pesan Error & Kebijakan CSP (Latihan Lanjutan):**
   Penanganan eksepsi `PDOException` pada `auth/proses_login.php` dan `auth/proses_register.php` diperbarui agar detail *error* mentah dicatat ke log peladen (`error_log()`) tanpa diekspos ke antarmuka pengguna. Selain itu, *header* `Content-Security-Policy` diterapkan di `includes/header.php` sebagai lapisan pertahanan ekstra terhadap eksekusi skrip tidak sah.
6. **Dokumentasi Audit Keamanan Terstruktur:**
   Penambahan dokumen laporan audit lengkap pada `docs/checklist_keamanan_simpus_mini_jobsheet_11.md` yang mencatat perbandingan kondisi sebelum dan sesudah perbaikan beserta bukti pengujiannya.

## 📁 Struktur Folder Terbaru

Berdasarkan struktur direktori kerja aktual pada proyek **Jobsheet-11**:

```text
Jobsheet-11/
├── anggota/
│   ├── edit.php                                        # Output & atribut value dibungkus e() + csrf_field()
│   ├── hapus.php                                       # + csrf_verify() & casting (int) id
│   ├── list.php                                        # Output kolom teks & flash dibungkus e()
│   ├── proses_edit.php                                 # + csrf_verify() & casting (int) id
│   ├── proses_tambah.php                               # + csrf_verify()
│   └── tambah.php                                      # + csrf_field()
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
├── auth/
│   ├── login.php                                       # + csrf_field(), e() flash, & sinkronisasi redirect role
│   ├── logout.php
│   ├── proses_login.php                                # + csrf_verify(), session_regenerate_id(true), cookie flags, & error_log()
│   ├── proses_register.php                             # + csrf_verify() & error_log()
│   └── register.php                                    # + csrf_field() & e() flash
├── buku/
│   ├── edit.php                                        # Output & atribut value dibungkus e() + csrf_field()
│   ├── hapus.php                                       # + csrf_verify() & casting (int) id
│   ├── list.php                                        # Output kolom teks & flash dibungkus e()
│   ├── proses_edit.php                                 # + csrf_verify() & casting (int) id
│   ├── proses_tambah.php                               # + csrf_verify()
│   └── tambah.php                                      # + csrf_field()
├── data/
│   ├── anggota.json
│   └── buku.json
├── docs/
│   ├── checklist_keamanan_simpus_mini_jobsheet_11.md   # (BARU) Laporan audit keamanan & bukti pengujian
│   └── wireframe.md                                    # Identik dengan Jobsheet 10
├── includes/
│   ├── auth.php                                        # Guard clause autentikasi & otorisasi
│   ├── csrf.php                                        # (BARU) Generator & verifikator token CSRF
│   ├── footer.php
│   ├── header.php                                      # + require_once helpers.php & csrf.php, serta HTTP Header CSP
│   ├── helpers.php                                     # (BARU) Fungsi sanitasi output e()
│   └── koneksi.php
├── sql/
│   ├── 01_buku_anggota.sql
│   └── 02_users.sql
├── tugas tambahan (images)/
│   ├── README.md
│   ├── Screenshot 2026-10-08 185027.png
│   ├── Screenshot 2026-10-08 185035.png
│   ├── Screenshot 2026-10-08 185102.png
│   ├── Screenshot 2026-10-08 185116.png
│   ├── Screenshot 2026-10-08 185905.png
│   └── Screenshot 2026-10-08 185938.png
├── composer.json
├── dashboard_petugas.php                               # Output nama sesi dibungkus e()
├── index.php
├── migrasi_json.php
├── migrasi_json2.php
└── README.md
```

## ⚙️ Cara Menjalankan

**Opsi 1 — PHP Built-in Server:**
Buka terminal di dalam direktori utama `Jobsheet-11/`, lalu jalankan perintah berikut:

```bash
php -S localhost:8000
```

Akses aplikasi melalui peramban pada alamat `http://localhost:8000/`.

**Opsi 2 — Laragon / XAMPP:**
Letakkan folder proyek di dalam *document root* peladen web. Aplikasi mendukung penggunaan *Virtual Host* langsung (misalnya `http://jobsheet11.test/`) maupun jalur bersarang di bawah direktori proyek (misalnya `http://dp2026.test/kode-praktikum/jobsheet-11/`) karena pengaturan jalur aset pada `includes/header.php` dan pengalihan rute pada `includes/auth.php` telah dikonfigurasi secara relatif otomatis.

## 🧪 Cara Menguji Keamanan

1. **Pengujian CSRF:**
   Masuk (*login*) sebagai petugas di peramban, lalu kirim permintaan `POST` tanpa `csrf_token` melalui *Console* DevTools atau terminal (`curl`):
   ```bash
   curl -X POST http://localhost:8000/buku/proses_tambah.php -d "judul=Buku Sisipan Hacker"
   ```
   **Hasil yang diharapkan:** Peladen menolak permintaan dengan kode status **HTTP 403 Forbidden** dan menampilkan pesan bahwa token CSRF tidak valid atau kedaluwarsa.

2. **Pengujian XSS:**
   Tambahkan atau ubah data buku/anggota dengan menyisipkan *payload* `<script>alert(1)</script>` pada kolom teks, lalu buka halaman `buku/list.php` atau `anggota/list.php`.
   **Hasil yang diharapkan:** Teks `<script>alert(1)</script>` ditampilkan apa adanya sebagai teks biasa pada tabel dan tidak memicu eksekusi *pop-up* JavaScript.

3. **Pengujian Urutan Guard (`auth.php` vs `csrf_verify()`):**
   Kirim permintaan `POST` ke `buku/proses_tambah.php` tanpa memiliki sesi *login* aktif.
   **Hasil yang diharapkan:** Sistem langsung mengalihkan (*redirect*) pengguna ke halaman `auth/login.php` sebelum pemeriksaan token CSRF dijalankan.

4. **Pengujian SQL Injection:**
   Coba masuk pada form `auth/login.php` menggunakan *username* `' OR '1'='1` dan kata sandi sembarang.
   **Hasil yang diharapkan:** Autentikasi tetap ditolak dengan pesan *"Username atau password salah"* karena *query* menggunakan *prepared statement*.

5. **Pengujian Header Content-Security-Policy (CSP):**
   Buka halaman aplikasi sambil memantau tab **Console** dan **Issues** pada *Developer Tools*.
   **Hasil yang diharapkan:** Seluruh aset lokal dan Google Fonts yang diizinkan termuat normal tanpa galat pemblokiran CSP, sementara skrip *inline* tidak sah tetap diblokir oleh peramban.

## ✅ Hasil Pengujian Fitur

* [x] Seluruh *output* data dinamis dari basis data, `$_GET`, `$_SESSION`, dan pesan *flash* telah dibungkus dengan fungsi `e()` untuk mencegah XSS.
* [x] Seluruh formulir `POST` dilengkapi token CSRF tersembunyi (`csrf_field()`) dan diverifikasi oleh `csrf_verify()` dengan respons penolakan **HTTP 403** saat token tidak valid.
* [x] ID sesi diperbarui otomatis melalui `session_regenerate_id(true)` saat *login* berhasil untuk menutup celah *Session Fixation*.
* [x] Seluruh *query* basis data terverifikasi aman dari *SQL Injection* dan seluruh nilai `id` pada operasi ubah/hapus telah di-*cast* secara eksplisit menjadi `(int)`.
* [x] Pesan galat basis data dicatat ke log internal peladen (`error_log`) tanpa mengekspos detail teknis ke pengguna, serta *header* `Content-Security-Policy` aktif melindungi lapisan peramban.

## 📌 Catatan Tambahan

* Rincian lengkap matriks audit, bukti pengujian sebelum/sesudah perbaikan, keputusan desain arsitektur keamanan, serta daftar aspek keamanan lanjutan yang berada di luar cakupan Jobsheet 11 dapat dilihat pada berkas [`docs/checklist_keamanan_simpus_mini_jobsheet_11.md`](docs/checklist_keamanan_simpus_mini_jobsheet_11.md).