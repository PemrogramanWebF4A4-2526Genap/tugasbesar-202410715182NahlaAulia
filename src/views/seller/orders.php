<?php
// Halaman Pesanan Masuk (Seller)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../public/login.php");
    exit();
}

 $seller_id = $_SESSION['user_id'];
 $seller_name = $_SESSION['user_name'];

require_once '../../config/database.php';

// Join tabel biar seller cuma liat pesanan yang ada produknya dia
 $stmt = $pdo->prepare("
    SELECT DISTINCT orders.*, payments.status AS payment_status, payments.proof 
    FROM orders 
    JOIN order_items ON orders.id = order_items.order_id
    JOIN products ON order_items.product_id = products.id
    JOIN payments ON orders.id = payments.order_id
    WHERE products.seller_id = ?
    ORDER BY orders.created_at DESC
");
 $stmt->execute([$seller_id]);
 $orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="d-flex">

    <!-- Sidebar Penjual -->
    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-warning text-dark fs-6">Seller</span></span>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="add_product.php"><i class="fas fa-plus-circle"></i> Tambah Buku</a>
        <a href="manage_products.php"><i class="fas fa-list"></i> Kelola Buku</a>
        <a href="orders.php" class="active"><i class="fas fa-box"></i> Pesanan Masuk</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="col-md-10 p-5">
        <h2>📦 Pesanan Masuk</h2>
        <p class="text-muted">Halo, <strong><?php echo htmlspecialchars($seller_name); ?></strong>! Kelola pesanan pelanggan di sini.</p>

        <?php if (count($orders) > 0): ?>
            <div class="table-responsive mt-4">
                <table class="table table-bordered align-middle bg-white shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total Bayar</th>
                            <th>Bukti Transfer</th>
                            <th>Status Bayar</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#ORD-<?php echo $order['id']; ?></strong></td>
                                <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                                <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($order['proof']): ?>
                                        <a href="../../uploads/<?php echo $order['proof']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-image me-1"></i> Lihat Bukti
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Badge status pembayaran -->
                                    <?php if ($order['payment_status'] == 'waiting_confirmation'): ?>
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    <?php elseif ($order['payment_status'] == 'waiting_verification'): ?>
                                        <span class="badge bg-info text-dark">Cek Bukti!</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Logika aksi berdasarkan status -->
                                    
                                    <!-- Verifikasi pembayaran: cuma bisa kalo bukti udah diupload DAN status order pending -->
                                    <?php if ($order['payment_status'] == 'waiting_verification' && $order['status'] == 'pending'): ?>
                                        <a href="../../controllers/seller_order_controller.php?action=verify&order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-success mb-1" onclick="return confirm('Verifikasi pembayaran ini?')">
                                            <i class="fas fa-check"></i> Verifikasi
                                        </a>
                                    <?php endif; ?>

                                    <!-- Kirim barang: cuma bisa kalo status order udah paid -->
                                    <?php if ($order['status'] == 'paid'): ?>
                                        <a href="../../controllers/seller_order_controller.php?action=ship&order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary" onclick="return confirm('Konfirmasi barang sudah dikirim?')">
                                            <i class="fas fa-truck"></i> Kirim Barang
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($order['status'] == 'shipped' || $order['status'] == 'delivered'): ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Selesai Diproses</button>
                                    <?php endif; ?>
                                </td>   
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center mt-5 py-5">
                <h4 class="text-muted">Belum ada pesanan masuk.</h4>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>