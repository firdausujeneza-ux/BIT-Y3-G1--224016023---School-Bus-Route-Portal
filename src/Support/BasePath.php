<?php
namespace App\Support;

final class BasePath {
    public static function get() {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $directory = str_replace('\\', '/', dirname($scriptName));

        return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
    }
}
