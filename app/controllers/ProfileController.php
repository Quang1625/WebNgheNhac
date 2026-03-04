<?php
require_once 'app/models/ProfileModel.php';

class ProfileController {
    private $model;
    private $db;
    private $userId;
    
    public function __construct($db, $userId= null) {
        if (!$db) {
            throw new Exception('Database connection is required');
        }
        $this->db = $db;
        $this->userId = $userId;
        $this->model = new ProfileModel($db);
    }
    public function index (){
       
        // Get user profile data
        $profile = $this->model->getProfileById($this->userId);
    
        include 'app/views/profile/profile.php';        
        // Return profile data to the view
        return $profile;        

    
    }
    
    

    
    public function showProfile() {
        $profile = $this->model->getProfileById($this->userId);
        if (!$profile) {
            return ['error' => 'Profile not found'];
        }
        return $profile;
    }

    public function updateProfile($fullname, $email) {
        if (empty($fullname) || empty($email)) {
            return ['error' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Invalid email format'];
        }

        // Check if email already exists for another user
        if ($this->model->emailExists($email, $this->userId)) {
            return ['error' => 'Email already in use by another account'];
        }

        $success = $this->model->updateProfile($this->userId, $fullname, $email);
        if ($success) {
            return ['success' => 'Profile updated successfully'];
        } else {
            return ['error' => 'Failed to update profile'];
        }
    }

    public function changePassword($currentPassword, $newPassword, $confirmPassword) {
        // ... existing validation ...
        
        // Additional password strength check
        if (!preg_match('/[A-Z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            return ['error' => 'Password must contain at least one uppercase letter and one number'];
        }

        if ($this->model->isRecentPassword($this->userId, $newPassword)) {
            return ['error' => 'You recently used this password'];
        }

        if (!$this->model->verifyPassword($this->userId, $currentPassword)) {
            return ['error' => 'Current password is incorrect'];
        }
        if ($newPassword !== $confirmPassword) {
            return ['error' => 'New password and confirmation do not match'];
        }
        $success = $this->model->changePassword($this->userId, $newPassword);
        if ($success) {
            return ['success' => 'Password changed successfully'];
        } else {
            return ['error' => 'Failed to change password'];
        }


    }
}