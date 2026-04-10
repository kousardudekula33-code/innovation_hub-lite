<?php
// ============================================
// AUTHENTICATION FUNCTIONS
// ============================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/session.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function register($username, $email, $password, $full_name = '') {
        // Check if user exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email or username already exists'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password, full_name) 
            VALUES (?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$username, $email, $hashed_password, $full_name])) {
            $user_id = $this->db->lastInsertId();
            
            // Create default settings
            $stmt2 = $this->db->prepare("
                INSERT INTO user_settings (user_id) VALUES (?)
            ");
            $stmt2->execute([$user_id]);
            
            return ['success' => true, 'user_id' => $user_id];
        }
        
        return ['success' => false, 'message' => 'Registration failed'];
    }
    
    public function login($email, $password) {
        $stmt = $this->db->prepare("
            SELECT * FROM users WHERE email = ? AND status = 'active'
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            $stmt2 = $this->db->prepare("
                UPDATE users SET last_login = NOW() WHERE id = ?
            ");
            $stmt2->execute([$user['id']]);
            
            Session::set('user_id', $user['id']);
            Session::set('user', [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'role' => $user['role'],
                'avatar' => $user['avatar']
            ]);
            
            return ['success' => true, 'user' => $user];
        }
        
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    public function logout() {
        Session::destroy();
        return true;
    }
    
    public static function requireLogin() {
        if (!Session::isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public static function requireAdmin() {
        self::requireLogin();
        $user = Session::getUser();
        if ($user['role'] !== 'admin') {
            header('Location: index.php');
            exit();
        }
    }
}
?>