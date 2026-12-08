<?php
namespace App\Support;

final class Auth {
    private static function boot() {
        if (session_id() === '') session_start();
    }

    public static function check() {
        self::boot();
        return isset($_SESSION['user']) && !empty($_SESSION['user']['user_id']);
    }

    public static function user() {
        self::boot();
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function id() {
        $u = self::user();
        return $u ? (int)$u['user_id'] : 0;
    }

    public static function role() {
        $u = self::user();
        return $u ? $u['role'] : null;
    }

    public static function isAdmin() {
        return self::role() === 'admin';
    }

    public static function isDriver() {
        return self::role() === 'driver';
    }

    public static function login(array $user) {
        self::boot();
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
    }

    public static function logout() {
        self::boot();
        unset($_SESSION['user']);
        session_destroy();
    }

    public static function requireLogin($base = null) {
        if ($base === null) $base = BasePath::get();

        if (!self::check()) {
            Flash::set('warning', 'Please login to access this page.');
            header('Location: ' . $base . '/login', true, 303);
            exit;
        }
    }

    public static function requireAdmin($base = null) {
        if ($base === null) $base = BasePath::get();

        self::requireLogin($base);
        if (!self::isAdmin()) {
            Flash::set('danger', 'Access denied. Administrator privilege required.');
            header('Location: ' . $base . '/dashboard', true, 303);
            exit;
        }
    }
}
