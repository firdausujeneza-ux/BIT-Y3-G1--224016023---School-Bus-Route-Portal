<?php
namespace App\Controllers;

use App\Models\Route;
use App\Models\Stop;
use App\Models\Bus;
use App\Models\User;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Flash;
use App\Support\View;

final class HomeController {
    public function index() {
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        if ($q !== '') {
            $routes = Route::search($q);
        } else {
            $routes = Route::all();
        }

        View::render('home/index', array(
            'title'       => 'School Bus Transportation Portal - Routes & Schedules',
            'routes'      => $routes,
            'searchQuery' => $q,
            'stats'       => array(
                'routes' => Route::count(),
                'stops'  => Stop::count(),
                'buses'  => Bus::count(),
            )
        ));
    }

    public function routeDetails() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $route = Route::findWithDetails($id);

        if (!$route) {
            Flash::set('danger', 'Route not found.');
            header('Location: ' . BasePath::get() . '/', true, 303);
            exit;
        }

        View::render('home/route_details', array(
            'title' => $route['name'] . ' - Stops & Schedule',
            'route' => $route,
        ));
    }
}
