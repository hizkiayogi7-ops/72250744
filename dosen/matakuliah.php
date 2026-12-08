<?php
// dosen/matakuliah.php - CRUD Matakuliah (Indeks + Form Tambah/Edit terpadu sesuai wireframe)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['dosen']);

// Proses Simpan / Update / Hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi   = $_POST['aksi'] ?? '';
    $kodeMk = strtoupper(trim($_POST['kodeMk'] ?? ''));
    $namaMk = trim($_POST['namaMk'] ?? '');
    $sks    = (int)($_POST['sks'] ?? 0);

    try {
        if ($aksi === 'tambah') {
            $stmt = $koneksi->prepare("INSERT INTO Matakuliah (kodeMk, namaMk, sks) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $kodeMk, $namaMk, $sks);
            $stmt->execute();
            set_flash('success', "Matakuliah {$kodeMk} berhasil ditambahkan.");
        } elseif ($aksi === 'edit') {
            $stmt = $koneksi->prepare("UPDATE Matakuliah SET namaMk = ?, sks = ? WHERE kodeMk = ?");
            $stmt->bind_param("sis", $namaMk, $sks, $kodeMk);
            $stmt->execute();
            set_flash('success', "Matakuliah {$kodeMk} berhasil diperbarui.");
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', "Gagal menyimpan data: " . $e->getMessage());
    }
    redirect('dosen/matakuliah.php');
}

if (isset($_GET['hapus'])) {
    $hapusKode = trim($_GET['hapus']);
    try {
        $stmt = $koneksi->prepare("DELETE FROM Matakuliah WHERE kodeMk = ?");
        $stmt->bind_param("s", $hapusKode);
        $stmt->execute();
        set_flash('success', "Matakuliah {$hapusKode} berhasil dihapus.");
    } catch (mysqli_sql_exception $e) {
        set_flash('warning', "Matakuliah {$hapusKode} tidak dapat dihapus karena masih digunakan pada Jadwal!");
    }
    redirect('dosen/matakuliah.php');
}

$mode = $_GET['mode'] ?? 'list';
$editData = null;
if ($mode === 'edit' && isset($_GET['kodeMk'])) {
    $stmt = $koneksi->prepare("SELECT * FROM Matakuliah WHERE kodeMk = ?");
    $stmt->bind_param("s", $_GET['kodeMk']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$listMk = $koneksi->query("SELECT * FROM Matakuliah ORDER BY kodeMk ASC");

$pageTitle = "Data Matakuliah - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>

    <?php if ($mode === 'tambah' || ($mode === 'edit' && $editData)): ?>
        <div class="card card-wireframe shadow-sm mx-auto" style="max-width: 750px;">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">
                    Formulir Matakuliah / <?= $mode === 'edit' ? 'Edit Data (Kode MK tidak dapat diubah)' : 'Tambah Data Baru' ?>
                </h5>
                <form method="POST" action="<?= url('dosen/matakuliah.php') ?>">
                    <input type="hidden" name="aksi" value="<?= e($mode) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode MK (Primary Key, char(6))</label>
                        <input type="text" name="kodeMk" class="form-control" maxlength="6" required
                               value="<?= e($editData['kodeMk'] ?? '') ?>"
                               <?= $mode === 'edit' ? 'readonly' : 'placeholder="Contoh: TPSI13"' ?>>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                        <input type="text" name="namaMk" class="form-control" maxlength="40" required
                               value="<?= e($editData['namaMk'] ?? '') ?>" placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah SKS</label>
                        <input type="number" name="sks" class="form-control" min="1" max="6" required
                               value="<?= e((string)($editData['sks'] ?? 3)) ?>">
                    </div>
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="<?= url('dosen/matakuliah.php') ?>" class="btn btn-outline-secondary">BATAL</a>
                        <button type="submit" class="btn btn-primary fw-semibold">SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-wireframe shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Data Matakuliah</h5>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="<?= url('dosen/matakuliah.php?mode=tambah') ?>" class="btn btn-primary fw-semibold">
                        + TAMBAH BARU
                    </a>
                    <a href="<?= url('laporan/cetak_matakuliah.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF Laporan
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle datatable-sia">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">#</th>
                                <th width="15%">Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th width="10%">SKS</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $listMk->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($r['kodeMk']) ?></td>
                                <td><?= e($r['namaMk']) ?></td>
                                <td class="text-center"><?= (int)$r['sks'] ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('dosen/matakuliah.php?mode=edit&kodeMk=' . urlencode($r['kodeMk'])) ?>"
                                       class="btn btn-sm btn-success">Edit</a>
                                    <a href="<?= url('dosen/matakuliah.php?hapus=' . urlencode($r['kodeMk'])) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus matakuliah <?= e($r['kodeMk']) ?>?')">Hapus</a>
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
