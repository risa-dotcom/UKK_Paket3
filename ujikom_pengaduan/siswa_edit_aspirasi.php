<?php
session_start();
include 'koneksi.php';

// 1. KEAMANAN: Pastikan yang akses adalah siswa
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: index.php");
    exit();
}

// 2. AMBIL DATA: Ambil ID dari URL dan data lamanya
if(!isset($_GET['id'])) {
    header("Location: siswa_history.php");
    exit();
}

$id = $_GET['id'];
$nis_siswa = $_SESSION['nis'];

// Join dengan tabel Aspirasi untuk cek status (hanya boleh edit jika status Menunggu)
$query = mysqli_query($conn, "SELECT i.*, a.status FROM Input_Aspirasi i 
                             LEFT JOIN Aspirasi a ON i.id_pelaporan = a.id_pelaporan 
                             WHERE i.id_pelaporan = '$id' AND i.nis = '$nis_siswa'");
$data = mysqli_fetch_assoc($query);

// 3. PROTEKSI: Jika data tidak ada atau status sudah diproses admin
if(!$data || ($data['status'] != 'Menunggu' && !empty($data['status']))) {
    echo "<script>alert('Laporan tidak ditemukan atau sudah dalam proses!'); window.location='siswa_history.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi | Suara Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #1e293b; }
        .edit-card { background: white; border-radius: 30px; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.03); padding: 40px; margin-top: 20px; }
        .form-control, .form-select { border-radius: 15px; padding: 12px 20px; border: 1px solid #e2e8f0; background: #f8fafc; }
        .btn-update { background: var(--primary); color: white; border-radius: 15px; padding: 12px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-update:hover { background: #4f46e5; transform: translateY(-2px); }
        .preview-img { width: 100%; max-height: 250px; object-fit: cover; border-radius: 20px; margin-bottom: 15px; border: 4px solid #f1f5f9; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex align-items-center mb-4">
                <a href="siswa_history.php" class="btn btn-light rounded-circle me-3"><i class="fas fa-arrow-left"></i></a>
                <h2 class="fw-800 m-0">Edit Aspirasi ✏️</h2>
            </div>

            <div class="edit-card">
                <form action="proses_crud.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_pelaporan" value="<?= $data['id_pelaporan'] ?>">

                    <div class="mb-4">
                        <label class="form-label fw-700 small">KATEGORI</label>
                        <select name="id_kategori" class="form-select" required>
                            <?php
                            $kat = mysqli_query($conn, "SELECT * FROM Kategori");
                            while($k = mysqli_fetch_assoc($kat)) {
                                $selected = ($k['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                                echo "<option value='$k[id_kategori]' $selected>$k[ket_kategori]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-700 small">LOKASI</label>
                        <input type="text" name="lokasi" class="form-control" value="<?= $data['lokasi'] ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-700 small">DESKRIPSI KELUHAN</label>
                        <textarea name="ket" class="form-control" rows="4" required><?= $data['ket'] ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-700 small">FOTO BUKTI (Saat ini)</label>
                        <div class="text-center mb-3">
                            <img src="img/<?= $data['foto'] ?>" class="preview-img" id="imgView">
                        </div>
                        <label class="form-label fw-700 small">GANTI FOTO (Opsional)</label>
                        <input type="file" name="foto" class="form-control" onchange="previewImage(this)">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                    </div>

                    <button type="submit" name="update_aspirasi" class="btn-update w-100 shadow">
                        Simpan Perubahan
                    </button>
                    <a href="siswa_history.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted fw-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi simple untuk preview gambar yang baru dipilih
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imgView').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>