<?php
// laporan/pdf_engine.php - Konfigurasi terpusat Dompdf & Template Kop Surat Resmi UKDW
declare(strict_types=1);

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("Pustaka Dompdf belum terpasang. Jalankan perintah: <code>composer require dompdf/dompdf</code> di folder proyek.");
}
require_once $autoloadPath;

use Dompdf\Dompdf;
use Dompdf\Options;

function render_kop_ukdw(string $judulLaporan, string $subJudul = 'Semester Gasal / Tahun Akademik 2026'): string {
    // Konversi logo_ukdw.png ke Base64 agar tampil di Dompdf (lokal maupun hosting)
    $logoPath = __DIR__ . '/../assets/img/logo_ukdw.png';
    $logoKolom = '';
    $kolomKananPenyeimbang = '';

    if (file_exists($logoPath)) {
        $logoBase64 = base64_encode((string) file_get_contents($logoPath));
        $logoKolom = '<td style="width: 68px; text-align: left; vertical-align: middle;">
                        <img src="data:image/png;base64,' . $logoBase64 . '" style="width: 56px; height: auto;">
                      </td>';
        $kolomKananPenyeimbang = '<td style="width: 68px;"></td>';
    }

    return '
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #111; }
        .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop-table td { border: none; padding: 2px 4px; }
        .kop-teks { text-align: center; vertical-align: middle; }
        .kop-teks h3 { margin: 0; font-size: 13pt; letter-spacing: 0.4px; }
        .kop-teks h4 { margin: 2px 0; font-size: 10.5pt; }
        .kop-teks p  { margin: 2px 0 0 0; font-size: 8.5pt; }
        .judul { text-align: center; margin-bottom: 12px; }
        .judul h4 { margin: 0; text-decoration: underline; font-size: 11pt; }
        .judul p  { margin: 3px 0 0 0; font-size: 9pt; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border: 1px solid #333; padding: 5px 6px; font-size: 8.5pt; }
        table.data th { background-color: #e9ecef; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
        .meta-box { width: 100%; margin-bottom: 8px; font-size: 9pt; }
        .footer-grid { width: 100%; margin-top: 22px; font-size: 9pt; }
        .footer-grid td { vertical-align: top; }
    </style>
    <table class="kop-table">
        <tr>
            ' . $logoKolom . '
            <td class="kop-teks">
                <h3>UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA</h3>
                <h4>FAKULTAS TEKNOLOGI INFORMASI - PRODI SISTEM INFORMASI</h4>
                <p>Jl. dr. Wahidin Sudirohusodo No. 5-25, Yogyakarta 55224</p>
            </td>
            ' . $kolomKananPenyeimbang . '
        </tr>
    </table>
    <div class="judul">
        <h4>' . htmlspecialchars($judulLaporan) . '</h4>
        <p>' . htmlspecialchars($subJudul) . '</p>
    </div>';
}

function render_footer_pengesahan(string $infoKiri, string $jabatanKanan = 'Ketua Program Studi Sistem Informasi'): string {
    $tgl = date('d F Y');
    return '
    <table class="footer-grid">
        <tr>
            <td style="width: 60%;">
                Dicetak pada: ' . $tgl . '<br>
                ' . $infoKiri . '
            </td>
            <td style="width: 40%; text-align: center;">
                Yogyakarta, ' . $tgl . '<br>
                ' . htmlspecialchars($jabatanKanan) . '
                <br><br><br><br>
                ( .................................................... )
            </td>
        </tr>
    </table>';
}

function stream_pdf(string $html, string $filename, string $orientation = 'portrait'): never {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', $orientation);
    $dompdf->render();
    $dompdf->stream($filename, ['Attachment' => false]);
    exit();
}