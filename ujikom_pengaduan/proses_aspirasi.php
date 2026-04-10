<?php
session_start();
include 'koneksi.php'; // Pastikan nama file koneksi kamu benar

if(isset($_POST['id_kategori'])){
    $nis = $_SESSION['nis'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket = mysqli_real_escape_string($conn, $_POST['ket']);
    
    // [PROSES UPLOAD FOTO]
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    
    // Rename foto biar gak bentrok (pake timestamp)
    $fotobaru = date('dmYHis').$foto;
    $path = "img/".$fotobaru;

    // Cek apakah folder 'img' sudah ada, kalau belum buat dulu
    if (!is_dir('img')) {
        mkdir('img');
    }

    if(move_uploaded_file($tmp, $path)){
        // 1. Simpan ke tabel Input_Aspirasi
        $query_input = "INSERT INTO Input_Aspirasi (nis, id_kategori, lokasi, ket, foto, tgl_pelaporan) 
                        VALUES ('$nis', '$id_kategori', '$lokasi', '$ket', '$fotobaru', NOW())";
        
        if(mysqli_query($conn, $query_input)){
            // Ambil ID pelaporan barusan buat dimasukin ke tabel Aspirasi (Status)
            $id_pelaporan = mysqli_insert_id($conn);
            
            // 2. Simpan status awal ke tabel Aspirasi
            mysqli_query($conn, "INSERT INTO Aspirasi (id_pelaporan, status, tanggapan) 
                                 VALUES ('$id_pelaporan', 'Menunggu', '')");
            
            echo "<script>
                    alert('Aspirasi berhasil dikirim!');
                    window.location='siswa_history.php';
                  </script>";
        } else {
            echo "Gagal input data: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload gambar!";
    }
}
?>