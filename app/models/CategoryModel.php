<?php
class CategoryModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createCategory($name, $description) {
        $stmt = $this->db->prepare("INSERT INTO category (NAME, description) VALUES (?, ?)");
        return $stmt->execute([$name, $description]);
    }

    public function getCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM category WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCategory($id, $name, $description) {
        $stmt = $this->db->prepare("UPDATE category SET NAME = ?, description = ? WHERE id = ?");
        return $stmt->execute([$name, $description, $id]);
    }

    public function deleteCategory($id) {
        $stmt = $this->db->prepare("DELETE FROM category WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM category");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchCategories($searchTerm) {
        try {
            $query = "SELECT * FROM category 
                      WHERE NAME LIKE :searchTerm 
                      OR description LIKE :searchTerm
                      ORDER BY NAME";
            
            $stmt = $this->db->prepare($query);
            $searchParam = "%" . $searchTerm . "%";
            $stmt->bindParam(':searchTerm', $searchParam);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Search categories error: " . $e->getMessage());
            return [];
        }
    }
}
?>