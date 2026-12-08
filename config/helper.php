<?php
// config/helper.php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi otomatis base URL folder proyek (misal: /sia2026)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = '';
foreach (['/auth/', '/dosen/', '/akademik/', '/mahasiswa/', '/laporan/'] as $sub) {
    $pos = strpos($scriptName, $sub);
    if ($pos !== false) {
        $basePath = substr($scriptName, 0, $pos);
        break;
    }
}
if ($basePath === '' && $scriptName !== '') {
    $dir = rtrim(dirname($scriptName), '/');
    $basePath = ($dir === '/' || $dir === '.') ? '' : $dir;
}
define('BASE_URL', $basePath);

function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): never {
    header("Location: " . url($path));
    exit();
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function cek_login(): void {
    if (!isset($_SESSION['role']) || !isset($_SESSION['username'])) {
        set_flash('warning', 'Anda harus login terlebih dahulu untuk mengakses fitur sistem.');
        redirect('auth/login.php');
    }
}

function cek_role(array $allowedRoles): void {
    cek_login();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        set_flash('danger', 'Akses ditolak! Anda tidak memiliki hak akses ke halaman tersebut.');
        redirect('index.php');
    }
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_message(): string {
    if (!isset($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $type = e($f['type']);
    $msg  = e($f['message']);
    return "<div class='alert alert-{$type} alert-dismissible fade show py-2 small' role='alert'>
                {$msg}
                <button type='button' class='btn-close py-2' data-bs-dismiss='alert'></button>
            </div>";
}

function format_tanggal(?string $date): string {
    if (!$date) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $ts = strtotime($date);
    if (!$ts) return e($date);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function nilai_ke_bobot(?string $nilai): float {
    return match (strtoupper(trim((string)$nilai))) {
        'A'  => 4.0,
        'A-' => 3.7,
        'B+' => 3.3,
        'B'  => 3.0,
        'B-' => 2.7,
        'C+' => 2.3,
        'C'  => 2.0,
        'D'  => 1.0,
        'E'  => 0.0,
        default => 0.0,
    };
}
