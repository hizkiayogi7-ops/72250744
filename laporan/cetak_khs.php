<?php
// laporan/cetak_khs.php - Output PDF Daftar Nilai (KHS)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['mahasiswa', 'dosen', 'biro']);

$nim = ($_SESSION['role'] === 'mahasiswa') ? $_SESSION['nim'] : ($_GET['nim'] ?? '');

if ($nim !== '') {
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
        $stmt = $koneksi->prepare("SELECT k.nilai, v.* FROM Krskhs k INNER JOIN view_jadwal v ON k.jadwalId = v.jadwalId WHERE k.noReg = ? ORDER BY v.kodeMk ASC");
        $stmt->bind_param("i", $noReg);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
    $html .= render_kop_ukdw('KARTU HASIL STUDI (KHS)');
    $html .= '<table class="meta-box">
        <tr><td width="18%"><strong>NIM</strong></td><td width="32%">: ' . e($mhs['nim'] ?? $nim) . '</td>
            <td width="20%"><strong>No. Registrasi</strong></td><td>: ' . ($reg ? '#' . (int)$reg['noReg'] : '-') . '</td></tr>
        <tr><td><strong>Nama Mahasiswa</strong></td><td>: ' . e($mhs['nama'] ?? '-') . '</td>
            <td><strong>Kota Asal</strong></td><td>: ' . e($mhs['kota'] ?? '-') . '</td></tr>
    </table>';

    $html .= '<table class="data"><thead><tr>
                <th>No</th><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th>
                <th>Grup</th><th>Nilai</th><th>Bobot</th><th>Mutu</th>
              </tr></thead><tbody>';
    $no = 1; $totalSks = 0; $sksDinilai = 0; $totalMutu = 0.0;
    foreach ($rows as $r) {
        $sks = (int)$r['sks'];
        $totalSks += $sks;
        $ada = ($r['nilai'] !== null && $r['nilai'] !== '');
        $bobot = $ada ? nilai_ke_bobot($r['nilai']) : 0.0;
        $mutu  = $ada ? ($sks * $bobot) : 0.0;
        if ($ada) { $sksDinilai += $sks; $totalMutu += $mutu; }
        $html .= '<tr>
            <td class="center">' . $no++ . '</td>
            <td class="center">' . e($r['kodeMk']) . '</td>
            <td>' . e($r['namaMk']) . '</td>
            <td class="center">' . $sks . '</td>
            <td class="center">' . e($r['grup']) . '</td>
            <td class="center"><strong>' . ($ada ? e($r['nilai']) : '-') . '</strong></td>
            <td class="center">' . ($ada ? number_format($bobot, 2) : '-') . '</td>
            <td class="center">' . ($ada ? number_format($mutu, 2) : '-') . '</td>
        </tr>';
    }
    $ips = ($sksDinilai > 0) ? ($totalMutu / $sksDinilai) : 0.0;
    $html .= '<tr><td colspan="3" class="right"><strong>Total SKS</strong></td><td class="center"><strong>' . $totalSks . '</strong></td>
              <td colspan="3" class="right"><strong>Indeks Prestasi Semester (IPS)</strong></td><td class="center"><strong>' . number_format($ips, 2) . '</strong></td></tr>';
    $html .= '</tbody></table>';
    $html .= render_footer_pengesahan("Indeks Prestasi Semester (IPS): " . number_format($ips, 2));
    $html .= '</body></html>';
    stream_pdf($html, "KHS_{$nim}.pdf");
} else {
    // Rekap Daftar Nilai Keseluruhan untuk Dosen
    $res = $koneksi->query("SELECT r.nim, m.nama, v.kodeMk, v.namaMk, v.sks, v.grup, k.nilai
                            FROM Krskhs k
                            INNER JOIN Registrasi r ON k.noReg = r.noReg
                            INNER JOIN Mahasiswa m ON r.nim = m.nim
                            INNER JOIN view_jadwal v ON k.jadwalId = v.jadwalId
                            ORDER BY r.nim ASC, v.kodeMk ASC");
    $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
    $html .= render_kop_ukdw('LAPORAN REKAPITULASI DAFTAR NILAI (KHS)');
    $html .= '<table class="data"><thead><tr>
                <th>No</th><th>NIM</th><th>Nama Mahasiswa</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Grup</th><th>Nilai</th>
              </tr></thead><tbody>';
    $no = 1;
    while ($r = $res->fetch_assoc()) {
        $html .= '<tr>
            <td class="center">' . $no++ . '</td>
            <td class="center">' . e($r['nim']) . '</td>
            <td>' . e($r['nama']) . '</td>
            <td class="center">' . e($r['kodeMk']) . '</td>
            <td>' . e($r['namaMk']) . '</td>
            <td class="center">' . (int)$r['sks'] . '</td>
            <td class="center">' . e($r['grup']) . '</td>
            <td class="center"><strong>' . ($r['nilai'] ? e($r['nilai']) : '-') . '</strong></td>
        </tr>';
    }
    $html .= '</tbody></table>';
    $html .= render_footer_pengesahan("Total Entri Nilai: " . $res->num_rows . " Baris");
    $html .= '</body></html>';
    stream_pdf($html, "Rekap_Daftar_Nilai_KHS.pdf");
}
