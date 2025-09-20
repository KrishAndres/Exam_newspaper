<?php
class Category {
    private $conn;

    public function __construct($database) {
        $this->conn = $database->getConnection();
    }

    // Create category
    public function createCategory($category_name) {
        try {
            $sql = "INSERT INTO categories (category_name) VALUES (:category_name)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':category_name', $category_name);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Get all categories
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get categories with article count
    public function getCategoriesAndArticleCount() {
        $sql = "SELECT c.category_id, c.category_name, COUNT(a.article_id) as article_count
                FROM categories c
                LEFT JOIN articles a ON c.category_id = a.category_id
                GROUP BY c.category_id, c.category_name
                ORDER BY c.created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update category
    public function updateCategory($category_id, $category_name) {
        $sql = "UPDATE categories SET category_name = :category_name WHERE category_id = :category_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':category_name', $category_name);
        $stmt->bindParam(':category_id', $category_id); 
        return $stmt->execute();
    }

    // Delete category
    public function deleteCategory($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = :category_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':category_id', $category_id);
        return $stmt->execute();
    }
}
