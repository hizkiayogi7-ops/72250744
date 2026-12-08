<?php
// mahasiswa/lihat_krs.php - Tampilan KRS & KHS Milik Sendiri (Read-Only + IP Sementara)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
cek_role(['mahasiswa']);

$nim = $_SESSION['nim'];
$stmtReg = $koneksi->prepare("SELECT * FROM Registrasi WHERE nim = ? ORDER BY noReg DESC LIMIT 1");
$stmtReg->bind_param("s", $nim);
$stmtReg->execute();
$reg = $stmtReg->get_result()->fetch_assoc();

$rows = [];
if ($reg) {
    $noReg = (int)$reg['noReg'];
    $stmt = $koneksi->prepare("SELECT k.idKrs, k.nilai, v.*
                               FROM Krskhs k
                               INNER JOIN view_jadwal v ON k.jadwalId = v.jadwalId
                               WHERE k.noReg = ?
                               ORDER BY v.kodeMk ASC");
    $stmt->bind_param("i", $noReg);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = "Lihat KRS & KHS - SIA UKDW";
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container-fluid px-4">
    <div class="card card-wireframe shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">Kartu Rencana Studi (KRS) &amp; Kartu Hasil Studi (KHS)</h5>
                <div class="d-flex gap-2">
                    <a href="<?= url('laporan/cetak_krs.php') ?>" target="_blank" class="btn btn-sm btn-outline-primary fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF KRS
                    </a>
                    <a href="<?= url('laporan/cetak_khs.php') ?>" target="_blank" class="btn btn-sm btn-outline-dark fw-semibold">
                        <i class="bi bi-printer me-1"></i> Cetak PDF KHS
                    </a>
                </div>
            </div>

            <div class="row mb-3 bg-light p-3 rounded border mx-0 small">
                <div class="col-md-4"><strong>NIM:</strong> <?= e($nim) ?></div>
                <div class="col-md-4"><strong>Nama Mahasiswa:</strong> <?= e($_SESSION['nama']) ?></div>
                <div class="col-md-4"><strong>No. Registrasi:</strong> <?= $reg ? '#' . (int)$reg['noReg'] . ' (' . format_tanggal($reg['tanggal']) . ')' : '-' ?></div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Grup</th>
                            <th>Jadwal &amp; Ruang</th>
                            <th>Dosen Pengampu</th>
                            <th>Nilai</th>
                            <th>Bobot</th>
                            <th>Mutu (SKS &times; Bobot)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $totalSks = 0;
                        $sksDinilai = 0;
                        $totalMutu = 0.0;
                        foreach ($rows as $r):
                            $sks = (int)$r['sks'];
                            $totalSks += $sks;
                            $adaNilai = ($r['nilai'] !== null && $r['nilai'] !== '');
                            $bobot = $adaNilai ? nilai_ke_bobot($r['nilai']) : 0.0;
                            $mutu  = $adaNilai ? ($sks * $bobot) : 0.0;
                            if ($adaNilai) {
                                $sksDinilai += $sks;
                                $totalMutu  += $mutu;
                            }
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center fw-semibold"><?= e($r['kodeMk']) ?></td>
                            <td><?= e($r['namaMk']) ?></td>
                            <td class="text-center"><?= $sks ?></td>
                            <td class="text-center"><?= e($r['grup']) ?></td>
                            <td class="text-center"><?= e($r['hari'] . ' ' . $r['waktu'] . ' (' . $r['ruang'] . ')') ?></td>
                            <td><?= e($r['namaDosen']) ?></td>
                            <td class="text-center fw-bold"><?= $adaNilai ? e($r['nilai']) : '<span class="text-muted">Belum</span>' ?></td>
                            <td class="text-center"><?= $adaNilai ? number_format($bobot, 2) : '-' ?></td>
                            <td class="text-center"><?= $adaNilai ? number_format($mutu, 2) : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php $ips = ($sksDinilai > 0) ? ($totalMutu / $sksDinilai) : 0.0; ?>
                        <tr class="table-light fw-bold">
                            <td colspan="3" class="text-end">Total SKS Diambil:</td>
                            <td class="text-center"><?= $totalSks ?></td>
                            <td colspan="5" class="text-end">Indeks Prestasi Semester (IPS):</td>
                            <td class="text-center text-primary"><?= number_format($ips, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
