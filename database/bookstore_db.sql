-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 15, 2026 at 03:05 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `user_id` int NOT NULL,
  `cart_data` longtext
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`user_id`, `cart_data`) VALUES
(3, '[{\"id\":\"16\",\"name\":\"Perpustakaan Tengah Malam (The Midnight Library)\",\"price\":\"105000.00\",\"quantity\":\"1\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Fiksi', 'Novel, Cerita Pendek, dan Fiksi Ilmiah'),
(4, 'Komik & Manga', 'Buku Komik, Manga, dan Graphic Novel'),
(5, 'Pendidikan', 'Buku Pelajaran, Akademik, dan Referensi'),
(6, 'Sejarah', 'Buku tentang peristiwa masa lalu, dan Peradaban'),
(7, 'Teknologi', 'Buku Pemrograman, Komputer, dan Bisnis Digital\r\n'),
(10, 'Pengembangan Diri', 'Emosi, Komunikasi, dan Personal Growth');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(38, 3, 'Pesanan Anda dengan Invoice INV-20260715-3-594 berhasil dibuat. Silakan lakukan pembayaran via QRIS sebesar Rp 125.000', 0, '2026-07-15 13:13:09'),
(39, 3, 'Pembayaran untuk Pesanan #ORD-34 telah DIVERIFIKASI. Penjual sedang menyiapkan barang Anda.', 0, '2026-07-15 14:08:20'),
(40, 3, 'Barang untuk Pesanan #ORD-34 telah DIKIRIM. Silakan tunggu barang sampai.', 0, '2026-07-15 14:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `buyer_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) DEFAULT '0.00',
  `status` enum('pending','paid','verified','shipped','delivered','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `shipping_address` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `total_amount`, `shipping_cost`, `status`, `shipping_address`, `created_at`) VALUES
(34, 3, '125000.00', '15000.00', 'shipped', 'Jalan Manggis, No.27, Bekasi, 17855 (Penerima: Nahla - Telp: 081233445566)', '2026-07-15 13:13:09');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(32, 34, 15, 1, '110000.00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `proof` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('waiting_confirmation','waiting_verification','verified','rejected') COLLATE utf8mb4_general_ci DEFAULT 'waiting_confirmation',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `proof`, `status`, `created_at`) VALUES
(32, 34, 'QRIS', 'proof_1784121241_contoh payment.jpeg', 'verified', '2026-07-15 13:13:09');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `seller_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `author` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `publisher` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `isbn` varchar(25) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pages` int DEFAULT NULL,
  `language` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `category_id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `description`, `author`, `publisher`, `isbn`, `pages`, `language`, `publish_date`, `price`, `stock`, `category_id`, `image`, `created_at`) VALUES
(1, 1, 'Keajaiban Toko Kelontong Namiya', 'Buku novel fiksi yang berjudul Keajaiban Toko Kelontong Namiya ini merupakan karya dari Keigo Higashino. Buku novel ini dapat dinikmati mulai dari pembaca remaja hingga dewasa. Keajaiban Toko Kelontong Namiya merupakan novel best seller internasional dari Jepang yang ditulis oleh Keigo Higashino. Ia adalah salah satu penulis terpopuler di negeri sakura yang sudah menulis berbagai jenis novel dengan hasil penjualannya yang mencapai ratusan juta eksemplar di seluruh dunia. Maka tidak heran apabila karyanya banyak yang berhasil dialihwahanakan ke dalam bentuk film ataupun serial televisi di berbagai negara.\r\n\r\nBerbeda dengan karya-karya dari Keigo Higashino lainnya yang mengambil genre horor-misteri, karya tulisnya terbitan tahun 2012 ini, memuat genre fantasi yang tentunya lain dari yang lain. Bagi penyuka novel dengan genre fantasi yang mampu menghangatkan hati, Keajaiban Toko Kelontong Namiya ini dapat dijadikan referensi bacaan yang tepat.\r\n\r\nSinopsis\r\nKetika tiga pemuda berandal bersembunyi di toko kelontong tak berpenghuni setelah melakukan pencurian, sepucuk surat misterius mendadak diselipkan ke dalam toko melalui lubang surat. Surat yang berisi permintaan saran. Sungguh aneh. Namun, surat aneh itu ternyata membawa mereka dalam petualangan melintasi waktu, menggantikan peran kakek pemilik toko kelontong yang menghabiskan tahun-tahun terakhirnya memberikan nasihat tulus kepada orang-orang yang meminta bantuan. Hanya untuk satu malam. Dan saat fajar menjelang, hidup ketiga sahabat itu tidak akan pernah sama lagi...', 'Keigo Higashino', 'Gramedia Pustaka Utama', '9786020648293', 400, 'Indonesia', '2020-12-16', '130000.00', 20, 1, '1781448968_Keajaiban Toko Kelontong Namiya Novel.jpg', '2026-06-14 14:56:08'),
(2, 1, 'Home Sweet Loan', 'Novel Home Sweet Loan ditulis oleh Almira Bastari, seorang penulis muda yang namanya sudah populer di Indonesia. Novel Home Sweet Loan baru saja diterbitkan oleh Gramedia Pustaka Utama pada tahun 2022.\r\n\r\nNovel Home Sweet Loan mengangkat genre yang sama dengan karya Almira sebelumnya yang berjudul “Ganjil Genap”, yaitu metropop. Namun, novel Home Sweet Loan ini akan menyajikan cerita yang ditulis menjadi lebih serius.\r\n\r\nLayaknya novel-novel karya Almira sebelumnya, Home Sweet Loan menggunakan latar cerita di Kota Jakarta. Namun, cerita kali ini lebih menyoroti kaum menengah dengan mengisahkan perjuangan dari sudut pandang mereka.\r\n\r\nSinopsis\r\n\r\nEmpat orang yang berteman sejak SMA bekerja di perusahaan yang sama meski beda nasib. Di usia 31 tahun, mereka berburu rumah idaman yang minimal nyerempet Jakarta. Kaluna, pegawai Bagian Umum, yang gajinya tak pernah menyentuh dua digit. Gadis ini bekerja sampingan sebagai model bibir, bermimpi membeli rumah demi keluar dari situasi tiga kepala keluarga yang bertumpuk di bawah satu atap. Di tengah perjuangannya menabung, Kaluna dirongrong oleh kekasihnya untuk pesta pernikahan mewah.\r\n\r\nSelain itu, ada juga masalah hutang keluarganya. Masalah-masalah ini menjadikan Kaluna merasa menjadi rakyat jelata saja tidak cukup membuat kepalanya mumet luar biasa. Tanisha, ibu satu anak yang menjalani Long Distance Marriage, mencari rumah murah dekat MRT yang juga bisa menampung mertuanya.\r\n\r\nKamamiya, yang berambisi menjadi selebgram, mencari apartemen cantik untuk diunggah ke media sosial demi memenuhi gengsinya agar bisa menikah dengan pria kaya. Danan, anak tunggal tanpa beban yang akhirnya berpikir untuk berhenti hura-hura, dan membeli aset agar bisa pensiun dengan tenang. Apakah keempat sahabat ini berhasil menemukan rumah yang mampu mereka cicil? Dan apakah Kaluna bisa membentuk keluarga yang ia impikan?', 'Almira Bastari ', 'Gramedia Pustaka Utama', '9786020658049', 312, 'Indonesia', '2022-02-16', '80000.00', 20, 1, '1781449315_Home Sweet Loan Novel.jpg', '2026-06-14 15:01:55'),
(3, 1, 'Pengantar Sistem Informasi', 'Pengantar Sistem Informasi : Konsep, Teknologi, dan Implementasi Modern\r\n\r\nSistem informasi adalah tulang punggung organisasi modern, yang mengintegrasikan perangkat keras, perangkat lunak, data, manusia, dan proses bisnis untuk menghasilkan informasi yang akurat dan bermanfaat. Buku Pengantar Sistem Informasi: Konsep, Teknologi, dan Implementasi Modern menghadirkan penjelasan menyeluruh mulai dari definisi, komponen utama, hingga evolusi sistem informasi dari era manual ke era digital.\r\n\r\nDisusun secara sistematis, buku ini mengulas berbagai jenis sistem informasi — mulai dari Sistem Informasi Manajemen (MIS), Sistem Pendukung Keputusan (DSS), hingga Sistem Informasi Geografis (GIS) — dan penerapannya dalam mendukung efisiensi operasional, pengambilan keputusan, serta strategi bisnis.\r\n\r\nSelain itu, pembaca akan diajak memahami aspek penting lain, seperti manajemen proyek sistem informasi, basis data, keamanan, e-business dan e-commerce, hingga sistem informasi enterprise (ERP dan CRM). Tidak ketinggalan, tren dan inovasi terbaru seperti big data, kecerdasan buatan, Internet of Things, dan blockchain turut dibahas sebagai gambaran masa depan sistem informasi.\r\n\r\nDengan bahasa yang jelas dan contoh penerapan nyata di sektor pendidikan, kesehatan, keuangan, hingga pemerintahan, buku ini menjadi referensi penting bagi mahasiswa, akademisi, maupun praktisi yang ingin menguasai konsep sekaligus praktik sistem informasi di era transformasi digital.\r\n\r\n\r\nTahun Terbit : Cetakan Pertama, 2025\r\n\r\nPernahkah Anda terpikir betapa menariknya dunia yang terbuka lebar lewat lembaran buku? Membaca bukan hanya kegiatan rutin, tetapi juga petualangan tak terbatas ke dalam imajinasi dan pengetahuan.\r\n\r\nMembaca mengasah pikiran, membuka wawasan, dan memperkaya kosakata. Ini adalah pintu menuju dunia di luar kita yang tak terbatas.\r\n\r\nTetapkan waktu khusus untuk membaca setiap hari. Dari membaca sebelum tidur hingga menyempatkan waktu di pagi hari, kebiasaan membaca dapat dibentuk dengan konsistensi.\r\n\r\nPilih buku sesuai minat dan level literasi. Mulailah dengan buku yang sesuai dengan keinginan dan kemampuan membaca.\r\n\r\nTemukan tempat yang tenang dan nyaman untuk membaca. Lampu yang cukup, kursi yang nyaman, dan sedikit musik pelataran bisa menciptakan pengalaman membaca yang lebih baik.\r\n\r\nBuat catatan atau jurnal tentang buku yang telah Anda baca. Tuliskan pemikiran, kesan, dan pelajaran yang Anda dapatkan.', 'Nuk Ghurroh Setyoningrum, dkk.', 'Yash Media', ' 9786238971152', 306, 'Indonesia', '2025-11-09', '90000.00', 15, 7, '1781524483_Pengantar Sistem Informasi.jpg', '2026-06-15 11:54:43'),
(4, 1, 'Sejarah Dunia Empat Benua', 'Jika Homo sapiens dikenal sejak 300.000 tahun yang lalu, mereka bermigrasi diperkirakan 80.000 60.000 tahun lalu ke Eurasia, melalui jalur subur yang dekat dengan perairan dan kaya dengan hewan buruan.\r\n\r\nBagaimana sejarah peradaban di empat benua yang kemudian lama-kelamaan dihuni oleh manusia yang bermigrasi tersebut? Pada lini masa yang sama, apakah yang terjadi di dataran Sungai Kuning di Tiongkok? Atau apa yang terjadi juga pada waktu yang ber-samaan di Semenanjung Yucatan di Meksiko masa kini?\r\n\r\nWaktu terus berjalan dan peradaban demi peradaban timbul dan tenggelam dengan ceritanya masing-masing. Buku ini mencatat segala cerita dari empat benua secara lengkap dan menarik.', 'Wiwid Prasetiyo', 'Anak Hebat Indonesia', '9786235155524', 548, 'Indonesia', '2025-12-02', '115000.00', 10, 6, '1781530764_Sejarah Dunia Empat Benua.jpeg', '2026-06-15 11:58:07'),
(6, 1, 'Doraemon Petualangan 13 (2026)', 'Nobita yang sangat ingin bertamasya, tiba-tiba kedatangan pintu ajaib yang tersambung ke pulau yang sangat indah bagaikan surga.\r\n\r\nDi sana ada sebuah penginapan bernama Hotel Blikin yang dikelola robot-robot! Nobita dan Doraemon pun menginap di sana, tapi anehnya tak ada seorang pun tamu selain mereka. Keanehan-keanehan pun mulai terjadi dan tiba-tiba hotel tersebut diserang!!\r\nMisteri apa yang sebenarnya ada di sana!?\r\n\r\nApa yang Membuat Buku Ini Menarik?\r\nCerita yang Menyenangkan: Buku ini penuh dengan cerita-cerita yang lucu, menghibur, dan kadang-kadang menegangkan. Petualangan-petualangan yang dialami Nobita dan teman-temannya pasti akan membuat anak-anak tertawa dan terhibur.\r\n\r\nNilai Pendidikan: Selain menghibur, cerita-cerita Doraemon juga mengandung nilai-nilai pendidikan yang positif, seperti persahabatan, kerja sama, keberanian, dan pentingnya belajar.\r\n\r\nIlustrasi yang Menarik: Buku ini dilengkapi dengan ilustrasi yang berwarna-warni dan menarik, sehingga membuat anak-anak lebih mudah memahami cerita dan lebih tertarik untuk membacanya.\r\n\r\nAlat Ajaib yang Unik: Doraemon memiliki banyak alat ajaib yang unik dan fantastis, seperti pintu ajaib, bambukopter, dan roti kembang. Alat-alat ini membuat petualangan Nobita dan teman-temannya menjadi semakin seru dan tak terduga.\r\n\r\n***\r\n\r\nDi antara jenis buku lainnya, komik memang disukai oleh semua kalangan mulai dari anak kecil hingga orang dewasa. Alasan komik lebih disukai oleh banyak orang karena disajikan dengan penuh dengan gambar dan cerita yang mengasyikan sehingga mampu menghilangkan rasa bosan di kala waktu senggang.\r\n\r\nKomik seringkali dijadikan sebagai koleksi dan diburu oleh penggemarnya karena serinya yang cukup terkenal dan kepopulerannya terus berlanjut sampai saat ini. Dalam memilih jenis komik, ada baiknya perhatikan terlebih dahulu ringkasan cerita komik di sampul bagian belakang sehingga sesuai dengan preferensi pribadi pembaca.', 'Fujiko F. Fujio', 'Elex Media Komputindo', '9786020277271', 200, 'Indonesia', '2026-05-05', '45000.00', 15, 4, '1783602244_Doraemon Petualangan 13.jpg', '2026-07-09 13:04:04'),
(7, 1, 'Pembelajaran Pendidikan Kewarganegaraan: Isi, Strategi, dan Penilaian', 'Buku Pembelajaran Pendidikan Kewarganegaraan: Isi, Strategi, dan Penilaian (Edisi Revisi) ini merupakan pembaruan dari edisi pertama yang diterbitkan pada tahun 2013. Buku ini berupaya untuk mengidentifikasi dan menggambarkan jati diri pendidikan kewarganegaraan sebagai disiplin ilmu yang terintegrasi, khususnya di lingkungan sekolah, yang dikenal sebagai School Civic Education (SCE).\r\n\r\nSelain itu, buku ini juga menganalisis tiga komponen penting dalam pendidikan kewarganegaraan yang baik, yaitu civic knowledge, civic skills, dan civic disposition, serta cara penilaiannya.\r\n\r\nIsi buku ini mencakup beberapa bab, di antaranya Pendidikan Kewarganegaraan di Indonesia, Karakteristik Guru untuk Pembelajaran PKn, Strategi dan Model Pembelajaran untuk PKn, Pembelajaran PKn untuk Mengembangkan Civic Knowledge, Pembelajaran PKn untuk Mengembangkan Civic Skills, Pembelajaran PKn untuk Mengembangkan Civic Disposition, Penilaian Pembelajaran untuk PKn. Pembaca akan menemukan materi yang disusun secara sistematis, berkesinambungan, ringkas, dan disampaikan dengan bahasa yang mudah dipahami.\r\n\r\nTahun Terbit : Cetakan Pertama, November 2024\r\n\r\nPernahkah Anda terpikir betapa menariknya dunia yang terbuka lebar lewat lembaran buku? Membaca bukan hanya kegiatan rutin, tetapi juga petualangan tak terbatas ke dalam imajinasi dan pengetahuan. Membaca mengasah pikiran, membuka wawasan, dan memperkaya kosakata. Ini adalah pintu menuju dunia di luar kita yang tak terbatas. Tetapkan waktu khusus untuk membaca setiap hari.\r\n\r\nDari membaca sebelum tidur hingga menyempatkan waktu di pagi hari, kebiasaan membaca dapat dibentuk dengan konsistensi. Pilih buku sesuai minat dan level literasi. Mulailah dengan buku yang sesuai dengan keinginan dan kemampuan membaca. Temukan tempat yang tenang dan nyaman untuk membaca. Lampu yang cukup, kursi yang nyaman, dan sedikit musik pelataran bisa menciptakan pengalaman membaca yang lebih baik. Bergabunglah dalam kelompok membaca atau forum literasi. Diskusikan buku yang Anda baca dan dapatkan rekomendasi dari sesama pembaca. Buat catatan atau jurnal tentang buku yang telah Anda baca.\r\n\r\nTuliskan pemikiran, kesan, dan pelajaran yang Anda dapatkan. Libatkan keluarga dalam kegiatan membaca. Bacakan cerita untuk anak-anak atau ajak mereka membaca bersama. Ini menciptakan ikatan keluarga yang erat melalui kegiatan positif. Jangan ragu untuk menjelajahi genre baru. Terkadang, kejutan terbaik datang dari buku yang tidak pernah Anda bayangkan akan Anda nikmati. Manfaatkan teknologi dengan membaca buku digital atau bergabung dalam komunitas literasi online. Ini membuka peluang untuk terhubung dengan pembaca dari seluruh dunia.', 'Dr. Winarno, S.Pd., M.Si.', 'Bumi Aksara', '9786235060392', 324, 'Indonesia', '2024-11-22', '125000.00', 20, 5, '1783602835_Pembelajaran PKN.jpg', '2026-07-09 13:13:55'),
(8, 1, 'Professional Public Speaking Guide', 'Buku ini adalah panduan public speaking yang ditulis dengan gaya hangat, jujur, dan praktis. Bukan sekadar teori, buku ini mengupas tuntas hal-hal yang sering luput dari buku public speaking konvensional—seperti kenapa lidah bisa mendadak kaku, kenapa tangan dingin waktu presentasi, dan kenapa perfeksionisme sering bikin pesan tidak sampai.\r\n\r\nDengan pendekatan yang ringan, kamu akan diajak membongkar mitos seputar public speaking, belajar membangun pesan yang jujur, menyusun struktur bicara yang masuk akal, hingga menguasai panggung digital seperti IG Live, Zoom, atau podcast.\r\n\r\nDi dalamnya juga ada checklist mental, latihan 21 hari, dan refleksi yang memanusiakan proses belajar berbicara di depan umum.\r\n\r\nBuku ini tidak akan menjanjikan kamu jadi orator hebat dalam semalam. Tapi kalau kamu ingin jadi pembicara yang hebat dan bisa nyambung ke audiens, yang tidak cuma terdengar tapi juga terasa — buku ini akan jadi teman belajarmu.\r\n\r\n**********\r\n\r\nPernahkah Anda terpikir betapa menariknya dunia yang terbuka lebar lewat lembaran buku? Membaca bukan hanya kegiatan rutin, tetapi juga petualangan tak terbatas ke dalam imajinasi dan pengetahuan. Membaca mengasah pikiran, membuka wawasan, dan memperkaya kosakata. Ini adalah pintu menuju dunia di luar kita yang tak terbatas. Tetapkan waktu khusus untuk membaca setiap hari. Dari membaca sebelum tidur hingga menyempatkan waktu di pagi hari, kebiasaan membaca dapat dibentuk dengan konsistensi. Pilih buku sesuai minat dan level literasi. Mulailah dengan buku yang sesuai dengan keinginan dan kemampuan membaca. Temukan tempat yang tenang dan nyaman untuk membaca. Lampu yang cukup, kursi yang nyaman, dan sedikit musik pelataran bisa menciptakan pengalaman membaca yang lebih baik. Buat catatan atau jurnal tentang buku yang telah Anda baca. Tuliskan pemikiran, kesan, dan pelajaran yang Anda dapatkan.\r\n', 'Gewa Deara', 'Yash Media', '9786347327451', 116, 'Indonesia', '2025-10-10', '60000.00', 20, 10, '1783603170_Professional Public Speaking Guide.jpeg', '2026-07-09 13:19:30'),
(9, 1, 'Level Comic: Attack on Titan Bind Up 10', 'Untuk mendapatkan kemenangan yang sesungguhnya, Pasukan Penyelidik melaksanakan operasi perebutan kembali Wall Maria. Mereka berencana menutup lubang di Distrik Shiganshina dengan kekuatan pengerasan Eren dan menuju kebenaran yang tertidur di ruang bawah tanah rumah orangtua Eren. Tapi, disana Titan Binatang dan yang lainnya sedang bersiap menunggu mereka...\r\n\r\nSelling Point:\r\n- Telah terjual puluhan juta eksemplar di seluruh dunia.\r\n- Meraih penghargaan Kodansha Manga Award Ke-35 untuk kategori komik bagi pembaca remaja pria.\r\n- Pada paruh pertama 2014, meraih peringkat pertama komik best seller di Jepang.\r\n- Telah diangkat ke berbagai media, antara lain serial animasi TV, game, light novel, berbagai komik spin off, serta film bioskop.\r\n- Musim terakhir animasinya tayang pada akhir 2023.\r\n\r\n***\r\n\r\nDi antara jenis buku lainnya, komik memang disukai oleh semua kalangan mulai dari anak kecil hingga orang dewasa. Alasan komik lebih disukai oleh banyak orang karena disajikan dengan penuh dengan gambar dan cerita yang mengasyikan sehingga mampu menghilangkan rasa bosan di kala waktu senggang.\r\n\r\nKomik seringkali dijadikan sebagai koleksi dan diburu oleh penggemarnya karena serinya yang cukup terkenal dan kepopulerannya terus berlanjut sampai saat ini. Dalam memilih jenis komik, ada baiknya perhatikan terlebih dahulu ringkasan cerita komik di sampul bagian belakang sehingga sesuai dengan preferensi pribadi pembaca.', 'Hajime Isayama', 'Elex Media Komputindo', '9786230077401', 394, 'Indonesia', '2026-04-24', '120000.00', 10, 4, '1783603470_AOT.jpeg', '2026-07-09 13:24:30'),
(10, 1, 'Seporsi Mie Ayam Sebelum Mati', 'Seperti malam-malam lain, aku pulang selepas lembur. Orang-orang di kantor yang sudah menikah, mereka akan pulang ke keluarganya masing-masing. Sementara aku yang tidak punya siapa-siapa ini, sekarang masih duduk sendirian di parkiran mobil yang sudah lengang, bersama sebotol bir, rokok murah, dan sepotong kue ulang tahunku sendiri yang kubeli dari toko manisan dekat kantor.\r\n\r\nAku takut kalau ternyata selama ini aku tidak pernah berhasil menjalani hidup seperti sebagaimana seharusnya. Di kepalaku sekarang, pertanyaan ini semakin lama semakin membesar. “Pantaskah hidup ini kulanjutkan?”\r\n\r\nAku berdiri menatap ke langit malam.\r\nKini tekadku sudah bulat.\r\nAku akan bunuh diri 24 jam dari sekarang.', 'Brian Khrisna', 'Gramedia Widiasarana Indonesia', '9786020531328', 216, 'Indonesia', '2025-01-20', '95000.00', 10, 1, '1783603899_Seporsi Mie Ayam Sebelum Mati.jpg', '2026-07-09 13:31:39'),
(11, 1, 'Atomic Habits: Perubahan Kecil yang Memberikan Hasil Luar Biasa', 'Atomic Habits: Perubahan Kecil yang Memberikan Hasil Luar Biasa adalah buku kategori self improvement karya James Clear. Pada umumnya, perubahan-perubahan kecil seringkali terkesan tak bermakna karena tidak langsung membawa perubahan nyata pada hidup suatu manusia. Jika diumpamakan sekeping koin tidak bisa menjadikan kaya, suatu perubahan positif seperti meditasi selama satu menit atau membaca buku satu halaman setiap hari mustahil menghasilkan perbedaan yang bisa terdeteksi. Namun hal tersebut tidak sejalan dengan pemikiran James Clear, ia merupakan seorang pakar dunia yang terkenal dengan \'habits\' atau kebiasaan. Ia tahu bahwa tiap perbaikan kecil bagaikan menambahkan pasir ke sisi positif timbangan dan akan menghasilkan perubahan nyata yang berasal dari efek gabungan ratusan bahkan ribuan keputusan kecil. Ia menamakan perubahan kecil yang membawa pengaruh yang luar biasa dengan nama atomic habits.\r\n\r\nDalam buku ini James Clear, seorang penulis sekaligus pembicara yang sangat terkenal akan topik \'habit\' memaparkan bahwa pada hakikatnya sebuah perubahan kecil (Atomic Habit) sering dianggap remeh, sebenarnya akan memberikan hasil yang sangat menjanjikan dalam hidup. Yang dipandang penting dalam perubahan perilaku bukan satu persen perbaikan tunggal, melainkan ribuan perbaikan atau sekumpulan atomic habits yang saling bertumpuk dan menjadi unit dasar dalam suatu sistem yang penting.\r\n\r\nJames Clear menjelaskan bahwa terdapat tiga tingkat perubahan yaitu perubahan hasil, perubahan proses, dan perubahan identitas. Cara paling efektif dalam mengubah kebiasaan adalah bukan berfokus pada apa yang ingin dicapai, melainkan tipe orang seperti apa yang diinginkan. Identitas seseorang muncul dari kebiasaan yang dilakukan setiap harinya. Alasan utama kebiasaan penting karena kebiasaan dapat mengubah keyakinan tentang diri sendiri.\r\n\r\nClear juga memperkenalkan empat Kaidah Perubahan Perilaku untuk membantu mengubah perilaku manusia yaitu menjadikannya terlihat, menjadikannya menarik, menjadikannya mudah, menjadikannya memuaskan. Keempat kaidah ini tidak hanya mengajari kita cara menciptakan kebiasaan-kebiasaan baru, melainkan menyingkapi sejumlah wawasan menarik tentang perilaku manusia.', 'James Clear', 'Gramedia Pustaka Utama', '9786020633176', 352, 'Indonesia', '2019-09-16', '110000.00', 1, 10, '1783604068_Atomic Habits.jpg', '2026-07-09 13:34:28'),
(12, 1, 'Creative Teaching: Mengajar Mengikuti Kemauan Otak', 'Belajar semestinya menjadi aktivitas yang menyenangkan. Anak-anak pergi dengan gembira ke sekolah. Setiap malam saat tidur, mereka menunggu-nunggu matahari terbit agar bisa menyambut pagi dengan gembira. Apalagi mereka akan menemui teman-teman dan guru-guru yang dicintai.\r\n\r\nAkan tetapi apa yang terjadi ketika belajar dan mengajar menjadi sebuah momok?\r\nApa yang terjadi ketika anak-anak mogok belajar? Lalu, apa yang harus dilakukan oleh guru?\r\n\r\nBuku Creative Teaching. Mengajar Mengikuti Kemauan Otak dopat membantl pgra guru untuk menggali kreativitas dalam mengajar Metode yang digunakan juga menjadi kon pemáğlajanan lebih menarik karena kreativitas yang digagos imengikuti pola kerja otak anak Jodi, cara ini bisa menjadi salah satu solusi untuk membuat kegiatan mangajah lebih menarik.', 'Robert Bala', 'Gramedia Widiasarana Indonesia', '9786024527495', 144, 'Indonesia', '2023-03-28', '70000.00', 25, 5, '1783685426_Creativ Teaching.jpeg', '2026-07-10 12:10:26'),
(13, 1, 'Wangsit (Pawang Soal Sulit) HOTS Bank Soal Fisika SMA/MA Kelas 10, 11, 12', 'Selama menempuh pendidikan, siswa SMA akan menghadapi beberapa ujian, antara lain Penilaian Harian, Penilaian Tengah Semester, Penilaian Akhir Semester, Ujian Sekolah, OSN, AKM, TKA, SNBT, bahkan Seleksi Mandiri PTN. Ujian tersebut akan mudah dihadapi jika siswa siap dan menguasai setiap materi yang akan diujikan. Kesiapan siswa dapat diperoleh dengan proses belajar yang efektif dan proses latihan mengerjakan berbagai jenis soal.\r\n\r\nBuku WANGSIT (Pawang Soal Sulit) HOTS Bank Soal Fisika SMA/MA Kelas 10, 11, 12 hadir sebagai solusi bagi siswa SMA dalam menyiapkan diri untuk menghadapi berbagai ujian tersebut. Buku ini berisi bedah materi dan soal Fisika SMA/MA Kelas 10, 11, 12. Tiap topik bahasan dilengkapi dengan contoh soal, bank soal latihan, dan pembahasan soal yang mudah dipahami. Selain itu, dilengkapi pula dengan rumus singkat dan trik cepat mengerjakan soal ala bimbel. Soal-soal yang disajikan juga merupakan kumpulan soal yang diambil dari soal-soal Ujian Nasional, Ujian Sekolah, Seleksi Masuk PTN, dan sumber referensi lainnya yang disusun berdasarkan Kurikulum Nasional.\r\n\r\nDengan adanya buku ini, diharapkan dapat memberikan gambaran kepada siswa mengenai model-model soal yang sering diujikan dan siswa semakin siap menghadapi Ulangan Harian (Asesmen Formatif), Ulangan Akhir Semester (Asesmen Sumatif), TKA (Tes Kemampuan Akademik), UTBK SNBT, dan Seleksi Mandiri PTN. Selain itu, diharapkan juga dapat menjadi referensi bagi guru dalam memberikan materi pembelajaran di sekolah.', 'Tim Tentor Pakar', 'Gramedia Widiasarana Indonesia', '9786020532035', 576, 'Indonesia', '2026-05-06', '150000.00', 20, 5, '1783686235_image.png', '2026-07-10 12:23:55'),
(14, 1, 'Letters from Gaza: Suara Mereka, dari Masa-Masa yang Luar Biasa', 'Di tengah perang yang terus berlangsung, orang-orang Gaza menulis bukan untuk dikenang nanti, tetapi untuk bertahan hari ini.\r\n\r\nLetters from Gaza menghadirkan surat, catatan, dan puisi yang lahir dari kehidupan yang tetap berjalan di antara kehilangan, ketakutan, dan harapan. Di balik berita dan statistik kematian, ada manusia-manusia yang masih menyeduh kopi, memeluk keluarga, dan menjaga keyakinan bahwa hidup harus terus dirawat. Ini bukan sekadar kisah tentang kehancuran, melainkan kesaksian tentang kemanusiaan yang menolak padam.', 'Mohammad Al-Zaqzooq, Mahmoud Alshaer', 'Elex Media Komputindo', '9786230078118', 150, 'Indonesia', '2026-06-24', '108000.00', 20, 6, '1783686424_image (1).png', '2026-07-10 12:27:04'),
(15, 1, 'Hello, Cello', 'Novel “Hello, Cello.” merupakan karya Nadia Ristivani ini mengisahkan tentang seorang gadis bernama Helga yang juga merupakan seorang penulis. Di mana ketika ia memiliki kisah patah hati, ia akan menuangkannya dalam bukunya. Sampai akhirnya ia bertemu dengan Cello, seorang buaya yang paling populer dan hits di kampusnya. Pada awalnya memang Cello menjadikan Una, yang merupakan sahabat Helga, sebagai ‘target’-nya. Tak disangka, usahanya justru gagal dan malah mendekatkan Cello dengan Helga.\r\n\r\nSinopsis :\r\n\r\nJatuh cinta lagi?\r\n\r\nHmm, sepertinya itu tak ada lagi dalam kamus Helga. Kegagalannya dalam urusan cinta dan selalu disakiti oleh cowok, membuatnya sudah merasa cukup! Untuk apa mengulangi semuanya lagi dari awal?\r\n\r\nSebagai seorang penulis, Helga selalu mengabadikan hal yang berkesan di dalam hidupnya dalam bentuk buku. Dan di tengah proses penulisan buku keenamnya, ia malah dipertemukan dengan seorang ‘buaya’ tampan bernama Cello.\r\n\r\nCello yang awalnya ingin mendekati Una – yaitu seorang gadis yang populer di kampusnya, justru terjebak dan malah semakin dekat dengan Helga yang aneh dan ajaib karena sering berpikir dan bersikap terlalu random.\r\n\r\nNamun, siapa sangka Cello malah semakin penasaran dengan gadis yang hatinya sudah membeku seperti itu? Baginya, Helga merupakan sosok yang ‘unik’ dan belum pernah ia jumpai sebelumnya. Mampukah Cello, akhirnya menaklukan hati Helga?', 'Nadia Ristivani', 'Kawah Media', '9786022204381', 428, 'Indonesia', '2023-06-19', '110000.00', 14, 1, '1783690429_image (3).png', '2026-07-10 13:33:49'),
(16, 1, 'Perpustakaan Tengah Malam (The Midnight Library)', '“Tiap-tiap buku memberikan kesempatan untuk mencoba kehidupan lain yang bisa dijalani.”\r\n\r\nNora Seed mendapati dirinya dihadapkan pada keputusan ini. Dihadapkan dengan kemungkinan mengubah hidupnya untuk yang baru, mengikuti karir yang berbeda, membatalkan perpisahan lama, mewujudkan mimpinya menjadi ahli glasiologi, menjalani kehidupannya sebagai atlet renang kelas dunia, serta banyak hal lain yang dapat dicoba. Dia harus menemukan keinginan serta kebahagiaan di dalam dirinya saat dia melakukan perjalanan di Perpustakaan Tengah Malam untuk memutuskan apa yang benar-benar memuaskan dalam hidup, dan apa yang membuatnya layak untuk dijalani.\r\n\r\nSinopsis Buku\r\nDi dalam Perpustakaan Tengah Malam, terdapat rak-rak yang menyimpan buku-buku untuk memberikan kesempatan Nora mencoba kehidupan lain yang bisa ia jalani. Ketika di ambang kematian, Nora mencoba kehidupan lainnya yang ingin ia jalani lewat buku-buku di Perpustakaan Tengah Malam, dibantu oleh penjaga perpustakaan, Mrs. Elm. Nora tidak bisa kembali ke Perpustakaan apabila ia tidak merasakan penyesalan saat menjalani kehidupan lainnya yang sedang ia jalani.\r\n\r\nPerpustakaan Tengah Malam karya Matt Haig adalah sebuah novel yang mempesona karena membawa pembaca berpetualang menjelajahi kemungkinan kehidupan-kehidupan Nora Seed di rak perpustakaan. Penulis buku terlaris internasional Reasons to Stay Alive dan How To Stop Time ini kemudian merilis cerita dengan isu kesehatan mental yang dibungkus oleh genre sci-fi yang menarik. Buku ini berbicara tentang penyesalan, hubungan, mimpi, hewan peliharaan, persahabatan, kemungkinan yang akan terjadi, dan yang paling penting bagaimana menjalani hidup di masa sekarang dan memanfaatkannya sebaik mungkin. Akankah Nora menemukan kehidupan impiannya lewat buku-buku di Perpustakaan Tengah Malam?', 'Matt Haig', 'Gramedia Pustaka Utama', '9786020649320', 368, 'Indonesia', '2021-06-10', '105000.00', 15, 1, '1783690654_image (4).png', '2026-07-10 13:37:34');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_general_ci,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `image`, `created_at`) VALUES
(1, 15, 3, 5, 'buku bagus!', NULL, '2026-07-15 14:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('bank_bca', '1234567890 a.n BookVerse'),
('bank_mandiri', '0987654321 a.n BookVerse'),
('shipping_jne', '15000'),
('shipping_jnt', '20000'),
('store_name', 'BookVerse');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','seller','buyer') COLLATE utf8mb4_general_ci NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('active','pending') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `remember_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_verified`, `status`, `remember_token`, `created_at`) VALUES
(1, 'Penjual', 'seller@gmail.com', '$2y$10$pLNx3QhO81rq3cSio8yBiunmOysQmwYAQrxIcYuivSGqFyaOygk1e', 'seller', 1, 'active', NULL, '2026-06-14 14:33:34'),
(2, 'Admin', 'admin@gmail.com', '$2y$10$bZJbyxYm0CNDEus9d6OnFebh05NepSYex.p4szP/oc8KzqeZZy5BO', 'admin', 1, 'active', NULL, '2026-06-14 14:35:36'),
(3, 'Nahla Aulia', 'nahla123@gmail.com', '$2y$10$l3rPnKFrhk4OKbEdf73Y9.rijcqZqbKm8Wu8.BQ/eEjcPQ9EMm8gy', 'buyer', 1, 'active', NULL, '2026-06-14 14:46:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
