<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; /* Menggunakan font yang sama dengan dashboard kamu */
            background: linear-gradient(135deg, #f0fdfa 0%, #e0f2f1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px; /* Tambahkan padding agar di HP tidak mepet layar */
        }

        .login-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            width: 100%;
            max-width: 400px;
            text-align: center;
            transition: 0.3s;
        }

        /* Responsif untuk HP Kecil */
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
                border-radius: 20px;
            }
            h2 { font-size: 1.5rem; }
            .subtitle { font-size: 13px; }
        }

        .icon-box {
            background-color: #10b981;
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            box-shadow: 0 8px 15px rgba(16, 185, 129, 0.2);
        }

        h2 {
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .form-label {
            display: block;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .form-control {
            background-color: #f8fafc; /* Sedikit lebih terang agar modern */
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #334155;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .btn-submit {
            background-color: #0f172a;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .footer-text {
            margin-top: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .footer-text a {
            color: #10b981;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="icon-box">
        📝
    </div>

    <h2>Masuk Akun</h2>
    <p class="subtitle">Silakan login untuk memantau atau mengirimkan aspirasi Anda.</p>

    <form action="auth.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username / NIS</label>
            <input type="text" name="user" class="form-control" placeholder="Masukkan ID kamu" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="pass" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-submit">Masuk Sekarang</button>
    </form>

    <div class="footer-text">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
</div>

</body>
</html>