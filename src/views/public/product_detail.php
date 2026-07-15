<?php
// Halaman Detail Produk (Katalog)

session_start(); 
require_once '../../config/database.php';
require_once '../../models/ProductModel.php';

 $productModel = new ProductModel($pdo);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

 $product_id = $_GET['id'];
 $product = $productModel->getProductById($product_id);

if (!$product) {
    header("Location: index.php");
    exit();
}

// Ambil review produk ini
 $stmt_reviews = $pdo->prepare("
    SELECT reviews.*, users.name AS user_name 
    FROM reviews 
    JOIN users ON reviews.user_id = users.id 
    WHERE reviews.product_id = ? 
    ORDER BY reviews.created_at DESC
");
 $stmt_reviews->execute([$product_id]);
 $reviews = $stmt_reviews->fetchAll();

// Hitung rata-rata rating
 $avg_rating = 0;
if (count($reviews) > 0) {
    $total_rating = 0;
    foreach ($reviews as $r) { $total_rating += $r['rating']; }
    $avg_rating = $total_rating / count($reviews);
}

// Hitung item keranjang buat badge navbar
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
    <!-- [KEAMANAN] XSS Prevention di title -->
    <title><?php echo htmlspecialchars($product['name']); ?> - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        
        /* Layout Produk */
        .product-image-container {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-img { 
            max-height: 320px; 
            object-fit: contain; 
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .product-info h2 { font-size: 1.5rem; }
        .product-price { font-size: 1.4rem; font-weight: 800; color: var(--accent-color); }
        
        /* Box Deskripsi */
        .product-desc-box {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            font-size: 0.9rem;
            line-height: 1.6;
            color: #334155;
            max-height: 180px;
            overflow-y: auto; 
        }

        /* Tabel Detail Buku */
        .detail-table td { 
            padding: 6px 10px; 
            font-size: 0.85rem; 
            border: none; 
            vertical-align: top;
        }
        .detail-table .label-col {
            color: #64748b; 
            width: 30%;
            font-weight: 500;
        }
        .detail-table .value-col {
            color: #1e293b;
            font-weight: 500;
        }

        /* Rating Bintang Input */
        .star-rating-input { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; }
        .star-rating-input input { display: none; }
        .star-rating-input label { font-size: 1.5rem; color: #e2e8f0; cursor: pointer; }
        .star-rating-input label:hover,
        .star-rating-input label:hover ~ label,
        .star-rating-input input:checked ~ label { color: #f59e0b; }

        /* Review Section */
        .review-card { border-radius: 8px; border: 1px solid #E2E8F0; }
        .review-photo { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; margin-right: 8px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <img src="../../assets/images/logo.png" alt="BookVerse Logo" height="40" class="me-2 rounded-circle">
            <a class="navbar-brand" href="index.php">BookVerse</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars fs-4" style="color: var(--primary-color)"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item me-3">
                            <!-- [KEAMANAN] XSS Prevention -->
                            <span style="color: var(--primary-color); font-weight:600;">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </li>
                        <li class="nav-item me-3">
                            <a href="../buyer/cart.php" style="color: var(--primary-color);" class="fs-5 position-relative">
                                <i class="fas fa-shopping-bag"></i>
                                <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--secondary-color); font-size: 0.7rem; <?php if($cart_count == 0) echo 'display:none;'; ?>">
                                    <?php echo $cart_count; ?>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item me-2"><a href="../buyer/my_orders.php" class="btn btn-sm btn-outline-secondary">Pesanan</a></li>
                        <li class="nav-item"><a href="../../controllers/logout.php" class="btn btn-utama btn-sm">Logout</a></li>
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

    <!-- Detail Produk -->
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php?category_id=<?php echo $product['category_id']; ?>" class="text-decoration-none text-muted"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm p-4 mb-5 bg-white">
            <div class="row align-items-center">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="product-image-container">
                        <img src="../../uploads/<?php echo $product['image']; ?>" class="product-img img-fluid" alt="Cover Buku">
                    </div>
                </div>
                <div class="col-md-8 product-info">
                    <span class="badge badge-category align-self-start mb-2 px-2 py-1 rounded-pill" style="background-color: #F1F5F9; color: var(--text-dark); font-weight: 600; font-size: 0.75rem;"><?php echo $product['category_name']; ?></span>

                    <!-- Penulis -->
                    <p class="mb-1" style="font-size: 0.95rem; color: #64748b;">
                        <strong class="text-dark"><?php echo htmlspecialchars($product['author'] ?? 'Tidak Diketahui'); ?></strong>
                    </p>

                    <!-- Judul Buku -->
                    <!-- [KEAMANAN] XSS Prevention -->
                    <h2 class="fw-bold mb-2" style="color: var(--primary-color);"><?php echo htmlspecialchars($product['name']); ?></h2>
 
                    <!-- Rating rata-rata -->
                    <div class="mb-3">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo ($i <= round($avg_rating)) ? 'fas' : 'far'; ?> fa-star text-warning"></i>
                        <?php endfor; ?>
                        <span class="text-muted ms-1" style="font-size: 0.85rem;">(<?php echo number_format($avg_rating, 1); ?> / 5 - <?php echo count($reviews); ?> ulasan)</span>
                    </div>

                    <div class="product-price my-3">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                    
                    <p class="text-muted mb-3" style="font-size: 0.9rem;"><i class="fas fa-box me-2"></i>Stok Tersedia: <strong class="text-dark"><?php echo $product['stock']; ?></strong></p>
                    
                  <h6 class="fw-bold mb-2">Deskripsi</h6>
                    <div class="product-desc-box mb-4">
                        <!-- [KEAMANAN] XSS Prevention & nl2br buat jarak paragraf -->
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>

                    <!-- BAGIAN DETAIL BUKU -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3" style="font-size: 1rem;">Detail Buku</h6>
                        <table class="table table-sm table-borderless detail-table mb-0">
                            <tbody>
                                <tr>
                                    <td class="label-col">Penerbit</td>
                                    <td class="value-col">: <?php echo htmlspecialchars($product['publisher'] ?? '-'); ?></td>
                                </tr>
                                <tr>
                                    <td class="label-col">Tanggal Terbit</td>
                                    <td class="value-col">: <?php echo isset($product['publish_date']) && $product['publish_date'] != '0000-00-00' ? date('d M Y', strtotime($product['publish_date'])) : '-'; ?></td>
                                </tr>
                                <tr>
                                    <td class="label-col">ISBN</td>
                                    <td class="value-col">: <?php echo htmlspecialchars($product['isbn'] ?? '-'); ?></td>
                                </tr>
                                <tr>
                                    <td class="label-col">Jumlah Halaman</td>
                                    <td class="value-col">: <?php echo isset($product['pages']) && $product['pages'] > 0 ? $product['pages'] . ' halaman' : '-'; ?></td>
                                </tr>
                                <tr>
                                    <td class="label-col">Bahasa</td>
                                    <td class="value-col">: <?php echo htmlspecialchars($product['language'] ?? 'Indonesia'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Form add to cart via AJAX -->
                    <form id="add-to-cart-form" method="POST" class="mt-3">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                        <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                        <div class="row align-items-center">
                            <div class="col-md-2 mb-3 mb-md-0">
                                <input type="number" name="quantity" class="form-control text-center bg-light border-0 py-2" value="1" min="1" required>
                            </div>
                            <div class="col-md-5">
                                <button type="submit" class="btn btn-utama w-100 py-2"><i class="fas fa-shopping-bag me-2"></i> Masukkan Keranjang</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- BAGIAN REVIEW -->
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h5 class="fw-bold mb-4">Ulasan Pembeli</h5>

                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'buyer'): ?>
                    <div class="card border-0 shadow-sm mb-4 bg-white p-4">
                        <h6 class="fw-bold mb-3">Beri Ulasan Anda</h6>
                        <form action="../../controllers/review_controller.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-semibold">Rating Bintang:</label><br>
                                <div class="star-rating-input">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5" title="5 bintang"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 bintang"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 bintang"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 bintang"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 bintang"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="comment" class="form-control bg-light border-0 py-2" rows="3" placeholder="Ceritakan pengalamanmu terkait buku ini..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-semibold">Upload Foto (Opsional)</label>
                                <input type="file" name="review_image" class="form-control form-control-sm bg-light border-0 py-2" accept="image/*">
                                <div class="form-text">Format: JPG, PNG (Max 2MB)</div>
                            </div>
                            <button type="submit" class="btn btn-utama btn-sm px-4">Kirim Ulasan</button>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card bg-white p-3 mb-3 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <!-- [KEAMANAN] XSS Prevention -->
                                <h6 class="mb-0 fw-bold" style="color: var(--primary-color); font-size: 0.9rem;"><?php echo htmlspecialchars($review['user_name']); ?></h6>
                                <small class="text-muted" style="font-size: 0.75rem;"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            <div class="mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?php echo ($i <= $review['rating']) ? 'fas' : 'far'; ?> fa-star text-warning" style="font-size: 0.85rem;"></i>
                                <?php endfor; ?>
                            </div>
                            <!-- [KEAMANAN] XSS Prevention -->
                            <p class="mb-2 text-muted" style="line-height: 1.6; font-size: 0.9rem;"><?php echo htmlspecialchars($review['comment']); ?></p>
                            
                            <?php if ($review['image']): ?>
                                <div class="mt-2 d-flex align-items-center">
                                    <img src="../../uploads/<?php echo $review['image']; ?>" class="review-photo" alt="Review Photo">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 bg-white rounded-3 shadow-sm">
                        <i class="fas fa-comment-dots fa-2x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Belum ada ulasan. Jadilah yang pertama!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-5 mt-5" style="background-color: white; border-top: 1px solid #E2E8F0;">
        <div class="container">
            <h5 class="fw-bold" style="color: var(--primary-color);">BookVerse</h5>
            <p class="small text-muted mb-0">&copy; 2024 BookVerse. Tugas Besar Pemrograman Web.</p>
        </div>
    </footer>

    <!-- Toast notif AJAX -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="cartToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header" style="background-color: var(--accent-color); color: white;">
                <strong class="me-auto"><i class="fas fa-check-circle me-1"></i> BookVerse</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body bg-white text-dark fw-semibold" id="toastMessage">
                Buku berhasil masuk keranjang!
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('add-to-cart-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const formData = new FormData(this);
            formData.append('action', 'add');

            fetch('../../controllers/cart_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update badge keranjang
                    const badge = document.getElementById('cart-badge');
                    badge.innerText = data.cartCount;
                    badge.style.display = 'inline-block';
                    
                    // Pop-up sukses (hijau)
                    document.querySelector('.toast-header').style.backgroundColor = '#0F766E'; 
                    document.getElementById('toastMessage').innerText = data.message;
                    const toast = new bootstrap.Toast(document.getElementById('cartToast'));
                    toast.show();
                } else {
                    // Redirect ke login jika user belum login
                    if (data.message === 'Unauthorized') {
                        window.location.href = 'login.php';
                    } else {
                        // Pop-up gagal (merah)
                        document.querySelector('.toast-header').style.backgroundColor = '#DC2626'; 
                        document.getElementById('toastMessage').innerText = data.message;
                        const toast = new bootstrap.Toast(document.getElementById('cartToast'));
                        toast.show();
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>