<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: index.php");
    exit();
}

$nis = $_SESSION['nis'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aspirasi | Suara Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --bg: #fdfdff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #eef2ff, transparent),
                        radial-gradient(circle at bottom left, #f8fafc, transparent);
            background-color: var(--bg);
            color: #1e293b;
            min-height: 100vh;
        }

        /* Nav Pill Style */
        .nav-pill-custom {
            background: rgba(226, 232, 240, 0.6);
            backdrop-filter: blur(8px);
            padding: 6px;
            border-radius: 20px;
            display: inline-flex;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .nav-pill-custom a {
            padding: 10px 22px;
            border-radius: 16px;
            text-decoration: none;
            color: #64748b;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-pill-custom a.active {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }

        /* Card Styling */
        .history-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            margin-bottom: 30px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(255, 255, 255, 0.7);
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .history-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            background: white;
        }

        /* Image Styling */
        .img-container {
            position: relative;
            padding: 15px;
        }

        .img-history {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        /* Badge Status */
        .badge-custom {
            padding: 8px 18px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-menunggu { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .status-proses { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .status-selesai { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }

        /* Admin Reply Box */
        .admin-reply {
            background: #f8fafc;
            border-radius: 20px;
            padding: 18px;
            margin-top: 15px;
            border-left: 5px solid var(--primary);
            position: relative;
        }

        .admin-reply::before {
            content: "\f3e5";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            right: 20px;
            top: 15px;
            color: #cbd5e1;
            font-size: 20px;
        }

        .btn-action {
            border-radius: 14px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 13px;
            transition: 0.3s;
        }

        @media (max-width: 768px) {
            .img-history { height: 180px; }
            .nav-pill-custom { width: 100%; justify-content: center; margin-top: 20px; }
            .history-card { border-radius: 20px; }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 px-3">
        <h3 class="fw-800 m-0"><span class="text-primary">●</span> SuaraSekolah</h3>
        <div class="nav-pill-custom shadow-sm">
            <a href="siswa_dashboard.php">Kirim Laporan</a>
            <a href="siswa_history.php" class="active">Riwayat</a>
            <a href="logout.php" class="text-danger">Logout</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="mb-4 px-2">
                <h2 class="fw-800">Laporan Kamu 📑</h2>
                <p class="text-muted">Pantau terus perkembangan aspirasi yang kamu kirimkan.</p>
            </div>

            <?php
            $query = mysqli_query($conn, "SELECT i.*, a.status, a.tanggapan FROM Input_Aspirasi i 
                                         LEFT JOIN Aspirasi a ON i.id_pelaporan = a.id_pelaporan 
                                         WHERE i.nis = '$nis' 
                                         ORDER BY i.id_pelaporan DESC");

            if (mysqli_num_rows($query) == 0) {
                echo "
                <div class='text-center py-5'>
                    <img src='https://cdn-icons-png.flaticon.com/512/7486/7486744.png' style='width: 150px; opacity: 0.5'>
                    <h5 class='mt-4 fw-700 text-muted'>Belum ada laporan yang dikirim.</h5>
                </div>";
            }

            while($data = mysqli_fetch_assoc($query)) {
                $status_class = "status-menunggu";
                $current_status = $data['status'] ?? 'Menunggu';
                
                if($current_status == 'Proses') $status_class = "status-proses";
                if($current_status == 'Selesai') $status_class = "status-selesai";
            ?>

            <div class="history-card">
                <div class="row g-0">
                    <div class="col-md-4 img-container">
                        <img src="img/<?= $data['foto'] ?>" class="img-history" alt="Bukti">
                    </div>
                    <div class="col-md-8 p-4 d-flex flex-column justify-content-center">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="badge-custom <?= $status_class ?>">
                                <i class="fas fa-circle me-1 small"></i> <?= $current_status ?>
                            </span>
                            <div class="text-end">
                                <small class="text-muted d-block fw-600"><?= date('d F Y', strtotime($data['tgl_pelaporan'])) ?></small>
                                <small class="text-muted" style="font-size: 10px;">ID: #<?= $data['id_pelaporan'] ?></small>
                            </div>
                        </div>
                        
                        <h4 class="fw-800 mt-3 mb-2">📍 <?= $data['lokasi'] ?></h4>
                        <p class="text-muted mb-3" style="font-style: italic; line-height: 1.6;">
                            "<?= $data['ket'] ?>"
                        </p>

                        <?php if(!empty($data['tanggapan'])) : ?>
                            <div class="admin-reply">
                                <small class="fw-800 text-primary d-block mb-1">TANGGAPAN ADMIN</small>
                                <p class="m-0 small fw-600 text-dark"><?= $data['tanggapan'] ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if($current_status == 'Menunggu') : ?>
                            <div class="mt-4 d-flex gap-2">
                                <a href="siswa_edit_aspirasi.php?id=<?= $data['id_pelaporan'] ?>" 
                                   class="btn btn-action btn-outline-primary border-2">
                                    <i class="fas fa-edit me-2"></i> Edit Laporan
                                </a>
                                <a href="proses_crud.php?aksi=hapus&id=<?= $data['id_pelaporan'] ?>" 
                                   class="btn btn-action btn-outline-danger border-2"
                                   onclick="return confirm('Hapus laporan ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<footer class="text-center pb-5 mt-4">
    <p class="small text-muted fw-600">&copy; 2026 Suara Sekolah Digital - Project SMK PPLG</p>
</footer>

</body>
</html>