<?php
// Model Produk

class ProductModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Ambil semua produk buat katalog (join kategori)
    public function getAllProducts() {
        $stmt = $this->pdo->query("
            SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            ORDER BY products.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    // Ambil 1 produk by ID (buat detail & edit)
    public function getProductById($id) {
        $stmt = $this->pdo->prepare("
            SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            WHERE products.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Ambil produk by Kategori (buat filter di halaman utama)
    public function getProductsByCategory($category_id) {
        $stmt = $this->pdo->prepare("
            SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            WHERE products.category_id = ?
            ORDER BY products.created_at DESC
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll();
    }

    // Cari produk berdasarkan nama (buat fitur search)
    public function searchProducts($keyword) {
        $stmt = $this->pdo->prepare("
            SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            WHERE products.name LIKE ?
            ORDER BY products.created_at DESC
        ");
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll();
    }

    // Ambil produk milik seller tertentu (buat halaman kelola)
    public function getProductsBySeller($seller_id) {
        $stmt = $this->pdo->prepare("
            SELECT products.*, categories.name AS category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.id 
            WHERE products.seller_id = ?
            ORDER BY products.created_at DESC
        ");
        $stmt->execute([$seller_id]);
        return $stmt->fetchAll();
    }

    // Tambah produk baru
    public function createProduct($seller_id, $name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $image_name) {
        $stmt = $this->pdo->prepare("
            INSERT INTO products 
            (seller_id, name, author, description, publisher, isbn, pages, language, publish_date, price, stock, category_id, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$seller_id, $name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $image_name]);
    }

    // Update produk
    public function updateProduct($id, $name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $image_name) {
        if ($image_name) {
            $stmt = $this->pdo->prepare("
                UPDATE products 
                SET name=?, author=?, description=?, publisher=?, isbn=?, pages=?, language=?, publish_date=?, price=?, stock=?, category_id=?, image=? 
                WHERE id=?
            ");
            return $stmt->execute([$name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $image_name, $id]);
        } else {
            $stmt = $this->pdo->prepare("
                UPDATE products 
                SET name=?, author=?, description=?, publisher=?, isbn=?, pages=?, language=?, publish_date=?, price=?, stock=?, category_id=? 
                WHERE id=?
            ");
            return $stmt->execute([$name, $author, $description, $publisher, $isbn, $pages, $language, $publish_date, $price, $stock, $category_id, $id]);
        }
    }

    // Hapus produk
    public function deleteProduct($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}