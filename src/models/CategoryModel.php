<?php
// Model Kategori

class CategoryModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Ambil semua kategori (Diubah: Urutkan berdasarkan ID ASC agar baru selalu di bawah)
    public function getAllCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Tambah kategori baru
    public function addCategory($name, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        return $stmt->execute([$name, $description]);
    }

    // Hapus kategori
    public function deleteCategory($id) {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>