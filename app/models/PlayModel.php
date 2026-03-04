<?php
class PlayModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Record a play for a song by a user
    public function recordPlay($userId, $songId) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO play_history (user_id, song_id, played_at) 
                VALUES (?, ?, NOW())
            ");
            return $stmt->execute([$userId, $songId]);
        } catch (PDOException $e) {
            error_log("Error recording play: " . $e->getMessage());
            return false;
        }
    }

    // Get play history for a user
    public function getPlayHistory($userId, $limit = 10) {
        try {
            $stmt = $this->db->prepare("
                SELECT ph.*, s.nameSong, s.audio_path, s.image 
                FROM play_history ph
                JOIN song s ON ph.song_id = s.id
                WHERE ph.user_id = ?
                ORDER BY ph.played_at DESC
                LIMIT ?
            ");
            $stmt->execute([$userId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting play history: " . $e->getMessage());
            return [];
        }
    }

    // Get most played songs
    public function getMostPlayedSongs($limit = 10) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*, COUNT(ph.id) as play_count 
                FROM song s
                LEFT JOIN play_history ph ON s.id = ph.song_id
                GROUP BY s.id
                ORDER BY play_count DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting most played songs: " . $e->getMessage());
            return [];
        }
    }
}
?>