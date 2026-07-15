<?php
// Halaman Dashboard Admin

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

 $admin_name = $_SESSION['user_name'];

require_once '../../config/database.php';

// Hitung statistik ringkas untuk kartu atas
 $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
 $total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
 $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
 $total_pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending' OR status='paid'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BookVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #F8FAFC; }
        .stat-card { border-radius: 12px; border: none; }
    </style>
</head>
<body class="d-flex">

    <!-- Sidebar Admin -->
    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-secondary fs-6">Admin</span></span>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Kelola User</a>
        <a href="orders.php"><i class="fas fa-clipboard-list"></i> Semua Pesanan</a>
        <a href="categories.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="settings.php"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a> 
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="col-md-10 p-5">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Admin Dashboard 🛡️</h3>
            <p class="text-muted mb-0">Kendalikan seluruh sistem BookVerse, <strong><?php echo htmlspecialchars($admin_name); ?></strong>.</p>
        </div>

        <!-- Baris Statistik -->
        <div class="row mt-3">
            <div class="col-md-3 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total User</p>
                            <h3 class="fw-bold mb-0"><?php echo $total_users; ?></h3>
                        </div>
                        <div class="bg-dark bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-users text-dark fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total Buku</p>
                            <h3 class="fw-bold mb-0"><?php echo $total_products; ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-book text-primary fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total Pesanan</p>
                            <h3 class="fw-bold mb-0"><?php echo $total_orders; ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-shopping-bag text-success fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Perlu Proses</p>
                            <h3 class="fw-bold mb-0"><?php echo $total_pending; ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-clock text-warning fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Automation & Log Aktivitas -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-cogs me-2 text-muted"></i>System Automation</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item border-0 px-0 py-2"><i class="fas fa-check-circle text-success me-2"></i> Auto Update Stok</li>
                            <li class="list-group-item border-0 px-0 py-2"><i class="fas fa-check-circle text-success me-2"></i> Auto Generate Invoice</li>
                            <li class="list-group-item border-0 px-0 py-2"><i class="fas fa-check-circle text-success me-2"></i> Auto Send Email Notification</li>
                            <li class="list-group-item border-0 px-0 py-2"><i class="fas fa-check-circle text-success me-2"></i> Auto Calculate Ongkir</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-bell me-2 text-muted"></i>Recent Activity</h5>
                        <?php 
                        // Ambil 3 notifikasi terakhir
                        $stmt_log = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 3");
                        $logs = $stmt_log->fetchAll();
                        if (count($logs) > 0):
                            foreach ($logs as $log): 
                        ?>
                            <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                <div class="bg-light p-2 rounded-circle me-3">
                                    <i class="fas fa-envelope text-muted"></i>
                                </div>
                                <div class="small">
                                    <p class="mb-0 text-muted"><?php echo htmlspecialchars($log['message']); ?></p>
                                    <span class="text-muted opacity-50" style="font-size: 0.75rem;"><?php echo date('H:i - d M', strtotime($log['created_at'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <p class="text-muted small">Belum ada aktivitas.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="fw-bold mb-3">Statistik Penjualan (7 Hari Terakhir)</h5>
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="fw-bold mb-3">Distribusi Pesanan</h5>
                    <canvas id="orderStatusChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <script>
            // Inject data dari PHP ke format JSON buat Chart.js
            <?php
            $stmt_chart = $pdo->query("
                SELECT DATE(created_at) as date, SUM(total_amount) as total 
                FROM orders 
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND status NOT IN ('cancelled')
                GROUP BY DATE(created_at) 
                ORDER BY date ASC
            ");
            $chart_data = $stmt_chart->fetchAll();
            
            $labels = [];
            $values = [];
            foreach ($chart_data as $cd) {
                $labels[] = date('d M', strtotime($cd['date']));
                $values[] = $cd['total'];
            }

            $stmt_status = $pdo->query("SELECT status, COUNT(*) as total FROM orders GROUP BY status");
            $status_data = $stmt_status->fetchAll();
            $status_labels = [];
            $status_values = [];
            foreach ($status_data as $sd) {
                $status_labels[] = ucfirst($sd['status']);
                $status_values[] = $sd['total'];
            }
            ?>

            // Render Chart Penjualan (Line)
            const ctxSales = document.getElementById('salesChart').getContext('2d');
            new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($labels); ?>,
                    datasets: [{
                        label: 'Total Penjualan (Rp)',
                        data: <?php echo json_encode($values); ?>,
                        borderColor: '#C2410C',
                        backgroundColor: 'rgba(194, 65, 12, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            // Render Chart Status (Doughnut)
            const ctxStatus = document.getElementById('orderStatusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($status_labels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($status_values); ?>,
                        backgroundColor: ['#64748B', '#0F766E', '#C2410C', '#1E293B', '#10B981']
                    }]
                }
            });
        </script>
    </div>

</body>
</html>