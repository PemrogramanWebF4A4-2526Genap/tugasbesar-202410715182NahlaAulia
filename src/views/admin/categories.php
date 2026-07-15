<?php
// Halaman Kelola Kategori (Admin)

session_start();
// Middleware: Hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../models/CategoryModel.php';

 $categoryModel = new CategoryModel($pdo);
 $categories = $categoryModel->getAllCategories();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - BookVerse Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { background-color: #F8FAFC; }</style>
</head>
<body class="d-flex">

    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-secondary fs-6">Admin</span></span>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Kelola User</a>
        <a href="orders.php"><i class="fas fa-clipboard-list"></i> Semua Pesanan</a>
        <a href="categories.php" class="active"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="settings.php"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h3 class="fw-bold mb-4">Kelola Kategori Buku</h3>
        
        <div class="row">
            <!-- Form Tambah Kategori -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3">Tambah Kategori Baru</h5>
                    <form action="../../controllers/admin_controller.php?action=add_category" method="POST">
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Nama Kategori</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="Contoh: Novel Sejarah" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Deskripsi (Opsional)</label>
                            <textarea name="description" class="form-control bg-light border-0 py-2" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-utama w-100">Simpan Kategori</button>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Kategori -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Daftar Kategori</h5>
                        <table class="table table-borderless align-middle">
                            <thead style="background-color: #F1F5F9;">
                                <tr class="text-muted small text-uppercase">
                                    <th class="py-3 ps-3 rounded-start" style="width: 50px;">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center rounded-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($categories as $cat): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9;">
                                    <td class="ps-3 fw-bold text-muted"><?php echo $no++; ?></td>
                                    <!-- [KEAMANAN] XSS Prevention -->
                                    <!-- ID asli disembunyikan di balik nama agar tabel tetap rapi walau ID database ngacak -->
                                    <td class="fw-bold"><?php echo htmlspecialchars($cat['name']); ?> <small class="text-muted fw-normal">(ID: <?php echo $cat['id']; ?>)</small></td>
                                    <td class="text-muted small"><?php echo htmlspecialchars($cat['description']); ?></td>
                                    <td class="text-center">
                                        <a href="../../controllers/admin_controller.php?action=delete_category&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus kategori ini? Buku di dalamnya bisa ikut terhapus!')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>