<?php
// laporan/cetak_jadwal.php - Output PDF Jadwal Perkuliahan (Sesuai Wireframe Hal 26)
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
require_once __DIR__ . '/pdf_engine.php';
cek_role(['dosen', 'biro']);

$res = $koneksi->query("SELECT * FROM view_jadwal ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), waktu ASC");
$total = $res->num_rows;

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
$html .= render_kop_ukdw('LAPORAN JADWAL PERKULIAHAN');
$html .= '<table class="data"><thead><tr>
            <th>No</th><th>Hari</th><th>Waktu</th><th>Kode</th><th>Nama Mata Kuliah</th>
            <th>SKS</th><th>Grup</th><th>NIK</th><th>Nama Dosen</th><th>Ruang</th>
          </tr></thead><tbody>';

$no = 1;
while ($r = $res->fetch_assoc()) {
    $html .= '<tr>
        <td class="center">' . $no++ . '</td>
        <td>' . e($r['hari']) . '</td>
        <td class="center">' . e($r['waktu']) . '</td>
        <td class="center">' . e($r['kodeMk']) . '</td>
        <td>' . e($r['namaMk']) . '</td>
        <td class="center">' . (int)$r['sks'] . '</td>
        <td class="center">' . e($r['grup']) . '</td>
        <td class="center">' . e($r['nik']) . '</td>
        <td>' . e($r['namaDosen']) . '</td>
        <td>' . e($r['ruang']) . '</td>
    </tr>';
}
$html .= '</tbody></table>';
$html .= render_footer_pengesahan("Total Jadwal: {$total} Kelas");
$html .= '</body></html>';

stream_pdf($html, 'Laporan_Jadwal_Perkuliahan.pdf', 'landscape');
