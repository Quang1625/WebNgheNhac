<?php
class FavoriteModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Lấy danh sách bài hát yêu thích của user
    public function getFavoriteSongs($userId) {
        $sql = "SELECT s.*, a.nameArtist AS artist_name 
                FROM song s
                JOIN likes l ON s.id = l.song_id
                JOIN artist a ON s.artist_id = a.id
                WHERE l.account_id = :user_id
                ORDER BY l.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra bài hát đã được like chưa
    public function isSongLiked($userId, $songId) {
        $sql = "SELECT COUNT(*) FROM likes 
                WHERE account_id = :user_id AND song_id = :song_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':song_id', $songId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchColumn() > 0;
    }

    // Thêm bài hát vào favorites
    public function addFavorite($userId, $songId) {
        $sql = "INSERT INTO likes (account_id, song_id, created_at) 
                VALUES (:user_id, :song_id, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':song_id', $songId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Xóa bài hát khỏi favorites
    public function removeFavorite($userId, $songId) {
        $sql = "DELETE FROM likes 
                WHERE account_id = :user_id AND song_id = :song_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':song_id', $songId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Đếm số lượt like của bài hát
    public function getLikeCount($songId) {
        $sql = "SELECT COUNT(*) FROM likes WHERE song_id = :song_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':song_id', $songId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchColumn();
    } 
    public function removeFavoriteAjax($userId, $songId) {
        return $this->removeFavorite($userId, $songId);
    }

}

    // Xóa bài hát khỏi danh sách yêu thích (dùng trong AJAX)
   