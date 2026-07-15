<?php
// Halaman Profil Pembeli

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';

// Ambil data user dari database
 $user_id = $_SESSION['user_id'];
 $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$user_id]);
 $user_data = $stmt->fetch();

// Hitung total pesanan & items di keranjang
 $stmt_orders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ?");
 $stmt_orders->execute([$user_id]);
 $total_orders = $stmt_orders->fetchColumn();

 $cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .profile-sidebar {
            background-color: white;
            border-radius: 12px;
            border: 1px solid #E2E8F0;
            padding: 0;
            overflow: hidden;
        }
        .profile-sidebar .profile-header {
            background-color: var(--primary-color);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            background-color: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            border: 3px solid rgba(255,255,255,0.5);
        }
        .profile-menu a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #64748B;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid #F1F5F9;
            transition: 0.2s;
        }
        .profile-menu a:hover, .profile-menu a.active {
            background-color: #FFF7ED;
            color: var(--secondary-color);
            border-left: 4px solid var(--secondary-color);
        }
        .profile-menu a i { width: 25px; margin-right: 15px; text-align: center; }
        
        .profile-content {
            background-color: white;
            border-radius: 12px;
            border: 1px solid #E2E8F0;
            padding: 30px;
        }
        .info-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <!-- Navbar Buyer -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../public/index.php">
                <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
                <span>BookVerse</span>
            </a>
            <div class="d-flex ms-auto align-items-center">
                <!-- [KEAMANAN] XSS Prevention -->
                <span class="me-3 fw-semibold" style="color: var(--primary-color)">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="cart.php" class="me-3 fs-5 position-relative" style="color: var(--primary-color)">
                    <i class="fas fa-shopping-bag"></i>
                    <?php if($cart_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--secondary-color); font-size: 0.7rem;">
                        <?php echo $cart_count; ?>
                    </span>
                    <?php endif; ?>
                </a>
                <a href="../../controllers/logout.php" class="btn btn-utama btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-4">
            <!-- Sidebar Kiri (Menu Profil) -->
            <div class="col-lg-3">
                <div class="profile-sidebar">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($user_data['name']); ?></h5>
                        <small class="opacity-75">Member Sejak <?php echo date('M Y', strtotime($user_data['created_at'])); ?></small>
                    </div>
                    <div class="profile-menu mt-2">
                        <a href="dashboard.php" class="active">
                            <i class="fas fa-user-circle"></i> Profil Saya
                        </a>
                        <a href="my_orders.php">
                            <i class="fas fa-box"></i> Pesanan Saya 
                            <span class="badge bg-secondary bg-opacity-10 text-secondary float-end mt-1"><?php echo $total_orders; ?></span>
                        </a>
                        <a href="../../controllers/logout.php" style="color: #DC2626; border-bottom: none;">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>

            <!-- Konten Kanan (Data Profil) -->
            <div class="col-lg-9">
                <div class="profile-content">
                    <h5 class="fw-bold mb-4">Informasi Akun</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted text-uppercase fw-semibold">Nama Lengkap</small>
                                <h6 class="mb-0 mt-1 fw-bold text-dark"><?php echo htmlspecialchars($user_data['name']); ?></h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted text-uppercase fw-semibold">Alamat Email</small>
                                <h6 class="mb-0 mt-1 fw-bold text-dark"><?php echo htmlspecialchars($user_data['email']); ?></h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted text-uppercase fw-semibold">Status Akun</small>
                                <h6 class="mb-0 mt-1"><span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Aktif</span></h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted text-uppercase fw-semibold">Bergabung Sejak</small>
                                <h6 class="mb-0 mt-1 fw-bold text-dark"><?php echo date('d F Y', strtotime($user_data['created_at'])); ?></h6>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">Ingin mulai berbelanja?</h6>
                            <p class="text-muted small mb-0">Temukan ribuan buku menarik di katalog kami.</p>
                        </div>
                        <a href="../public/index.php" class="btn btn-utama px-4">
                            <i class="fas fa-shopping-bag me-2"></i>Jelajahi Toko
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>