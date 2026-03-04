<?php
class AuthMiddleware {
    public static function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['account_id'])) {
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            $_SESSION['error'] = "Vui lòng đăng nhập để tiếp tục";
            header('Location: /webnghenhac/account/login');
            exit;
        }
    }
}