<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM Input_Aspirasi i 
                               JOIN Aspirasi a ON i.id_pelaporan = a.id_pelaporan
                               JOIN Siswa s ON i.nis = s.nis 
                               WHERE a.id_aspirasi = '$id'");
$data = mysqli_fetch_assoc($query);

$show_success = false;
if(isset($_POST['update'])){
    $status = $_POST['status'];
    $tanggapan = mysqli_real_escape_string($conn, $_POST['tanggapan']);
    mysqli_query($conn, "UPDATE Aspirasi SET status='$status', tanggapan='$tanggapan' WHERE id_aspirasi='$id'");
    $show_success = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Aspirasi | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f1f5f9; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .main-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 900px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .img-container {
            width: 100%;
            height: 350px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .img-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain; /* Gambar tidak akan terpotong & tidak pecah */
        }

        .content-padding {
            padding: 40px;
        }

        .report-header {
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 30px;
            padding-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .badge-status {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .form-control-custom {
            border: 2px solid #f1f5f9;
            border-radius: 15px;
            padding: 12px 18px;
            font-weight: 600;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .btn-save {
            background: #0f172a;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: #10b981;
            transform: translateY(-2px);
        }

        .btn-back {
            color: #64748b;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .btn-back:hover { color: #0f172a; }
    </style>
</head>
<body>

<div class="container d-flex flex-column align-items-center">
    
    <div class="w-100" style="max-width: 900px;">
        <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <div class="main-card">
        <div class="img-container">
            <img src="img/<?= $data['foto'] ?>" alt="Bukti Laporan">
        </div>

        <div class="content-padding">
            <div class="report-header">
                <div>
                    <h3 class="fw-800 mb-1"><?= $data['nama'] ?></h3>
                    <p class="text-muted m-0 small">NIS: <?= $data['nis'] ?> • 📍 <?= $data['lokasi'] ?></p>
                </div>
                <span class="badge-status bg-light text-dark">
                    <?= $data['status'] ?>
                </span>
            </div>

            <div class="mb-4">
                <label class="small fw-800 text-muted mb-2 d-block">ISI LAPORAN</label>
                <div class="p-3 bg-light rounded-3" style="font-style: italic; border-left: 4px solid #10b981;">
                    "<?= $data['ket'] ?>"
                </div>
            </div>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="small fw-800 text-muted mb-2 d-block">UPDATE STATUS</label>
                        <select name="status" class="form-select form-control-custom">
                            <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $data['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-4">
                        <label class="small fw-800 text-muted mb-2 d-block">TANGGAPAN ADMIN</label>
                        <textarea name="tanggapan" class="form-control form-control-custom" rows="4" placeholder="Tulis tanggapan untuk siswa..."><?= $data['tanggapan'] ?></textarea>
                    </div>
                </div>
                <button type="submit" name="update" class="btn-save">SIMPAN PERUBAHAN</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if($show_success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Laporan telah diperbarui.',
        confirmButtonColor: '#10b981'
    }).then(() => { window.location='admin_dashboard.php'; });
</script>
<?php endif; ?>

</body>
</html>