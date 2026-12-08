<?php
// akademik/index.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['biro']);

$jmlMhs = $koneksi->query("SELECT COUNT(*) AS c FROM Mahasiswa")->fetch_assoc()['c'];
$jmlReg = $koneksi->query("SELECT COUNT(*) AS c FROM Registrasi")->fetch_assoc()['c'];

$pageTitle = "Dashboard Biro Akademik - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard Biro Akademik</h5>
            <p class="text-muted">Selamat datang, <strong><?= e($_SESSION['nama']) ?></strong>. Kelola data master Mahasiswa, Registrasi Semester, dan Cetak Presensi:</p>

            <div class="row g-3 mt-2">
                <div class="col-md-4">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total Mahasiswa Terdaftar</div>
                            <h3 class="fw-bold text-primary my-2"><?= (int)$jmlMhs ?></h3>
                            <a href="<?= url('akademik/mahasiswa.php') ?>" class="btn btn-sm btn-outline-primary">Kelola Data Mahasiswa</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Total Registrasi Semester</div>
                            <h3 class="fw-bold text-success my-2"><?= (int)$jmlReg ?></h3>
                            <a href="<?= url('akademik/registrasi.php') ?>" class="btn btn-sm btn-outline-success">Kelola Registrasi</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border h-100">
                        <div class="card-body">
                            <div class="text-muted small">Dokumen Presensi Kelas</div>
                            <h3 class="fw-bold text-dark my-2">PDF</h3>
                            <a href="<?= url('laporan/cetak_presensi.php') ?>" target="_blank" class="btn btn-sm btn-outline-dark">Cetak PDF Presensi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
