<?php
// Halaman Kelola Produk / CRUD (Seller)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../public/login.php");
    exit();
}

 $seller_id = $_SESSION['user_id'];
require_once '../../config/database.php';
require_once '../../models/ProductModel.php';

 $productModel = new ProductModel($pdo);
 $products = $productModel->getProductsBySeller($seller_id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { background-color: #F8FAFC; }</style>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Kelola Buku Anda</h3>
            <a href="add_product.php" class="btn btn-utama"><i class="fas fa-plus me-2"></i> Tambah Baru</a>
        </div>

        <!-- Alert status aksi CRUD -->
        <?php if (isset($_GET['status'])): ?>
            <div class="alert alert-success">
                <?php 
                    if($_GET['status'] == 'added') echo 'Produk berhasil ditambahkan!';
                    elseif($_GET['status'] == 'updated') echo 'Produk berhasil diupdate!';
                    elseif($_GET['status'] == 'deleted') echo 'Produk berhasil dihapus!';
                ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead style="background-color: #F1F5F9;">
                            <tr class="text-muted small text-uppercase">
                                <th class="ps-4 rounded-start">Cover</th>
                                <th>Judul Buku</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-center rounded-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) > 0): ?>
                                <?php foreach ($products as $p): ?>
                                <tr style="border-bottom: 1px solid #F1F5F9;">
                                    <td class="ps-4">
                                        <!-- [KEAMANAN] XSS Prevention di src alt -->
                                        <img src="../../uploads/<?php echo htmlspecialchars($p['image']); ?>" width="50" height="65" style="object-fit:cover; border-radius:6px;" alt="">
                                    </td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($p['name']); ?></td>
                                    <td>Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></td>
                                    <td><?php echo $p['stock']; ?></td>
                                    <td class="text-center">
                                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning text-white me-1"><i class="fas fa-edit me-1"></i> Edit</a>
                                        <a href="../../controllers/product_controller.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus buku ini permanen?')"><i class="fas fa-trash me-1"></i> Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Anda belum memiliki buku.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>