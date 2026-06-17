<?php
require_once 'app/config/database.php';
require_once 'app/models/AccountModel.php';

class SessionHelper {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::start();
        
        if (isset($_SESSION['username'])) {
            return true;
        }

        if (isset($_COOKIE['remember_token'])) {
            $db = (new Database())->getConnection();
            $accountModel = new AccountModel($db);
            $account = $accountModel->getAccountByRememberToken($_COOKIE['remember_token']);
            
            if ($account && $account->status !== 'locked') {
                $_SESSION['username'] = $account->username;
                $_SESSION['role'] = $account->role;
                return true;
            } else {
                setcookie('remember_token', '', time() - 3600, '/');
            }
        }
        
        return false;
    }

    public static function isAdmin() {
        self::start();
        return self::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /account/login');
            exit;
        }
    }

    public static function requireAdmin() {
        if (!self::isAdmin()) {
            echo "<script>alert('Bạn không có quyền truy cập chức năng này!'); window.history.back();</script>";
            exit;
        }
    }

    public static function getRole() {
        self::start();
        return $_SESSION['role'] ?? 'guest';
    }
}
?>