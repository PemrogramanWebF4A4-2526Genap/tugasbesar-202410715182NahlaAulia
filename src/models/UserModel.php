<?php
// Model User

class UserModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Cari user by email (buat login & cek duplikat)
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Registrasi user baru (parameter $status dipake buat validasi seller)
    public function createUser($name, $email, $hashed_password, $role, $status) {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $email, $hashed_password, $role, $status]);
    }

    // Ambil semua data user
    public function getAllUsers() {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    // Hapus user (kecuali admin biar gak hilang aksesnya)
    public function deleteUser($user_id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        return $stmt->execute([$user_id]);
    }

    // Approve akun penjual (ubah status jadi active)
    public function approveUser($user_id) {
        $stmt = $this->pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        return $stmt->execute([$user_id]);
    }
}
?>