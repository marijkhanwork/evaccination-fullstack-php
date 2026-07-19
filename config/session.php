<?php
// config/session.php

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        unset($_SESSION[$key]);
    }
    
    public static function destroy() {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_unset();
            session_destroy();
        } else {
            $_SESSION = [];
        }
    }
    
    public static function setUser($user) {
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'] ?? $user['user_id'] ?? null;
        $_SESSION['role'] = $user['role'] ?? null;
        $_SESSION['logged_in'] = true;

        if (isset($user['parent_id'])) {
            $_SESSION['parent_id'] = $user['parent_id'];
        }
        if (isset($user['hospital_id'])) {
            $_SESSION['hospital_id'] = $user['hospital_id'];
        }
    }
    
    public static function getUser() {
        return $_SESSION['user'] ?? null;
    }
    
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function getRole() {
        return $_SESSION['role'] ?? null;
    }
    
    public static function isLoggedIn() {
        return $_SESSION['logged_in'] ?? false;
    }
    
    public static function isAdmin() {
        return self::isLoggedIn() && $_SESSION['role'] === 'admin';
    }
    
    public static function isParent() {
        return self::isLoggedIn() && $_SESSION['role'] === 'parent';
    }
    
    public static function isHospital() {
        return self::isLoggedIn() && $_SESSION['role'] === 'hospital';
    }
}
?>