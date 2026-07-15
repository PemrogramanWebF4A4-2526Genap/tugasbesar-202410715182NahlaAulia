<?php
// Halaman Utama (Katalog Buku)

session_start();
require_once '../../config/database.php';
require_once '../../models/ProductModel.php';
require_once '../../models/CategoryModel.php';

// Hitung item keranjang untuk badge navbar
 $cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}

 $productModel = new ProductModel($pdo);
 $categoryModel = new CategoryModel($pdo);

 $categories = $categoryModel->getAllCategories();

// Logika Pencarian & Filter
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $keyword = $_GET['search'];
    $products = $productModel->searchProducts($keyword);
} elseif (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    $category_id = $_GET['category_id'];
    $products = $productModel->getProductsByCategory($category_id);
} else {
    $products = $productModel->getAllProducts();
}

// Ambil inisial nama untuk avatar dropdown
 $user_initial = isset($_SESSION['user_name']) ? strtoupper(mb_substr($_SESSION['user_name'], 0, 1)) : 'U';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookVerse - Temukan Bacaan Terbaikmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-section { 
            background-color: var(--primary-color);
            color: white;
            padding: 60px 0;
        }
        
        /* Kategori Pill */
        .category-pill {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 50px;
            background-color: #F1F5F9;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid #E2E8F0;
        }
        .category-pill:hover, .category-pill.active {
            background-color: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }

        /* Kartu Produk */
        .product-card { 
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .product-card img { 
            height: 220px;
            object-fit: cover; 
            border-radius: 8px 8px 0 0;
        }
        .badge-category {
            background-color: #F1F5F9;
            color: var(--secondary-color);
            font-weight: 600;
            font-size: 0.65rem;
        }
        .product-title {
            font-size: 0.9rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 2.5em;
        }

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

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
                <span>BookVerse</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars fs-4" style="color: var(--primary-color)"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex mx-auto w-50" action="index.php" method="GET">
                    <div class="input-group">
                        <input class="form-control bg-light border-0" type="search" name="search" placeholder="Cari judul buku, penulis..." aria-label="Search" style="border-radius: 8px 0 0 8px;">
                        <button class="btn" style="background-color: var(--primary-color); color: white; border-radius: 0 8px 8px 0;" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item me-2 d-none d-lg-block">
                            <!-- [KEAMANAN] XSS Prevention -->
                            <span style="color: var(--primary-color); font-weight:600; font-size: 0.9rem;">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </li>
                        <li class="nav-item me-3">
                            <a href="../buyer/cart.php" style="color: var(--primary-color);" class="fs-5 position-relative">
                                <i class="fas fa-shopping-bag"></i>
                                <?php if($cart_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--secondary-color); font-size: 0.7rem;">
                                        <?php echo $cart_count; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <!-- Menu tambahan khas e-commerce -->
                        <li class="nav-item me-2 d-none d-lg-block"><a href="../buyer/my_orders.php" class="btn btn-sm btn-outline-secondary">Pesanan</a></li>
                        
                        <!-- Dropdown Avatar Profil -->
                        <li class="nav-item dropdown">
                            <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar-circle">
                                    <?php echo $user_initial; ?>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                                <li>
                                    <div class="dropdown-header">
                                        <!-- [KEAMANAN] XSS Prevention -->
                                        <h6 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                                        <small class="text-muted text-truncate d-block" style="max-width: 200px;"><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?></small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider my-0"></li>
                                <li><a class="dropdown-item" href="../buyer/my_orders.php"><i class="fas fa-box me-2 text-muted"></i> Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="../buyer/dashboard.php"><i class="fas fa-user-circle me-2 text-muted"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider my-0"></li>
                                <li><a class="dropdown-item text-danger" href="../../controllers/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item me-3">
                            <a href="login.php" class="nav-link text-decoration-none fw-semibold" style="color: var(--primary-color)">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a href="register.php" class="btn btn-utama btn-sm">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container text-center">
            <h1 class="display-5 fw-800 mb-3" style="letter-spacing: -1px;">Rayakan Cerita Barumu</h1>
            <p class="lead mb-4 opacity-75">Dapatkan buku-buku terbaru dengan promo terbatas. Selami dunia tanpa batas.</p>
            <a href="index.php" class="btn btn-utama btn-lg px-5">Mulai Jelajahi</a>
        </div>
    </header>

    <!-- Kategori -->
    <section class="container py-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="fw-bold me-2" style="font-size: 0.9rem;">Kategori:</span>
            <a href="index.php" class="category-pill <?php echo !isset($_GET['category_id']) && !isset($_GET['search']) ? 'active' : ''; ?>">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="index.php?category_id=<?php echo $cat['id']; ?>" class="category-pill <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'active' : ''; ?>">
                <!-- [KEAMANAN] XSS Prevention -->
                <?php echo htmlspecialchars($cat['name']); ?>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Katalog Buku -->
    <section id="katalog" class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                <h5 class="fw-bold mb-0">Hasil Pencarian: "<?php echo htmlspecialchars($_GET['search']); ?>"</h5>
            <?php elseif (isset($_GET['category_id']) && !empty($categories)): ?>
                <?php 
                    $current_cat_name = 'Kategori';
                    foreach($categories as $c) { 
                        if($c['id'] == $_GET['category_id']) {
                            $current_cat_name = $c['name']; 
                            break;
                        }
                    } 
                ?>
                <h5 class="fw-bold mb-0">Kategori: <?php echo htmlspecialchars($current_cat_name); ?></h5>
            <?php else: ?>
                <h5 class="fw-bold mb-0">Rekomendasi Untukmu</h5>
            <?php endif; ?>
        </div>
        
        <div class="row g-3">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                        <div class="card product-card h-100">
                            <img src="../../uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Cover">
                            <div class="card-body d-flex flex-column p-2">
                                <span class="badge badge-category align-self-start mb-1 px-2 py-1 rounded-pill"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <!-- [KEAMANAN] XSS Prevention -->
                                <h6 class="card-title fw-bold mb-1 product-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                                <p class="text-muted mb-2" style="font-size: 0.7rem;">Stok: <?php echo $product['stock']; ?></p>
                                <h6 class="mt-auto mb-2" style="font-size: 0.95rem; color: var(--secondary-color);">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h6>
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-utama w-100 py-1" style="font-size: 0.8rem;">Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">
                    <h5>Buku tidak ditemukan.</h5>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-5 mt-4" style="background-color: white; border-top: 1px solid #E2E8F0;">
        <div class="container">
            <h5 class="fw-bold" style="color: var(--primary-color);">BookVerse</h5>
            <p class="small text-muted mb-0">&copy; 2024 BookVerse. Tugas Besar Pemrograman Web.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>