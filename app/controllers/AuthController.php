<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {

    public static function login($email, $password) {
        $user = User::verifyPassword($email, $password); // use User model
        if ($user) {
            session_regenerate_id(true); // secure session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            return true;
        }
        return false;
    }

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function isAdmin() {
        return self::check() && $_SESSION['user']['role'] === 'admin';
    }

    public static function logout() {
        $_SESSION = [];
        session_destroy();
    }
}