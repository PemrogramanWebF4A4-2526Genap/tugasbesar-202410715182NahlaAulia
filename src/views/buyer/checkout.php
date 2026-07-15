<?php
// Halaman Checkout (Buyer)

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.php");
    exit();
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}

 $buyer_name = $_SESSION['user_name'];
 $cart = $_SESSION['cart'];

// Query database untuk mengambil gambar cover buku berdasarkan ID di cart
require_once '../../config/database.php';
require_once '../../models/ProductModel.php';
 $productModel = new ProductModel($pdo);

 $cart_with_images = [];
 $cart_total = 0;
foreach ($cart as $item) {
    $product_detail = $productModel->getProductById($item['id']);
    $cart_with_images[] = [
        'id' => $item['id'],
        'name' => $item['name'],
        'price' => $item['price'],
        'quantity' => $item['quantity'],
        'image' => $product_detail ? $product_detail['image'] : 'default.png'
    ];
    $cart_total += ($item['price'] * $item['quantity']);
}

// [SYSTEM OTOMASI] Default ongkir JNE buat perhitungan awal
 $default_shipping = 15000; 
 $initial_grand_total = $cart_total + $default_shipping;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .form-control:focus, .form-check-input:checked { border-color: var(--primary-color); box-shadow: none; }
        
        /* Custom Card Checkout */
        .checkout-card {
            background-color: white;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 20px;
        }
        .checkout-card h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .checkout-card h5 i { color: var(--secondary-color); }

        /* Custom Select Payment (Dropdown Gramedia Style) */
        .payment-dropdown {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 15px;
            background-color: white;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.2s;
        }
        .payment-dropdown:hover { border-color: var(--primary-color); }
        .payment-dropdown.text-muted { color: #94a3b8 !important; }

        /* Product Item in Summary */
        .summary-product-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #E2E8F0;
        }
        .summary-product-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .summary-product-img {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
        }

        /* Modal Payment Options */
        .payment-option {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .payment-option:hover { border-color: var(--primary-color); background-color: #F8FAFC; }
        .payment-option img, .payment-option .bank-logo {
            width: 60px;
            height: 30px;
            object-fit: contain;
            background-color: #f1f5f9;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
            color: #334155;
        }
    </style>
</head>
<body style="background-color: #F8FAFC;">

    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
            <a class="navbar-brand" href="../public/index.php">BookVerse</a>
            <div class="d-flex ms-auto align-items-center">
                <span class="fw-semibold" style="color: var(--primary-color)"><i class="fas fa-lock me-1"></i> Checkout</span>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <form id="checkoutForm" action="../../controllers/checkout_controller.php" method="POST">
            <div class="row g-4">
                
                <!-- Kolom Kiri: Alamat & Pengiriman -->
                <div class="col-lg-8">
                    
                    <!-- Alamat Pengiriman -->
                    <div class="checkout-card">
                        <h5><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h5>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small text-muted">Nama Penerima</label>
                                <!-- [KEAMANAN] XSS Prevention -->
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="receiver_name" class="form-control bg-light border-start-0" value="<?php echo htmlspecialchars($buyer_name); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small text-muted">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                    <input type="text" name="phone" class="form-control bg-light border-start-0" placeholder="081234567890" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Alamat Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-home text-muted"></i></span>
                                <textarea name="address" class="form-control bg-light border-start-0" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small text-muted">Kota</label>
                                <input type="text" name="city" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control bg-light" required>
                            </div>
                        </div>
                    </div>

                    <!-- Pengiriman -->
                    <div class="checkout-card">
                        <h5><i class="fas fa-truck"></i> Pengiriman</h5>
                        <div class="form-check mb-2 p-0">
                            <input class="form-check-input me-2" type="radio" name="shipping_cost" id="jne" value="15000" checked>
                            <label class="form-check-label w-100" for="jne">
                                <div class="d-flex justify-content-between border rounded p-3 bg-light">
                                    <div>
                                        <strong>JNE Reguler</strong> <br>
                                        <small class="text-muted">Estimasi tiba 3-4 Hari</small>
                                    </div>
                                    <span class="fw-bold">Rp 15.000</span>
                                </div>
                            </label>
                        </div>
                        <div class="form-check p-0">
                            <input class="form-check-input me-2" type="radio" name="shipping_cost" id="jnt" value="20000">
                            <label class="form-check-label w-100" for="jnt">
                                <div class="d-flex justify-content-between border rounded p-3 bg-light">
                                    <div>
                                        <strong>J&T Express</strong> <br>
                                        <small class="text-muted">Estimasi tiba 2-3 Hari</small>
                                    </div>
                                    <span class="fw-bold">Rp 20.000</span>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan: Ringkasan Pesanan -->
                <div class="col-lg-4">
                    <div class="checkout-card sticky-top" style="top: 80px;">
                        <h5 class="mb-3"><i class="fas fa-shopping-bag"></i> Ringkasan Pesanan</h5>
                        
                        <!-- List Produk dengan Cover -->
                        <div class="mb-3" style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($cart_with_images as $item): ?>
                                <div class="summary-product-item">
                                    <img src="../../uploads/<?php echo htmlspecialchars($item['image']); ?>" class="summary-product-img" alt="Cover">
                                    <div class="flex-grow-1">
                                        <!-- [KEAMANAN] XSS Prevention -->
                                        <p class="mb-1 small fw-bold text-truncate"><?php echo htmlspecialchars($item['name']); ?></p>
                                        <p class="mb-0 small text-muted"><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                    </div>
                                    <div class="text-end">
                                        <small class="fw-bold">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>

                        <!-- Rincian Harga -->
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Subtotal Produk</span>
                            <span id="subtotal-display" class="fw-semibold">Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span id="ongkir-display" class="fw-semibold" style="color: var(--secondary-color);">Rp 15.000</span>
                        </div>
                        
                        <hr style="border-style: dashed;">
                        
                        <div class="d-flex justify-content-between fw-bold mb-4">
                            <span>Total Pembayaran</span>
                            <span id="grand-total-display" style="color: var(--accent-color);">Rp <?php echo number_format($initial_grand_total, 0, ',', '.'); ?></span>
                        </div>

                        <!-- Dropdown Pilih Pembayaran (Trigger Modal) -->
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Metode Pembayaran</label>
                            <input type="hidden" name="payment_method" id="selectedPaymentInput" value="" required>
                            <div class="payment-dropdown text-muted" data-bs-toggle="modal" data-bs-target="#paymentModal" id="paymentDropdownTrigger">
                                <span id="paymentDropdownText">Pilih Metode Pembayaran</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>

                        <!-- Tombol Bayar -->
                        <button type="submit" id="btnSubmitCheckout" class="btn btn-utama w-100 py-2 fs-6" disabled>
                            <i class="fas fa-lock me-2"></i> Bayar Sekarang
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <!-- Modal Pilihan Pembayaran -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 12px; border: none;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel">Metode Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <!-- Virtual Account -->
                    <p class="text-muted small fw-bold text-uppercase mb-3">Virtual Account</p>
                    <div class="payment-option" onclick="selectPayment('Virtual Account BCA', 'Virtual Account BCA')">
                        <div class="bank-logo" style="background-color: #003d79; color: white;">BCA</div>
                        <div>
                            <strong class="small">Virtual Account BCA</strong><br>
                            <small class="text-muted">Bayar melalui ATM, M-Banking, atau Internet Banking BCA</small>
                        </div>
                    </div>
                    <div class="payment-option" onclick="selectPayment('Virtual Account Mandiri', 'Virtual Account Mandiri')">
                        <div class="bank-logo" style="background-color: #003366; color: white;">MDR</div>
                        <div>
                            <strong class="small">Virtual Account Mandiri</strong><br>
                            <small class="text-muted">Bayar melalui ATM, M-Banking Mandiri</small>
                        </div>
                    </div>
                    <div class="payment-option" onclick="selectPayment('Virtual Account BNI', 'Virtual Account BNI')">
                        <div class="bank-logo" style="background-color: #ec6726; color: white;">BNI</div>
                        <div>
                            <strong class="small">Virtual Account BNI</strong><br>
                            <small class="text-muted">Bayar melalui ATM, M-Banking BNI</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- E-Wallet / QRIS -->
                    <p class="text-muted small fw-bold text-uppercase mb-3">E-Wallet & QRIS</p>
                    <div class="payment-option" onclick="selectPayment('QRIS', 'QRIS')">
                        <div class="bank-logo"><i class="fas fa-qrcode fa-lg"></i></div>
                        <div>
                            <strong class="small">QRIS</strong><br>
                            <small class="text-muted">Scan QR menggunakan aplikasi E-Wallet (GoPay, OVO, Dana, ShopeePay)</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- [SYSTEM OTOMASI] Script auto-calculate ongkir real-time -->
    <script>
        const cartTotal = <?php echo $cart_total; ?>;
        const radioButtons = document.querySelectorAll('input[name="shipping_cost"]');
        const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

        radioButtons.forEach(radio => {
            radio.addEventListener('change', function() {
                const ongkir = parseInt(this.value);
                const grandTotal = cartTotal + ongkir;
                document.getElementById('ongkir-display').innerText = 'Rp ' + formatRupiah(ongkir);
                document.getElementById('grand-total-display').innerText = 'Rp ' + formatRupiah(grandTotal);
            });
        });

        // Logic Dropdown & Modal Payment
        function selectPayment(methodName, methodValue) {
            // Ubah teks dropdown
            document.getElementById('paymentDropdownText').innerText = methodName;
            document.getElementById('paymentDropdownText').classList.remove('text-muted');
            document.getElementById('paymentDropdownTrigger').style.borderColor = 'var(--primary-color)';
            
            // Set value ke hidden input
            document.getElementById('selectedPaymentInput').value = methodValue;
            
            // Aktifkan tombol bayar
            document.getElementById('btnSubmitCheckout').disabled = false;
            document.getElementById('btnSubmitCheckout').classList.remove('disabled');

            // Tutup modal
            var myModalEl = document.getElementById('paymentModal');
            var modal = bootstrap.Modal.getInstance(myModalEl);
            modal.hide();
        }

        // Validasi form jika tombol bayar diklik tanpa pilih metode
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            if(document.getElementById('selectedPaymentInput').value === "") {
                e.preventDefault();
                alert('Silakan pilih Metode Pembayaran terlebih dahulu.');
            }
        });
    </script>
</body>
</html>