<?php

class SettingsModel {
    private $db;

    public function __construct($db) {
        $this->db = $db; // Kết nối tới cơ sở dữ liệu
    }

    public function getAllSongs() {
        $stmt = $this->db->query("SELECT * FROM song");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateSongSettings($songId, $newSettings) {
        $stmt = $this->db->prepare("UPDATE song SET title = :title, artist = :artist, genre = :genre WHERE id = :id");
        $stmt->bindParam(':title', $newSettings['title']);
        $stmt->bindParam(':artist', $newSettings['artist']);
        $stmt->bindParam(':genre', $newSettings['genre']);
        $stmt->bindParam(':id', $songId);
        return $stmt->execute();
    }

    public function getSongById($songId) {
        $stmt = $this->db->prepare("SELECT * FROM song WHERE id = :id");
        $stmt->bindParam(':id', $songId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}

?>