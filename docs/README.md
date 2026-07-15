📖 BookVerse - E-Commerce Bookstore
Tugas Besar UAS Perorangan - Pemrograman Web Universitas Bhayangkara Jakarta Raya

Nama : Nahla Aulia NPM : 202410715182 Kelas: F4A4

📌 About Project
BookVerse adalah aplikasi E-Commerce toko buku online berbasis web yang mengintegrasikan multi-vendor (marketplace). Sistem ini memiliki 4 role utama: Pembeli, Penjual, System Automation, dan Admin.

👥 User Roles & Authorization
Sistem menerapkan batasan akses ketat berdasarkan Role-Based Access Control (RBAC). Setiap pengguna dikelola melalui mekanisme session. Berikut adalah 4 level pengguna dalam sistem:

1. Pembeli (Buyer): Mengakses katalog buku, melakukan transaksi checkout, mengunggah bukti pembayaran, melacak status pesanan, dan memberikan review pada buku yang sudah diterima.
2. Penjual (Seller): Mengelola inventaris toko (CRUD produk), memverifikasi bukti pembayaran, mengkonfirmasi pengiriman, dan memantau statistik penjualan melalui dashboard.
3. System Automation: Bekerja di balik layar untuk memproses logika bisnis tanpa intervensi manual. Contohnya: mengurangi stok saat checkout, menghasilkan kode invoice unik, menghitung ongkir secara real-time, dan mengirim notifikasi ke pembeli maupun penjual.
4. Admin: Memiliki God Mode untuk mengelola keseluruuh sistem. Tugasnya mencakup persetujuan akun penjual, manajemen kategori, pengawasan semua transaksi, konfigurasi rekening bank & tarif ongkir, serta pemantauan laporan penjualan.

⚡️ Key Features
- Katalog & Keranjang AJAX: Pencarian buku, filter kategori, serta Add/Update/Hapus keranjang secara asinkron menggunakan Fetch API.
- Checkout Multi-Step: Alur checkout yang dirancang menyerupai E-Commerce besar (seperti Gramedia), mencakup pemilihan alamat tersimpan, pemilihan ekspedisi, dan pemilihan metode pembayaran (Virtual Account / QRIS) via Modal Dropdown.
- Manajemen Produk: Fitur CRUD untuk penjual, dilengkapi dengan input detail buku (ISBN, Penerbit, Halaman, Bahasa).
- Alur Pembayaran: Halaman khusus yang menampilkan nomor rekening tujuan atau gambar QRIS sebelum pembeli mengunggah bukti transfer manual.
- Notifikasi Sistem: Notifikasi In-App tersimpan di database dan notifikasi Email dikirim secara real-time menggunakan PHPMailer ke Gmail pengguna.
- Dashboard Analytics: Grafik penjualan 7 hari terakhir dan distribusi status pesanan menggunakan Chart.js pada halaman admin dan penjual.

🛠️ Tech Stack
Frontend: HTML5, CSS3, Bootstrap 5, JavaScript (AJAX)
Backend: PHP 8.x (Native)
Database: MySQL 8.x
Library: PHPMailer, Chart.js, Font Awesome

🛠️ Installation & Configuration
Aplikasi ini diatur untuk dijalankan di lingkungan lokal (localhost).

Prasyarat:
- Sudah terinstall Laragon (sudah termasuk Apache dan MySQL).
- Pastikan module PHPMailer sudah diaktifkan (melalui Composer).

