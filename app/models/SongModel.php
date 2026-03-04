<?php
require_once __DIR__ . '/../config/database.php';

class SongModel {
    private $db;

    public function __construct($db) {
        try {
            $this->db = $db;
            $this->db->query("SELECT 1");
        } catch (PDOException $e) {
            die("Lỗi kết nối database: " . $e->getMessage());
        }
    }

    public function createSong($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO song (
                    nameSong,
                    audio_data,
                    image,
                    description,
                    artist_id,
                    musicbackground_id,
                    album_id,
                    category_id,
                    release_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([
                $data['nameSong'],
                $data['audio_data'],
                $data['image'],
                $data['description'],
                $data['artist_id'],
                $data['musicbackground_id'],
                $data['album_id'],
                $data['category_id'],
                $data['release_date']
            ]);
        } catch (PDOException $e) {
            error_log("Song creation error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllSongsOrderByReleaseDate($order = 'ASC') {
        $query = "SELECT s.id, s.nameSong, s.release_date, ar.nameArtist AS artist_name, al.nameAlbum AS album_name, s.image
                  FROM song s
                  INNER JOIN artist ar ON s.artist_id = ar.id
                  LEFT JOIN album al ON s.album_id = al.id
                  ORDER BY s.release_date " . $order;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestSongs($limit = 4) {
        try {
            $query = "SELECT s.*,
                              a.nameAlbum AS album_name,
                              c.NAME AS category_name,
                              mb.nameMusic_bg AS background_name,
                              ar.nameArtist AS artist_name
                      FROM song s
                      LEFT JOIN artist ar ON s.artist_id = ar.id
                      LEFT JOIN album a ON s.album_id = a.id
                      LEFT JOIN category c ON s.category_id = c.id
                      LEFT JOIN music_background mb ON s.musicbackground_id = mb.id
                      ORDER BY s.release_date DESC
                      LIMIT :limit";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Lỗi SQL khi lấy các bài hát mới nhất: " . $e->getMessage());
            return [];
        }
    }

    public function getAllSongs() {
        try {
            $query = "SELECT s.*,
                              a.nameAlbum AS album_name,
                              c.NAME AS category_name,
                              mb.nameMusic_bg AS background_name,
                              ar.nameArtist AS artist_name
                      FROM song s
                      LEFT JOIN artist ar ON s.artist_id = ar.id
                      LEFT JOIN album a ON s.album_id = a.id
                      LEFT JOIN category c ON s.category_id = c.id
                      LEFT JOIN music_background mb ON s.musicbackground_id = mb.id
                      ORDER BY s.id DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Lỗi SQL: " . $e->getMessage());
            return [];
        }
    }

    public function countSongs() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM song");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error counting songs: " . $e->getMessage());
            return 0;
        }
    }

    public function testConnection() {
        try {
            $stmt = $this->db->query("SELECT 1");
            return $stmt->fetchColumn() === '1';
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            return false;
        }
    }

    public function getSongById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*,
                       a.nameAlbum AS album_name,
                       c.NAME AS category_name,
                       mb.nameMusic_bg AS background_name,
                       ar.nameArtist As artist_name
                FROM song s
                LEFT JOIN artist ar ON s.artist_id = ar.id
                LEFT JOIN album a ON s.album_id = a.id
                LEFT JOIN category c ON s.category_id = c.id
                LEFT JOIN music_background mb ON s.musicbackground_id = mb.id
                WHERE s.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting song by ID: " . $e->getMessage());
            return false;
        }
    }

    public function updateSong($id, $data) {
        $requiredKeys = ['nameSong', 'image', 'description', 'artist_id', 'musicbackground_id', 'album_id', 'category_id', 'release_date'];
        foreach ($requiredKeys as $key) {
            if (!isset($data[$key])) {
                throw new InvalidArgumentException("Thiếu thông tin: $key");
            }
        }

        try {
            $stmt = $this->db->prepare("
                UPDATE song
                SET nameSong = ?,
                    image = ?,
                    description = ?,
                    artist_id = ?,
                    musicbackground_id = ?,
                    album_id = ?,
                    category_id = ?,
                    release_date = ?
                WHERE id = ?
            ");
            return $stmt->execute([
                $data['nameSong'],
                $data['image'],
                $data['description'],
                $data['artist_id'],
                $data['musicbackground_id'],
                $data['album_id'],
                $data['category_id'],
                $data['release_date'],
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Error updating song: " . $e->getMessage());
            return false;
        }
    }

    public function deleteSong($id) {
        $stmt = $this->db->prepare("DELETE FROM song WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getSongsByArtist($artist_id) {
        $stmt = $this->db->prepare("SELECT * FROM song WHERE artist_id = ?");
        $stmt->execute([$artist_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSongsByAlbum($album_id) {
        try {
            $query = "SELECT s.*,
                              a.nameArtist AS artist_name,
                              al.nameAlbum AS album_name,
                              c.NAME AS category_name
                      FROM song s
                      LEFT JOIN artist a ON s.artist_id = a.id
                      LEFT JOIN album al ON s.album_id = al.id
                      LEFT JOIN category c ON s.category_id = c.id
                      WHERE s.album_id = ?
                      ORDER BY s.id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$album_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting songs by album: " . $e->getMessage());
            return [];
        }
    }

    public function getSongsByCategory($category_id) {
        $stmt = $this->db->prepare("SELECT * FROM song WHERE category_id = ?");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSongsByMusicBackground($musicbackground_id) {
        $stmt = $this->db->prepare("SELECT * FROM song WHERE musicbackground_id = ?");
        $stmt->execute([$musicbackground_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllSongsSimple() {
        try {
            $stmt = $this->db->query("SELECT id, nameSong FROM song LIMIT 5");
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Lỗi truy vấn đơn giản: " . $e->getMessage());
            return [];
        }
    }

    public function searchSongs($searchTerm) {
        try {
            $query = "SELECT s.*, ar.nameArtist
                      FROM song s
                      LEFT JOIN artist ar ON s.artist_id = ar.id
                      WHERE s.nameSong LIKE :searchTerm
                         OR ar.nameArtist LIKE :searchTerm
                         OR s.description LIKE :searchTerm
                      ORDER BY s.nameSong";
            $stmt = $this->db->prepare($query);
            $searchParam = "%" . $searchTerm . "%";
            $stmt->bindParam(':searchTerm', $searchParam);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Search songs error: " . $e->getMessage());
            return [];
        }
    }

    public function getLikeCount($songId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE song_id = ?");
        $stmt->execute([$songId]);
        return $stmt->fetchColumn();
    }

    public function toggleLike($userId, $songId) {
        $stmt = $this->db->prepare("SELECT id FROM likes WHERE account_id = ? AND song_id = ?");
        $stmt->execute([$userId, $songId]);

        if ($stmt->fetch()) {
            $stmt = $this->db->prepare("DELETE FROM likes WHERE account_id = ? AND song_id = ?");
            $stmt->execute([$userId, $songId]);
            return ['action' => 'unliked', 'likeCount' => $this->getLikeCount($songId)];
        } else {
            $stmt = $this->db->prepare("INSERT INTO likes (account_id, song_id) VALUES (?, ?)");
            $stmt->execute([$userId, $songId]);
            return ['action' => 'liked', 'likeCount' => $this->getLikeCount($songId)];
        }
    }

    public function addComment($userId, $songId, $content) {
        $stmt = $this->db->prepare("INSERT INTO comment (account_id, song_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $songId, $content]);
        return $this->db->lastInsertId();
    }

    public function getComments($songId) {
        $stmt = $this->db->prepare("
            SELECT c.*, a.username
            FROM comment c
            JOIN account a ON c.account_id = a.id
            WHERE c.song_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$songId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCommentById($id) {
        $stmt = $this->db->prepare("SELECT * FROM comment WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteComment($id) {
        $stmt = $this->db->prepare("DELETE FROM comment WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getLyricsBySongId($songId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM lyrics
                WHERE song_id = ?
                ORDER BY timecode ASC
            ");
            $stmt->execute([$songId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting lyrics: " . $e->getMessage());
            return [];
        }
    }

    public function saveLyrics($songId, $lyricsData) {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("DELETE FROM lyrics WHERE song_id = ?");
            $stmt->execute([$songId]);

            $stmt = $this->db->prepare("INSERT INTO lyrics (song_id, timecode, text) VALUES (?, ?, ?)");

            foreach ($lyricsData as $lyric) {
                $stmt->execute([
                    $songId,
                    $lyric['timecode'],
                    trim($lyric['text'])
                ]);
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Error saving lyrics: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy danh sách các bài hát thịnh hành (được nghe nhiều nhất).
     *
     * @param int $limit Số lượng bài hát thịnh hành muốn lấy (mặc định là 10).
     * @return array Mảng chứa thông tin các bài hát thịnh hành.
     */
    public function getTrendingSongs(int $limit = 4): array {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*, ar.nameArtist AS artist_name
                FROM song s
                LEFT JOIN artist ar ON s.artist_id = ar.id
                ORDER BY s.play_count DESC
                LIMIT :limit
            ");
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ); // Trả về dạng object
        } catch (PDOException $e) {
            error_log("Error getting trending songs: " . $e->getMessage());
            return []; // Trả về mảng rỗng nếu có lỗi
        }
    }
}
?>