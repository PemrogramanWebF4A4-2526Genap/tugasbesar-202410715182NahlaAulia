<?php
// Controller Upload Bukti Pembayaran

session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/public/login.html");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'upload') {
    $order_id = $_POST['order_id'];

    $proof_name = $_FILES['proof']['name'];
    $proof_tmp  = $_FILES['proof']['tmp_name'];
    $proof_size = $_FILES['proof']['size'];
    
    $upload_dir = "../uploads/";
    $new_proof_name = "proof_" . time() . "_" . $proof_name;
    $upload_path = $upload_dir . $new_proof_name;

    // Validasi ekstensi & ukuran file (Max 2MB)
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($proof_name, PATHINFO_EXTENSION));

    if (in_array($ext, $allowed_ext) && $proof_size <= 2000000) {
        if (move_uploaded_file($proof_tmp, $upload_path)) {
            // Update status payment jadi waiting_verification
            $stmt = $pdo->prepare("UPDATE payments SET proof = ?, status = 'waiting_verification' WHERE order_id = ?");
            
            if ($stmt->execute([$new_proof_name, $order_id])) {

                header("Location: ../views/buyer/my_orders.php?status=proof_uploaded");
                exit();
            }
        } else {
            echo "Gagal mengupload gambar!";
        }
    } else {
        echo "Format file tidak didukung atau ukuran terlalu besar!";
    }
}
?>