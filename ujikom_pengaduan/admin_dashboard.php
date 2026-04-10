<?php 
session_start(); 
include 'koneksi.php'; 

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// LOGIKA FILTER (Jika diperlukan di masa depan)
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$where = "WHERE 1=1";

// Hitung Statistik
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Aspirasi"));
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Aspirasi WHERE status='Menunggu'"));
$proses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Aspirasi WHERE status='Proses'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Aspirasi WHERE status='Selesai'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Suara Sekolah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root { --primary: #6366f1; --dark: #1e293b; --bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); overflow-x: hidden; }

        /* SIDEBAR MODERN */
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; background: var(--dark); 
            padding: 30px 20px; transition: all 0.3s ease; z-index: 1050; left: 0;
        }
        
        .nav-link { color: #94a3b8; padding: 12px 15px; border-radius: 12px; font-weight: 600; display: flex; align-items: center; gap: 12px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-link.active { background: var(--primary); color: white !important; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3); }

        /* CONTENT AREA */
        .content { margin-left: 260px; padding: 40px; transition: all 0.3s ease; min-height: 100vh; }
        
        .stat-card { background: white; border-radius: 20px; border: 1px solid #f1f5f9; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        .table-container { background: white; border-radius: 24px; padding: 25px; border: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); }
        .img-thumb { width: 45px; height: 45px; object-fit: cover; border-radius: 10px; }

        /* MOBILE OVERLAY */
        .sidebar-overlay { display: none; position: fixed; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); z-index: 1040; top: 0; left: 0; backdrop-filter: blur(4px); }

        /* RESPONSIVE BREAKPOINTS */
        @media (max-width: 992px) {
            .sidebar { left: -260px; }
            .sidebar.active { left: 0; }
            .content { margin-left: 0; padding: 20px; padding-top: 80px; }
            .sidebar-overlay.active { display: block; }
            .btn-toggle-mobile { display: flex !important; }
        }

        .btn-toggle-mobile {
            display: none; position: fixed; top: 15px; left: 15px; z-index: 1100;
            background: var(--dark); color: white; border: none; width: 45px; height: 45px;
            border-radius: 12px; align-items: center; justify-content: center; box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        /* PRINT STYLE */
        @media print {
            .sidebar, .no-print, .btn-toggle-mobile, .sidebar-overlay { display: none !important; }
            .content { margin: 0 !important; padding: 0 !important; }
            .stat-card { border: 1px solid #ddd !important; margin-bottom: 10px; }
        }

        .badge-soft { font-weight: 700; padding: 6px 12px; border-radius: 8px; font-size: 11px; text-transform: uppercase; }
        .bg-soft-warning { background: #fffbeb; color: #b45309; }
        .bg-soft-success { background: #f0fdf4; color: #166534; }
        .bg-soft-info { background: #eff6ff; color: #1d4ed8; }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<button class="btn-toggle-mobile no-print" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar no-print" id="sidebar">
    <div class="px-3 mb-5">
        <h4 class="fw-800 text-white m-0">ADMIN <span class="text-primary">●</span></h4>
        <small class="text-muted">Panel Kendali Sekolah</small>
    </div>
    <nav class="nav flex-column">
        <a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-th-large w-20"></i> Dashboard</a>
        <a href="kategori.php" class="nav-link"><i class="fas fa-tags w-20"></i> Kategori</a>
        <a href="logout.php" class="nav-link text-danger mt-5"><i class="fas fa-power-off w-20"></i> Keluar</a>
    </nav>
</div>

<div class="content">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-800 m-0 text-dark">Ringkasan Data 📊</h2>
            <p class="text-muted m-0">Halo Admin, berikut adalah pantauan aspirasi hari ini.</p>
        </div>
        <button onclick="window.print()" class="btn btn-white bg-white border shadow-sm px-4 py-2 fw-700 rounded-3 no-print">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="row g-3 mb-4 no-print">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <small class="text-muted fw-800 d-block mb-1">TOTAL</small>
                <h3 class="fw-800 m-0"><?= $total ?></h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <small class="text-muted fw-800 d-block mb-1">MENUNGGU</small>
                <h3 class="fw-800 m-0 text-warning"><?= $menunggu ?></h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <small class="text-muted fw-800 d-block mb-1">PROSES</small>
                <h3 class="fw-800 m-0 text-info"><?= $proses ?></h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <small class="text-muted fw-800 d-block mb-1">SELESAI</small>
                <h3 class="fw-800 m-0 text-success"><?= $selesai ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 col-xl-4 no-print">
            <div class="stat-card h-100 d-flex flex-column align-items-center justify-content-center p-4">
                <h6 class="fw-800 mb-4 align-self-start">Persentase Status</h6>
                <canvas id="statusChart" style="max-height: 200px;"></canvas>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="table-container shadow-sm border-0">
                <h6 class="fw-800 mb-4">Laporan Terbaru</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-muted small fw-800" style="background: #f8fafc;">
                                <th class="no-print border-0 rounded-start">FOTO</th>
                                <th class="border-0">SISWA</th>
                                <th class="border-0">LOKASI & KET</th>
                                <th class="border-0">STATUS</th>
                                <th class="text-end border-0 rounded-end no-print">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sql = "SELECT * FROM Input_Aspirasi i 
                                    JOIN Aspirasi a ON i.id_pelaporan = a.id_pelaporan
                                    JOIN Siswa s ON i.nis = s.nis $where ORDER BY i.id_pelaporan DESC";
                            $res = mysqli_query($conn, $sql);
                            while($d = mysqli_fetch_assoc($res)){
                                $st_color = ($d['status'] == 'Selesai') ? 'bg-soft-success' : (($d['status'] == 'Proses') ? 'bg-soft-info' : 'bg-soft-warning');
                            ?>
                            <tr>
                                <td class="no-print"><img src="img/<?= $d['foto'] ?>" class="img-thumb shadow-sm"></td>
                                <td>
                                    <span class="fw-700 d-block"><?= $d['nama'] ?></span>
                                    <small class="text-muted"><?= $d['nis'] ?></small>
                                </td>
                                <td>
                                    <small class="text-primary fw-bold d-block mb-1"><?= $d['lokasi'] ?></small>
                                    <span class="text-muted small"><?= substr($d['ket'], 0, 40) ?>...</span>
                                </td>
                                <td><span class="badge-soft <?= $st_color ?>"><?= $d['status'] ?></span></td>
                                <td class="text-end no-print">
                                    <a href="update_aspirasi.php?id=<?= $d['id_aspirasi'] ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-700">Kelola</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() { 
        document.getElementById('sidebar').classList.toggle('active'); 
        document.getElementById('overlay').classList.toggle('active'); 
    }

    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Proses', 'Selesai'],
            datasets: [{ 
                data: [<?= $menunggu ?>, <?= $proses ?>, <?= $selesai ?>], 
                backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981'], 
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: { 
            cutout: '80%', 
            plugins: { 
                legend: { position: 'bottom', labels: { usePointStyle: true, font: { family: 'Plus Jakarta Sans', weight: 'bold' } } } 
            } 
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>