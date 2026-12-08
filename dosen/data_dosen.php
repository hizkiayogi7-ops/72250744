<?php
// dosen/data_dosen.php - CRUD Dosen
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['dosen', 'biro']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi      = $_POST['aksi'] ?? '';
    $nik       = trim($_POST['nik'] ?? '');
    $namaDosen = trim($_POST['namaDosen'] ?? '');

    try {
        if ($aksi === 'tambah') {
            $stmt = $koneksi->prepare("INSERT INTO Dosen (nik, namaDosen) VALUES (?, ?)");
            $stmt->bind_param("ss", $nik, $namaDosen);
            $stmt->execute();
            set_flash('success', "Data dosen {$namaDosen} berhasil ditambahkan.");
        } elseif ($aksi === 'edit') {
            $stmt = $koneksi->prepare("UPDATE Dosen SET namaDosen = ? WHERE nik = ?");
            $stmt->bind_param("ss", $namaDosen, $nik);
            $stmt->execute();
            set_flash('success', "Data dosen {$nik} berhasil diperbarui.");
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', "Gagal menyimpan data dosen: " . $e->getMessage());
    }
    redirect('dosen/data_dosen.php');
}

if (isset($_GET['hapus'])) {
    $hapusNik = trim($_GET['hapus']);
    try {
        $stmt = $koneksi->prepare("DELETE FROM Dosen WHERE nik = ?");
        $stmt->bind_param("s", $hapusNik);
        $stmt->execute();
        set_flash('success', "Data dosen {$hapusNik} berhasil dihapus.");
    } catch (mysqli_sql_exception $e) {
        set_flash('warning', "Data dosen {$hapusNik} tidak dapat dihapus karena masih mengampu jadwal perkuliahan!");
    }
    redirect('dosen/data_dosen.php');
}

$mode = $_GET['mode'] ?? 'list';
$editData = null;
if ($mode === 'edit' && isset($_GET['nik'])) {
    $stmt = $koneksi->prepare("SELECT * FROM Dosen WHERE nik = ?");
    $stmt->bind_param("s", $_GET['nik']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$listDosen = $koneksi->query("SELECT * FROM Dosen ORDER BY nik ASC");

$pageTitle = "Data Dosen - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>

    <?php if ($mode === 'tambah' || ($mode === 'edit' && $editData)): ?>
        <div class="card card-wireframe shadow-sm mx-auto" style="max-width: 750px;">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">
                    Formulir Dosen / <?= $mode === 'edit' ? 'Edit Data (Mode Edit: NIK tidak dapat diubah)' : 'Tambah Data Baru' ?>
                </h5>
                <form method="POST" action="<?= url('dosen/data_dosen.php') ?>">
                    <input type="hidden" name="aksi" value="<?= e($mode) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIK (Nomor Induk Kepegawaian - Primary Key, char(7))</label>
                        <input type="text" name="nik" class="form-control" maxlength="7" required
                               value="<?= e($editData['nik'] ?? '') ?>"
                               <?= $mode === 'edit' ? 'readonly' : 'placeholder="Contoh: 20E0001"' ?>>
                        <div class="form-text">* NIK harus unik dan terdiri dari maksimal 7 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar</label>
                        <input type="text" name="namaDosen" class="form-control" maxlength="35" required
                               value="<?= e($editData['namaDosen'] ?? '') ?>" placeholder="Contoh: Prof. Dr. Budi Santoso">
                    </div>
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('dosen/data_dosen.php') ?>" class="btn btn-outline-secondary">BATAL</a>
                        <button type="submit" class="btn btn-primary fw-semibold">SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-wireframe shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Data Dosen</h5>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="<?= url('dosen/data_dosen.php?mode=tambah') ?>" class="btn btn-primary fw-semibold">
                        + TAMBAH BARU
                    </a>
                    <a href="<?= url('laporan/cetak_dosen.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF Laporan
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle datatable-sia">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="6%">#</th>
                                <th width="16%">NIK</th>
                                <th>Nama Lengkap &amp; Gelar</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $listDosen->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($r['nik']) ?></td>
                                <td><?= e($r['namaDosen']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('dosen/data_dosen.php?mode=edit&nik=' . urlencode($r['nik'])) ?>"
                                       class="btn btn-sm btn-success">Edit</a>
                                    <a href="<?= url('dosen/data_dosen.php?hapus=' . urlencode($r['nik'])) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus dosen <?= e($r['namaDosen']) ?>?')">Hapus</a>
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
