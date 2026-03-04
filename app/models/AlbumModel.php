<?php
class AlbumModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createAlbum($nameAlbum, $image, $description, $artist_id) {
        $stmt = $this->db->prepare("INSERT INTO album (nameAlbum, image, description, artist_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nameAlbum, $image, $description, $artist_id]);
    }

    public function getAlbumById($id) {
        $query = "SELECT a.*, ar.nameArtist 
                  FROM album a 
                  LEFT JOIN artist ar ON a.artist_id = ar.id 
                  WHERE a.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateAlbum($id, $nameAlbum, $image, $description, $artist_id) {
        $stmt = $this->db->prepare("UPDATE album SET nameAlbum = ?, image = ?, description = ?, artist_id = ? WHERE id = ?");
        return $stmt->execute([$nameAlbum, $image, $description, $artist_id, $id]);
    }

    public function deleteAlbum($id) {
        $stmt = $this->db->prepare("DELETE FROM album WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllAlbums() {
        $stmt = $this->db->query("SELECT a.*, ar.nameArtist as artist_name FROM album a LEFT JOIN artist ar ON a.artist_id = ar.id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAlbumsByArtist($artist_id) {
        $stmt = $this->db->prepare("SELECT * FROM album WHERE artist_id = ?");
        $stmt->execute([$artist_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>