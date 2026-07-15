<?php
// Controller CRUD Produk (Seller)

session_start();
require_once '../config/database.php';
require_once '../models/ProductModel.php';

 $productModel = new ProductModel($pdo);

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../views/public/login.php");
    exit();
}

// Tambah Produk Baru (CREATE)
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $seller_id   = $_SESSION['user_id'];
    $name        = $_POST['name'];
    $author      = $_POST['author'] ?? '-';
    $category_id = $_POST['category_id'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $description = $_POST['description'];
    
    // Detail buku baru
    $publisher    = $_POST['publisher'] ?? '-';
    $isbn         = $_POST['isbn'] ?? '-';
    $pages        = $_POST['pages'] ?? 0;
    $language     = $_POST['language'] ?? 'Indonesia';
    $publish_date = !empty($_POST['publish_date']) ? $_POST['publish_date'] : null;

    $image_name = $_FILES['image']['name'];
    $image_tmp  = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];
    
    $upload_dir = "../uploads/";
    $new_image_name = time() . "_" . $image_name;
    $upload_path = $upload_dir . $new_image_name;

    // Validasi & upload gambar cover
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

    if (in_array($ext, $allowed_ext) && $image_size <= 2000000) {
        if (move_uploaded_file($image_tmp, $upload_path)) {
            // Simpan data ke database via model (urutan disesuaikan dengan ProductModel)
            if ($productModel->createProduct($seller_id, $name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $new_image_name)) {
                header("Location: ../views/seller/manage_products.php?status=added");
                exit();
            } else {
                echo "Gagal menyimpan ke database!";
            }
        } else {
            echo "Gagal mengupload gambar!";
        }
    } else {
        echo "Format file tidak didukung atau ukuran terlalu besar (Max 2MB)!";
    }
}

// Edit Produk (UPDATE)
elseif (isset($_GET['action']) && $_GET['action'] == 'edit') {
    $product_id  = $_POST['product_id'];

    // [KEAMANAN] Cek apakah produk ini benar-benar milik seller yang login
    $product_check = $productModel->getProductById($product_id);
    if (!$product_check || $product_check['seller_id'] != $_SESSION['user_id']) {
        header("Location: ../views/seller/manage_products.php?status=unauthorized");
        exit();
    }

    $name        = $_POST['name'];
    $author      = $_POST['author'] ?? '-';
    $category_id = $_POST['category_id'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $description = $_POST['description'];
    
    // Detail buku
    $publisher    = $_POST['publisher'] ?? '-';
    $isbn         = $_POST['isbn'] ?? '-';
    $pages        = $_POST['pages'] ?? 0;
    $language     = $_POST['language'] ?? 'Indonesia';
    $publish_date = !empty($_POST['publish_date']) ? $_POST['publish_date'] : null;

    // Cek apakah ada upload gambar baru, kalau tidak pakai yang lama
    $new_image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext) && $image_size <= 2000000) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../uploads/" . $new_image_name;
            move_uploaded_file($image_tmp, $upload_path);
        }
    }

    // Simpan data ke database via model (urutan disesuaikan dengan ProductModel)
    if ($productModel->updateProduct($product_id, $name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $new_image_name)) {
        header("Location: ../views/seller/manage_products.php?status=updated");
        exit();
    } else {
        echo "Gagal mengupdate produk!";
    }
}

// Hapus Produk (DELETE)
elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $product_id = $_GET['id'];
    
    // [KEAMANAN] Cek kepemilikan sebelum hapus
    $product_check = $productModel->getProductById($product_id);
    if (!$product_check || $product_check['seller_id'] != $_SESSION['user_id']) {
        header("Location: ../views/seller/manage_products.php?status=unauthorized");
        exit();
    }
    
    if ($productModel->deleteProduct($product_id)) {
        header("Location: ../views/seller/manage_products.php?status=deleted");
        exit();
    } else {
        echo "Gagal menghapus produk!";
    }
}
?>