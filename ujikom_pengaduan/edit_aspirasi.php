<?php session_start(); include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM Input_Aspirasi WHERE id_pelaporan='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Aspirasi</title>
    <style>
        body { background: #F3F0FF; font-family: 'Poppins', sans-serif; }
        .card-edit { border-radius: 20px; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="d-flex align-items-center" style="height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-edit p-4">
                <h5 class="fw-bold mb-4" style="color: #5E548E;">Koreksi Laporan</h5>
                <form action="proses_crud.php?aksi=update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_pelaporan" value="<?= $id ?>">
                    <div class="mb-3">
                        <label class="small">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control border-0 bg-light" value="<?= $data['lokasi'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="small">Keterangan</label>
                        <textarea name="ket" class="form-control border-0 bg-light" rows="3" required><?= $data['ket'] ?></textarea>
                    </div>
                    <div class="mb-4 text-center">
                        <img src="img/<?= $data['foto'] ?>" width="100" class="rounded mb-2">
                        <input type="file" name="foto" class="form-control form-control-sm">
                        <small class="text-muted text-start d-block">Kosongkan jika tidak ingin ganti foto</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Perubahan</button>
                        <a href="siswa_dashboard.php" class="btn btn-light w-100 rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>