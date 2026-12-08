<?php
namespace App\Controllers;

use App\Models\Route;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class RouteController {
    public function index() {
        Auth::requireAdmin(BasePath::get());

        $editId  = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $editing = $editId ? Route::find($editId) : null;

        View::render('routes/index', array(
            'title'   => 'Manage Routes - Transport Admin',
            'routes'  => Route::all(),
            'editing' => $editing,
        ));
    }

    public function save() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/routes', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/routes', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        list($data, $errors) = Validator::validateRoute($_POST);

        if (!empty($errors)) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BasePath::get() . '/routes' . ($id ? "?edit={$id}" : ''), true, 303);
            exit;
        }

        if ($id > 0) {
            Route::update($id, $data);
            Flash::set('success', "Route '{$data['name']}' updated successfully.");
        } else {
            $newId = Route::create($data);
            Flash::set('success', "Route '{$data['name']}' created successfully (ID #{$newId}).");
        }

        header('Location: ' . BasePath::get() . '/routes', true, 303);
        exit;
    }

    public function delete() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/routes', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/routes', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            Route::delete($id);
            Flash::set('success', 'Route and associated stops deleted successfully.');
        }

        header('Location: ' . BasePath::get() . '/routes', true, 303);
        exit;
    }
}
