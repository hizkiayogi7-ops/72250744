<?php
// auth/login.php
declare(strict_types=1);
require_once __DIR__ . '/../config/helper.php';

if (isset($_SESSION['role'])) {
    redirect('index.php');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Login - SIA UKDW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card card-wireframe shadow-sm" style="max-width: 500px; width: 100%;">
        <div class="campus-banner p-3 text-center rounded-top">
            <div class="fw-bold" style="font-size: 0.9rem;">
                SISTEM INFORMASI AKADEMIK (SIA) - PROGRAM STUDI SISTEM INFORMASI
            </div>
            <div class="subtitle mt-1">
                FAKULTAS TEKNOLOGI INFORMASI - UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA
            </div>
        </div>

        <div class="card-body p-4">
            <h5 class="text-center fw-bold mb-1">Halaman Login</h5>

            <?= flash_message() ?>

            <form action="<?= url('auth/proses_login.php') ?>" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username / NIM / NIK</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                        <input type="text" class="form-control" id="username" name="username"
                               placeholder="biro / NIK Dosen / NIM Mahasiswa" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 small">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ingatSaya">
                        <label class="form-check-label text-muted" for="ingatSaya">Ingat Saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                    MASUK KE SISTEM
                </button>
            </form>

            <div class="alert alert-light border mt-4 mb-0 py-2 px-3 small text-center">
                <strong>CATATAN:</strong> Semua pengguna (Dosen, Biro Akademik, dan Mahasiswa)
                <strong>HARUS LOGIN</strong> terlebih dahulu.
            </div>
        </div>

        <div class="card-footer bg-light text-center text-muted small py-2">
            &copy; 2026 Prodi Sistem Informasi FTI UKDW
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
