<?php
// auth/proses_login.php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('auth/login.php');
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    set_flash('danger', 'Username dan Password wajib diisi.');
    redirect('auth/login.php');
}

// Password standar demo proyek sesuai skema murni 6 tabel
$demoPass = '123456';

// 1. Cek Aktor Biro Akademik
if (strtolower($username) === 'biro' && $password === $demoPass) {
    session_regenerate_id(true);
    $_SESSION['role']     = 'biro';
    $_SESSION['username'] = 'biro';
    $_SESSION['nama']     = 'Admin Biro Akademik';
    redirect('akademik/index.php');
}

// 2. Cek Aktor Dosen (berdasarkan NIK pada tabel Dosen)
if ($password === $demoPass) {
    $stmt = $koneksi->prepare("SELECT nik, namaDosen FROM Dosen WHERE nik = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($dosen = $res->fetch_assoc()) {
        session_regenerate_id(true);
        $_SESSION['role']     = 'dosen';
        $_SESSION['username'] = $dosen['nik'];
        $_SESSION['nik']      = $dosen['nik'];
        $_SESSION['nama']     = $dosen['namaDosen'];
        redirect('dosen/index.php');
    }
    $stmt->close();

    // 3. Cek Aktor Mahasiswa (berdasarkan NIM pada tabel Mahasiswa)
    $stmt2 = $koneksi->prepare("SELECT nim, nama FROM Mahasiswa WHERE nim = ? LIMIT 1");
    $stmt2->bind_param("s", $username);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    if ($mhs = $res2->fetch_assoc()) {
        session_regenerate_id(true);
        $_SESSION['role']     = 'mahasiswa';
        $_SESSION['username'] = $mhs['nim'];
        $_SESSION['nim']      = $mhs['nim'];
        $_SESSION['nama']     = $mhs['nama'];
        redirect('mahasiswa/index.php');
    }
    $stmt2->close();
}

set_flash('danger', 'Login gagal! Periksa kembali NIM/NIK/Username atau Password Anda.');
redirect('auth/login.php');
