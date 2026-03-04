<?php
class MusicbackgroundModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createMusicBackground($nameMusic_bg, $description) {
        $stmt = $this->db->prepare("INSERT INTO music_background (nameMusic_bg, description) VALUES (?, ?)");
        return $stmt->execute([$nameMusic_bg, $description]);
    }

    public function getMusicBackgroundById($id) {
        $stmt = $this->db->prepare("SELECT * FROM music_background WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMusicBackground($id, $nameMusic_bg, $description) {
        $stmt = $this->db->prepare("UPDATE music_background SET nameMusic_bg = ?, description = ? WHERE id = ?");
        return $stmt->execute([$nameMusic_bg, $description, $id]);
    }

    public function deleteMusicBackground($id) {
        $stmt = $this->db->prepare("DELETE FROM music_background WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllMusicBackgrounds() {
        $stmt = $this->db->query("SELECT * FROM music_background");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchMusicBackgrounds($searchTerm) {
        try {
            $query = "SELECT * FROM music_background 
                      WHERE nameMusic_bg LIKE :searchTerm 
                      OR description LIKE :searchTerm
                      ORDER BY nameMusic_bg";
            
            $stmt = $this->db->prepare($query);
            $searchParam = "%" . $searchTerm . "%";
            $stmt->bindParam(':searchTerm', $searchParam);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Search music backgrounds error: " . $e->getMessage());
            return [];
        }
    }
}
?>