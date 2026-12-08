<?php
// includes/navbar.php
$role = $_SESSION['role'] ?? '';
$namaUser = $_SESSION['nama'] ?? ($_SESSION['username'] ?? 'Tamu');
$uri = $_SERVER['REQUEST_URI'] ?? '';

$userBadge = match ($role) {
    'biro'      => "Biro Akademik (Admin)",
    'dosen'     => "Dosen ($namaUser)",
    'mahasiswa' => "Mahasiswa ($namaUser)",
    default     => $namaUser
};
?>
<header class="mb-4 shadow-sm">
    <!-- Bagian Atas: Kop Kampus Biru Tua + Logo UKDW -->
    <div class="campus-banner py-3">
        <div class="container-fluid px-4 d-flex align-items-center gap-3">
            <img src="<?= url('assets/img/logo_ukdw.png') ?>" alt="Logo UKDW"
                 style="height: 54px; width: auto; background: #ffffff; padding: 3px; border-radius: 6px;">
            <div>
                <div class="fw-bold text-white" style="font-size: 1.05rem; letter-spacing: 0.3px;">
                    SISTEM INFORMASI AKADEMIK - PRODI SISTEM INFORMASI
                </div>
                <div class="text-white-50" style="font-size: 0.85rem;">
                    FAKULTAS TEKNOLOGI INFORMASI - UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Baris Menu Sejajar Rata dengan Info User di Kanan -->
    <div class="bg-white border-bottom">
        <div class="container-fluid px-4 d-flex flex-wrap justify-content-between align-items-center py-2 nav-wireframe">
            <div class="d-flex flex-wrap gap-2">
                <?php if ($role === 'dosen'): ?>
                    <a class="nav-link px-1 <?= str_ends_with($uri, '/dosen/index.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/index.php') ?>">[ Dashboard ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/matakuliah.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/matakuliah.php') ?>">[ Data Matakuliah ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/data_dosen.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/data_dosen.php') ?>">[ Data Dosen ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/jadwal.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/jadwal.php') ?>">[ Jadwal ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/nilai_krs.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/nilai_krs.php') ?>">[ Nilai KRS/KHS ]</a>

                <?php elseif ($role === 'biro'): ?>
                    <a class="nav-link px-1 <?= str_ends_with($uri, '/akademik/index.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('akademik/index.php') ?>">[ Dashboard ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/akademik/mahasiswa.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('akademik/mahasiswa.php') ?>">[ Data Mahasiswa ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/data_dosen.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/data_dosen.php') ?>">[ Data Dosen ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/dosen/jadwal.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('dosen/jadwal.php') ?>">[ Jadwal ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/akademik/registrasi.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('akademik/registrasi.php') ?>">[ Registrasi ]</a>

                <?php elseif ($role === 'mahasiswa'): ?>
                    <a class="nav-link px-1 <?= str_ends_with($uri, '/mahasiswa/index.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('mahasiswa/index.php') ?>">[ Dashboard ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/mahasiswa/registrasi_krs.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('mahasiswa/registrasi_krs.php') ?>">[ Registrasi KRS ]</a>
                    <a class="nav-link px-1 <?= str_contains($uri, '/mahasiswa/lihat_krs.php') ? 'active fw-bold text-decoration-underline' : '' ?>"
                       href="<?= url('mahasiswa/lihat_krs.php') ?>">[ Lihat KRS / KHS ]</a>
                <?php endif; ?>

                <a class="nav-link px-1 text-danger fw-semibold"
                   href="<?= url('auth/logout.php') ?>"
                   onclick="return confirm('Keluar dari Sistem Informasi Akademik?')">[ logout ]</a>
            </div>

            <div class="small fw-semibold text-dark">
                User: <?= e($userBadge) ?>
            </div>
        </div>
    </div>
</header>