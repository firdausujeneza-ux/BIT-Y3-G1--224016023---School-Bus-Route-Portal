<?php
namespace App\Controllers;

use App\Models\Route;
use App\Models\Bus;
use App\Models\User;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class BusController {
    public function index() {
        Auth::requireAdmin(BasePath::get());

        $editId  = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $editing = $editId ? Bus::find($editId) : null;
        $routes  = Route::all();
        $drivers = User::getDrivers();

        View::render('buses/index', array(
            'title'   => 'Fleet & Bus Management - Transport Admin',
            'buses'   => Bus::all(),
            'routes'  => $routes,
            'drivers' => $drivers,
            'editing' => $editing,
        ));
    }

    public function save() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/buses', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/buses', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        list($data, $errors) = Validator::validateBus($_POST);

        if (!empty($errors)) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BasePath::get() . '/buses' . ($id ? "?edit={$id}" : ''), true, 303);
            exit;
        }

        if ($id > 0) {
            Bus::update($id, $data);
            Flash::set('success', "Bus '{$data['plate_no']}' updated successfully.");
        } else {
            $newId = Bus::create($data);
            Flash::set('success', "Bus '{$data['plate_no']}' registered into the fleet (ID #{$newId}).");
        }

        header('Location: ' . BasePath::get() . '/buses', true, 303);
        exit;
    }

    public function delete() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/buses', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/buses', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            Bus::delete($id);
            Flash::set('success', 'Bus vehicle removed from fleet.');
        }

        header('Location: ' . BasePath::get() . '/buses', true, 303);
        exit;
    }
}
