<?php
// dosen/jadwal.php - CRUD Jadwal Perkuliahan (Indeks + Form Tambah + Form Edit sesuai Wireframe Hal 24-25)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['dosen', 'biro']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $jadwalId = (int)($_POST['jadwalId'] ?? 0);
    $kodeMk   = trim($_POST['kodeMk'] ?? '');
    $nik      = trim($_POST['nik'] ?? '');
    $hari     = trim($_POST['hari'] ?? '');
    $waktu    = trim($_POST['waktu'] ?? '07:30-10:00');
    $grup     = strtoupper(trim($_POST['grup'] ?? 'A'));
    $ruang    = trim($_POST['ruang'] ?? '');

    try {
        if ($aksi === 'tambah') {
            $stmt = $koneksi->prepare("INSERT INTO Jadwal (hari, waktu, kodeMk, grup, nik, ruang) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $hari, $waktu, $kodeMk, $grup, $nik, $ruang);
            $stmt->execute();
            set_flash('success', "Jadwal perkuliahan berhasil ditambahkan.");
        } elseif ($aksi === 'edit') {
            $stmt = $koneksi->prepare("UPDATE Jadwal SET hari=?, waktu=?, kodeMk=?, grup=?, nik=?, ruang=? WHERE jadwalId=?");
            $stmt->bind_param("ssssssi", $hari, $waktu, $kodeMk, $grup, $nik, $ruang, $jadwalId);
            $stmt->execute();
            set_flash('success', "Jadwal perkuliahan berhasil diperbarui.");
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', "Gagal menyimpan jadwal: " . $e->getMessage());
    }
    redirect('dosen/jadwal.php');
}

if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    try {
        $stmt = $koneksi->prepare("DELETE FROM Jadwal WHERE jadwalId = ?");
        $stmt->bind_param("i", $idHapus);
        $stmt->execute();
        set_flash('success', "Jadwal berhasil dihapus.");
    } catch (mysqli_sql_exception $e) {
        set_flash('warning', "Jadwal tidak dapat dihapus karena sudah diambil mahasiswa di KRS!");
    }
    redirect('dosen/jadwal.php');
}

