<?php
// laporan/cetak_dosen.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['dosen', 'biro']);

$res = $koneksi->query("SELECT * FROM Dosen ORDER BY nik ASC");
$total = $res->num_rows;

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('LAPORAN DAFTAR DOSEN PENGAMPU');
$html .= '<table class="data"><thead><tr>
            <th width="8%">No</th><th width="20%">NIK</th><th>Nama Lengkap &amp; Gelar</th>
          </tr></thead><tbody>';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td class="center">' . e($r['nik']) . '</td>
        <td>' . e($r['namaDosen']) . '</td>
    </tr>';
}
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total Dosen: {$total} Orang");
$html .= '</body></html>';

stream_pdf($html, 'Laporan_Daftar_Dosen.pdf');
