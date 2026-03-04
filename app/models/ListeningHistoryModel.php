<?php
class ListeningHistoryModel {
    private $db;

    public function __construct($db) {
        try {
            $this->db = $db;
            // Test connection
            $this->db->query("SELECT 1");
        } catch (PDOException $e) {
            die("Lỗi kết nối database: " . $e->getMessage());
        }
    }

   // Thêm phương thức kiểm tra trùng lặp
public function addHistory($account_id, $song_id) {
    // Kiểm tra xem đã nghe gần đây chưa (trong vòng 30 phút)
    $stmt = $this->db->prepare("
        SELECT id FROM listening_history 
        WHERE account_id = ? AND song_id = ? 
        AND listened_at >= NOW() - INTERVAL 30 MINUTE
        LIMIT 1
    ");
    $stmt->execute([$account_id, $song_id]);
    
    if (!$stmt->fetch()) {
        $insert = $this->db->prepare("
            INSERT INTO listening_history (account_id, song_id) 
            VALUES (?, ?)
        ");
        return $insert->execute([$account_id, $song_id]);
    }
    return true;
}

public function getUserHistory($account_id, $limit = 20) {
    try {
        // Debug: Kiểm tra account_id nhận được
        error_log("Trying to get history for account: " . $account_id);
        
        $query = "
            SELECT 
                lh.id,
                lh.listened_at,
                s.id as song_id,
                s.nameSong,
                s.audio_data,
                s.image,
                a.id as artist_id,
                a.nameArtist,
                al.id as album_id,
                al.nameAlbum as album_name
            FROM listening_history lh
            INNER JOIN song s ON lh.song_id = s.id
            LEFT JOIN artist a ON s.artist_id = a.id
            LEFT JOIN album al ON s.album_id = al.id
            WHERE lh.account_id = :account_id
            ORDER BY lh.listened_at DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':account_id', $account_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        
        if (!$stmt->execute()) {
            $error = $stmt->errorInfo();
            throw new Exception("Lỗi truy vấn: " . $error[2]);
        }
        
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        // Debug: Kiểm tra kết quả
        error_log("Query returned " . count($result) . " records");
        
        return $result;
    } catch (PDOException $e) {
        error_log("PDO Exception: " . $e->getMessage());
        throw new Exception("Lỗi hệ thống khi truy vấn lịch sử nghe nhạc");
    }
}

    public function clearHistory($account_id) {
        $stmt = $this->db->prepare("
            DELETE FROM listening_history 
            WHERE account_id = ?
        ");
        return $stmt->execute([$account_id]);
    }
}
?>