Langkah Menjalankan:
1. Clone Repository: Buka Command Prompt di folder induk proyek, lalu ketik:
git clone [https://github.com/PemrogramanWebF4A4-2526Genap/tugasbesar-202410715182NahlaAulia]
2. Setup Database: Buka phpMyAdmin, buat database baru dengan nama bookstore_db, lalu import file database/database.sql ke dalam database tersebut.
3. Konfigurasi Koneksi DB: Buka file src/config/database.php, pastikan credential (username, password, host) sudah sesuai dengan konfigurasi Laragon kamu.
4. Jalankan Server: Nyalakan Apache dan MySQL di panel kontrol Laragon.
5. Akses Aplikasi: Buka browser, akses:
http://localhost/UAS_INFO2425_202410715182_Nahlaauliaa/src/views/public/index.php

🔑 Akun Demo (Gunakan ini untuk mengetes)
1. Admin
    Email: admin@gmail.com | Password: 1234567

2. Penjual (Seller)
    Email: seller@gmail.com | Password: 1234567

3. Pembeli (Buyer)
    Email: nahla123@gmail.com | Password: 131313
    (bagian notifikasi Email secara real-time itu ada karena saat saya login, saya menggunakan akun Email yang memang nyata adanya - Email Kampus)

Note: Penjual & Pembeli bisa juga gunakan fitur "Daftar" di halaman utama untuk membuat akun baru. (Akun Seller perlu di-Approve terlebih dahulu oleh Admin sebelum bisa login).

🔐 Authentication & Authorization
Sistem keamanan akses dibangun dengan kombinasi Session dan Middleware.

Saat login, sistem melakukan validasi kredensial menggunakan password_verify() terhadap hash Bcrypt dari database. Jika cocok, data session (ID, Nama, Role) akan dibuat.

Di setiap halaman Controller dan View, terdapat pengecekan di baris paling atas untuk memastikan role pengguna sesuai. Misalnya, jika user biasa mencoba mengakses seller/dashboard.php tanpa session seller, sistem akan langsung mengarahkan ke halaman login.

Untuk fitur "Remember Me", sistem menyimpan token unik ke tabel users, yang kemudian disimpan ke cookie browser. Saat user kembali, sistem membaca cookie ini dan secara otomatis login ulang tanpa perlu memasukkan ulang password.

📁 Project Structure
Struktur folder proyek mengikuti standar MVC yang bersih dan terorganisir:
UAS_INFO2425_202410715182_NahlaAuliaa/
├── src/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   │   ├── admin_controller.php
│   │   ├── auth.php
│   │   ├── buyer_controller.php
│   │   ├── cart_api.php
│   │   ├── cart_controller.php
│   │   ├── checkout_controller.php
│   │   ├── logout.php
│   │   ├── payment_controller.php
│   │   ├── product_controller.php
│   │   ├── review_controller.php
│   │   ├── seller_order_controller.php
│   ├── helpers/
│   │   │   └── email_helpers.php
│   ├── models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   └── CategoryModel.php
│   ├── views/
│   │   ├── admin/
│   │   │   ├── dashboard.php
│   │   │   ├── users.php
│   │   │   ├── orders.php
│   │   │   ├── order_detail.php
│   │   │   ├── categories.php
│   │   │   ├── settings.php
│   │   │   └── reports.php
│   │   ├── seller/
│   │   │   ├── dashboard.php
│   │   │   ├── add_product.php
│   │   │   ├── edit_product.php
│   │   │   ├── manage_products.php
│   │   │   └── orders.php
│   │   ├── buyer/
│   │   │   ├── dashboard.php
│   │   │   ├── cart.php
│   │   │   ├── checkout.php
│   │   │   ├── payment_details.php
│   │   │   ├── order_success.php
│   │   │   ├── upload_proof.php
│   │   │   └── my_orders.php
│   │   └── public/
│   │       ├── index.php
│   │       ├── product_detail.php
│   │       ├── login.php
│   │       └── register.php
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   ├── js/
│   │   │   └── main.js
│   │   └── images/
│   │   │   ├── qris_placerholder.jpeg
│   │       └── logo.png
│   └── uploads/
│       └── (Bukti transfer, Cover Buku, dll)
├── database/
│   └── bookstore_db.sql
├── docs/
│   ├── README.md
│   ├── USER_MANUAL.md
│   └── DATABASE_SCHEMA.pdf
├── presentation/
│   └── PRESENTASI_UAS.pptx
└── TESTING_REPORT.pdf