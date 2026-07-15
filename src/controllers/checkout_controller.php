<?php
// Controller Checkout & Kirim Email Notifikasi

session_start();
require_once '../config/database.php';

// Panggil PHPMailer manual
require_once __DIR__ . '/../vendor/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Fungsi kirim email asli via Gmail SMTP
function sendBookVerseEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // Kredensial Gmail (GANTI DENGAN DATA ASLI SAAT DEMO)
        $mail->Username   = '202410715182@mhs.ubharajaya.ac.id';     
        $mail->Password   = 'lticlxmhhworbvyt';          
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('202410715182@mhs.ubharajaya.ac.id', 'BookVerse System'); 
        $mail->addAddress($to); 

        $mail->isHTML(false); 
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Catat error ke file log kalau gagal kirim
        $log_file = __DIR__ . '/../uploads/email_error.txt';
        @file_put_contents($log_file, date('Y-m-d H:i:s') . " - Mailer Error: " . $mail->ErrorInfo . "\n", FILE_APPEND);
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id      = $_SESSION['user_id'];
    $receiver_name = $_POST['receiver_name'];
    $phone         = $_POST['phone'];
    $address       = $_POST['address'];
    $city          = $_POST['city'];
    $postal_code   = $_POST['postal_code'];
    $shipping_cost = $_POST['shipping_cost']; 
    $payment_method= $_POST['payment_method'];

    $full_address = "$address, $city, $postal_code (Penerima: $receiver_name - Telp: $phone)";

    $cart = $_SESSION['cart'];
    $product_total = 0;
    foreach ($cart as $item) {
        $product_total += ($item['price'] * $item['quantity']);
    }

    $grand_total = $product_total + $shipping_cost;
    
    // [SYSTEM OTOMASI] Auto generate invoice
    $invoice = "INV-" . date("Ymd") . "-" . $buyer_id . "-" . rand(100, 999);

    // Proses checkout pakai transaction biar rollback kalau ada error
    try {
        $pdo->beginTransaction();

        // Simpan data pesanan utama
        $stmt_order = $pdo->prepare("INSERT INTO orders (buyer_id, total_amount, shipping_cost, status, shipping_address, created_at) VALUES (?, ?, ?, 'pending', ?, NOW())");
        $stmt_order->execute([$buyer_id, $grand_total, $shipping_cost, $full_address]);
        $order_id = $pdo->lastInsertId();

        foreach ($cart as $item) {
            $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_item->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);

            // [SYSTEM OTOMASI] Auto update stok berkurang
            $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt_stock->execute([$item['quantity'], $item['id']]);
        }

        // Simpan data pembayaran (status menunggu konfirmasi)
        $stmt_pay = $pdo->prepare("INSERT INTO payments (order_id, payment_method, status) VALUES (?, ?, 'waiting_confirmation')");
        $stmt_pay->execute([$order_id, $payment_method]);

        // [SYSTEM OTOMASI] Auto send in-app notification
        $message = "Pesanan Anda dengan Invoice $invoice berhasil dibuat. Silakan lakukan pembayaran via $payment_method sebesar Rp " . number_format($grand_total, 0, ',', '.');
        $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt_notif->execute([$buyer_id, $message]);

        // [SYSTEM OTOMASI] Auto send email notification
        $stmt_buyer_email = $pdo->prepare("SELECT email FROM users WHERE id = ?");
        $stmt_buyer_email->execute([$buyer_id]);
        $buyer_email = $stmt_buyer_email->fetchColumn();

        $email_subject = "BookVerse - Pesanan $invoice Berhasil Dibuat!";
        $email_message = "Halo,\n\nPesanan Anda dengan Invoice $invoice berhasil dibuat.\nTotal yang harus dibayar: Rp " . number_format($grand_total, 0, ',', '.') . "\nMetode Pembayaran: $payment_method.\n\nSegera lakukan pembayaran dan unggah bukti di aplikasi.\n\nTerima kasih,\nTim BookVerse";
        
        sendBookVerseEmail($buyer_email, $email_subject, $email_message);

        // Simpan data pembayaran ke session untuk halaman detail pembayaran
        $_SESSION['pending_payment'] = [
            'order_id' => $order_id,
            'invoice' => $invoice,
            'grand_total' => $grand_total,
            'payment_method' => $payment_method
        ];

        $pdo->commit();
        unset($_SESSION['cart']);

        // Diubah: redirect ke halaman detail pembayaran (Rekening/QRIS), BUKAN langsung sukses
        header("Location: ../views/buyer/payment_details.php");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Gagal memproses pesanan: " . $e->getMessage();
    }
}
?>