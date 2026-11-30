<?php

require_once __DIR__ . '/../includes/auth.php';
wajib_petugas();

$page_title = "Daftar Anggota";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $hitung = $pdo->prepare("SELECT COUNT(*) FROM anggota WHERE is_active = TRUE AND nama ILIKE :kw");
    $hitung->execute(['kw' => '%' . $keyword . '%']);
    $totalRows = $hitung->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM anggota WHERE is_active = TRUE AND nama ILIKE :kw ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue('kw', '%' . $keyword . '%');
} else {
    $totalRows = $pdo->query("SELECT COUNT(*) FROM anggota WHERE is_active = TRUE")->fetchColumn();
    $stmt = $pdo->prepare("SELECT * FROM anggota WHERE is_active = TRUE ORDER BY id DESC LIMIT :limit OFFSET :offset");
}
$stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$daftarAnggota = $stmt->fetchALL(PDO::FETCH_ASSOC);
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
            <section>
                <h2>Daftar Anggota</h2>

                <?php if ($flash): ?>
                    <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
                <?php endif; ?>

                <div class="search-box">
                    <form method="GET" action="list.php">
                        <label for="search-input">Cari Nama Anggota</label>
                        <input type="text" id="search-input" name="q" placeholder="Ketik nama anggota..." value="<?php echo e($keyword); ?>">
                        
                        <button type="submit" class="btn-cari">🔎︎</button>

                        <?php if ($keyword !== ''): ?>
                            <a href="list.php" class="btn-batal">❌</a>
                        <?php endif; ?>
                    </form>
                </div>
          
                <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No. Anggota</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No. HP</th>
                            <?php if ($is_admin): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarAnggota)): ?>
                        <tr>
                            <td colspan="<?php echo ($is_petugas || $is_admin) ? '5' : '4'?>" style="text-align: center;">Belum ada data anggota. Silakan tambah lewat menu "Tambah Anggota".</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarAnggota as $anggota): ?>
                        <tr>
                            <td><?php echo e($anggota['no_anggota']); ?></td>
                            <td><?php echo e($anggota['nama']); ?></td>
                            <td><?php echo e($anggota['alamat']); ?></td>
                            <td><?php echo e($anggota['no_hp']); ?></td>
                            <?php if ($is_admin): ?>
                                <td>
                                    <a href="edit.php?id=<?php echo e((int) $anggota['id']); ?>" class="btn-edit">Edit</a>

                                    <form class="form-hapus" method="post" action="hapus.php" style="display: inline-block;">
                                        <input type="hidden" name="id" value="<?php echo e((int) $anggota['id']); ?>">
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
                </div>

                <nav class="pagination" style="margin-top: 15px; display: flex; gap: 5px;">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="list.php?page=<?php echo $i; ?><?php echo $keyword !== '' ? '&q=' . urlencode($keyword) : ''; ?>"
                        style="padding: 5px 10px; border: 1px solid #ccc; text-decoration: none; color: #333; <?php echo $i === $page ? 'background-color: #007bff; color: white;' : ''; ?>">
                        <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </nav>
            </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>