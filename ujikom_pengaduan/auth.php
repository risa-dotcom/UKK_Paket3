<?php
session_start();
include 'koneksi.php';

$user = mysqli_real_escape_string($conn, $_POST['user']);
$pass = $_POST['pass'];

// 1. CEK ADMIN (Teks Biasa)
$queryAdmin = mysqli_query($conn, "SELECT * FROM Admin WHERE username='$user' AND password='$pass'");
$dataAdmin  = mysqli_fetch_assoc($queryAdmin);

if ($dataAdmin) {
    $_SESSION['role'] = 'admin';
    $_SESSION['user'] = $dataAdmin['username'];
    header("Location: admin_dashboard.php");
    exit();
}

// 2. CEK SISWA (Tetap pakai password_verify karena biasanya register siswa sudah otomatis hash)
$querySiswa = mysqli_query($conn, "SELECT * FROM Siswa WHERE nis='$user'");
$dataSiswa  = mysqli_fetch_assoc($querySiswa);

if ($dataSiswa) {
    if (password_verify($pass, $dataSiswa['password'])) {
        $_SESSION['role'] = 'siswa';
        $_SESSION['nis']  = $dataSiswa['nis'];
        $_SESSION['nama'] = $dataSiswa['nama'];
        header("Location: siswa_dashboard.php");
        exit();
    }
}

// JIKA SEMUA GAGAL
echo "<script>alert('NIS atau Password Salah!'); window.location='index.php';</script>";
?>