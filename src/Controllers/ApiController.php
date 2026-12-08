<?php
namespace App\Controllers;

use App\Models\Route;
use App\Models\Stop;
use App\Models\Bus;

final class ApiController {
    public function searchRoutes() {
        header('Content-Type: application/json; charset=utf-8');

        $query = isset($_GET['q']) ? trim($_GET['q']) : '';

        if ($query === '') {
            $routes = Route::all();
        } else {
            $routes = Route::search($query);
        }

        echo json_encode(array(
            'status' => 'success',
            'query'  => $query,
            'count'  => count($routes),
            'data'   => $routes,
        ), JSON_PRETTY_PRINT);
        exit;
    }

    public function routeDetails() {
        header('Content-Type: application/json; charset=utf-8');

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $route = Route::findWithDetails($id);

        if (!$route) {
            http_response_code(404);
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Route not found',
            ));
            exit;
        }

        echo json_encode(array(
            'status' => 'success',
            'data'   => $route,
        ), JSON_PRETTY_PRINT);
        exit;
    }
}
