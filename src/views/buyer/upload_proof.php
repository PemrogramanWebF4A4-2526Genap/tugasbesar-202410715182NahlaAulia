<?php
// Halaman Upload Bukti Bayar (Buyer)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.html");
    exit();
}

if (!isset($_GET['order_id'])) {
    header("Location: my_orders.php");
    exit();
}

 $order_id = $_GET['order_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

    <!-- Navbar Buyer -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../public/index.php">
                <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
                <span>BookVerse</span>
            </a>
            <div class="d-flex ms-auto align-items-center">
                <span class="me-3 fw-semibold" style="color: var(--primary-color)">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="my_orders.php" class="btn btn-sm btn-outline-secondary me-2">Pesanan</a>
                <a href="../../controllers/logout.php" class="btn btn-utama btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow p-4">
                    <h3 class="mb-4 text-center">Upload Bukti Pembayaran</h3>
                    <p class="text-center text-muted">Pesanan ID: <strong>#ORD-<?php echo $order_id; ?></strong></p>
                    
                    <div class="alert alert-info text-center">
                        Terimakasih Sudah Berbelanja di BookVerse<br>
                        <h5 class="mt-2 mb-0"><strong>Selamat menjelajahi dunia baru di dalam buku ini!</strong></h5>
                    </div>

                    <!-- Form upload file -->
                    <form action="../../controllers/payment_controller.php?action=upload" method="POST" enctype="multipart/form-data">
                        <!-- Input hidden buat kirim order_id -->
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Foto Bukti Transfer</label>
                            <!-- Accept hanya image & batas max 2MB di controller -->
                            <input type="file" name="proof" class="form-control" accept="image/*" required>
                            <div class="form-text">Format: JPG, PNG, JPEG (Max 2MB)</div>
                        </div>

                        <button type="submit" class="btn btn-utama w-100 mt-3">Kirim Bukti Pembayaran</button>
                        <a href="my_orders.php" class="btn btn-outline-dark w-100 mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>