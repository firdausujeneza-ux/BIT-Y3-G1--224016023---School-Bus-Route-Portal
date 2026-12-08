<?php
namespace App\Support;

final class View {
    public static function render($template, $data = array()) {
        extract($data, EXTR_SKIP);
        $user = Auth::user();
        $flash = Flash::get();
        $errors = Flash::errors();
        $base = BasePath::get();

        require dirname(__DIR__) . '/Views/Layouts/header.php';
        require dirname(__DIR__) . '/Views/' . $template . '.php';
        require dirname(__DIR__) . '/Views/Layouts/footer.php';
    }

    public static function e($v) {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}
