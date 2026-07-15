<?php
// Halaman Tambah Produk (Seller)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../public/login.php");
    exit();
}

 $seller_name = $_SESSION['user_name'];
 $seller_id = $_SESSION['user_id'];

// Ambil data kategori buat dropdown
require_once '../../config/database.php';
 $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
 $categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="d-flex">

    <!-- Sidebar Penjual -->
    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-warning text-dark fs-6">Seller</span></span>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="add_product.php" class="active"><i class="fas fa-plus-circle"></i> Tambah Buku</a>
        <a href="manage_products.php"><i class="fas fa-list"></i> Kelola Buku</a>
        <a href="orders.php"><i class="fas fa-box"></i> Pesanan Masuk</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="col-md-10 p-5">
        <h2>Tambah Buku Baru</h2>
        <p class="text-muted">Isi detail buku yang ingin Anda jual di BookVerse.</p>
        
        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">
                <form action="../../controllers/product_controller.php?action=add" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <!-- [KEAMANAN] XSS Prevention -->
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Buku</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <!-- Detail Buku Baru -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Penerbit</label>
                            <input type="text" name="publisher" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>ISBN</label>
                            <input type="text" name="isbn" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <label>Jumlah Halaman</label>
                            <input type="number" name="pages" class="form-control" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Bahasa</label>
                            <input type="text" name="language" class="form-control" value="Indonesia">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tanggal Terbit</label>
                            <input type="date" name="publish_date" class="form-control">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label>Foto Cover Buku</label>
                        <!-- Accept batasin gambar aja -->
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-utama">Simpan & Jual Buku</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>