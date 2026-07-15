<?php
// Controller Keranjang Belanja (Non-AJAX / Reload page)

session_start();
require_once '../config/database.php';
require_once '../models/ProductModel.php';

 $productModel = new ProductModel($pdo);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah ke keranjang (dengan validasi stok)
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $product_id    = $_POST['product_id'];
    $product_name  = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $quantity      = $_POST['quantity'];

    $product = $productModel->getProductById($product_id);
    if (!$product || $quantity > $product['stock']) {
        header("Location: ../views/public/product_detail.php?id=" . $product_id . "&error=stock_exceeded");
        exit();
    }

    $cart_item = [
        'id'       => $product_id,
        'name'     => $product_name,
        'price'    => $product_price,
        'quantity' => $quantity
    ];

    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            // Jika item sudah ada, tambah qty dan cek stok lagi
            $new_quantity = $_SESSION['cart'][$key]['quantity'] + $quantity;
            if ($new_quantity > $product['stock']) {
                header("Location: ../views/public/product_detail.php?id=" . $product_id . "&error=stock_exceeded");
                exit();
            }
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = $cart_item;
    }

    header("Location: ../views/public/product_detail.php?id=" . $product_id . "&status=added_to_cart");
    exit();
}

// Update jumlah item (Increase / Decrease)
elseif (isset($_GET['action']) && $_GET['action'] == 'update') {
    $key  = $_GET['key'];
    $type = $_GET['type'];

    if (isset($_SESSION['cart'][$key])) {
        if ($type == 'increase') {
            $product_id_in_cart = $_SESSION['cart'][$key]['id'];
            $product = $productModel->getProductById($product_id_in_cart);
            
            if ($_SESSION['cart'][$key]['quantity'] < $product['stock']) {
                $_SESSION['cart'][$key]['quantity']++;
            }
        } elseif ($type == 'decrease') {
            if ($_SESSION['cart'][$key]['quantity'] > 1) {
                $_SESSION['cart'][$key]['quantity']--;
            }
        }
    }
    
    header("Location: ../views/buyer/cart.php");
    exit();
}

// Hapus item dari keranjang
elseif (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $key = $_GET['key'];
    
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        // Reset array index biar rapi
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    header("Location: ../views/buyer/cart.php");
    exit();
}
?>