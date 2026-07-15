<?php
// Controller untuk aksi Buyer

session_start();
require_once '../config/database.php';

// Middleware: Hanya buyer
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'buyer') {
    header("Location: ../views/public/login.php");
    exit();
}

// Konfirmasi pesanan diterima
if (isset($_GET['action']) && $_GET['action'] == 'confirm_received') {
    $order_id = $_GET['order_id'];
    $buyer_id = $_SESSION['user_id'];

    // Update status order jadi delivered (hanya bisa oleh buyer yang punya pesanan tersebut & statusnya sudah shipped)
    $stmt = $pdo->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND buyer_id = ? AND status = 'shipped'");
    if ($stmt->execute([$order_id, $buyer_id])) {
        
        // Cari seller_id dari pesanan ini biar notif masuk ke penjual yang bener
        $stmt_seller = $pdo->prepare("
            SELECT products.seller_id 
            FROM order_items 
            JOIN products ON order_items.product_id = products.id 
            WHERE order_items.order_id = ? 
            LIMIT 1
        ");
        $stmt_seller->execute([$order_id]);
        $seller_id = $stmt_seller->fetchColumn();

        // Kirim notif in-app ke penjual
        if ($seller_id) {
            $message = "Pesanan #ORD-$order_id telah diterima oleh pembeli. Transaksi selesai.";
            $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
            $stmt_notif->execute([$seller_id, $message]);
        }

        header("Location: ../views/buyer/my_orders.php?status=received");
        exit();
    } else {
        echo "Gagal mengkonfirmasi pesanan.";
    }
}
?>