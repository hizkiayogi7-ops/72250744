<?php
// dosen/index.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['dosen']);

$jmlMk     = $koneksi->query("SELECT COUNT(*) AS c FROM Matakuliah")->fetch_assoc()['c'];
$jmlDosen  = $koneksi->query("SELECT COUNT(*) AS c FROM Dosen")->fetch_assoc()['c'];
$jmlJadwal = $koneksi->query("SELECT COUNT(*) AS c FROM Jadwal")->fetch_assoc()['c'];
$jmlKrs    = $koneksi->query("SELECT COUNT(*) AS c FROM Krskhs")->fetch_assoc()['c'];

$pageTitle = "Dashboard Dosen - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard Dosen</h5>
            <p class="text-muted">Selamat datang, <strong><?= e($_SESSION['nama']) ?></strong> (NIK: <?= e($_SESSION['nik']) ?>). Silakan pilih modul akademik di bawah ini:</p>

            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total Matakuliah</div>
                            <h3 class="fw-bold text-primary my-2"><?= (int)$jmlMk ?></h3>
                            <a href="<?= url('dosen/matakuliah.php') ?>" class="btn btn-sm btn-outline-primary">Kelola Matakuliah</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total Dosen</div>
                            <h3 class="fw-bold text-success my-2"><?= (int)$jmlDosen ?></h3>
                            <a href="<?= url('dosen/data_dosen.php') ?>" class="btn btn-sm btn-outline-success">Kelola Data Dosen</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total Jadwal Kuliah</div>
                            <h3 class="fw-bold text-dark my-2"><?= (int)$jmlJadwal ?></h3>
                            <a href="<?= url('dosen/jadwal.php') ?>" class="btn btn-sm btn-outline-dark">Kelola Jadwal</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Peserta KRS / Nilai</div>
                            <h3 class="fw-bold text-warning my-2"><?= (int)$jmlKrs ?></h3>
                            <a href="<?= url('dosen/nilai_krs.php') ?>" class="btn btn-sm btn-outline-warning text-dark">Input Nilai KHS</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
