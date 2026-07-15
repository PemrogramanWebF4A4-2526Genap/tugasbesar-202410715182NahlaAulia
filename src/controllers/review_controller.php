<?php
// Controller Review & Rating Produk

session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../views/public/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $user_id    = $_SESSION['user_id'];
    $rating     = $_POST['rating'];
    $comment    = $_POST['comment'];

    // [KEAMANAN] XSS Prevention: filter tag HTML berbahaya
    $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

    // Upload foto review (Opsional)
    $image_name = null; 
    if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] === UPLOAD_ERR_OK) {
        $img_tmp  = $_FILES['review_image']['tmp_name'];
        $img_size = $_FILES['review_image']['size'];
        $img_name = $_FILES['review_image']['name'];
        
        $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed) && $img_size <= 2000000) { 
            $new_img_name = "review_" . time() . "_" . $img_name;
            $upload_path = "../uploads/" . $new_img_name;
            
            if (move_uploaded_file($img_tmp, $upload_path)) {
                $image_name = $new_img_name; 
            }
        }
    }

    // Simpan data review ke database
    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, image) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$product_id, $user_id, $rating, $comment, $image_name])) {
        header("Location: ../views/public/product_detail.php?id=" . $product_id . "&status=review_success");
        exit();
    } else {
        echo "Gagal mengirim ulasan!";
    }
}
?>