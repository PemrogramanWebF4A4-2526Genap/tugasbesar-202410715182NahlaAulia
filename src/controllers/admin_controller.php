<?php
// Controller untuk aksi-aksi Admin

session_start();
require_once '../config/database.php';
require_once '../models/UserModel.php';

// Middleware: Hanya admin yang boleh akses controller ini
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../views/public/login.php");
    exit();
}

// Hapus user
if (isset($_GET['action']) && $_GET['action'] == 'delete_user') {
    $user_id = $_GET['user_id'];
    $userModel = new UserModel($pdo);
    if ($userModel->deleteUser($user_id)) {
        header("Location: ../views/admin/users.php?status=deleted");
        exit();
    }
}

// Approve akun penjual
elseif (isset($_GET['action']) && $_GET['action'] == 'approve_user') {
    $user_id = $_GET['user_id'];
    $userModel = new UserModel($pdo);
    if ($userModel->approveUser($user_id)) {
        header("Location: ../views/admin/users.php?status=approved");
        exit();
    }
}

// Tambah kategori baru
elseif (isset($_GET['action']) && $_GET['action'] == 'add_category') {
    require_once '../models/CategoryModel.php';
    $categoryModel = new CategoryModel($pdo);

    $name = $_POST['name'];
    $description = $_POST['description'];

    if ($categoryModel->addCategory($name, $description)) {
        header("Location: ../views/admin/categories.php?status=added");
        exit();
    }
}

// Hapus kategori
elseif (isset($_GET['action']) && $_GET['action'] == 'delete_category') {
    require_once '../models/CategoryModel.php';
    $categoryModel = new CategoryModel($pdo);

    $id = $_GET['id'];
    if ($categoryModel->deleteCategory($id)) {
        header("Location: ../views/admin/categories.php?status=deleted");
        exit();
    }
}

// Update pengaturan sistem (Rekening & Ongkir)
// Menggunakan query ON DUPLICATE KEY UPDATE agar mudah insert/update sekaligus
elseif (isset($_GET['action']) && $_GET['action'] == 'update_settings') {
    $store_name = $_POST['store_name'];
    $bank_bca = $_POST['bank_bca'];
    $bank_mandiri = $_POST['bank_mandiri'];
    $shipping_jne = $_POST['shipping_jne'];
    $shipping_jnt = $_POST['shipping_jnt'];

    try {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        
        $stmt->execute(['store_name', $store_name, $store_name]);
        $stmt->execute(['bank_bca', $bank_bca, $bank_bca]);
        $stmt->execute(['bank_mandiri', $bank_mandiri, $bank_mandiri]);
        $stmt->execute(['shipping_jne', $shipping_jne, $shipping_jne]);
        $stmt->execute(['shipping_jnt', $shipping_jnt, $shipping_jnt]);

        header("Location: ../views/admin/settings.php?status=saved");
        exit();
    } catch (Exception $e) {
        echo "Gagal menyimpan pengaturan: " . $e->getMessage();
    }
}
?>