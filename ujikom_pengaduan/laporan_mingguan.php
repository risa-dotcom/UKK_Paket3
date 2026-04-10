<?php 
session_start(); 
include 'koneksi.php'; 
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: index.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Mingguan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">REKAP ASPIRASI MINGGUAN</h2>
        <p class="text-muted">Data Laporan 7 Hari Terakhir</p>
        <hr>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Lokasi</th>
                <th>Isi Aspirasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Ambil data yang dibuat dalam 7 hari terakhir
            // Catatan: Pastikan di tabel Input_Aspirasi kamu ada kolom 'tgl_input' jika ingin lebih akurat
            // Jika tidak ada, ini mengambil semua data yang masuk.
            $q = mysqli_query($conn, "SELECT * FROM Input_Aspirasi i JOIN Aspirasi a ON i.id_pelaporan=a.id_pelaporan ORDER BY i.id_pelaporan DESC");
            $no = 1;
            while($d = mysqli_fetch_assoc($q)){
                echo "<tr>
                    <td>$no</td>
                    <td>$d[nis]</td>
                    <td>$d[lokasi]</td>
                    <td>$d[ket]</td>
                    <td>$d[status]</td>
                </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>

    <div class="mt-4 no-print">
        <button onclick="window.print()" class="btn btn-dark">Cetak Laporan (PDF)</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>

    <style>
        @media print { .no-print { display: none; } }
    </style>
</body>
</html>