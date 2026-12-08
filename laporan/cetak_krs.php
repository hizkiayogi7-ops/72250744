<?php
// laporan/cetak_krs.php - Output PDF KRS Mahasiswa
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['mahasiswa', 'biro', 'dosen']);

$nim = ($_SESSION['role'] === 'mahasiswa') ? $_SESSION['nim'] : ($_GET['nim'] ?? '');
$stmtMhs = $koneksi->prepare("SELECT * FROM Mahasiswa WHERE nim = ?");
$stmtMhs->bind_param("s", $nim);
$stmtMhs->execute();
$mhs = $stmtMhs->get_result()->fetch_assoc();

$stmtReg = $koneksi->prepare("SELECT * FROM Registrasi WHERE nim = ? ORDER BY noReg DESC LIMIT 1");
$stmtReg->bind_param("s", $nim);
$stmtReg->execute();
$reg = $stmtReg->get_result()->fetch_assoc();

$rows = [];
if ($reg) {
    $noReg = (int)$reg['noReg'];
    $stmt = $koneksi->prepare("SELECT v.* FROM Krskhs k INNER JOIN view_jadwal v ON k.jadwalId = v.jadwalId WHERE k.noReg = ? ORDER BY v.kodeMk ASC");
    $stmt->bind_param("i", $noReg);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('KARTU RENCANA STUDI (KRS)');
$html .= '<table class="meta-box">
    <tr><td width="18%"><strong>NIM</strong></td><td width="32%">: ' . e($mhs['nim'] ?? $nim) . '</td>
        <td width="20%"><strong>No. Registrasi</strong></td><td>: ' . ($reg ? '#' . (int)$reg['noReg'] : '-') . '</td></tr>
    <tr><td><strong>Nama Mahasiswa</strong></td><td>: ' . e($mhs['nama'] ?? '-') . '</td>
        <td><strong>Tanggal Reg</strong></td><td>: ' . format_tanggal($reg['tanggal'] ?? null) . '</td></tr>
</table>';

$html .= '<table class="data"><thead><tr>
            <th>No</th><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th>
            <th>Grup</th><th>Hari &amp; Waktu</th><th>Ruang</th><th>Dosen Pengampu</th>
          </tr></thead><tbody>';
$no = 1;
$totalSks = 0;
foreach ($rows as $r) {
    $totalSks += (int)$r['sks'];
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td class="center">' . e($r['kodeMk']) . '</td>
        <td>' . e($r['namaMk']) . '</td>
        <td class="center">' . (int)$r['sks'] . '</td>
        <td class="center">' . e($r['grup']) . '</td>
        <td class="center">' . e($r['hari'] . ' ' . $r['waktu']) . '</td>
        <td>' . e($r['ruang']) . '</td>
        <td>' . e($r['namaDosen']) . '</td>
    </tr>';
}
$html .= '<tr><td colspan="3" class="right"><strong>Total SKS Diambil</strong></td>
          <td class="center"><strong>' . $totalSks . '</strong></td><td colspan="4"></td></tr>';
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total SKS Rencana Studi: {$totalSks} SKS", "Dosen Wali Akademik");
$html .= '</body></html>';

stream_pdf($html, "KRS_{$nim}.pdf");
