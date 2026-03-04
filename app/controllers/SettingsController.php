<?php
require_once 'app/models/SettingsModel.php';

class SettingsController {
    private $model;

    public function __construct($db) {
        $this->model = new SettingsModel($db);
    }

    public function index() {
        $songs = $this->model->getAllSongs(); // Gọi phương thức getAllSongs
        include 'app/views/settings/settings.php'; // Đường dẫn tới view danh sách bài hát
    }

    public function editSong($songId) {
        $song = $this->model->getSongById($songId);
        
        // Kiểm tra xem bài hát có tồn tại không
        if (!$song) {
            die("Bài hát không tồn tại.");
        }

        include 'app/views/settings/settings.php'; // Hiển thị view để chỉnh sửa bài hát
    }

    public function updateSong($songId, $newSettings) {
        if ($this->model->updateSongSettings($songId, $newSettings)) {
            return "Cài đặt bài hát đã được cập nhật thành công!";
        } else {
            return "Có lỗi xảy ra khi cập nhật cài đặt bài hát.";
        }
    }
}
?>