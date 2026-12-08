<?php

session_start();

require dirname(__DIR__) . '/src/Support/autoload.php';

$base = App\Support\BasePath::get();

$uri  = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

if ($base !== '' && ($path === $base || strpos($path, $base . '/') === 0)) {
    $path = substr($path, strlen($base));
}

$path = rtrim($path, '/');
if ($path === '' || $path === '/index.php') $path = '/';

$routes = array(
    // Public routes (Belongs to public users/visitors)
    '/'              => array('App\Controllers\HomeController', 'index'),
    '/route'         => array('App\Controllers\HomeController', 'routeDetails'),

    // Authentication & Registration
    '/login'         => array('App\Controllers\AuthController', 'loginView'),
    '/login/post'    => array('App\Controllers\AuthController', 'login'),
    '/register'      => array('App\Controllers\AuthController', 'registerView'),
    '/register/post' => array('App\Controllers\AuthController', 'register'),
    '/logout'        => array('App\Controllers\AuthController', 'logout'),

    // Dashboard (Role-based for logged-in users)
    '/dashboard'     => array('App\Controllers\DashboardController', 'index'),

    // Admin Route Management (Full CRUD)
    '/routes'        => array('App\Controllers\RouteController', 'index'),
    '/routes/save'   => array('App\Controllers\RouteController', 'save'),
    '/routes/delete' => array('App\Controllers\RouteController', 'delete'),

    // Admin Stop Management (Full CRUD)
    '/stops'         => array('App\Controllers\StopController', 'index'),
    '/stops/save'    => array('App\Controllers\StopController', 'save'),
    '/stops/delete'  => array('App\Controllers\StopController', 'delete'),

    // Admin Bus Fleet Management (Full CRUD)
    '/buses'         => array('App\Controllers\BusController', 'index'),
    '/buses/save'    => array('App\Controllers\BusController', 'save'),
    '/buses/delete'  => array('App\Controllers\BusController', 'delete'),

    // Admin User Management (Full CRUD)
    '/users'         => array('App\Controllers\UserController', 'index'),
    '/users/save'    => array('App\Controllers\UserController', 'save'),
    '/users/delete'  => array('App\Controllers\UserController', 'delete'),

    // Test Plan & Verification Suite
    '/tests'         => array('App\Controllers\TestController', 'index'),

    // JSON API Endpoints (Fetch / AJAX live search & programmatic tests)
    '/api/routes'    => array('App\Controllers\ApiController', 'searchRoutes'),
    '/api/route'     => array('App\Controllers\ApiController', 'routeDetails'),
    '/api/tests'     => array('App\Controllers\TestController', 'runApi'),
);

if (!isset($routes[$path])) {
    header('HTTP/1.1 404 Not Found');
    require dirname(__DIR__) . '/src/Views/Layouts/header.php';
    echo '<div class="alert alert-danger" style="margin: 40px auto; max-width: 600px; text-align: center;">';
    echo '<h2>404 - Page Not Found</h2>';
    echo '<p>The requested page <code>' . htmlspecialchars($path) . '</code> was not found on this server.</p>';
    echo '<a href="' . $base . '/" class="btn btn-primary" style="margin-top:10px;">Return to Home</a>';
    echo '</div>';
    require dirname(__DIR__) . '/src/Views/Layouts/footer.php';
    exit;
}

list($class, $action) = $routes[$path];
(new $class())->$action();
