<?php
/**
 * Authentication System for AIDPAK Admin Panel
 */
session_start();

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../config/database.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM admin_users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['admin_full_name'] = $user['full_name'];
                $_SESSION['admin_role'] = $user['role'];
                $_SESSION['admin_profile_image'] = $user['profile_image'];
                $_SESSION['login_time'] = time();
                
                return true;
            }
        }
        return false;
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . buildAppUrl('admin/login.php'));
        exit();
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . buildAppUrl('admin/login.php'));
            exit();
        }
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'email' => $_SESSION['admin_email'],
                'full_name' => $_SESSION['admin_full_name'],
                'role' => $_SESSION['admin_role'],
                'profile_image' => $_SESSION['admin_profile_image']
            ];
        }
        return null;
    }
    
    public function updateProfile($userId, $fullName, $email, $profileImage = null) {
        $stmt = $this->db->prepare("UPDATE admin_users SET full_name = ?, email = ?, profile_image = ? WHERE id = ?");
        $stmt->bind_param("sssi", $fullName, $email, $profileImage, $userId);
        
        if ($stmt->execute()) {
            // Update session
            $_SESSION['admin_full_name'] = $fullName;
            $_SESSION['admin_email'] = $email;
            $_SESSION['admin_profile_image'] = $profileImage;
            return true;
        }
        return false;
    }
    
    public function changePassword($userId, $currentPassword, $newPassword) {
        // Verify current password
        $stmt = $this->db->prepare("SELECT password FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($currentPassword, $user['password'])) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $this->db->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $updateStmt->bind_param("si", $hashedPassword, $userId);
                return $updateStmt->execute();
            }
        }
        return false;
    }
}

// Handle login request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $auth = new Auth();
    if ($auth->login($username, $password)) {
        $_SESSION['success_message'] = "Login successful! Welcome back.";
        header('Location: ' . buildAppUrl('admin/index.php'));
        exit();
    } else {
        $_SESSION['error_message'] = "Invalid username or password!";
        header('Location: ' . buildAppUrl('admin/login.php'));
        exit();
    }
}

// Handle logout request
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth = new Auth();
    $auth->logout();
}
?>
