<?php
session_start();
include 'koneksi.php';

// [1. KEAMANAN] - Mengecek apakah yang masuk benar-benar siswa yang sudah login
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: index.php");
    exit();
}

// Mengambil data dari session (data ini diset saat login)
$nis = $_SESSION['nis'];
$nama = $_SESSION['nama'];

// [2. LOGIKA SAPAAN] - Mengatur ucapan berdasarkan jam di server
$jam = date('H');
if ($jam >= 5 && $jam < 11) { $sapaan = "Selamat Pagi ☀️"; } 
elseif ($jam >= 11 && $jam < 15) { $sapaan = "Selamat Siang 🌤️"; } 
elseif ($jam >= 15 && $jam < 18) { $sapaan = "Selamat Sore 🌅"; } 
else { $sapaan = "Selamat Malam 🌙"; }

// [3. AMBIL DATA STATISTIK] - Menghitung jumlah laporan langsung dari database
$query_laporan = mysqli_query($conn, "SELECT * FROM Input_Aspirasi WHERE nis='$nis'");
$jml_laporan = mysqli_num_rows($query_laporan);

$query_selesai = mysqli_query($conn, "SELECT * FROM Input_Aspirasi i JOIN Aspirasi a ON i.id_pelaporan = a.id_pelaporan WHERE i.nis='$nis' AND a.status='Selesai'");
$jml_selesai = mysqli_num_rows($query_selesai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | E-Aspirasi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Pengaturan warna utama agar mudah diganti */
        :root {
            --primary: #10b981; /* Hijau Toska sesuai desain kamu */
            --primary-dark: #059669;
            --bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: #1e293b;
        }

        /* Navigasi Kotak (Pill) */
        .nav-pill-custom {
            background: white;
            padding: 6px; border-radius: 20px;
            display: inline-flex;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .nav-pill-custom a {
            padding: 8px 18px; border-radius: 15px;
            text-decoration: none; color: #64748b; font-weight: 700; transition: 0.3s;
        }
        .nav-pill-custom a.active {
            background: var(--primary); color: white;
        }

        /* Kartu Selamat Datang (Banner) */
        .welcome-section {
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            border-radius: 30px;
            padding: 40px;
            color: white;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.2);
        }

        /* Desain Input Form */
        .form-control-custom {
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 12px;
            transition: 0.3s;
        }
        .form-control-custom:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: none;
        }

        /* Tombol Kirim */
        .btn-submit {
            background: var(--primary);
            color: white; border: none;
            padding: 15px; border-radius: 15px;
            font-weight: 800; width: 100%;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Preview Foto */
        #preview-img { 
            width: 100%; 
            max-height: 200px; 
            object-fit: cover; 
            border-radius: 15px; 
            display: none; 
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h4 class="fw-800 m-0">📝 E-Aspirasi</h4>
        <div class="nav-pill-custom">
            <a href="#" class="active">Kirim</a>
            <a href="siswa_history.php">Riwayat</a>
            <a href="logout.php" class="text-danger">Keluar</a>
        </div>
    </div>

    <div class="welcome-section mb-4">
        <div class="row align-items-center text-center text-md-start">
            <div class="col-md-8">
                <h2 class="fw-800"><?= $sapaan ?>, <?= $nama ?>!</h2>
                <p class="opacity-75">Ada keluhan atau saran untuk sekolah? Yuk, sampaikan!</p>
            </div>
            <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                <div class="d-inline-block text-center px-3">
                    <h3 class="fw-800 m-0"><?= $jml_laporan ?></h3>
                    <small class="opacity-75">Laporan</small>
                </div>
                <div class="d-inline-block text-center px-3 border-start">
                    <h3 class="fw-800 m-0"><?= $jml_selesai ?></h3>
                    <small class="opacity-75">Selesai</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4"><i class="fas fa-edit text-primary me-2"></i>Buat Laporan</h5>
                
                <form action="proses_aspirasi.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Kategori</label>
                        <select name="id_kategori" class="form-select form-control-custom" required>
                            <option value="">Pilih Kategori...</option>
                            <?php
                            $kat = mysqli_query($conn, "SELECT * FROM Kategori");
                            while($k = mysqli_fetch_assoc($kat)){
                                echo "<option value='".$k['id_kategori']."'>".$k['ket_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control form-control-custom" placeholder="Misal: Kelas XI PPLG" required>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Keterangan</label>
                        <textarea name="ket" class="form-control form-control-custom" rows="4" placeholder="Jelaskan detail masalah..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted text-uppercase">Foto Bukti</label>
                        <input type="file" name="foto" id="input-foto" class="form-control form-control-custom" accept="image/*" required>
                        <img id="preview-img" src="#" alt="Preview">
                    </div>

                    <button type="submit" class="btn-submit">KIRIM SEKARANG</button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 bg-white p-4 mb-3" style="border-radius: 20px; border-left: 5px solid var(--primary) !important;">
                <h6 class="fw-bold"><i class="fas fa-lightbulb text-warning me-2"></i>Tips Melapor</h6>
                <p class="small text-muted m-0">Sertakan foto yang jelas dan lokasi yang spesifik agar admin lebih cepat memproses aspirasi kamu.</p>
            </div>
            
            <div class="card border-0 bg-white p-4" style="border-radius: 20px;">
                <h6 class="fw-bold mb-3">Status Laporan</h6>
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-warning me-2">Menunggu</span>
                    <small class="text-muted">Laporan baru dikirim.</small>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-info me-2">Proses</span>
                    <small class="text-muted">Sedang diperbaiki/dicek.</small>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success me-2">Selesai</span>
                    <small class="text-muted">Sudah tuntas ditangani.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JS untuk memunculkan gambar (preview) saat file dipilih
    const inputFoto = document.getElementById('input-foto');
    const previewImg = document.getElementById('preview-img');

    inputFoto.onchange = evt => {
        const [file] = inputFoto.files;
        if (file) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.style.display = 'block';
        }
    }
</script>

</body>
</html>