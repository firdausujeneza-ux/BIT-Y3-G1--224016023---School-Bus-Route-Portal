<?php
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class AuthController {
    public function loginView() {
        if (Auth::check()) {
            header('Location: ' . BasePath::get() . '/dashboard', true, 303);
            exit;
        }

        View::render('auth/login', array(
            'title' => 'Sign In - School Bus Route System'
        ));
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/login', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token). Please try again.');
            header('Location: ' . BasePath::get() . '/login', true, 303);
            exit;
        }

        $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if ($login === '' || $password === '') {
            Flash::set('danger', 'Username/Email and Password are required.');
            Flash::setOld($_POST);
            header('Location: ' . BasePath::get() . '/login', true, 303);
            exit;
        }

        $user = User::findByUsernameOrEmail($login);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Flash::set('danger', 'Invalid credentials provided. Please check your username and password.');
            Flash::setOld(array('login' => $login));
            header('Location: ' . BasePath::get() . '/login', true, 303);
            exit;
        }

        Auth::login($user);
        Flash::set('success', 'Welcome back, ' . $user['username'] . '! Logged in as ' . ucfirst($user['role']) . '.');
        header('Location: ' . BasePath::get() . '/dashboard', true, 303);
        exit;
    }

    public function registerView() {
        if (Auth::check()) {
            header('Location: ' . BasePath::get() . '/dashboard', true, 303);
            exit;
        }

        View::render('auth/register', array(
            'title' => 'Create Account - School Bus Route System'
        ));
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BasePath::get() . '/register', true, 303);
            exit;
        }

        $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!Csrf::validate($csrfToken)) {
            Flash::set('danger', 'Security validation failed (Invalid CSRF token). Please try again.');
            header('Location: ' . BasePath::get() . '/register', true, 303);
            exit;
        }

        list($data, $errors) = Validator::validateRegister($_POST);

        if (!empty($errors)) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . BasePath::get() . '/register', true, 303);
            exit;
        }

        // Hash password securely with BCRYPT
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $userId = User::create(array(
            'username'      => $data['username'],
            'email'         => $data['email'],
            'password_hash' => $hash,
            'role'          => $data['role'],
        ));

        $newUser = User::findById($userId);
        Auth::login($newUser);

        Flash::set('success', 'Registration successful! Welcome to the portal, ' . $newUser['username'] . '.');
        header('Location: ' . BasePath::get() . '/dashboard', true, 303);
        exit;
    }

    public function logout() {
        Auth::logout();
        Flash::set('info', 'You have been logged out safely.');
        header('Location: ' . BasePath::get() . '/login', true, 303);
        exit;
    }
}
