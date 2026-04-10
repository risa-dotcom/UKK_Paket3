<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us | Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy: #0f172a; --mint: #10b981; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(-45deg, #f8fafc, #eff6ff, #f0fdf4, #f8fafc);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh; /* Ubah ke min-height agar tidak terpotong di mobile */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px; /* Tambahan padding agar di HP tidak mepet ke layar */
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 40px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s;
        }

        /* --- RESPONSIVE FIX --- */
        @media (max-width: 576px) {
            .auth-card {
                padding: 30px 20px; /* Padding lebih kecil di HP */
                border-radius: 30px;
            }
            h2 { font-size: 1.5rem; }
            .logo-box { width: 60px; height: 60px; font-size: 25px; margin-bottom: 20px; }
            p.subtitle { margin-bottom: 25px; font-size: 14px; }
        }

        .logo-box {
            width: 70px; height: 70px;
            background: var(--mint);
            color: white;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 25px;
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
        }

        h2 { font-weight: 800; color: var(--navy); letter-spacing: -1px; margin-bottom: 10px; }
        p.subtitle { color: #64748b; font-weight: 500; margin-bottom: 35px; font-size: 15px; }

        .form-label { 
            font-weight: 700; font-size: 11px; color: #94a3b8; 
            text-transform: uppercase; letter-spacing: 1px;
            display: block; text-align: left; margin-left: 5px; margin-bottom: 8px;
        }

        .form-custom {
            border: 2px solid transparent;
            background: rgba(255,255,255,0.8);
            border-radius: 18px;
            padding: 14px 20px;
            font-weight: 600;
            transition: 0.3s;
            margin-bottom: 20px;
            width: 100%; /* Pastikan selalu lebar penuh */
            display: block;
        }

        .form-custom:focus {
            background: white;
            border-color: var(--mint);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .btn-register {
            background: var(--navy);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 18px;
            font-weight: 800;
            width: 100%;
            margin-top: 10px;
            transition: 0.4s;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);
        }

        .btn-register:hover {
            background: var(--mint);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.2);
        }

        .footer-text { margin-top: 30px; font-size: 14px; color: #64748b; font-weight: 500; }
        .footer-text a { color: var(--mint); font-weight: 700; text-decoration: none; }

        /* Floating Decoration (Disembunyikan di layar sangat kecil agar tidak menghalangi) */
        .circle {
            position: absolute; border-radius: 50%; background: var(--mint);
            filter: blur(80px); opacity: 0.1; z-index: -1;
        }
        @media (max-width: 768px) {
            .circle { display: none; }
        }
    </style>
</head>
<body>

<div class="circle" style="width: 300px; height: 300px; top: 10%; left: 10%;"></div>
<div class="circle" style="width: 400px; height: 400px; bottom: 10%; right: 10%; background: #6366f1;"></div>

<div class="auth-card">
    <div class="logo-box">✍️</div>
    <h2>Daftar Akun</h2>
    <p class="subtitle">Suarakan aspirasimu untuk sekolah yang lebih baik.</p>

    <form method="POST">
        <div class="mb-1">
            <label class="form-label">Nomor Induk Siswa (NIS)</label>
            <input type="text" name="nis" class="form-custom" placeholder="Masukkan NIS kamu" required>
        </div>

        <div class="mb-1">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-custom" placeholder="Nama sesuai absen" required>
        </div>

        <div class="mb-1">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-custom" placeholder="Buat password unik" required>
        </div>

        <button type="submit" name="register" class="btn-register">BUAT AKUN SEKARANG</button>
    </form>

    <div class="footer-text">
        Sudah punya akun? <a href="index.php">Masuk di sini</a>
    </div>
</div>

</body>
</html>