<?php
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class UserController {
    public function index() {
        Auth::requireAdmin(BasePath::get());

        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $editing = $editId ? User::findById($editId) : null;

        View::render('users/index', array(
            'title'   => 'User Management - Transport Admin',
            'users'   => User::all(),
            'editing' => $editing,
        ));
    }

    public function save() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/users', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/users', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($id > 0) {
            list($data, $errors) = Validator::validateUserUpdate($_POST, $id);
            if (!empty($errors)) {
                Flash::setErrors($errors);
                Flash::setOld($_POST);
                header('Location: ' . BasePath::get() . '/users?edit=' . $id, true, 303);
                exit;
            }

            $updateData = array(
                'username' => $data['username'],
                'email'    => $data['email'],
                'role'     => $data['role'],
            );
            if (!empty($data['password'])) {
                $updateData['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
            }

            User::update($id, $updateData);
            Flash::set('success', "User '{$data['username']}' updated successfully.");
        } else {
            list($data, $errors) = Validator::validateRegister($_POST);
            if (!empty($errors)) {
                Flash::setErrors($errors);
                Flash::setOld($_POST);
                header('Location: ' . BasePath::get() . '/users', true, 303);
                exit;
            }

            $data['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
            User::create($data);
            Flash::set('success', "New user '{$data['username']}' created successfully.");
        }

        header('Location: ' . BasePath::get() . '/users', true, 303);
        exit;
    }

    public function delete() {
        Auth::requireAdmin(BasePath::get());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/users', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token).');
            header('Location: ' . BasePath::get() . '/users', true, 303);
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $currentUser = Auth::user();

        if ($currentUser && (int)$currentUser['user_id'] === $id) {
            Flash::set('danger', 'You cannot delete your own logged-in administrator account.');
            header('Location: ' . BasePath::get() . '/users', true, 303);
            exit;
        }

        if ($id > 0) {
            User::delete($id);
            Flash::set('success', 'User deleted successfully.');
        }

        header('Location: ' . BasePath::get() . '/users', true, 303);
        exit;
    }
}
