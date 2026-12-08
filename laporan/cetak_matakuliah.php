<?php
// laporan/cetak_matakuliah.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['dosen', 'biro']);

$res = $koneksi->query("SELECT * FROM Matakuliah ORDER BY kodeMk ASC");
$total = $res->num_rows;

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('LAPORAN DAFTAR MATA KULIAH');
$html .= '<table class="data"><thead><tr>
            <th width="8%">No</th><th width="18%">Kode MK</th><th>Nama Mata Kuliah</th><th width="12%">SKS</th>
          </tr></thead><tbody>';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td class="center">' . e($r['kodeMk']) . '</td>
        <td>' . e($r['namaMk']) . '</td>
        <td class="center">' . (int)$r['sks'] . '</td>
    </tr>';
}
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total Mata Kuliah: {$total} Matakuliah");
$html .= '</body></html>';

stream_pdf($html, 'Laporan_Matakuliah.pdf');
