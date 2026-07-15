<?php
// Halaman Login

// Cek cookie remember me buat auto-login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) && isset($_COOKIE['bookverse_remember'])) {
    require_once '../../config/database.php'; 
    $token = $_COOKIE['bookverse_remember'];
    
    $stmt_cookie = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt_cookie->execute([$token]);
    $user_cookie = $stmt_cookie->fetch();

    // Kalau token cocok & akun aktif, langsung masuk tanpa login ulang
    if ($user_cookie && $user_cookie['status'] == 'active') {
        $_SESSION['user_id']   = $user_cookie['id'];
        $_SESSION['user_name'] = $user_cookie['name'];
        $_SESSION['user_role'] = $user_cookie['role'];
        
        if ($user_cookie['role'] == 'admin') {
            header("Location: ../admin/dashboard.php"); exit();
        } elseif ($user_cookie['role'] == 'seller') {
            header("Location: ../seller/dashboard.php"); exit();
        } else {
            header("Location: index.php"); exit();
        }
    }
}

// Tangkap pesan error/sukses dari URL
 $error_msg = '';
 $success_msg = '';

if (isset($_GET['error'])) {
    if ($_GET['error'] == 'invalid_credentials') {
        $error_msg = 'Email atau Password salah!';
    } elseif ($_GET['error'] == 'password_too_short') {
        $error_msg = 'Password minimal 6 karakter!';
    } elseif ($_GET['error'] == 'account_pending') {
        $error_msg = 'Akun Penjual Anda belum diverifikasi Admin. Silakan tunggu.';
    }
} 

if (isset($_GET['status']) && $_GET['status'] == 'register_success') {
    $success_msg = 'Registrasi berhasil! Silakan login.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC; 
            margin: 0; padding: 0;
            overflow-x: hidden;
        }
        /* Layout Split-Screen Modern */
        .auth-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        /* Sidebar Kiri (Branding) */
        .auth-branding {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0f172a 100%);
            color: white;
            width: 45%;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Dekorasi lingkaran di background */
        .auth-branding::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .auth-branding::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }
        .auth-branding h1 { font-weight: 800; font-size: 2.5rem; line-height: 1.2; }
        .auth-branding p { opacity: 0.8; font-size: 1.1rem; margin-top: 20px; line-height: 1.6; }
        .brand-features { margin-top: 50px; list-style: none; padding: 0; }
        .brand-features li { margin-bottom: 20px; display: flex; align-items: center; opacity: 0.9; }
        .brand-features li i { 
            width: 35px; height: 35px; background: rgba(255,255,255,0.1); border-radius: 8px; 
            display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 0.9rem;
        }

        /* Sidebar Kanan (Form) */
        .auth-form-side {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .auth-form-container { width: 100%; max-width: 420px; }
        
        /* Custom Input Styling */
        .form-control.custom-input {
            background-color: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-control.custom-input:focus {
            background-color: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.1);
        }

        /* Responsive: Sembunyikan sidebar kiri di layar kecil (HP) */
        @media (max-width: 991.98px) {
            .auth-wrapper { flex-direction: column; }
            .auth-branding { width: 100%; padding: 40px 30px; text-align: center; }
            .auth-branding h1 { font-size: 1.8rem; }
            .brand-features { display: none; }
            .auth-form-side { width: 100%; padding: 20px 30px 40px; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- KIRI: BRANDING -->
        <div class="auth-branding d-none d-lg-flex">
            <div>
                <h2 style="font-weight: 700; margin-bottom: 10px;"><img src="../../assets/images/logo.png" height="40" class="me-2 rounded-circle">BookVerse</h2>
                <h1>Temukan Cerita<br>Terbaikmu.<br><span style="color: var(--secondary-color);">Mulai Berbelanja.</span></h1>
                <p>Jelajahi ribuan judul buku dari berbagai genre. Dapatkan diskon menarik dan pengiriman cepat langsung ke rumahmu.</p>
                
                <ul class="brand-features">
                    <li><i class="fas fa-truck-fast"></i> Pengiriman Cepat & Aman</li>
                    <li><i class="fas fa-book-medical"></i> Kategori Buku Lengkap</li>
                    <li><i class="fas fa-shield"></i> Pembayaran 100% Aman</li>
                    <li><i class="fas fa-headset"></i> Customer Service 24/7</li>
                </ul>

                <div style="margin-top: auto; padding-top: 60px; font-size: 0.85rem; opacity: 0.6;">
                    <p>&copy; 2024 BookVerse. Tugas Besar Pemrograman Web.</p>
                </div>
            </div>
        </div>

        <!-- KANAN: FORM LOGIN -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <!-- Logo Kecil khusus untuk tampilan HP -->
                <div class="text-center d-lg-none mb-4">
                    <h3 class="fw-bold" style="color: var(--primary-color);"><img src="../../assets/images/logo.png" height="35" class="me-2 rounded-circle">BookVerse</h3>
                </div>

                <h3 class="fw-bold mb-1" style="color: var(--primary-color); font-size: 1.8rem;">Masuk Akun</h3>
                <p class="text-muted mb-4">Silakan masuk untuk melanjutkan belanja</p>

                <?php if ($error_msg): ?>
                    <div class="alert alert-danger py-2 d-flex align-items-center" style="border-radius: 10px; border: none; background-color: #fef2f2; color: #dc2626;">
                        <i class="fas fa-circle-exclamation me-2"></i>
                        <!-- [KEAMANAN] XSS Prevention -->
                        <small class="fw-semibold"><?php echo htmlspecialchars($error_msg); ?></small>
                    </div>
                <?php endif; ?>

                <?php if ($success_msg): ?>
                    <div class="alert alert-success py-2 d-flex align-items-center" style="border-radius: 10px; border: none; background-color: #f0fdf4; color: #16a34a;">
                        <i class="fas fa-circle-check me-2"></i>
                        <!-- [KEAMANAN] XSS Prevention -->
                        <small class="fw-semibold"><?php echo htmlspecialchars($success_msg); ?></small>
                    </div>
                <?php endif; ?>

                <form action="../../controllers/auth.php?action=login" method="POST">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold mb-1">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px; border-color: #E2E8F0;"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control custom-input border-start-0" placeholder="contoh@email.com" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold mb-1">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px; border-color: #E2E8F0;"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control custom-input border-start-0" placeholder="Min. 6 karakter" required>
                        </div>
                    </div>
                    
                    <!-- Checkbox remember me -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                            <label class="form-check-label small text-muted" for="rememberMe">Ingat Saya</label>
                        </div>
                        <a href="#" class="text-decoration-none small fw-semibold" style="color: var(--secondary-color);">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn w-100 py-2 fw-semibold text-white" style="background-color: var(--secondary-color); border-radius: 10px; font-size: 1rem;">
                        Masuk
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 small text-muted">
                    Belum punya akun? <a href="register.php" class="fw-bold text-decoration-none" style="color: var(--primary-color);">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>