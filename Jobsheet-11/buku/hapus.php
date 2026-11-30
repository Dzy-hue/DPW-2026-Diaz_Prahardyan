<?php
session_start();

require_once __DIR__ . '/../includes/auth.php';
wajib_petugas();
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';

// Sengaja hanya menerima post (bukan get) agar penghapusan tidak bisa
// dipicu tanpa sengaja lewat link/preview crawler.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

csrf_verify();

$id = (int) ($_POST['id'] ?? null);
if ($id) {
    $stmt = $pdo->prepare("UPDATE buku SET is_active = FALSE WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'pesan' => "Buku berhasil dinonaktifkan."
    ];
}
header('Location: list.php');
exit;