<?php
// Halaman Pengaturan Sistem (Admin)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';

// Ambil data settings dan jadikan array asosiatif biar gampang dipanggil di view
 $settings = [];
 $stmt = $pdo->query("SELECT * FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - BookVerse Admin</title>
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
        <a href="categories.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="settings.php" class="active"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h3 class="fw-bold mb-4"><i class="fas fa-cogs me-2"></i> System Settings</h3>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'saved'): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i> Pengaturan berhasil disimpan!</div>
        <?php endif; ?>

        <form action="../../controllers/admin_controller.php?action=update_settings" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                        <h5 class="fw-bold mb-3">Informasi Toko</h5>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Nama Website / Toko</label>
                            <!-- [KEAMANAN] XSS Prevention di value input -->
                            <input type="text" name="store_name" class="form-control bg-light border-0 py-2" value="<?php echo htmlspecialchars($settings['store_name'] ?? 'BookVerse'); ?>">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                        <h5 class="fw-bold mb-3">Rekening Pembayaran</h5>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Rekening BCA</label>
                            <input type="text" name="bank_bca" class="form-control bg-light border-0 py-2" value="<?php echo htmlspecialchars($settings['bank_bca'] ?? ''); ?>" placeholder="Contoh: 1234567890 a.n BookVerse">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Rekening Mandiri</label>
                            <input type="text" name="bank_mandiri" class="form-control bg-light border-0 py-2" value="<?php echo htmlspecialchars($settings['bank_mandiri'] ?? ''); ?>" placeholder="Contoh: 0987654321 a.n BookVerse">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 bg-white">
                        <h5 class="fw-bold mb-3">Ongkos Kirim (Auto Calculate)</h5>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Tarif JNE Reguler (Rp)</label>
                            <input type="number" name="shipping_jne" class="form-control bg-light border-0 py-2" value="<?php echo htmlspecialchars($settings['shipping_jne'] ?? '15000'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-semibold">Tarif J&T Express (Rp)</label>
                            <input type="number" name="shipping_jnt" class="form-control bg-light border-0 py-2" value="<?php echo htmlspecialchars($settings['shipping_jnt'] ?? '20000'); ?>">
                        </div>
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Tarif ini otomatis dipakai sistem saat pembeli checkout.</small>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-utama px-5 py-2"><i class="fas fa-save me-2"></i> Simpan Pengaturan</button>
            </div>
        </form>
    </div>

</body>
</html>