<?php
// laporan/cetak_presensi.php - Output PDF Daftar Presensi Mahasiswa Teregistrasi
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['biro', 'dosen']);

$res = $koneksi->query("SELECT r.noReg, r.tanggal, m.nim, m.nama, m.kota
                        FROM Registrasi r
                        INNER JOIN Mahasiswa m ON r.nim = m.nim
                        ORDER BY m.nim ASC");
$total = $res->num_rows;

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('DAFTAR PRESENSI MAHASISWA AKTIF');
$html .= '<table class="data"><thead><tr>
            <th width="6%">No</th><th width="14%">NIM</th><th>Nama Mahasiswa</th>
            <th width="12%">No Reg</th><th width="12%">P1</th><th width="12%">P2</th>
            <th width="12%">P3</th><th width="12%">P4</th>
          </tr></thead><tbody>';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td class="center">' . e($r['nim']) . '</td>
        <td>' . e($r['nama']) . '</td>
        <td class="center">#' . (int)$r['noReg'] . '</td>
        <td></td><td></td><td></td><td></td>
    </tr>';
}
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total Mahasiswa Hadir: {$total} Mahasiswa", "Kepala Biro Akademik");
$html .= '</body></html>';

stream_pdf($html, 'Laporan_Presensi_Mahasiswa.pdf');
