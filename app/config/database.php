<?php
// Kiểm tra nếu session chưa được khởi động thì mới start
if (session_status() == PHP_SESSION_NONE) {
   
}


class Database {
    private $host = "localhost";  // Địa chỉ máy chủ MySQL
    private $db_name = "my_playlist"; // Tên cơ sở dữ liệu
    private $username = "root";    // Tên đăng nhập MySQL
    private $password = "";        // Mật khẩu MySQL (nếu có)
    private $conn;                 // Biến lưu trữ kết nối

    // Hàm lấy kết nối CSDL
    public function getConnection() {
        try {
            $conn = new PDO(
                "mysql:host=$this->host;dbname=$this->db_name;charset=utf8mb4",
                $this->username, 
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
                ]
            );
            
            // Test query
            $conn->query("SELECT 1 FROM listening_history LIMIT 1");
            
            return $conn;
        } catch (PDOException $e) {
            error_log("Database Connection Failed: " . $e->getMessage());
            die("Lỗi kết nối cơ sở dữ liệu. Vui lòng thử lại sau.");
        }
    }

      
    
}
?>

