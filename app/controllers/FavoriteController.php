<?php
require_once 'app/models/FavoriteModel.php';

class FavoriteController {
    private $favoriteModel;

    public function __construct($db) {
        $this->favoriteModel = new FavoriteModel($db);
    }

    // Hiển thị trang favorites
    public function index() {
        if (!isset($_SESSION['account_id'])) {
            header('Location: /webnghenhac/account/login');
            exit();
        }
    
        $favoriteSongs = $this->favoriteModel->getFavoriteSongs($_SESSION['account_id']);
        
        // Kiểm tra nếu có lỗi hoặc không có bài hát
        if ($favoriteSongs === false) {
            // Xử lý lỗi (ví dụ: ghi log, hiển thị thông báo)
            $favoriteSongs = [];
        }
        
        require 'app/views/favorite/favorites.php';
    }

    // Xử lý like/unlike (AJAX)
    public function toggleLike($songId) {
        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        $userId = $_SESSION['account_id'];
        $isLiked = $this->favoriteModel->isSongLiked($userId, $songId);

        if ($isLiked) {
            $success = $this->favoriteModel->removeFavorite($userId, $songId);
            $action = 'unliked';
        } else {
            $success = $this->favoriteModel->addFavorite($userId, $songId);
            $action = 'liked';
        }

        $likeCount = $this->favoriteModel->getLikeCount($songId);

        echo json_encode([
            'success' => $success,
            'action' => $action,
            'likeCount' => $likeCount
        ]);
    }

    // Xóa bài hát khỏi danh sách yêu thích
    public function remove($songId) {
        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }
    
        $userId = $_SESSION['account_id'];
        $success = $this->favoriteModel->removeFavorite($userId, $songId);
        
        echo json_encode(['success' => $success]);
    }
}   