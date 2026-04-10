<?php
// ============================================
// SESSION MANAGEMENT
// ============================================

session_start();

class Session {
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }
    
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        unset($_SESSION[$key]);
    }
    
    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }
    
    public static function setFlash($key, $message) {
        $_SESSION['flash_' . $key] = $message;
    }
    
    public static function getFlash($key) {
        $message = isset($_SESSION['flash_' . $key]) ? $_SESSION['flash_' . $key] : null;
        unset($_SESSION['flash_' . $key]);
        return $message;
    }
    
    public static function isLoggedIn() {
        return self::has('user_id');
    }
    
    public static function getUserId() {
        return self::get('user_id');
    }
    
    public static function getUser() {
        return self::get('user');
    }
}
?>