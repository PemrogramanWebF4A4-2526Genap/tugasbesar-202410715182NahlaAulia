<?php
// Controller Autentikasi (Login & Register)

require_once '../config/database.php';
require_once '../models/UserModel.php';

 $userModel = new UserModel($pdo);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // --- PROSES REGISTER ---
    if ($action == 'register') {
        $name     = $_POST['name'];
        $email    = $_POST['email'];
        $password = $_POST['password'];
        $role     = $_POST['role'];

        // Validasi panjang password
        if (strlen($password) < 6) {
            header("Location: ../views/public/register.php?error=password_too_short");
            exit();
        }

        // Cek duplikat email
        $existingUser = $userModel->findByEmail($email);
        if ($existingUser) {
            header("Location: ../views/public/register.php?error=email_exists");
            exit();
        }

        // Hash password pakai bcrypt
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Seller pending (butuh approve admin), buyer langsung active
        $status = ($role == 'seller') ? 'pending' : 'active';

        if ($userModel->createUser($name, $email, $hashed_password, $role, $status)) {
            header("Location: ../views/public/login.php?status=register_success");
            exit();
        } else {
            echo "Registrasi gagal! Hubungi admin.";
        }
    }

    // --- PROSES LOGIN ---
    elseif ($action == 'login') {
        $email    = $_POST['email'];
        $password = $_POST['password'];
        $remember = isset($_POST['remember']) ? true : false; 

        $user = $userModel->findByEmail($email);

        // Verifikasi akun & password
        if ($user && password_verify($password, $user['password'])) {
            
            // Blokir jika seller belum di-approve admin
            if ($user['status'] == 'pending') {
                header("Location: ../views/public/login.php?error=account_pending");
                exit();
            }

            // Set session login
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];

            // [FIX AUTO-SAVE CART] Selalu sinkronkan keranjang dari database saat pertama kali login/buka web
            $stmt_cart = $pdo->prepare("SELECT cart_data FROM cart WHERE user_id = ?");
            $stmt_cart->execute([$user['id']]);
            $saved_cart = $stmt_cart->fetch();
            
            if ($saved_cart) {
                $_SESSION['cart'] = json_decode($saved_cart['cart_data'], true) ?? [];
            } else {
                $_SESSION['cart'] = [];
            }

            // Fitur Remember Me (Cookie)
            if ($remember) {
                // Generate token aman untuk cookie
                $token = bin2hex(random_bytes(16));
                
                // Simpan token ke DB
                $stmt_token = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                $stmt_token->execute([$token, $user['id']]);

                // Set cookie di browser (valid 30 hari)
                setcookie('bookverse_remember', $token, time() + (86400 * 30), "/");
            } else {
                // Hapus cookie lama jika tidak centang
                if (isset($_COOKIE['bookverse_remember'])) {
                    setcookie('bookverse_remember', '', time() - 3600, '/');
                }
            }

            // Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                header("Location: ../views/admin/dashboard.php");
            } elseif ($user['role'] == 'seller') {
                header("Location: ../views/seller/dashboard.php");
            } else {
                header("Location: ../views/public/index.php");
            }
            exit();

        } else {
            header("Location: ../views/public/login.php?error=invalid_credentials");
            exit();
        }
    }
}
?>