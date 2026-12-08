<?php
// akademik/mahasiswa.php - CRUD Data Master Mahasiswa (Sesuai Wireframe Hal 20-21)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['biro']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $nim  = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kota = trim($_POST['kota'] ?? 'Yogyakarta');
    if ($kota === '') $kota = 'Yogyakarta';

    try {
        if ($aksi === 'tambah') {
            $stmt = $koneksi->prepare("INSERT INTO Mahasiswa (nim, nama, kota) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nim, $nama, $kota);
            $stmt->execute();
            set_flash('success', "Data mahasiswa {$nama} ({$nim}) berhasil ditambahkan.");
        } elseif ($aksi === 'edit') {
            $stmt = $koneksi->prepare("UPDATE Mahasiswa SET nama = ?, kota = ? WHERE nim = ?");
            $stmt->bind_param("sss", $nama, $kota, $nim);
            $stmt->execute();
            set_flash('success', "Data mahasiswa {$nim} berhasil diperbarui.");
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', "Gagal menyimpan data mahasiswa: " . $e->getMessage());
    }
    redirect('akademik/mahasiswa.php');
}

if (isset($_GET['hapus'])) {
    $hapusNim = trim($_GET['hapus']);
    try {
        $stmt = $koneksi->prepare("DELETE FROM Mahasiswa WHERE nim = ?");
        $stmt->bind_param("s", $hapusNim);
        $stmt->execute();
        set_flash('success', "Data mahasiswa {$hapusNim} berhasil dihapus.");
    } catch (mysqli_sql_exception $e) {
        set_flash('warning', "Mahasiswa {$hapusNim} tidak dapat dihapus karena sudah memiliki data Registrasi semester!");
    }
    redirect('akademik/mahasiswa.php');
}

$mode = $_GET['mode'] ?? 'list';
$editData = null;
if ($mode === 'edit' && isset($_GET['nim'])) {
    $stmt = $koneksi->prepare("SELECT * FROM Mahasiswa WHERE nim = ?");
    $stmt->bind_param("s", $_GET['nim']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$listMhs = $koneksi->query("SELECT * FROM Mahasiswa ORDER BY nim ASC");

$pageTitle = "Data Mahasiswa - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>

    <?php if ($mode === 'tambah' || ($mode === 'edit' && $editData)): ?>
        <div class="card card-wireframe shadow-sm mx-auto" style="max-width: 750px;">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">
                    Formulir Mahasiswa / <?= $mode === 'edit' ? 'Edit Data (Mode Edit: NIM tidak dapat diubah)' : 'Tambah Data Baru' ?>
                </h5>
                <form method="POST" action="<?= url('akademik/mahasiswa.php') ?>">
                    <input type="hidden" name="aksi" value="<?= e($mode) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">1. NIM Mahasiswa (PK, char(8))</label>
                        <input type="text" name="nim" class="form-control" maxlength="8" required
                               value="<?= e($editData['nim'] ?? '') ?>"
                               <?= $mode === 'edit' ? 'readonly' : 'placeholder="Contoh: 72220001"' ?>>
                        <div class="form-text">* NIM harus unik dan terdiri dari tepat 8 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">2. Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" maxlength="35" required
                               value="<?= e($editData['nama'] ?? '') ?>" placeholder="Wajib diisi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">3. Kota Asal (Default: Yogyakarta)</label>
                        <input type="text" name="kota" class="form-control" maxlength="25" required
                               value="<?= e($editData['kota'] ?? 'Yogyakarta') ?>">
                    </div>
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('akademik/mahasiswa.php') ?>" class="btn btn-outline-secondary">BATAL</a>
                        <button type="submit" class="btn btn-primary fw-semibold">SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-wireframe shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Data Mahasiswa</h5>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="<?= url('akademik/mahasiswa.php?mode=tambah') ?>" class="btn btn-primary fw-semibold">
                        + TAMBAH BARU
                    </a>
                    <a href="<?= url('laporan/cetak_mahasiswa.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF Laporan
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle datatable-sia">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="6%">#</th>
                                <th width="16%">NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th width="22%">Kota</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $listMhs->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($r['nim']) ?></td>
                                <td><?= e($r['nama']) ?></td>
                                <td><?= e($r['kota']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('akademik/mahasiswa.php?mode=edit&nim=' . urlencode($r['nim'])) ?>"
                                       class="btn btn-sm btn-success">Edit</a>
                                    <a href="<?= url('akademik/mahasiswa.php?hapus=' . urlencode($r['nim'])) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus mahasiswa <?= e($r['nama']) ?>?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
