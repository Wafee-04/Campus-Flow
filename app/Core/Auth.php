<?php

class Auth
{
    public static function check()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['user_id']);
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /CampusFlow/public/index.php?url=login");
            exit;
        }
    }

    public static function requireRole($roleID)
    {
        self::requireLogin();

        if ($_SESSION['role_id'] != $roleID) {
            http_response_code(403);
            die("403 - Access Denied");
        }
    }
    public static function user()
    {
        return $_SESSION ?? [];
    }
}