$mode = $_GET['mode'] ?? 'list';
$editData = null;
if ($mode === 'edit' && isset($_GET['id'])) {
    $idEdit = (int)$_GET['id'];
    $stmt = $koneksi->prepare("SELECT * FROM Jadwal WHERE jadwalId = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$mkList    = $koneksi->query("SELECT kodeMk, namaMk, sks FROM Matakuliah ORDER BY kodeMk ASC");
$dosenList = $koneksi->query("SELECT nik, namaDosen FROM Dosen ORDER BY nik ASC");

// Query View Jadwal
$sqlJadwal = "SELECT j.jadwalId, j.hari, j.waktu, j.kodeMk, m.namaMk, m.sks, j.grup, j.nik, d.namaDosen, j.ruang
              FROM Jadwal j
              INNER JOIN Matakuliah m ON j.kodeMk = m.kodeMk
              INNER JOIN Dosen d ON j.nik = d.nik
              ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.waktu ASC";
$listJadwal = $koneksi->query($sqlJadwal);

$pageTitle = "Data Jadwal Kuliah - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>

    <?php if ($mode === 'tambah' || ($mode === 'edit' && $editData)): ?>
        <div class="card card-wireframe shadow-sm mx-auto" style="max-width: 900px;">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-4">
                    Dashboard / <?= $mode === 'edit' ? 'Form Edit Jadwal (jadwalId=' . (int)$editData['jadwalId'] . ')' : 'Form Tambah Jadwal' ?>
                </h5>

                <form method="POST" action="<?= url('dosen/jadwal.php') ?>">
                    <input type="hidden" name="aksi" value="<?= e($mode) ?>">
                    <?php if ($mode === 'edit'): ?>
                        <input type="hidden" name="jadwalId" value="<?= (int)$editData['jadwalId'] ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-book me-1"></i> Mata Kuliah</label>
                            <select name="kodeMk" class="form-select" required>
                                <option value="">Pilih Mata Kuliah</option>
                                <?php while ($mk = $mkList->fetch_assoc()): ?>
                                    <?php $sel = (($editData['kodeMk'] ?? '') === $mk['kodeMk']) ? 'selected' : ''; ?>
                                    <option value="<?= e($mk['kodeMk']) ?>" <?= $sel ?>>
                                        <?= e($mk['kodeMk'] . ' - ' . $mk['namaMk'] . ' (' . $mk['sks'] . ' SKS)') ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-person me-1"></i> Dosen Pengampu</label>
                            <select name="nik" class="form-select" required>
                                <option value="">Pilih Dosen</option>
                                <?php while ($d = $dosenList->fetch_assoc()): ?>
                                    <?php $sel = (($editData['nik'] ?? '') === $d['nik']) ? 'selected' : ''; ?>
                                    <option value="<?= e($d['nik']) ?>" <?= $sel ?>>
                                        <?= e($d['nik'] . ' - ' . $d['namaDosen']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-calendar3 me-1"></i> Hari</label>
                            <select name="hari" class="form-select" required>
                                <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h): ?>
                                    <option value="<?= $h ?>" <?= (($editData['hari'] ?? 'Senin') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-clock me-1"></i> Waktu Kuliah
                                <?php if ($mode === 'tambah'): ?><span class="badge bg-secondary ms-1">DEFAULT</span><?php endif; ?>
                            </label>
                            <input type="text" name="waktu" class="form-control" maxlength="11" required
                                   value="<?= e($editData['waktu'] ?? '07:30-10:00') ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-people me-1"></i> Grup
                                <?php if ($mode === 'tambah'): ?><span class="badge bg-secondary ms-1">DEFAULT</span><?php endif; ?>
                            </label>
                            <input type="text" name="grup" class="form-control" maxlength="1" required
                                   value="<?= e($editData['grup'] ?? 'A') ?>">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold"><i class="bi bi-building me-1"></i> Ruang</label>
                            <input type="text" name="ruang" class="form-control" maxlength="25" required
                                   value="<?= e($editData['ruang'] ?? '') ?>" placeholder="Contoh : Lab Basis Data">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= url('dosen/jadwal.php') ?>" class="btn btn-outline-secondary">Kembali</a>
                        <?php if ($mode === 'tambah'): ?>
                            <button type="reset" class="btn btn-warning">Reset</button>
                            <button type="submit" class="btn btn-primary fw-semibold">Simpan Jadwal</button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary fw-semibold">Update Jadwal</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-wireframe shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Data Jadwal Kuliah</h5>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <a href="<?= url('dosen/jadwal.php?mode=tambah') ?>" class="btn btn-primary fw-semibold">
                        + TAMBAH JADWAL
                    </a>
                    <a href="<?= url('laporan/cetak_jadwal.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF Laporan
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle datatable-sia">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>#</th>
                                <th>Hari</th>
                                <th>Waktu</th>
                                <th>Kode</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Grup</th>
                                <th>NIK</th>
                                <th>Nama Dosen</th>
                                <th>Ruang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($r = $listJadwal->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= e($r['hari']) ?></td>
                                <td class="text-center"><?= e($r['waktu']) ?></td>
                                <td class="text-center fw-semibold"><?= e($r['kodeMk']) ?></td>
                                <td><?= e($r['namaMk']) ?></td>
                                <td class="text-center"><?= (int)$r['sks'] ?></td>
                                <td class="text-center"><?= e($r['grup']) ?></td>
                                <td class="text-center"><?= e($r['nik']) ?></td>
                                <td><?= e($r['namaDosen']) ?></td>
                                <td><?= e($r['ruang']) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('dosen/jadwal.php?mode=edit&id=' . (int)$r['jadwalId']) ?>"
                                       class="btn btn-sm btn-success">Edit</a>
                                    <a href="<?= url('dosen/jadwal.php?hapus=' . (int)$r['jadwalId']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus jadwal <?= e($r['namaMk']) ?>?')">Hapus</a>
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
