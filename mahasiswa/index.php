<?php
// mahasiswa/index.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['mahasiswa']);

$nim = $_SESSION['nim'];
$stmt = $koneksi->prepare("SELECT * FROM Registrasi WHERE nim = ? ORDER BY noReg DESC LIMIT 1");
$stmt->bind_param("s", $nim);
$stmt->execute();
$regAktif = $stmt->get_result()->fetch_assoc();

$pageTitle = "Dashboard Mahasiswa - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard Mahasiswa</h5>
            <p>Selamat datang, <strong><?= e($_SESSION['nama']) ?></strong> (NIM: <strong><?= e($nim) ?></strong>).</p>

            <?php if ($regAktif): ?>
                <div class="alert alert-info py-2 small">
                    Status Registrasi Aktif: <strong>No. Registrasi #<?= (int)$regAktif['noReg'] ?></strong>
                    (Tanggal: <?= format_tanggal($regAktif['tanggal']) ?>)
                </div>
            <?php else: ?>
                <div class="alert alert-warning py-2 small">
                    Anda belum memiliki data registrasi semester aktif. Anda dapat membuat registrasi mandiri pada menu <strong>Registrasi KRS (Sendiri)</strong>.
                </div>
            <?php endif; ?>

            <div class="d-flex gap-2 flex-wrap mt-3">
                <a href="<?= url('mahasiswa/registrasi_krs.php') ?>" class="btn btn-primary fw-semibold">
                    Registrasi &amp; Isi KRS (Sendiri)
                </a>
                <a href="<?= url('mahasiswa/lihat_krs.php') ?>" class="btn btn-outline-dark fw-semibold">
                    Lihat KRS &amp; KHS
                </a>
                <a href="<?= url('laporan/cetak_krs.php') ?>" target="_blank" class="btn btn-outline-success fw-semibold">
                    <i class="bi bi-printer me-1"></i> Cetak PDF KRS
                </a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
