<?php
// Halaman Dashboard Penjual

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../public/login.php");
    exit();
}

 $name = $_SESSION['user_name'];
 $seller_id = $_SESSION['user_id'];

require_once '../../config/database.php';

// Hitung statistik penjualan dari database
// 1. Hitung Total Buku Terdaftar milik Penjual ini
 $stmt_products = $pdo->prepare("SELECT COUNT(*) FROM products WHERE seller_id = ?");
 $stmt_products->execute([$seller_id]);
 $total_products = $stmt_products->fetchColumn();

// 2. Hitung Pesanan Baru (Status pending atau paid)
 $stmt_orders = $pdo->prepare("
    SELECT COUNT(DISTINCT orders.id) 
    FROM orders 
    JOIN order_items ON orders.id = order_items.order_id 
    JOIN products ON order_items.product_id = products.id 
    WHERE products.seller_id = ? AND orders.status IN ('pending', 'paid')
");
 $stmt_orders->execute([$seller_id]);
 $new_orders = $stmt_orders->fetchColumn();

// 3. Hitung Total Penjualan (Pesanan yang sudah dibayar/selesai)
// FIX: Status 'verified' diganti 'paid' karena di tabel orders gak ada status verified
 $stmt_sales = $pdo->prepare("
    SELECT COALESCE(SUM(order_items.quantity * order_items.price), 0) 
    FROM order_items 
    JOIN orders ON order_items.order_id = orders.id 
    JOIN products ON order_items.product_id = products.id 
    WHERE products.seller_id = ? AND orders.status IN ('paid', 'shipped', 'delivered')
");
 $stmt_sales->execute([$seller_id]);
 $total_sales = $stmt_sales->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .stat-card { border-radius: 12px; border: none; }
    </style>
</head>
<body class="d-flex">

    <!-- Sidebar Khusus Penjual -->
    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-warning text-dark fs-6">Seller</span></span>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="add_product.php"><i class="fas fa-plus-circle"></i> Tambah Buku</a>
        <a href="manage_products.php"><i class="fas fa-list"></i> Kelola Buku</a>
        <a href="orders.php"><i class="fas fa-box"></i> Pesanan Masuk</a>

        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="col-md-10 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Selamat Datang, <?php echo htmlspecialchars($name); ?> 👋</h3>
                <p class="text-muted mb-0">Kelola tokomu dan pantau penjualan di sini.</p>
            </div>
            <a href="add_product.php" class="btn btn-utama"><i class="fas fa-plus me-2"></i> Tambah Buku Baru</a>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total Penjualan</p>
                            <h3 class="fw-bold mb-0">Rp <?php echo number_format($total_sales, 0, ',', '.'); ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-chart-line text-primary fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Pesanan Baru</p>
                            <h3 class="fw-bold mb-0"><?php echo $new_orders; ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-shopping-bag text-warning fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Buku Terdaftar</p>
                            <h3 class="fw-bold mb-0"><?php echo $total_products; ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-book text-success fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>