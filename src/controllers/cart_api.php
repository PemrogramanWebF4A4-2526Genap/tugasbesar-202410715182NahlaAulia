<?php
// API endpoint untuk Keranjang Belanja (AJAX) + AUTO-SAVE TO DB

session_start();
require_once '../config/database.php';

// Validasi akses
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

 $user_id = $_SESSION['user_id'];
 $action = isset($_POST['action']) ? $_POST['action'] : '';

// [FIX AUTO-SAVE] Fungsi helper untuk menyimpan cart ke database secara otomatis setiap ada perubahan
function syncCartToDb($pdo, $user_id, $cart_array) {
    $cart_json = json_encode($cart_array);
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, cart_data) VALUES (?, ?) ON DUPLICATE KEY UPDATE cart_data = ?");
    $stmt->execute([$user_id, $cart_json, $cart_json]);
}

// ---------------------------------------------------------
// 1. ADD TO CART
// ---------------------------------------------------------
if ($action == 'add') {
    $product_id    = $_POST['product_id'];
    $quantity      = $_POST['quantity'];

    require_once '../models/ProductModel.php';
    $productModel = new ProductModel($pdo);
    $product = $productModel->getProductById($product_id);

    if (!$product || $quantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi!']);
        exit();
    }

    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            $new_quantity = $_SESSION['cart'][$key]['quantity'] + $quantity;
            if ($new_quantity > $product['stock']) {
                echo json_encode(['success' => false, 'message' => 'Melebihi stok tersedia!']);
                exit();
            }
            $_SESSION['cart'][$key]['quantity'] = $new_quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id'       => $product_id,
            'name'     => $product['name'],
            'price'    => $product['price'],
            'quantity' => $quantity
        ];
    }

    syncCartToDb($pdo, $user_id, $_SESSION['cart']);

    $cart_count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }

    echo json_encode(['success' => true, 'cartCount' => $cart_count, 'message' => 'Buku berhasil masuk keranjang!']);
    exit();
}

// ---------------------------------------------------------
// 2. REMOVE ITEM
// ---------------------------------------------------------
if ($action == 'remove') {
    $key_remove = (int)$_POST['key'];
    
    if (isset($_SESSION['cart'][$key_remove])) {
        unset($_SESSION['cart'][$key_remove]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reset index biar gak ada loncatan
        
        // Simpan perubahan ke database
        syncCartToDb($pdo, $user_id, $_SESSION['cart']);
        
        // Hitung ulang grand total dan cart count yang baru
        $grand_total = 0;
        $cart_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $grand_total += ($item['price'] * $item['quantity']);
            $cart_count += $item['quantity'];
        }
        
        echo json_encode([
            'success' => true,
            'grandTotal' => $grand_total,
            'cartCount' => $cart_count // Dikirim agar JS bisa update badge langsung
        ]);
        exit();
    }
}

// ---------------------------------------------------------
// 3. UPDATE QTY (Increase / Decrease)
// ---------------------------------------------------------
 $key  = isset($_POST['key']) ? (int)$_POST['key'] : -1;
 $type = isset($_POST['type']) ? $_POST['type'] : '';

if ($key >= 0 && isset($_SESSION['cart'][$key])) {
    if ($type == 'increase') {
        require_once '../models/ProductModel.php';
        $productModel = new ProductModel($pdo);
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

    syncCartToDb($pdo, $user_id, $_SESSION['cart']);

    $item = $_SESSION['cart'][$key];
    $subtotal = $item['price'] * $item['quantity'];

    // Hitung ulang grand total dan cart count
    $grand_total = 0;
    $cart_count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $grand_total += ($item['price'] * $item['quantity']);
        $cart_count += $item['quantity'];
    }

    echo json_encode([
        'success' => true,
        'newQty' => $item['quantity'],
        'subtotal' => $subtotal,
        'grandTotal' => $grand_total,
        'cartCount' => $cart_count // Dikirim agar JS bisa update badge langsung
    ]);
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>