<?php
$conn = mysqli_connect("localhost", "root", "", "pengaduan_sekolah");

// Tambahkan ini buat ngetes koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>