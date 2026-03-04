<?php
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'app/config/database.php';
$db = (new Database())->getConnection();

// Lấy URL hiện tại
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

// Xử lý route tìm kiếm đặc biệt trước
if (isset($urlParts[0]) && $urlParts[0] === 'song' && isset($urlParts[1])) {
    if ($urlParts[1] === 'search' || $urlParts[1] === 'search_results') {
        $controllerName = 'SongController';
        $action = 'searchResults';

        require_once 'app/controllers/' . $controllerName . '.php';
        $controller = new $controllerName($db);

        if (method_exists($controller, $action)) {
            call_user_func([$controller, $action]);
            exit;
        } else {
            die('Action not found: ' . $action . ' in ' . $controllerName);
        }
    }
}

// Xử lý route thông thường
$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'DefaultController';
$action = !empty($urlParts[1]) ? $urlParts[1] : 'index';

$controllerPath = 'app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerPath)) {
    die('Controller not found: ' . $controllerName);
}

require_once $controllerPath;
$controller = new $controllerName($db);

if (!method_exists($controller, $action)) {
    // Chuyển hướng nếu action là forgot_password
    if ($action === 'forgot_password') {
        header('Location: /webnghenhac/account/forgot_password');
        exit;
    }
    die('Action not found: ' . $action . ' in ' . $controllerName);
}



// Gọi phương thức với các tham số bổ sung
call_user_func_array([$controller, $action], array_slice($urlParts, 2));