<?php
// Halaman Edit Produk (Seller)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../public/login.php");
    exit();
}

if (!isset($_GET['id'])) { header("Location: manage_products.php"); exit(); }

require_once '../../config/database.php';
require_once '../../models/ProductModel.php';
require_once '../../models/CategoryModel.php';

 $productModel = new ProductModel($pdo);
 $categoryModel = new CategoryModel($pdo);

 $product = $productModel->getProductById($_GET['id']);
 $categories = $categoryModel->getAllCategories();

if (!$product) { header("Location: manage_products.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="d-flex">

    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-warning text-dark fs-6">Seller</span></span>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="add_product.php"><i class="fas fa-plus-circle"></i> Tambah Buku</a>
        <a href="manage_products.php" class="active"><i class="fas fa-list"></i> Kelola Buku</a>
        <a href="orders.php"><i class="fas fa-box"></i> Pesanan Masuk</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h2>Edit Buku: <?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="text-muted">Ubah detail atau ganti cover buku.</p>
        
        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">
                <form action="../../controllers/product_controller.php?action=edit" method="POST" enctype="multipart/form-data">
                    <!-- Input hidden buat kirim product_id -->
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <!-- [KEAMANAN] XSS Prevention di value input -->
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($product['author'] ?? ''); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <!-- Set selected kalo id kategori sama kayak produk -->
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Buku</label>
                        <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>

                    <!-- Detail Buku Baru -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Penerbit</label>
                            <input type="text" name="publisher" class="form-control" value="<?php echo htmlspecialchars($product['publisher'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?php echo htmlspecialchars($product['isbn'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <label>Jumlah Halaman</label>
                            <input type="number" name="pages" class="form-control" min="0" value="<?php echo $product['pages'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Bahasa</label>
                            <input type="text" name="language" class="form-control" value="<?php echo htmlspecialchars($product['language'] ?? 'Indonesia'); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tanggal Terbit</label>
                            <input type="date" name="publish_date" class="form-control" value="<?php echo $product['publish_date'] ?? ''; ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label>Cover Saat Ini</label><br>
                        <img src="../../uploads/<?php echo $product['image']; ?>" width="100" class="mb-2 rounded shadow-sm" alt="">
                        <br><br>
                        <!-- Gambar baru optional, kalau dikosongin yang lama tetap dipake -->
                        <label>Ganti Cover Baru (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                    <a href="manage_products.php" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>