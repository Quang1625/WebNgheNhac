<?php
class AccountModel
{
    private $conn;
    public $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAccountByUsername($username) {
        $query = "SELECT * FROM account WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        
        // DEBUG: Hiển thị câu lệnh SQL
        echo "<pre>SQL: $query</pre>";
        echo "<pre>Username: $username</pre>";
        
        if ($stmt->execute()) {
            $account = $stmt->fetch(PDO::FETCH_OBJ);
            
            // DEBUG: Kiểm tra kết quả
            echo "<pre>Kết quả truy vấn:";
            print_r($account);
            echo "</pre>";
            
            return $account;
        }
        
        return false;
    }
    public function save($username, $fullname, $email, $password, $role = "user") {
        $query = "INSERT INTO account (username, fullname, password, email, role) 
                 VALUES (:username, :fullname, :password, :email, :role)";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            // Kiểm tra kết nối PDO
            if (!$this->conn) {
                throw new Exception("Không có kết nối CSDL");
            }
            
            // Binding parameters
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':fullname', $fullname, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            
            // Thực thi và kiểm tra
            if ($stmt->execute()) {
                return true;
            } else {
                $errorInfo = $stmt->errorInfo();
                throw new Exception("Lỗi SQL: " . $errorInfo[2]);
            }
        } catch (PDOException $e) {
            // Ghi log lỗi
            error_log("PDOException: " . $e->getMessage());
            
            // Kiểm tra lỗi trùng lặp
            if ($e->errorInfo[1] == 1062) {
                throw new Exception("Tên đăng nhập hoặc email đã tồn tại");
            }
            throw $e;
        } catch (Exception $e) {
            error_log("Exception: " . $e->getMessage());
            throw $e;
        }
    }
    public function updatePassword($username, $newPassword) {
        $query = "UPDATE " . $this->table_name . " 
                 SET password = :password 
                 WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':password', $newPassword);
        $stmt->bindParam(':username', $username);
        return $stmt->execute();
    }
    public function getUserById($id) {
        $query = "SELECT id, username, fullname, email, role, avatar, created_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        try {
            if ($stmt->execute()) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // DEBUG: Kiểm tra kết quả (có thể bỏ khi hoàn thiện)
                error_log("User fetched by ID: " . print_r($user, true));
                
                return $user;
            }
        } catch (PDOException $e) {
            error_log("Error fetching user by ID: " . $e->getMessage());
        }
        
        return false;
    }
}