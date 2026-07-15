<?php
// Halaman Keranjang Belanja (Buyer)

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.php");
    exit();
}

// Hitung item keranjang untuk badge navbar
 $cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

// Ambil inisial nama untuk avatar dropdown
 $user_initial = strtoupper(mb_substr($_SESSION['user_name'], 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .btn-qty { width: 32px; height: 32px; padding: 0; line-height: 32px; text-align: center; }
        /* Custom Avatar & Dropdown Profil */
        .avatar-circle {
            width: 38px;
            height: 38px;
            background-color: var(--secondary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.2s;
        }
        .avatar-circle:hover {
            background-color: #9A3412;
            transform: scale(1.05);
        }
        .dropdown-menu-profile {
            width: 240px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 0;
            margin-top: 10px;
        }
        .dropdown-menu-profile .dropdown-header {
            background-color: #F8FAFC;
            border-radius: 12px 12px 0 0;
            padding: 15px;
            border-bottom: 1px solid #E2E8F0;
        }
        .dropdown-menu-profile .dropdown-item {
            padding: 10px 15px;
            font-size: 0.9rem;
            color: #334155;
        }
        .dropdown-menu-profile .dropdown-item:hover {
            background-color: #F1F5F9;
            color: var(--primary-color);
        }
    </style>
</head>
<body>

    <!-- Navbar Buyer -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../public/index.php">
                <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
                <span>BookVerse</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars fs-4" style="color: var(--primary-color)"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2 d-none d-lg-block">
                        <!-- [KEAMANAN] XSS Prevention -->
                        <span style="color: var(--primary-color); font-weight:600; font-size: 0.9rem;">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    </li>
                    <li class="nav-item me-3">
                        <a href="cart.php" style="color: var(--primary-color);" class="fs-5 position-relative">
                            <i class="fas fa-shopping-bag"></i>
                            <?php if($cart_count > 0): ?>
                            <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--secondary-color); font-size: 0.7rem; <?php if($cart_count == 0) echo 'display:none;'; ?>">
                                <?php echo $cart_count; ?>
                            </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <!-- Menu tambahan khas e-commerce -->
                    <li class="nav-item me-2 d-none d-lg-block"><a href="my_orders.php" class="btn btn-sm btn-outline-secondary">Pesanan</a></li>
                    
                    <!-- Dropdown Avatar Profil -->
                    <li class="nav-item dropdown">
                        <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar-circle">
                                <?php echo $user_initial; ?>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" data-bs-auto-close="outside">
                            <li>
                                <div class="dropdown-header">
                                    <!-- [KEAMANAN] XSS Prevention -->
                                    <h6 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                                    <small class="text-muted text-truncate d-block" style="max-width: 200px;"><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?></small>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider my-0"></li>
                            <li><a class="dropdown-item" href="my_orders.php"><i class="fas fa-box me-2 text-muted"></i> Pesanan Saya</a></li>
                            <li><a class="dropdown-item active" href="cart.php"><i class="fas fa-shopping-bag me-2 text-muted"></i> Keranjang</a></li>
                            <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-user-circle me-2 text-muted"></i> Profil Saya</a></li>
                            <li><hr class="dropdown-divider my-0"></li>
                            <li><a class="dropdown-item text-danger" href="../../controllers/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h3 class="fw-bold mb-4">🛒 Keranjang Belanja</h3>
        
        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            <div class="card border-0 shadow-sm">
                <table class="table table-borderless align-middle mb-0">
                    <thead style="background-color: #F1F5F9;">
                        <tr class="text-muted small text-uppercase">
                            <th class="py-3 ps-4">Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center" style="width: 15%">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="p-4">
                        <?php 
                        $grand_total = 0;
                        foreach ($_SESSION['cart'] as $key => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $grand_total += $subtotal;
                        ?>
                        <tr style="border-bottom: 1px solid #F1F5F9;" id="row-<?php echo $key; ?>">
                            <td class="ps-4 py-3">
                                <!-- [KEAMANAN] XSS Prevention -->
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                            </td>
                            <td class="text-center text-muted">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Tombol minus & plus via AJAX -->
                                    <button type="button" class="btn btn-outline-secondary border btn-qty" onclick="updateCart(<?php echo $key; ?>, 'decrease')">-</button>
                                    <span class="btn btn-light border fw-bold btn-qty" id="qty-<?php echo $key; ?>"><?php echo $item['quantity']; ?></span>
                                    <button type="button" class="btn btn-outline-secondary border btn-qty" onclick="updateCart(<?php echo $key; ?>, 'increase')">+</button>
                                </div>
                            </td>
                            <td class="text-end fw-bold" id="subtotal-<?php echo $key; ?>">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm text-muted p-0 m-0 border-0" onclick="removeItem(<?php echo $key; ?>)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 bg-white">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Belanja</span>
                            <span class="fw-bold fs-5" id="grand-total" style="color: var(--accent-color);">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                        </div>
                        <hr>
                        <a href="checkout.php" class="btn btn-utama w-100 mt-2">Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="text-center py-5 mt-5">
                <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Keranjang belanjamu masih kosong.</h5>
                <a href="../public/index.php" class="btn btn-utama mt-3">Mulai Belanja</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Script AJAX update qty keranjang -->
    <script>
        function updateNavbarBadge(count) {
            const badge = document.getElementById('cart-badge');
            if (count > 0) {
                badge.innerText = count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }
        function updateCart(key, type) {
            const formData = new FormData();
            formData.append('key', key);
            formData.append('type', type);

            fetch('../../controllers/cart_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('qty-' + key).innerText = data.newQty;
                    
                    const subtotalFormatted = new Intl.NumberFormat('id-ID').format(data.subtotal);
                    document.getElementById('subtotal-' + key).innerText = 'Rp ' + subtotalFormatted;
                    
                    const grandTotalFormatted = new Intl.NumberFormat('id-ID').format(data.grandTotal);
                    document.getElementById('grand-total').innerText = 'Rp ' + grandTotalFormatted;
                    
                    // Update angka badge keranjang secara langsung
                    updateNavbarBadge(data.cartCount);
                } else {
                    alert('Gagal update: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Fungsi AJAX untuk hapus item (tanpa reload halaman)
        function removeItem(key) {
            if(confirm('Hapus buku ini dari keranjang?')) {
                const formData = new FormData();
                formData.append('action', 'remove');
                formData.append('key', key);

                fetch('../../controllers/cart_api.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = document.getElementById('row-' + key);
                        row.style.transition = "opacity 0.3s";
                        row.style.opacity = "0";
                        setTimeout(() => row.remove(), 300);
                        
                        // Update total harga secara real-time
                        const grandTotalFormatted = new Intl.NumberFormat('id-ID').format(data.grandTotal);
                        document.getElementById('grand-total').innerText = 'Rp ' + grandTotalFormatted;

                        // Update angka badge keranjang secara langsung
                        updateNavbarBadge(data.cartCount);

                        // Cek jika keranjang sudah benar-benar kosong, reload untuk menampilkan pesan "Keranjang Kosong"
                        if (data.cartCount === 0) {
                            setTimeout(() => location.reload(), 400);
                        } else {
                            const rows = document.querySelectorAll('tbody tr');
                            if (rows.length === 0) {
                                setTimeout(() => location.reload(), 400);
                            }
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>

</body>
</html>