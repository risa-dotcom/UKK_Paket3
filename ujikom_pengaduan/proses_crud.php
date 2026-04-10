<?php
include 'koneksi.php';

// LOGIKA UPDATE ASPIRASI [cite: 31, 39]
if(isset($_POST['update_aspirasi'])) {
    $id = $_POST['id_pelaporan'];
    $id_kat = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];
    
    // Ambil data lama untuk cek foto [cite: 82]
    $query_lama = mysqli_query($conn, "SELECT foto FROM Input_Aspirasi WHERE id_pelaporan = '$id'");
    $data_lama = mysqli_fetch_assoc($query_lama);
    $foto_nama = $data_lama['foto'];

    // Cek jika ada upload foto baru [cite: 80]
    if($_FILES['foto']['name'] != "") {
        $filename = time() . '_' . $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        
        // Hapus foto lama agar folder tidak penuh
        if(file_exists("img/".$foto_nama)) {
            unlink("img/".$foto_nama);
        }
        
        move_uploaded_file($tmp_name, 'img/' . $filename);
        $foto_nama = $filename;
    }

    // Update tabel input_aspirasi [cite: 61]
    $update = mysqli_query($conn, "UPDATE Input_Aspirasi SET 
                id_kategori = '$id_kat', 
                lokasi = '$lokasi', 
                ket = '$ket', 
                foto = '$foto_nama' 
                WHERE id_pelaporan = '$id'");

    if($update) {
        echo "<script>alert('Laporan berhasil diperbarui!'); window.location='siswa_history.php';</script>";
    }
}

// LOGIKA HAPUS ASPIRASI [cite: 31, 89]
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];

    // Cek status dulu, hanya boleh hapus jika 'Menunggu' [cite: 74]
    $cek = mysqli_query($conn, "SELECT status FROM Aspirasi WHERE id_pelaporan = '$id'");
    $s = mysqli_fetch_assoc($cek);

    if($s['status'] == 'Menunggu') {
        // Hapus Foto
        $foto_query = mysqli_query($conn, "SELECT foto FROM Input_Aspirasi WHERE id_pelaporan = '$id'");
        $f = mysqli_fetch_assoc($foto_query);
        if(file_exists("img/".$f['foto'])) { unlink("img/".$f['foto']); }

        // Hapus Data (Hapus di tabel Aspirasi dulu baru Input_Aspirasi karena Relasi) [cite: 60]
        mysqli_query($conn, "DELETE FROM Aspirasi WHERE id_pelaporan = '$id'");
        mysqli_query($conn, "DELETE FROM Input_Aspirasi WHERE id_pelaporan = '$id'");

        echo "<script>alert('Laporan berhasil dihapus!'); window.location='siswa_history.php';</script>";
    } else {
        echo "<script>alert('Gagal! Laporan sudah dalam proses.'); window.location='siswa_history.php';</script>";
    }
}
?>