<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/functions.php';

class Auth {
    public static function checkLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            // Check cookie untuk remember me
            if (isset($_COOKIE['remember_user']) && isset($_COOKIE['remember_token'])) {
                self::checkRememberCookie();
            } else {
                header("Location: login.php");
                exit();
            }
        }
    }
    
    private static function checkRememberCookie() {
        $user_id = $_COOKIE['remember_user'];
        $token = $_COOKIE['remember_token'];
        
        // Check Database class and ensure getConnection() returns PDO instance
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM users WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $user_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
        }
    }
    
    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    public static function isDosen() {
        return isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'dosen');
    }
    
    public static function getUserData() {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'nama' => $_SESSION['nama'] ?? null,
            'email' => $_SESSION['email'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
}
?>