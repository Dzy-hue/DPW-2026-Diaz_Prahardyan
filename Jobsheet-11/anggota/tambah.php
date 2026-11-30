<?php

require_once __DIR__ . '/../includes/auth.php';
wajib_petugas();

$page_title = "Tambah Anggota";
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
            <section>
                <h2>Tambah Anggota Baru</h2>

                <?php if ($flash): ?>
                  <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
                <?php endif; ?>

                <form id="form-tambah" method="post" action="proses_tambah.php">
                  <?php echo csrf_field(); ?>
                      <p>
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" required>
                      </p>
                      <p>
                        <label for="no_anggota">No. Anggota</label>
                        <input type="text" id="no_anggota" name="no_anggota" placeholder="Contoh: A001" required>
                      </p>
                      <p>
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" placeholder="Contoh: Malang" required>
                      </p>
                      <p>
                        <label for="no_hp">No. HP</label>
                        <input type="text" id="no_hp" name="no_hp" required>
                      </p>
                      <p>
                        <button type="submit" class="btn-simpan">Simpan Data</button>  
                      </p>
                </form>
            </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>