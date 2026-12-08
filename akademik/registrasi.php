<?php
// akademik/registrasi.php - CRUD Registrasi Semester Mahasiswa
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['biro']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi    = $_POST['aksi'] ?? '';
    $noReg   = (int)($_POST['noReg'] ?? 0);
    $nim     = trim($_POST['nim'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));

    try {
        if ($aksi === 'tambah') {
            $stmt = $koneksi->prepare("INSERT INTO Registrasi (tanggal, nim) VALUES (?, ?)");
            $stmt->bind_param("ss", $tanggal, $nim);
            $stmt->execute();
            set_flash('success', "Registrasi semester untuk NIM {$nim} berhasil dibuat.");
        } elseif ($aksi === 'edit') {
            $stmt = $koneksi->prepare("UPDATE Registrasi SET tanggal = ?, nim = ? WHERE noReg = ?");
            $stmt->bind_param("ssi", $tanggal, $nim, $noReg);
            $stmt->execute();
            set_flash('success', "Data registrasi #{$noReg} berhasil diperbarui.");
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', "Gagal menyimpan registrasi: " . $e->getMessage());
    }
    redirect('akademik/registrasi.php');
}

if (isset($_GET['hapus'])) {
    $noRegHapus = (int)$_GET['hapus'];
    try {
        $stmt = $koneksi->prepare("DELETE FROM Registrasi WHERE noReg = ?");
        $stmt->bind_param("i", $noRegHapus);
        $stmt->execute();
        set_flash('success', "Data registrasi #{$noRegHapus} berhasil dihapus.");
    } catch (mysqli_sql_exception $e) {
        set_flash('warning', "Registrasi #{$noRegHapus} tidak dapat dihapus karena mahasiswa sudah mengambil mata kuliah di KRS!");
    }
    redirect('akademik/registrasi.php');
}

$mode = $_GET['mode'] ?? 'list';
$editData = null;
if ($mode === 'edit' && isset($_GET['noReg'])) {
    $idEdit = (int)$_GET['noReg'];
    $stmt = $koneksi->prepare("SELECT * FROM Registrasi WHERE noReg = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$mhsList = $koneksi->query("SELECT nim, nama FROM Mahasiswa ORDER BY nim ASC");
$listReg = $koneksi->query("SELECT r.noReg, r.tanggal, r.nim, m.nama, m.kota
                            FROM Registrasi r
                            INNER JOIN Mahasiswa m ON r.nim = m.nim
                            ORDER BY r.noReg DESC");

$pageTitle = "Data Registrasi Semester - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>

    <?php if ($mode === 'tambah' || ($mode === 'edit' && $editData)): ?>
        <div class="card card-wireframe shadow-sm mx-auto" style="max-width: 750px;">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">
                    Formulir Registrasi Semester / <?= $mode === 'edit' ? 'Edit Registrasi #' . (int)$editData['noReg'] : 'Buat Registrasi Baru' ?>
                </h5>
                <form method="POST" action="<?= url('akademik/registrasi.php') ?>">
                    <input type="hidden" name="aksi" value="<?= e($mode) ?>">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="noReg" value="<?= (int)$editData['noReg'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mahasiswa (FK nim &rarr; &lt;select&gt;)</label>
                        <select name="nim" class="form-select" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            <?php while ($m = $mhsList->fetch_assoc()): ?>
                                <option value="<?= e($m['nim']) ?>" <?= (($editData['nim'] ?? '') === $m['nim']) ? 'selected' : '' ?>>
                                    <?= e($m['nim'] . ' - ' . $m['nama']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Registrasi</label>
                        <input type="date" name="tanggal" class="form-control" required
                               value="<?= e($editData['tanggal'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('akademik/registrasi.php') ?>" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary fw-semibold">Simpan Registrasi</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-wireframe shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Data Registrasi Semester</h5>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="<?= url('akademik/registrasi.php?mode=tambah') ?>" class="btn btn-primary fw-semibold">
                        + TAMBAH REGISTRASI
                    </a>
                    <a href="<?= url('laporan/cetak_presensi.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF Presensi
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle datatable-sia">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>#</th>
                                <th>No Reg</th>
                                <th>Tanggal Registrasi</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Kota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $listReg->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-bold"><?= (int)$r['noReg'] ?></td>
                                <td class="text-center"><?= format_tanggal($r['tanggal']) ?></td>
                                <td class="text-center"><?= e($r['nim']) ?></td>
                                <td><?= e($r['nama']) ?></td>
                                <td><?= e($r['kota']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('akademik/registrasi.php?mode=edit&noReg=' . (int)$r['noReg']) ?>"
                                       class="btn btn-sm btn-success">Edit</a>
                                    <a href="<?= url('akademik/registrasi.php?hapus=' . (int)$r['noReg']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus registrasi #<?= (int)$r['noReg'] ?>?')">Hapus</a>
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
