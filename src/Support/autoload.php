<?php

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) return;

    $relative = substr($class, strlen($prefix));
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, $relative);

    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . $relative . '.php';

    if (is_file($file)) require $file;
});
