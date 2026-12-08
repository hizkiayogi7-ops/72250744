<?php
// laporan/cetak_mahasiswa.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['biro']);

$res = $koneksi->query("SELECT * FROM Mahasiswa ORDER BY nim ASC");
$total = $res->num_rows;

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('LAPORAN DATA MASTER MAHASISWA');
$html .= '<table class="data"><thead><tr>
            <th width="8%">No</th><th width="18%">NIM</th><th>Nama Mahasiswa</th><th width="25%">Kota Asal</th>
          </tr></thead><tbody>';
$no = 1;
while ($r = $res->fetch_assoc()) {
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td class="center">' . e($r['nim']) . '</td>
        <td>' . e($r['nama']) . '</td>
        <td>' . e($r['kota']) . '</td>
    </tr>';
}
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total Mahasiswa: {$total} Mahasiswa");
$html .= '</body></html>';

stream_pdf($html, 'Laporan_Data_Mahasiswa.pdf');
