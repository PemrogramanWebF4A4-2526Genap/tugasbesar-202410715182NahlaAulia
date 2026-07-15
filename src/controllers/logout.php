<?php
// Controller Logout + Simpan Cart ke Database sebelum session dihancurkan

session_start();

// Jika user sedang login dan ada keranjang, simpan ke database dulu sebelum logout
if (isset($_SESSION['user_id']) && isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    require_once '../config/database.php';
    
    $user_id = $_SESSION['user_id'];
    // Ubah array cart menjadi format JSON supaya rapi
    $cart_json = json_encode($_SESSION['cart']);
    
    // Simpan atau update ke tabel cart
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, cart_data) VALUES (?, ?) ON DUPLICATE KEY UPDATE cart_data = ?");
    $stmt->execute([$user_id, $cart_json, $cart_json]);

    // Hapus token remember me dari DB & cookie browser
    if (isset($_COOKIE['bookverse_remember'])) {
        $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
        $stmt->execute([$user_id]);
        
        setcookie('bookverse_remember', '', time() - 3600, '/');
    }
} elseif (isset($_COOKIE['bookverse_remember'])) {
    // Jika tidak ada cart tapi ada cookie remember
    if (isset($_SESSION['user_id'])) {
        require_once '../config/database.php';
        $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
    }
    setcookie('bookverse_remember', '', time() - 3600, '/');
}

// Hapus session & redirect ke login
session_unset();
session_destroy();

header("Location: ../views/public/login.php");
exit();