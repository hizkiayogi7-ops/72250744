<?php
// dosen/nilai_krs.php - Akses & Input/Update Nilai KRS/KHS Mahasiswa
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['dosen']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idKrs'])) {
    $idKrs = (int)$_POST['idKrs'];
    $nilai = trim($_POST['nilai'] ?? '');
    $nilaiVal = ($nilai === '') ? null : $nilai;

    $stmt = $koneksi->prepare("UPDATE Krskhs SET nilai = ? WHERE idKrs = ?");
    $stmt->bind_param("si", $nilaiVal, $idKrs);
    $stmt->execute();
    set_flash('success', "Nilai mahasiswa berhasil diperbarui.");
    redirect('dosen/nilai_krs.php');
}

$sql = "SELECT k.idKrs, k.noReg, r.nim, mhs.nama AS namaMhs, j.kodeMk, mk.namaMk, mk.sks, j.grup, d.namaDosen, k.nilai
        FROM Krskhs k
        INNER JOIN Registrasi r ON k.noReg = r.noReg
        INNER JOIN Mahasiswa mhs ON r.nim = mhs.nim
        INNER JOIN Jadwal j ON k.jadwalId = j.jadwalId
        INNER JOIN Matakuliah mk ON j.kodeMk = mk.kodeMk
        INNER JOIN Dosen d ON j.nik = d.nik
        ORDER BY r.nim ASC, j.kodeMk ASC";
$listKrs = $koneksi->query($sql);

$pageTitle = "Akses & Input Nilai KRS/KHS - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <?= flash_message() ?>
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">Dashboard / Akses KRS &amp; Input Nilai KHS</h5>
            <div class="d-flex justify-content-end mb-3">
                <a href="<?= url('laporan/cetak_khs.php') ?>" target="_blank" class="btn btn-outline-dark fw-semibold">
                    <i class="bi bi-printer me-1"></i> Cetak PDF Daftar Nilai (KHS)
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle datatable-sia">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>No Reg</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th>Grup</th>
                            <th>Dosen</th>
                            <th width="18%">Input Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($r = $listKrs->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= (int)$r['noReg'] ?></td>
                            <td class="text-center"><?= e($r['nim']) ?></td>
                            <td><?= e($r['namaMhs']) ?></td>
                            <td class="text-center"><?= e($r['kodeMk']) ?></td>
                            <td><?= e($r['namaMk']) ?></td>
                            <td class="text-center"><?= e($r['grup']) ?></td>
                            <td><?= e($r['namaDosen']) ?></td>
                            <td>
                                <form method="POST" action="<?= url('dosen/nilai_krs.php') ?>" class="d-flex gap-1">
                                    <input type="hidden" name="idKrs" value="<?= (int)$r['idKrs'] ?>">
                                    <select name="nilai" class="form-select form-select-sm">
                                        <option value="">-- Belum --</option>
                                        <?php foreach (['A','A-','B+','B','B-','C+','C','D','E'] as $gr): ?>
                                            <option value="<?= $gr ?>" <?= ($r['nilai'] === $gr) ? 'selected' : '' ?>><?= $gr ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
