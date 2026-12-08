<?php
namespace App\Support;

final class Flash {
    private static function boot() {
        if (session_id() === '') session_start();
    }

    public static function set($type, $message) {
        self::boot();
        $_SESSION['flash'] = array('type' => $type, 'message' => $message);
    }

    public static function get() {
        self::boot();
        $f = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
        unset($_SESSION['flash']);
        return $f;
    }

    public static function setOld($input) {
        self::boot();
        $_SESSION['old'] = $input;
    }

    public static function old($key = null, $default = '') {
        self::boot();
        $o = isset($_SESSION['old']) ? $_SESSION['old'] : array();
        if ($key === null) {
            unset($_SESSION['old']);
            return $o;
        }
        return isset($o[$key]) ? $o[$key] : $default;
    }

    public static function clearOld() {
        self::boot();
        unset($_SESSION['old']);
    }

    public static function setErrors($errors) {
        self::boot();
        $_SESSION['errors'] = $errors;
    }

    public static function errors() {
        self::boot();
        $e = isset($_SESSION['errors']) ? $_SESSION['errors'] : array();
        unset($_SESSION['errors']);
        return $e;
    }
}
