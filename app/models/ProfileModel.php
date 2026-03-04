<?php
class ProfileModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getProfileById($id) {
        try {
            $stmt = $this->db->prepare("SELECT id, username, fullname, email, role, created_at FROM account WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ProfileModel getProfileById error: " . $e->getMessage());
            return false;
        }
    }

    public function updateProfile($id, $fullname, $email) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE account SET fullname = ?, email = ? WHERE id = ?");
            $result = $stmt->execute([$fullname, $email, $id]);
            $this->db->commit();
            return $result;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("ProfileModel updateProfile error: " . $e->getMessage());
            return false;
        }
    }

    public function changePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE account SET password = ? WHERE id = ?");
            $result = $stmt->execute([$hashedPassword, $id]);
            $this->db->commit();
            return $result;
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("ProfileModel changePassword error: " . $e->getMessage());
            return false;
        }
    }

    public function verifyPassword($id, $password) {
        try {
            $stmt = $this->db->prepare("SELECT password FROM account WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return password_verify($password, $user['password']);
        } catch (PDOException $e) {
            error_log("ProfileModel verifyPassword error: " . $e->getMessage());
            return false;
        }
    }

    public function emailExists($email, $currentUserId) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM account WHERE email = ? AND id != ?");
            $stmt->execute([$email, $currentUserId]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("ProfileModel emailExists error: " . $e->getMessage());
            return false;
        }
    }

    public function isRecentPassword($userId, $password) {
        try {
            $stmt = $this->db->prepare("SELECT password FROM account WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return password_verify($password, $user['password']);
        } catch (PDOException $e) {
            error_log("ProfileModel isRecentPassword error: " . $e->getMessage());
            return false;
        }
    }
}