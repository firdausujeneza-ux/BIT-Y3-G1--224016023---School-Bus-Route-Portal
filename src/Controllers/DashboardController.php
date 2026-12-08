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

final class DashboardController {
    public function index() {
        Auth::requireLogin(BasePath::get());
        $user = Auth::user();
        $role = $user['role'];

        if ($role === 'admin') {
            $this->adminDashboard($user);
        } elseif ($role === 'driver') {
            $this->driverDashboard($user);
        } else {
            Auth::logout();
            header('Location: ' . BasePath::get() . '/#public-routes', true, 303);
            exit;
        }
    }

    private function adminDashboard($user) {
        $routes = Route::all();
        $buses  = Bus::all();
        $userCounts = User::counts();

        View::render('dashboard/admin', array(
            'title'      => 'Admin Dashboard - Fleet & Route Management',
            'user'       => $user,
            'routes'     => $routes,
            'buses'      => $buses,
            'userCounts' => $userCounts,
            'stats'      => array(
                'routes_count' => Route::count(),
                'stops_count'  => Stop::count(),
                'buses_count'  => Bus::count(),
            )
        ));
    }

    private function driverDashboard($user) {
        // Find bus assigned to driver
        $bus = Bus::findByDriverName($user['username']);
        $stops = array();
        if ($bus && !empty($bus['route_id'])) {
            $stops = Stop::getByRoute($bus['route_id']);
        }

        View::render('dashboard/driver', array(
            'title' => 'Driver Dashboard - My Assigned Route',
            'user'  => $user,
            'bus'   => $bus,
            'stops' => $stops,
        ));
    }

}
