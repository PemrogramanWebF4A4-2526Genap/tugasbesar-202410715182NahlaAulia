<?php
// Halaman Laporan & Analytics (Admin)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';

// Total Pendapatan dari pesanan yang sukses (paid/shipped/delivered)
 $stmt_revenue = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status IN ('paid', 'shipped', 'delivered')");
 $total_revenue = $stmt_revenue->fetchColumn();

// 5 Buku Terlaris (Berdasarkan jumlah qty terjual)
 $stmt_top_books = $pdo->query("
    SELECT p.name, SUM(oi.quantity) as total_sold 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON oi.order_id = o.id 
    WHERE o.status IN ('paid', 'shipped', 'delivered')
    GROUP BY oi.product_id 
    ORDER BY total_sold DESC 
    LIMIT 5
");
 $top_books = $stmt_top_books->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - BookVerse Admin</title>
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
        <a href="settings.php"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php" class="active"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h3 class="fw-bold mb-4">📊 Laporan & Analytics</h3>

        <div class="row">
            <!-- Kartu Total Pendapatan -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <div class="text-muted small">Total Pendapatan</div>
                    <h2 class="fw-bold mt-2" style="color: var(--accent-color);">Rp <?php echo number_format($total_revenue ? $total_revenue : 0, 0, ',', '.'); ?></h2>
                    <div class="text-muted small mt-2">Dari pesanan sukses</div>
                </div>
            </div>
        </div>

        <!-- Tabel Buku Terlaris -->
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Top 5 Buku Terlaris</h5>
                <table class="table table-borderless align-middle">
                    <thead style="background-color: #F8FAFC;">
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-3 rounded-start">Peringkat</th>
                            <th>Judul Buku</th>
                            <th class="text-center">Terjual</th>
                            <th class="rounded-end"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($top_books) > 0): ?>
                            <?php $no = 1; foreach($top_books as $book): ?>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td class="ps-3 fw-bold text-muted">#<?php echo $no; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($book['name']); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"><?php echo $book['total_sold']; ?> buah</span>
                                </td>
                            </tr>
                            <?php $no++; endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data penjualan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>