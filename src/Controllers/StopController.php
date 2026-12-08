<?php
namespace App\Controllers;

use App\Models\Route;
use App\Models\Stop;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class StopController {
    public function index() {
        Auth::requireAdmin(BasePath::get());

        $selectedRouteId = isset($_GET['route_id']) ? (int)$_GET['route_id'] : 0;
        $editId          = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $editing         = $editId ? Stop::find($editId) : null;

        if ($editing && !$selectedRouteId) {
            $selectedRouteId = (int)$editing['route_id'];
        }

        $routes = Route::all();
        if ($selectedRouteId <= 0 && !empty($routes)) {
            $selectedRouteId = (int)$routes[0]['route_id'];
        }

        $stops = $selectedRouteId > 0 ? Stop::getByRoute($selectedRouteId) : array();

        View::render('stops/index', array(
            'title'           => 'Manage Stops & Sequences - Transport Admin',
            'routes'          => $routes,
            'selectedRouteId' => $selectedRouteId,
            'stops'           => $stops,
            'editing'         => $editing,
        ));
    }

    public function save() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/stops', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/stops', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        list($data, $errors) = Validator::validateStop($_POST);

        if (!empty($errors)) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            $redirectUrl = BasePath::get() . '/stops?route_id=' . $data['route_id'] . ($id ? "&edit={$id}" : '');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        if ($id > 0) {
            Stop::update($id, $data);
            Flash::set('success', "Stop '{$data['stop_name']}' updated successfully.");
        } else {
            $newId = Stop::create($data);
            Flash::set('success', "Stop '{$data['stop_name']}' added to sequence (ID #{$newId}).");
        }

        header('Location: ' . BasePath::get() . '/stops?route_id=' . $data['route_id'], true, 303);
        exit;
    }

    public function delete() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/stops', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/stops', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $routeId = isset($_POST['route_id']) ? (int)$_POST['route_id'] : 0;

        if ($id > 0) {
            Stop::delete($id);
            Flash::set('success', 'Stop removed from route sequence.');
        }

        $redirectUrl = BasePath::get() . '/stops' . ($routeId > 0 ? "?route_id={$routeId}" : '');
        header('Location: ' . $redirectUrl, true, 303);
        exit;
    }
}
