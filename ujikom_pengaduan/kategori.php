<?php 
session_start(); 
include 'koneksi.php'; 

// 1. KEAMANAN
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// 2. LOGIKA TAMBAH
if(isset($_POST['tambah'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO Kategori (ket_kategori) VALUES ('$nama')");
    $status = "added";
}

// 3. LOGIKA EDIT
if(isset($_POST['edit'])){
    $id = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "UPDATE Kategori SET ket_kategori='$nama' WHERE id_kategori='$id'");
    $status = "updated";
}

// 4. LOGIKA HAPUS
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM Kategori WHERE id_kategori='$id'");
    header("Location: kategori.php?status=deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Suara Sekolah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --mint: #10b981; 
            --mint-hover: #059669;
            --dark: #0f172a; 
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- SIDEBAR RESPONSIVE --- */
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: var(--dark); padding: 30px 20px;
            top: 0; left: 0; z-index: 1050; transition: 0.3s;
        }
        
        .nav-link { 
            color: #94a3b8; padding: 14px 18px; border-radius: 12px; 
            font-weight: 600; display: flex; align-items: center; gap: 12px;
            transition: 0.3s; margin-bottom: 8px; text-decoration: none;
        }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-link.active { background: var(--mint); color: white !important; box-shadow: 0 10px 15px rgba(16, 185, 129, 0.2); }

        /* --- CONTENT AREA --- */
        .content { margin-left: 260px; padding: 40px; transition: 0.3s; }

        /* --- MOBILE NAV --- */
        .btn-toggle-mobile {
            display: none; position: fixed; top: 15px; left: 15px; z-index: 1100;
            background: var(--dark); color: white; border: none; width: 45px; height: 45px;
            border-radius: 12px; align-items: center; justify-content: center;
        }
        .sidebar-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1040; backdrop-filter: blur(4px);
        }

        /* --- BREAKPOINTS --- */
        @media (max-width: 992px) {
            .sidebar { left: -260px; border-radius: 0; }
            .sidebar.active { left: 0; }
            .content { margin-left: 0; padding: 20px; padding-top: 80px; }
            .btn-toggle-mobile { display: flex; }
            .sidebar-overlay.active { display: block; }
        }

        /* --- UI COMPONENTS --- */
        .glass-card {
            background: white; border-radius: 24px; padding: 25px;
            border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }

        .form-control-custom {
            border: 2px solid #f1f5f9; border-radius: 12px; padding: 12px 18px;
            background: #f8fafc; transition: 0.3s; width: 100%;
        }
        .form-control-custom:focus { 
            border-color: var(--mint); background: white; outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .btn-mint { 
            background: var(--mint); color: white; border-radius: 12px; 
            padding: 12px; border: none; font-weight: 700; transition: 0.3s;
        }
        .btn-mint:hover { background: var(--mint-hover); transform: translateY(-2px); }

        .category-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(16, 185, 129, 0.1); color: var(--mint);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* Animasi Tabel */
        .table-responsive { border-radius: 15px; }
        .table thead th { border: none; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 15px; }
        .table tbody tr { transition: 0.3s; }
        .table tbody tr:hover { background: #f8fafc; }
    </style>
</head>
<body>

<button class="btn-toggle-mobile" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="px-3 mb-5 text-white d-flex justify-content-between align-items-center">
        <h4 class="fw-800 m-0"><i class="fas fa-bullhorn text-mint me-2"></i>ADMIN</h4>
        <button class="btn text-white d-lg-none" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
    </div>
    <nav class="nav flex-column">
        <a href="admin_dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="kategori.php" class="nav-link active"><i class="fas fa-tags"></i> Kategori</a>
        <div class="mt-auto pt-5">
            <a href="logout.php" class="nav-link text-danger"><i class="fas fa-power-off"></i> Keluar</a>
        </div>
    </nav>
</div>

<div class="content">
    <div class="mb-5">
        <h1 class="fw-800 m-0">Pengaturan Kategori 📂</h1>
        <p class="text-muted">Kelompokkan aspirasi agar lebih mudah dikelola.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 col-12">
            <div class="glass-card shadow-sm">
                <h5 class="fw-800 mb-4">Input Kategori</h5>
                <form method="POST">
                    <div class="mb-4">
                        <label class="small fw-800 text-muted mb-2 d-block">NAMA KATEGORI</label>
                        <input type="text" name="nama_kategori" class="form-control-custom" placeholder="Contoh: Infrastruktur" required>
                    </div>
                    <button type="submit" name="tambah" class="btn-mint w-100">
                        <i class="fas fa-plus-circle me-2"></i> Tambahkan
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8 col-12">
            <div class="glass-card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="60">#ID</th>
                                <th>KATEGORI</th>
                                <th class="text-end">TINDAKAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q = mysqli_query($conn, "SELECT * FROM Kategori ORDER BY id_kategori DESC");
                            while($d = mysqli_fetch_assoc($q)){
                            ?>
                            <tr>
                                <td class="text-muted fw-600"><?= $d['id_kategori'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2 gap-md-3">
                                        <div class="category-icon d-none d-sm-flex"><i class="fas fa-folder-open"></i></div>
                                        <span class="fw-800 text-dark"><?= $d['ket_kategori'] ?></span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-800" 
                                                onclick="openEditModal(<?= $d['id_kategori'] ?>, '<?= $d['ket_kategori'] ?>')">
                                            <i class="fas fa-pen text-primary"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-800" 
                                                onclick="confirmDelete(<?= $d['id_kategori'] ?>)">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </div>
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

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-800">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_kategori" id="edit_id">
                    <label class="small fw-800 text-muted mb-2 d-block">NAMA KATEGORI BARU</label>
                    <input type="text" name="nama_kategori" id="edit_nama" class="form-control-custom" required>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" name="edit" class="btn btn-primary w-100 fw-800 py-3" style="border-radius: 12px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // JS Toggle Sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    // SweetAlert Status
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'deleted') {
        Swal.fire('Terhapus!', 'Kategori telah dibuang.', 'success');
    }

    <?php if(isset($status)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Mantap!',
            text: '<?= $status == "added" ? "Kategori baru berhasil masuk." : "Kategori berhasil diperbarui." ?>',
            confirmButtonColor: '#10b981'
        });
    <?php endif; ?>

    function openEditModal(id, nama) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin mau hapus?',
            text: "Data yang dihapus nggak bisa balik lagi lho!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Saja!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `kategori.php?hapus=${id}`;
            }
        });
    }
</script>

</body>
</html>