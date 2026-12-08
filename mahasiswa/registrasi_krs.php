<?php
// mahasiswa/registrasi_krs.php - CRUD Registrasi & Pemilihan Kelas Jadwal (khusus NIM sendiri)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['mahasiswa']);

$nim = $_SESSION['nim'];

// Ambil registrasi terbaru mahasiswa ini
$stmtReg = $koneksi->prepare("SELECT * FROM Registrasi WHERE nim = ? ORDER BY noReg DESC LIMIT 1");
$stmtReg->bind_param("s", $nim);
$stmtReg->execute();
$reg = $stmtReg->get_result()->fetch_assoc();

// Jika mahasiswa membuat registrasi mandiri (sesuai Use Case: CRUD Registrasi Sendiri)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'buat_registrasi') {
    $tgl = date('Y-m-d');
    $stmtNew = $koneksi->prepare("INSERT INTO Registrasi (tanggal, nim) VALUES (?, ?)");
    $stmtNew->bind_param("ss", $tgl, $nim);
    $stmtNew->execute();
    set_flash('success', "Registrasi semester baru berhasil dibuat.");
    redirect('mahasiswa/registrasi_krs.php');
}

// Tambah Mata Kuliah ke KRS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_krs' && $reg) {
    $noReg    = (int)$reg['noReg'];
    $jadwalId = (int)($_POST['jadwalId'] ?? 0);

    // Cek apakah sudah mengambil mata kuliah yang sama pada noReg ini
    $cek = $koneksi->prepare("SELECT k.idKrs FROM Krskhs k
                              INNER JOIN Jadwal j ON k.jadwalId = j.jadwalId
                              WHERE k.noReg = ? AND j.kodeMk = (SELECT kodeMk FROM Jadwal WHERE jadwalId = ?)");
    $cek->bind_param("ii", $noReg, $jadwalId);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        set_flash('warning', "Mata kuliah tersebut sudah Anda ambil pada KRS semester ini!");
    } else {
        $stmtIns = $koneksi->prepare("INSERT INTO Krskhs (noReg, jadwalId, nilai) VALUES (?, ?, NULL)");
        $stmtIns->bind_param("ii", $noReg, $jadwalId);
        $stmtIns->execute();
        set_flash('success', "Mata kuliah berhasil ditambahkan ke KRS.");
    }
    redirect('mahasiswa/registrasi_krs.php');
}

// Hapus Mata Kuliah dari KRS sendiri (hanya jika belum dinilai)
if (isset($_GET['hapus_krs']) && $reg) {
    $idKrs = (int)$_GET['hapus_krs'];
    $noReg = (int)$reg['noReg'];
    $stmtDel = $koneksi->prepare("DELETE FROM Krskhs WHERE idKrs = ? AND noReg = ? AND nilai IS NULL");
    $stmtDel->bind_param("ii", $idKrs, $noReg);
    $stmtDel->execute();
    if ($stmtDel->affected_rows > 0) {
        set_flash('success', "Mata kuliah berhasil dihapus dari KRS.");
    } else {
        set_flash('warning', "Mata kuliah tidak dapat dihapus (sudah dinilai atau bukan milik Anda).");
    }
    redirect('mahasiswa/registrasi_krs.php');
}

$jadwalTersedia = $koneksi->query("SELECT * FROM view_jadwal ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), waktu ASC");

$krsDiambil = null;
if ($reg) {
    $noReg = (int)$reg['noReg'];
    $stmtKrs = $koneksi->prepare("SELECT k.idKrs, k.nilai, v.*
                                  FROM Krskhs k
                                  INNER JOIN view_jadwal v ON k.jadwalId = v.jadwalId
                                  WHERE k.noReg = ?
                                  ORDER BY v.kodeMk ASC");
    $stmtKrs->bind_param("i", $noReg);
    $stmtKrs->execute();
    $krsDiambil = $stmtKrs->get_result();
}

$pageTitle = "Registrasi KRS Mahasiswa - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Registrasi &amp; Pengisian KRS (NIM: <?= e($nim) ?>)</h5>

            <?php if (!$reg): ?>
                <div class="alert alert-warning">
                    Anda belum terdaftar pada registrasi semester aktif. Klik tombol di bawah untuk melakukan registrasi semester:
                </div>
                <form method="POST" action="<?= url('mahasiswa/registrasi_krs.php') ?>">
                    <input type="hidden" name="aksi" value="buat_registrasi">
                    <button type="submit" class="btn btn-primary fw-semibold">+ Buat Registrasi Semester Sekarang</button>
                </form>
            <?php else: ?>
                <div class="row mb-3 bg-light p-3 rounded border mx-0 small">
                    <div class="col-md-4"><strong>NIM:</strong> <?= e($nim) ?></div>
                    <div class="col-md-4"><strong>Nama:</strong> <?= e($_SESSION['nama']) ?></div>
                    <div class="col-md-4"><strong>No. Registrasi:</strong> #<?= (int)$reg['noReg'] ?> (<?= format_tanggal($reg['tanggal']) ?>)</div>
                </div>

                <form method="POST" action="<?= url('mahasiswa/registrasi_krs.php') ?>" class="row g-2 align-items-end mb-4">
                    <input type="hidden" name="aksi" value="tambah_krs">
                    <div class="col-md-9">
                        <label class="form-label fw-semibold small">Pilih Kelas Jadwal Perkuliahan (&lt;select&gt;)</label>
                        <select name="jadwalId" class="form-select" required>
                            <option value="">-- Pilih Jadwal Mata Kuliah --</option>
                            <?php while ($j = $jadwalTersedia->fetch_assoc()): ?>
                                <option value="<?= (int)$j['jadwalId'] ?>">
                                    <?= e("{$j['kodeMk']} - {$j['namaMk']} ({$j['sks']} SKS) | Grup {$j['grup']} | {$j['hari']} {$j['waktu']} | {$j['namaDosen']} ({$j['ruang']})") ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">+ Ambil Kelas</button>
                        <a href="<?= url('laporan/cetak_krs.php') ?>" target="_blank" class="btn btn-outline-dark" title="Cetak PDF KRS">
                            <i class="bi bi-printer"></i>
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>#</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Grup</th>
                                <th>Hari &amp; Waktu</th>
                                <th>Ruang</th>
                                <th>Dosen Pengampu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $totalSks = 0;
                            while ($row = $krsDiambil->fetch_assoc()):
                                $totalSks += (int)$row['sks'];
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($row['kodeMk']) ?></td>
                                <td><?= e($row['namaMk']) ?></td>
                                <td class="text-center"><?= (int)$row['sks'] ?></td>
                                <td class="text-center"><?= e($row['grup']) ?></td>
                                <td class="text-center"><?= e($row['hari'] . ', ' . $row['waktu']) ?></td>
                                <td><?= e($row['ruang']) ?></td>
                                <td><?= e($row['namaDosen']) ?></td>
                                <td class="text-center">
                                    <?php if ($row['nilai'] === null): ?>
                                        <a href="<?= url('mahasiswa/registrasi_krs.php?hapus_krs=' . (int)$row['idKrs']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Batalkan pengambilan mata kuliah ini?')">Hapus</a>
                                    <?php else: ?>
                                        <span class="badge bg-success">Sudah Dinilai (<?= e($row['nilai']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="3" class="text-end">Total SKS Diambil:</td>
                                <td class="text-center"><?= $totalSks ?> SKS</td>
                                <td colspan="5"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
