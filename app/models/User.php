<?php
require_once __DIR__ . "/../../config/db.php";

class User {

    public static function findByEmail($email) {
        global $pdo;

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function verifyPassword($email, $password) {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user; // return full user info if password matches
        }
        return false;
    }

    public static function createAdmin($email, $password) {
        global $pdo;

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'admin')");
        return $stmt->execute([$email, $hashed]);
    }
}