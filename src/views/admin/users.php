<?php
// Halaman Kelola User (Admin)

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../models/UserModel.php';

 $userModel = new UserModel($pdo);
 $users = $userModel->getAllUsers();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - BookVerse Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { background-color: #F8FAFC; }</style>
</head>
<body class="d-flex">

    <div class="sidebar col-md-2 p-0 d-flex flex-column h-100">
        <span class="sidebar-brand"><img src="../../assets/images/logo.png" height="30" class="me-2 rounded-circle">BookVerse <span class="badge bg-secondary fs-6">Admin</span></span>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Kelola User</a>
        <a href="orders.php"><i class="fas fa-clipboard-list"></i> Semua Pesanan</a>
        <a href="categories.php"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="settings.php"><i class="fas fa-cogs"></i> Settings</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a>
        <div class="mt-auto border-top pt-3 px-3 pb-3">
            <a href="../../controllers/logout.php" style="color: #DC2626;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="col-md-10 p-5">
        <h3 class="fw-bold mb-4">Kelola Data User</h3>

        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead style="background-color: #F1F5F9;">
                            <tr class="text-muted small text-uppercase">
                                <th class="py-3 ps-4 rounded-start">ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-center rounded-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td class="ps-4 fw-bold text-muted"><?php echo $user['id']; ?></td>
                                <!-- [KEAMANAN] XSS Prevention -->
                                <td class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <?php 
                                        // Set warna badge sesuai role
                                        $badge_class = 'bg-secondary';
                                        if ($user['role'] == 'admin') $badge_class = 'bg-dark';
                                        elseif ($user['role'] == 'seller') $badge_class = 'bg-warning text-dark';
                                        elseif ($user['role'] == 'buyer') $badge_class = 'bg-primary';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['status'] == 'pending'): ?>
                                        <span class="badge bg-danger">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <!-- Admin gak bisa dihapus -->
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <!-- Tombol approve khusus akun seller yang pending -->
                                        <?php if ($user['status'] == 'pending'): ?>
                                            <a href="../../controllers/admin_controller.php?action=approve_user&user_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-success me-1" onclick="return confirm('Setujui akun penjual ini?')">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                        <?php endif; ?>
                                        <a href="../../controllers/admin_controller.php?action=delete_user&user_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus user ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary disabled">Super Admin</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>