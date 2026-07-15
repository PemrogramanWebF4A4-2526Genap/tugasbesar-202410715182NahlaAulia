<?php
// Halaman Detail Pesanan (Admin)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

 $order_id = $_GET['id'];
require_once '../../config/database.php';

// Join tabel orders, users, dan payments
 $stmt_order = $pdo->prepare("
    SELECT orders.*, users.name AS buyer_name, users.email AS buyer_email, payments.status AS payment_status, payments.proof, payments.payment_method
    FROM orders 
    JOIN users ON orders.buyer_id = users.id
    JOIN payments ON orders.id = payments.order_id
    WHERE orders.id = ?
");
 $stmt_order->execute([$order_id]);
 $order = $stmt_order->fetch();

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Ambil list barang yang dibeli
 $stmt_items = $pdo->prepare("
    SELECT order_items.*, products.name AS product_name 
    FROM order_items 
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = ?
");
 $stmt_items->execute([$order_id]);
 $items = $stmt_items->fetchAll();

// Hitung subtotal barang (harga x qty)
 $product_total = 0;
foreach ($items as $item) {
    $product_total += ($item['price'] * $item['quantity']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #ORD-<?php echo $order_id; ?> - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .invoice-box { border: 1px dashed var(--primary-color); border-radius: 12px; }
    </style>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="orders.php" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pesanan</a>
                <h3 class="fw-bold mb-0 mt-2">Detail Pesanan #ORD-<?php echo $order_id; ?></h3>
            </div>
            <div>
                <?php if($order['payment_status'] == 'verified'): ?>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fs-6"><i class="fas fa-check-circle me-1"></i> Lunas</span>
                <?php else: ?>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fs-6"><i class="fas fa-clock me-1"></i> Pending</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- Kolom Kiri: Info Pesanan & Rincian -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4 bg-white p-4">
                    <h5 class="fw-bold mb-3">Barang yang Dibeli</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                            <thead style="background-color: #F8FAFC;">
                                <tr class="text-muted small text-uppercase">
                                    <th class="ps-3 rounded-start">Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end rounded-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9;">
                                    <!-- [KEAMANAN] XSS Prevention -->
                                    <td class="ps-3 fw-bold"><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td class="text-center text-muted"><?php echo $item['quantity']; ?></td>
                                    <td class="text-end text-muted">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                    <td class="text-end fw-semibold">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Rincian Harga -->
                    <div class="invoice-box p-3 bg-light mt-3">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Subtotal Barang</span>
                            <span class="fw-semibold">Rp <?php echo number_format($product_total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="fw-semibold" style="color: var(--secondary-color);">+ Rp <?php echo number_format($order['shipping_cost'], 0, ',', '.'); ?></span>
                        </div>
                        <hr class="my-2" style="border-style: dashed;">
                        <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                            <span>Total Pembayaran</span>
                            <span style="color: var(--accent-color);">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Info Pembeli & Bukti Bayar -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm mb-4 bg-white p-4">
                    <h5 class="fw-bold mb-3">Info Pembeli</h5>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($order['buyer_name']); ?></h6>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($order['buyer_email']); ?></p>
                        </div>
                    </div>
                    <hr>
                    <p class="small text-muted mb-1"><i class="fas fa-map-marker-alt me-2"></i>Alamat Pengiriman:</p>
                    <p class="small bg-light p-2 rounded" style="line-height: 1.6;"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                </div>

                <div class="card border-0 shadow-sm bg-white p-4">
                    <h5 class="fw-bold mb-3">Bukti Pembayaran</h5>
                    <p class="text-muted small mb-2"><i class="fas fa-credit-card me-2"></i>Metode: <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong></p>
                    <?php if ($order['proof']): ?>
                        <div class="bg-light p-3 rounded text-center mb-3">
                            <i class="fas fa-image fa-3x text-muted mb-2"></i>
                            <p class="small text-muted mb-0">Bukti transfer telah diunggah</p>
                        </div>
                        <a href="../../uploads/<?php echo $order['proof']; ?>" target="_blank" class="btn btn-utama w-100 mb-2">
                            <i class="fas fa-eye me-2"></i> Lihat Bukti Transfer
                        </a>
                    <?php else: ?>
                        <div class="bg-light p-3 rounded text-center mb-3">
                            <i class="fas fa-hourglass-half fa-3x text-muted mb-2"></i>
                            <p class="small text-muted mb-0">Menunggu bukti dari pembeli</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>