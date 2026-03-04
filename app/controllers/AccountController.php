<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
class AccountController {
    private $accountModel;
    private $db;
    public function __construct() {
    $this->db = (new Database())->getConnection();
    $this->accountModel = new AccountModel($this->db);
    }
    function register(){
    include_once 'app/views/account/register.php';
    }
    public function login() {
    include_once 'app/views/account/login.php';
    }
    function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $username = $_POST['username'] ?? '';
                $fullName = $_POST['fullname'] ?? '';
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirmpassword'] ?? '';
                
                $errors = [];
                
                // Validate dữ liệu
                if (empty($username)) $errors['username'] = "Vui lòng nhập tên đăng nhập";
                if (empty($fullName)) $errors['fullname'] = "Vui lòng nhập họ tên";
                if (empty($email)) {
                    $errors['email'] = "Vui lòng nhập email";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = "Email không hợp lệ";
                }
                if (empty($password)) $errors['password'] = "Vui lòng nhập mật khẩu";
                if ($password !== $confirmPassword) $errors['confirmpassword'] = "Mật khẩu không khớp";
                
                if (count($errors) === 0) {
                    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    
                    // DEBUG: Hiển thị dữ liệu trước khi lưu
                    echo "<pre>Dữ liệu sẽ lưu:";
                    print_r([
                        'username' => $username,
                        'fullname' => $fullName,
                        'email' => $email,
                        'password' => $passwordHash
                    ]);
                    echo "</pre>";
                    
                    $result = $this->accountModel->save($username, $fullName, $email, $passwordHash);
                    
                    if ($result) {
                        header('Location: /webnghenhac/account/login');
                        exit;
                    }
                }
            } catch (Exception $e) {
                $errors['database'] = $e->getMessage();
                error_log("Lỗi đăng ký: " . $e->getMessage());
            }
            
            // Nếu có lỗi, hiển thị lại form
            include_once 'app/views/account/register.php';
        }
    }function logout(){
        // Bắt đầu session trước khi xóa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Xóa toàn bộ session
        session_unset();
        session_destroy();
        
        // Tạo session mới để thông báo
        session_start();
        $_SESSION['success'] = "Bạn đã đăng xuất thành công";
        
        header('Location: /webnghenhac/song');
        exit;
    }
    public function checkLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $account = $this->accountModel->getAccountByUsername($username);
            
            if ($account && password_verify($password, $account->password)) {
                // Bắt đầu session nếu chưa
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                // Thiết lập session
                $_SESSION['account_id'] = $account->id; // Quan trọng - dùng cho history
                $_SESSION['username'] = $account->username;
                $_SESSION['role'] = $account->role;
                $_SESSION['loggedin'] = true;
                
                // Redirect đến trang trước đó hoặc trang chủ
                $redirect_url = $_SESSION['redirect_url'] ?? '/webnghenhac/song';
                unset($_SESSION['redirect_url']);
                
                header('Location: ' . $redirect_url);
                exit;
            } else {
                $_SESSION['error'] = "Tên đăng nhập hoặc mật khẩu không đúng";
                header('Location: /webnghenhac/account/login');
                exit;
            }
        }
    }

       // Hiển thị trang quên mật khẩu
       public function forgotPassword() {
        include_once 'app/views/account/forgot_password.php';
    }


    // Xử lý quên mật khẩu
    public function forgot_password() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');

            if (empty($username)) {
                $error = "Vui lòng nhập tên đăng nhập.";
                include_once 'app/views/account/forgot_password.php';
                return;
            }

            // Kiểm tra tài khoản
            $account = $this->accountModel->getAccountByUsername($username);
            if (!$account) {
                $error = "Không tìm thấy tài khoản.";
                include_once 'app/views/account/forgot_password.php';
                return;
            }

            // Lưu thông tin reset
            $_SESSION['reset_user'] = $username;
            header("Location: /webnghenhac/account/reset_password");
            exit;
        }
    }

        // Hiển thị form đặt lại mật khẩu
        public function reset_password() {
            if (!isset($_SESSION['reset_username'])) {
                $error = "Vui lòng nhập tên đăng nhập trước.";
                include_once 'app/views/account/forgot_password.php';
                return;
            }
            
            include_once 'app/views/account/reset_password.php';
        }

        // Cập nhật mật khẩu mới

        public function update_password() {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!isset($_SESSION['reset_username'])) {
                    $error = "Phiên làm việc không hợp lệ. Vui lòng thử lại.";
                    include_once 'app/views/account/forgot_password.php';
                    return;
                }
    
                $username = $_SESSION['reset_username'];
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
    
                if (empty($password)) {
                    $error = "Vui lòng nhập mật khẩu mới.";
                    include_once 'app/views/account/reset_password.php';
                    return;
                }
    
                if ($password !== $confirmPassword) {
                    $error = "Mật khẩu xác nhận không khớp.";
                    include_once 'app/views/account/reset_password.php';
                    return;
                }
    
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $this->accountModel->updatePassword($username, $hashedPassword);
                
                // Xóa session sau khi đổi mật khẩu thành công
                unset($_SESSION['reset_username']);
                $success = "Mật khẩu đã được cập nhật thành công!";
                include_once 'app/views/account/login.php';
            }
        }

            public function sendResetLink() {
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $username = trim($_POST['username'] ?? '');
        
                    if (empty($username)) {
                        $error = "Vui lòng nhập tên đăng nhập.";
                        include_once 'app/views/account/forgot_password.php';
                        return;
                    }
        
                    $account = $this->accountModel->getAccountByUsername($username);
                    if (!$account) {
                        $error = "Không tìm thấy tài khoản với tên đăng nhập này.";
                        include_once 'app/views/account/forgot_password.php';
                        return;
                    }
        
                    // Lưu username vào session để dùng ở bước đổi mật khẩu
                    $_SESSION['reset_username'] = $username;
                    header("Location: /webnghenhac/account/reset_password");
                    exit;
                }
            }
        

        private function generateResetToken($username, $timestamp) {
            $secret = "your_secret_key_here"; // Thay bằng một key bí mật cố định
            return hash('sha256', $username . $timestamp . $secret);
        }

        private function verifyResetToken($token, $timestamp) {
            $username = $this->getUsernameFromToken($token, $timestamp);
            if (!$username) return false;

            // Kiểm tra thời gian hết hạn (1 giờ)
            $currentTime = time();
            return ($currentTime - $timestamp) <= 3600;
        }

        private function getUsernameFromToken($token, $timestamp) {
            $secret = "your_secret_key_here"; // Phải giống với key ở generateResetToken
            $query = "SELECT username FROM " . $this->accountModel->table_name;
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
                $expectedToken = hash('sha256', $row->username . $timestamp . $secret);
                if (hash_equals($expectedToken, $token)) {
                    return $row->username;
                }
            }
            return false;
        }
}