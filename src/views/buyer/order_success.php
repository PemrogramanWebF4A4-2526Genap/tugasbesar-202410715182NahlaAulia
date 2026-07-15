<?php
// Halaman Sukses Checkout

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.php");
    exit();
}

 $invoice = isset($_GET['invoice']) ? $_GET['invoice'] : 'Tidak Diketahui';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="../public/index.php">BookVerse</a>
            <div class="d-flex ms-auto align-items-center">
                <!-- [KEAMANAN] XSS Prevention -->
                <span class="me-3 fw-semibold" style="color: var(--primary-color)">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="cart.php" class="me-3 fs-5" style="color: var(--primary-color)"><i class="fas fa-shopping-bag"></i></a>
                <a href="my_orders.php" class="btn btn-sm btn-outline-secondary me-2">Pesanan</a>
                <a href="../../controllers/logout.php" class="btn btn-utama btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card border-0 shadow-sm p-5 bg-white" style="border-radius: 16px;">
                    <i class="fas fa-check-circle text-success fa-4x mb-4"></i>
                    <h2 class="fw-bold">Pesanan Berhasil!</h2>
                    <p class="text-muted mt-3 mb-4">Terima kasih telah berbelanja di BookVerse. Pesanan Anda sedang kami proses.</p>
                    
                    <div class="bg-light p-3 rounded-3 mb-4" style="border: 1px dashed var(--primary-color);">
                        <p class="text-muted small mb-1">Nomor Invoice Anda</p>
                        <!-- [KEAMANAN] XSS Prevention -->
                        <h3 class="fw-bold" style="color: var(--secondary-color); letter-spacing: 1px;"><?php echo htmlspecialchars($invoice); ?></h3>
                    </div>
                    
                    <p class="small text-muted mb-4">Silakan lakukan pembayaran sesuai metode yang dipilih. Pesanan Anda akan diproses setelah pembayaran dikonfirmasi.</p>
                    
                    <div class="d-grid gap-2">
                        <!-- Arahin ke halaman pesanan buat upload bukti -->
                        <a href="my_orders.php" class="btn btn-utama btn-lg">
                            <i class="fas fa-upload me-2"></i> Upload Bukti Pembayaran
                        </a>
                        <a href="../public/index.php" class="btn btn-light text-muted">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>