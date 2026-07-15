<?php
// Halaman Detail Pembayaran (Menampilkan No Rek / QRIS sebelum upload bukti)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.php");
    exit();
}

// Cek apakah ada data pembayaran yang pending dari checkout
if (!isset($_SESSION['pending_payment'])) {
    header("Location: cart.php");
    exit();
}

 $payment = $_SESSION['pending_payment'];
 $invoice = $payment['invoice'];
 $grand_total = $payment['grand_total'];
 $method = $payment['payment_method'];
 $order_id = $payment['order_id'];

// Tentukan detail bayar berdasarkan metode yang dipilih
 $bank_target = "";
 $account_number = "";
 $instructions = [];
 $show_qris = false;

// Logika mapping metode pembayaran
if (strpos($method, 'BCA') !== false) {
    $bank_target = "Bank BCA";
    $account_number = "1234567890 a.n BookVerse";
    $instructions = [
        "Buka aplikasi M-BCA atau ATM BCA terdekat.",
        "Pilih menu <strong>Transaksi Lainnya > Transfer > ke Rekening BCA</strong>.",
        "Masukkan nomor rekening: <strong>1234567890</strong>.",
        "Masukkan jumlah transfer <strong>persis</strong> sesuai total di bawah.",
        "Konfirmasi transfer hingga muncul notifikasi sukses."
    ];
} elseif (strpos($method, 'Mandiri') !== false) {
    $bank_target = "Bank Mandiri";
    $account_number = "0987654321 a.n BookVerse";
    $instructions = [
        "Buka aplikasi Livin' by Mandiri atau ATM Mandiri.",
        "Pilih menu <strong>Bayar > Buat Virtual Account</strong>.",
        "Masukkan nomor rekening: <strong>0987654321</strong>.",
        "Masukkan jumlah transfer <strong>persis</strong> sesuai total di bawah.",
        "Konfirmasi transfer hingga muncul notifikasi sukses."
    ];
} elseif (strpos($method, 'BNI') !== false) {
    $bank_target = "Bank BNI";
    $account_number = "1122334455 a.n BookVerse";
    $instructions = [
        "Buka aplikasi BNI Mobile Banking atau ATM BNI.",
        "Pilih menu <strong>Transfer > Virtual Account Billing</strong>.",
        "Masukkan nomor rekening: <strong>1122334455</strong>.",
        "Masukkan jumlah transfer <strong>persis</strong> sesuai total di bawah.",
        "Konfirmasi transfer hingga muncul notifikasi sukses."
    ];
} elseif ($method === 'QRIS') {
    $show_qris = true;
    $instructions = [
        "Buka aplikasi E-Wallet (GoPay, OVO, ShopeePay, DANA).",
        "Pilih menu <strong>Scan QR</strong> atau <strong>Pay</strong>.",
        "Arahkan kamera ke QR Code di bawah ini.",
        "Pastikan nominal yang muncul sudah <strong>sesuai</strong> dengan total di bawah.",
        "Konfirmasi pembayaran hingga muncul notifikasi sukses."
    ];
} else {
    // Fallback untuk E-wallet lain
    $instructions = [
        "Buka aplikasi E-Wallet yang Anda pilih.",
        "Cari menu <strong>Pay</strong> atau <strong>Transfer</strong>.",
        "Lakukan pembayaran dengan nominal persis sesuai total di bawah.",
        "Konfirmasi pembayaran hingga muncul notifikasi sukses."
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .invoice-box { 
            border: 2px dashed var(--primary-color); 
            border-radius: 12px; 
            background-color: #F8FAFC;
        }
        .qr-container {
            background: white;
            padding: 15px;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .step-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        .step-num {
            background-color: var(--secondary-color);
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
            margin-right: 12px;
            flex-shrink: 0;
            margin-top: 2px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../public/index.php">
                <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
                BookVerse
            </a>
            <div class="d-flex ms-auto align-items-center">
                <span class="me-3 fw-semibold" style="color: var(--primary-color)">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <!-- Header Detail Pembayaran -->
                <div class="text-center mb-4">
                    <div class="bg-white p-3 rounded-circle shadow-sm d-inline-block mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-file-invoice-dollar fa-2x" style="color: var(--secondary-color);"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Detail Pembayaran</h4>
                    <p class="text-muted small mb-0">Silakan selesaikan pembayaran sebelum batas waktu</p>
                </div>

                <!-- Box Invoice & Total -->
                <div class="invoice-box p-4 mb-4 text-center">
                    <p class="text-muted small mb-1">Nomor Invoice</p>
                    <!-- [KEAMANAN] XSS Prevention -->
                    <h4 class="fw-bold mb-3" style="color: var(--primary-color); letter-spacing: 1px;"><?php echo htmlspecialchars($invoice); ?></h4>
                    
                    <p class="text-muted small mb-1">Metode Pembayaran</p>
                    <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($method); ?></h5>
                    
                    <p class="text-muted small mb-1">Total Yang Harus Dibayar</p>
                    <h3 class="fw-bold" style="color: var(--accent-color);">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></h3>
                </div>

                <!-- Jika Metode Virtual Account -->
                <?php if (!$show_qris && $bank_target !== ""): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-university me-2 text-muted"></i> Transfer ke Rekening <?php echo $bank_target; ?></h6>
                        <div class="bg-light p-3 rounded text-center mb-4">
                            <p class="text-muted small mb-1">Nomor Rekening Tujuan</p>
                            <h3 class="fw-bold" style="letter-spacing: 2px;"><?php echo $account_number; ?></h3>
                        </div>
                        
                        <p class="fw-bold small mb-3">Cara Membayar:</p>
                        <ul class="list-unstyled step-list">
                            <?php 
                            $no_urut = 1; 
                            foreach ($instructions as $step): 
                            ?>
                                <li>
                                    <div class="step-num"><?php echo $no_urut; ?></div>
                                    <div class="small text-muted"><?php echo $step; ?></div>
                                </li>
                            <?php 
                                $no_urut++; 
                            endforeach; 
                            ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Jika Metode QRIS -->
                <?php if ($show_qris): ?>
                <div class="card border-0 shadow-sm mb-4 text-center">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-qrcode me-2 text-muted"></i> Scan QR Code</h6>
                        <p class="text-muted small mb-3">Gunakan aplikasi E-Wallet untuk memindai QR Code di bawah ini</p>
                        
                        <div class="qr-container mb-3">
                            <img src="../../assets/images/qris_placeholder.jpeg" alt="QRIS Code" style="width: 200px; height: 200px; object-fit: contain;">
                        </div>
                        
                        <p class="fw-bold small mb-3 mt-4">Cara Membayar:</p>
                        <ul class="list-unstyled step-list text-start px-3">
                            <?php 
                            $no_urut = 1; 
                            foreach ($instructions as $step): 
                            ?>
                                <li>
                                    <div class="step-num"><?php echo $no_urut; ?></div>
                                    <div class="small text-muted"><?php echo $step; ?></div>
                                </li>
                            <?php 
                                $no_urut++; 
                            endforeach; 
                            ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Tombol Aksi -->
                <div class="d-grid gap-2 mt-4 pb-5">
                    <a href="upload_proof.php?order_id=<?php echo $order_id; ?>" class="btn btn-utama btn-lg py-3">
                        <i class="fas fa-check-circle me-2"></i> Saya Sudah Transfer / Bayar
                    </a>
                    <a href="../public/index.php" class="btn btn-light text-muted">
                        Kembali Belanja
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>