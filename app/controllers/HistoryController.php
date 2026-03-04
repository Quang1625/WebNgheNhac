<?php
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../models/ListeningHistoryModel.php';
require_once __DIR__ . '/../models/SongModel.php';


class HistoryController {
    private $historyModel;
    private $songModel;

    public function __construct($db) {
        $this->historyModel = new ListeningHistoryModel($db);
        $this->songModel = new SongModel($db);
    }
    public function index() {
        try {
            AuthMiddleware::checkAuth();
            
            // Debug session
            error_log("Session account_id: " . $_SESSION['account_id']);
            
            $account_id = (int)$_SESSION['account_id'];
            $history = $this->historyModel->getUserHistory($account_id);
            
            if (empty($history)) {
                error_log("No history found for account: " . $account_id);
                $_SESSION['info'] = "Bạn chưa có lịch sử nghe nhạc";
            }
            
            require_once 'app/views/history/history.php';
            
        } catch (Exception $e) {
            error_log("HistoryController Error: " . $e->getMessage());
            $_SESSION['error'] = "Lỗi hệ thống: " . $e->getMessage();
            header('Location: /webnghenhac/song');
            exit;
        }
    }
    public function clear() {
        if (!isset($_SESSION['account_id'])) {
            header('Location:  /webnghenhac/account/login');
            exit;
        }

        if ($this->historyModel->clearHistory($_SESSION['account_id'])) {
            $_SESSION['success'] = "Đã xóa toàn bộ lịch sử nghe nhạc";
        } else {
            $_SESSION['error'] = "Xóa lịch sử thất bại";
        }
        
        header('Location: /webnghenhac/history');
        exit;
    }
}
?>