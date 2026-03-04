<?php
require_once 'app/config/database.php';

class PlaylistModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    // Lấy tất cả playlists và thông tin tài khoản
    public function getAllPlaylists() {
        $query = "SELECT p.*, a.username 
                  FROM playlist p
                  JOIN account a ON p.account_id = a.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy chi tiết một playlist theo ID
  public function getPlaylistById($id) {
    // Câu truy vấn SQL, sử dụng JOIN để lấy thông tin người dùng
    $query = "SELECT p.*, a.username 
              FROM playlist p
              JOIN account a ON p.account_id = a.id
              WHERE p.id = :id LIMIT 1"; // Thêm LIMIT 1 để chỉ lấy một kết quả

    // Chuẩn bị câu truy vấn
    $stmt = $this->db->prepare($query);

    // Thực thi câu truy vấn với tham số id
    $stmt->execute(['id' => $id]);

    // Lấy kết quả trả về. Nếu có kết quả thì trả về đối tượng, nếu không thì trả về false.
    $playlist = $stmt->fetch(PDO::FETCH_ASSOC); 

    return $playlist ? $playlist : false;  // Trả về kết quả nếu tìm thấy playlist, ngược lại trả về false
}



    // Lấy các bài hát trong một playlist
    public function getSongsByPlaylistId($id) {
        $query = "SELECT s.*, ar.nameArtist AS artist_name
                  FROM song s
                  JOIN playlist_songs ps ON s.id = ps.song_id
                  LEFT JOIN artist ar ON s.artist_id = ar.id
                  WHERE ps.playlist_id = :playlist_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['playlist_id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Tạo playlist mới
    public function createPlaylist($data) {
        $query = "INSERT INTO playlist (namePlay_list, account_id) 
                  VALUES (:namePlay_list, :account_id)";
        $stmt = $this->db->prepare($query);
        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    // Thêm bài hát vào playlist
    public function addSongToPlaylist($playlistId, $songId) {
        $query = "INSERT INTO playlist_songs (playlist_id, song_id) 
                  VALUES (:playlist_id, :song_id)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            'playlist_id' => $playlistId,
            'song_id' => $songId
        ]);
    }

    // Xoá tất cả bài hát trong playlist
    public function clearPlaylistSongs($playlistId) {
        $query = "DELETE FROM playlist_songs WHERE playlist_id = :playlist_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['playlist_id' => $playlistId]);
    }

    // Cập nhật thông tin playlist
    public function updatePlaylist($id, $data) {
        $query = "UPDATE playlist 
                  SET namePlay_list = :namePlay_list
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // Xoá playlist và bài hát liên quan
    public function deletePlaylist($id) {
        $this->clearPlaylistSongs($id);
        $query = "DELETE FROM playlist WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    // Lấy playlist mặc định "Thư viện của tôi" cho người dùng
    public function getUserDefaultPlaylist($accountId) {
        $query = "SELECT * FROM playlist 
                  WHERE account_id = :account_id AND namePlay_list = 'Thư viện của tôi'";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['account_id' => $accountId]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Xoá một bài hát khỏi playlist
    public function removeSongFromPlaylist($playlistId, $songId) {
        $query = "DELETE FROM playlist_songs 
                  WHERE playlist_id = :playlist_id AND song_id = :song_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            'playlist_id' => $playlistId,
            'song_id' => $songId
        ]);
    }

    // (Tùy chọn) Kiểm tra bài hát đã nằm trong playlist chưa
    public function isSongInPlaylist($playlistId, $songId) {
        $query = "SELECT COUNT(*) FROM playlist_songs 
                  WHERE playlist_id = :playlist_id AND song_id = :song_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'playlist_id' => $playlistId,
            'song_id' => $songId
        ]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
