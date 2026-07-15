<?php
// Halaman Daftar Pesanan (Admin)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';

// Ambil semua pesanan dari semua buyer
 $stmt = $pdo->query("
    SELECT orders.*, users.name AS buyer_name, payments.status AS payment_status 
    FROM orders 
    JOIN users ON orders.buyer_id = users.id
    JOIN payments ON orders.id = payments.order_id
    ORDER BY orders.created_at DESC
");
 $orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Pesanan - BookVerse Admin</title>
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
        <a href="orders.php" class="active"><i class="fas fa-clipboard-list"></i> Semua Pesanan</a>
        <a href="categories.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="settings.php"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h3 class="fw-bold mb-4">Semua Pesanan Pelanggan</h3>
        
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <?php if (count($orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                            <thead style="background-color: #F1F5F9;">
                                <tr class="text-muted small text-uppercase">
                                    <th class="py-3 ps-4 rounded-start">ID</th>
                                    <th>Pembeli</th>
                                    <th>Total</th>
                                    <th>Status Pesanan</th>
                                    <th>Status Bayar</th>
                                    <th>Tanggal</th>
                                    <th class="rounded-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9;">
                                    <td class="ps-4 fw-bold">#ORD-<?php echo $order['id']; ?></td>
                                    <!-- [KEAMANAN] XSS Prevention -->
                                    <td><?php echo htmlspecialchars($order['buyer_name']); ?></td>
                                    <td class="fw-bold" style="color: var(--accent-color);">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($order['payment_status'] == 'verified'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Lunas</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-light border"><i class="fas fa-eye me-1"></i> Detail</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada pesanan masuk.</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>