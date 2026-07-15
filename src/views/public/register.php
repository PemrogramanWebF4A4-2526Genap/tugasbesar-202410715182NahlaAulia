<?php
// Halaman Register

// Tangkap pesan error dari URL
 $error_msg = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'email_exists') {
        $error_msg = 'Email sudah terdaftar! Gunakan email lain.';
    } elseif ($_GET['error'] == 'password_too_short') {
        $error_msg = 'Password gagal! Minimal 6 karakter.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Menggunakan path relatif asli dari file lama -->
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
        
        /* Sidebar Kanan (Form) */
        .auth-form-side {
            width: 55%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            overflow-y: auto; 
        }
        .auth-form-container { width: 100%; max-width: 460px; }
        
        /* Custom Input Styling */
        .form-control.custom-input, .form-select.custom-input {
            background-color: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-control.custom-input:focus, .form-select.custom-input:focus {
            background-color: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.1);
        }

        /* Responsive: Sembunyikan sidebar kiri di layar kecil (HP) */
        @media (max-width: 991.98px) {
            .auth-wrapper { flex-direction: column; }
            .auth-branding { width: 100%; padding: 40px 30px; text-align: center; }
            .auth-branding h1 { font-size: 1.8rem; }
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
                <h1>Bergabunglah<br>Dengan Komunitas<br><span style="color: var(--secondary-color);">Pecinta Buku.</span></h1>
                <p>Dengan membuat akun, kamu bisa berbelanja buku dengan mudah, mengelola toko buku sendiri, atau menikmati fitur eksklusif lainnya.</p>
                
                <div style="margin-top: 50px; opacity: 0.9;">
                    <p class="small mb-2 fw-semibold">Sudah punya akun?</p>
                    <a href="login.php" class="btn btn-light btn-sm px-4 rounded-pill">
                        <i class="fas fa-arrow-right me-2"></i> Masuk di sini
                    </a>
                </div>

                <div style="margin-top: auto; padding-top: 60px; font-size: 0.85rem; opacity: 0.6;">
                    <p>&copy; 2024 BookVerse. Tugas Besar Pemrograman Web.</p>
                </div>
            </div>
        </div>

        <!-- KANAN: FORM REGISTER -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <!-- Logo Kecil khusus untuk tampilan HP -->
                <div class="text-center d-lg-none mb-4">
                    <h3 class="fw-bold" style="color: var(--primary-color);"><img src="../../assets/images/logo.png" height="35" class="me-2 rounded-circle">BookVerse</h3>
                </div>

                <h3 class="fw-bold mb-1" style="color: var(--primary-color); font-size: 1.8rem;">Buat Akun Baru</h3>
                <p class="text-muted mb-4">Yuk, mulai perjalanan membacamu</p>

                <?php if ($error_msg): ?>
                    <div class="alert alert-danger py-2 d-flex align-items-center" style="border-radius: 10px; border: none; background-color: #fef2f2; color: #dc2626;">
                        <i class="fas fa-circle-exclamation me-2"></i>
                        <!-- [KEAMANAN] XSS Prevention -->
                        <small class="fw-semibold"><?php echo htmlspecialchars($error_msg); ?></small>
                    </div>
                <?php endif; ?>

                <!-- Path form diarahkan ke auth controller -->
                <form action="../../controllers/auth.php?action=register" method="POST">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control custom-input" placeholder="Masukkan nama..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold mb-1">Alamat Email</label>
                        <input type="email" name="email" class="form-control custom-input" placeholder="contoh@email.com" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold mb-1">Password</label>
                            <input type="password" name="password" class="form-control custom-input" placeholder="Min. 6 karakter" minlength="6" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold mb-1">Daftar Sebagai</label>
                            <select name="role" class="form-select custom-input" required>
                                <option value="buyer">Pembeli (Buyer)</option>
                                <option value="seller">Penjual (Seller)</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Persetujuan singkat (UX improvement) -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label small text-muted" for="agreeTerms">
                            Saya menyetujui <a href="#" class="text-decoration-none fw-semibold" style="color: var(--primary-color);">Syarat & Ketentuan</a> yang berlaku
                        </label>
                    </div>

                    <button type="submit" class="btn w-100 py-2 fw-semibold text-white" style="background-color: var(--secondary-color); border-radius: 10px; font-size: 1rem;">
                        Daftar Sekarang
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 small text-muted">
                    Sudah punya akun? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--primary-color);">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>