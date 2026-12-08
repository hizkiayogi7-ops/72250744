<?php
// index.php - Gerbang utama aplikasi SIA2026
declare(strict_types=1);
require_once __DIR__ . '/config/helper.php';

if (!isset($_SESSION['role'])) {
    redirect('auth/login.php');
}

switch ($_SESSION['role']) {
    case 'dosen':
        redirect('dosen/index.php');
        break;
    case 'biro':
        redirect('akademik/index.php');
        break;
    case 'mahasiswa':
        redirect('mahasiswa/index.php');
        break;
    default:
        session_destroy();
        redirect('auth/login.php');
}
