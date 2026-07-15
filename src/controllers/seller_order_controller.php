<?php
// Controller Pesanan Seller (Verifikasi & Pengiriman)

session_start();
require_once '../config/database.php';

// Fungsi simulasi kirim email ke log file
function sendSellerEmail($to, $subject, $message) {
    $log_file = __DIR__ . '/../uploads/email_log.txt';
    $log_text = "====================================================\n";
    $log_text .= "TIMESTAMP : " . date('Y-m-d H:i:s') . "\n";
    $log_text .= "KEPADA    : " . $to . "\n";
    $log_subject = "SUBJEK    : " . $subject . "\n";
    $log_text .= $log_subject;
    $log_text .= "PESAN     : \n" . $message . "\n\n";
    @file_put_contents($log_file, $log_text, FILE_APPEND);
    return true;
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'seller') {
    header("Location: ../views/public/login.php");
    exit();
}

// Verifikasi Pembayaran
if (isset($_GET['action']) && $_GET['action'] == 'verify') {
    $order_id = $_GET['order_id'];

    // Update status payment jadi verified & order jadi paid
    $stmt_pay = $pdo->prepare("UPDATE payments SET status = 'verified' WHERE order_id = ?");
    $stmt_pay->execute([$order_id]);

    $stmt_order = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
    $stmt_order->execute([$order_id]);

    // Kirim notif in-app & simulasi email ke buyer
    $stmt_buyer = $pdo->prepare("SELECT buyer_id FROM orders WHERE id = ?");
    $stmt_buyer->execute([$order_id]);
    $buyer = $stmt_buyer->fetch();

    $message = "Pembayaran untuk Pesanan #ORD-$order_id telah DIVERIFIKASI. Penjual sedang menyiapkan barang Anda.";
    $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt_notif->execute([$buyer['buyer_id'], $message]);

    $stmt_buyer_data = $pdo->prepare("SELECT u.email, u.name FROM users u JOIN orders o ON u.id = o.buyer_id WHERE o.id = ?");
    $stmt_buyer_data->execute([$order_id]);
    $buyer_data = $stmt_buyer_data->fetch();

    $v_subject = "BookVerse - Pembayaran Pesanan #ORD-$order_id Terverifikasi";
    $v_message = "Halo " . $buyer_data['name'] . ",\n\nPembayaran untuk Pesanan #ORD-$order_id sudah kami terima dan verifikasi.\nBarang sedang disiapkan untuk segera dikirim.\n\nTerima kasih,\nTim BookVerse";
    sendSellerEmail($buyer_data['email'], $v_subject, $v_message);

    header("Location: ../views/seller/orders.php?status=verified");
    exit();
}

// Konfirmasi Pengiriman
elseif (isset($_GET['action']) && $_GET['action'] == 'ship') {
    $order_id = $_GET['order_id'];

    // Update status order jadi shipped
    $stmt_order = $pdo->prepare("UPDATE orders SET status = 'shipped' WHERE id = ?");
    $stmt_order->execute([$order_id]);

    // Kirim notif in-app & simulasi email ke buyer
    $stmt_buyer = $pdo->prepare("SELECT buyer_id FROM orders WHERE id = ?");
    $stmt_buyer->execute([$order_id]);
    $buyer = $stmt_buyer->fetch();

    $message = "Barang untuk Pesanan #ORD-$order_id telah DIKIRIM. Silakan tunggu barang sampai.";
    $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt_notif->execute([$buyer['buyer_id'], $message]);

    $stmt_buyer_data = $pdo->prepare("SELECT u.email, u.name FROM users u JOIN orders o ON u.id = o.buyer_id WHERE o.id = ?");
    $stmt_buyer_data->execute([$order_id]);
    $buyer_data = $stmt_buyer_data->fetch();

    $s_subject = "BookVerse - Pesanan #ORD-$order_id Telah Dikirim";
    $s_message = "Halo " . $buyer_data['name'] . ",\n\nBarang untuk Pesanan #ORD-$order_id telah dikirim oleh penjual. Silakan tunggu kedatangannya dan jangan lupa klik 'Terima Barang' saat sudah sampai.\n\nTerima kasih,\nTim BookVerse";
    sendSellerEmail($buyer_data['email'], $s_subject, $s_message);

    header("Location: ../views/seller/orders.php?status=shipped");
    exit();
}
?>