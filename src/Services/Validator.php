<?php
namespace App\Services;

use App\Models\User;

final class Validator {
    public static function validateRegister(array $in) {
        $data = array(
            'username'         => trim(isset($in['username']) ? $in['username'] : ''),
            'email'            => trim(isset($in['email']) ? $in['email'] : ''),
            'password'         => isset($in['password']) ? $in['password'] : '',
            'confirm_password' => isset($in['confirm_password']) ? $in['confirm_password'] : '',
            'role'             => isset($in['role']) && $in['role'] === 'admin' ? 'admin' : 'driver',
        );
        $errors = array();

        if (mb_strlen($data['username']) < 3 || mb_strlen($data['username']) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors['username'] = 'Username may only contain letters, numbers, and underscores.';
        } elseif (User::usernameExists($data['username'])) {
            $errors['username'] = 'Username is already taken.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address.';
        } elseif (User::emailExists($data['email'])) {
            $errors['email'] = 'Email is already registered.';
        }

        if (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        } elseif ($data['password'] !== $data['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return array($data, $errors);
    }

    public static function validateUserUpdate(array $in, $userId) {
        $data = array(
            'username' => trim(isset($in['username']) ? $in['username'] : ''),
            'email'    => trim(isset($in['email']) ? $in['email'] : ''),
            'role'     => isset($in['role']) && $in['role'] === 'admin' ? 'admin' : 'driver',
            'password' => isset($in['password']) ? $in['password'] : '',
        );
        $errors = array();

        if (mb_strlen($data['username']) < 3 || mb_strlen($data['username']) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors['username'] = 'Username may only contain letters, numbers, and underscores.';
        } elseif (User::usernameExists($data['username'], $userId)) {
            $errors['username'] = 'Username is already taken.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address.';
        } elseif (User::emailExists($data['email'], $userId)) {
            $errors['email'] = 'Email is already registered.';
        }

        if (!empty($data['password']) && strlen($data['password']) < 6) {
            $errors['password'] = 'New password must be at least 6 characters.';
        }

        return array($data, $errors);
    }

    public static function validateRoute(array $in) {
        $data = array(
            'name'        => trim(isset($in['name']) ? $in['name'] : ''),
            'description' => trim(isset($in['description']) ? $in['description'] : ''),
        );
        $errors = array();

        if (mb_strlen($data['name']) < 3) {
            $errors['name'] = 'Route name must be at least 3 characters.';
        }
        if (mb_strlen($data['description']) > 1000) {
            $errors['description'] = 'Description cannot exceed 1000 characters.';
        }

        return array($data, $errors);
    }

    public static function validateStop(array $in) {
        $data = array(
            'route_id'     => (int)(isset($in['route_id']) ? $in['route_id'] : 0),
            'stop_name'    => trim(isset($in['stop_name']) ? $in['stop_name'] : ''),
            'sequence_no'  => (int)(isset($in['sequence_no']) ? $in['sequence_no'] : 1),
            'arrival_time' => trim(isset($in['arrival_time']) ? $in['arrival_time'] : ''),
        );
        $errors = array();

        if ($data['route_id'] <= 0) {
            $errors['route_id'] = 'Please select a valid route.';
        }
        if (mb_strlen($data['stop_name']) < 2) {
            $errors['stop_name'] = 'Stop name must be at least 2 characters.';
        }
        if ($data['sequence_no'] <= 0) {
            $errors['sequence_no'] = 'Sequence number must be 1 or higher.';
        }
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $data['arrival_time'])) {
            $errors['arrival_time'] = 'Please provide a valid time (e.g. 07:30 or 07:30:00).';
        }

        return array($data, $errors);
    }

    public static function validateBus(array $in) {
        $data = array(
            'route_id'    => !empty($in['route_id']) ? (int)$in['route_id'] : null,
            'plate_no'    => trim(isset($in['plate_no']) ? $in['plate_no'] : ''),
            'driver_name' => trim(isset($in['driver_name']) ? $in['driver_name'] : ''),
            'capacity'    => (int)(isset($in['capacity']) ? $in['capacity'] : 0),
        );
        $errors = array();

        if (mb_strlen($data['plate_no']) < 3) {
            $errors['plate_no'] = 'Plate number must be at least 3 characters.';
        }
        if (mb_strlen($data['driver_name']) < 2) {
            $errors['driver_name'] = 'Driver name must be at least 2 characters.';
        }
        if ($data['capacity'] <= 0 || $data['capacity'] > 120) {
            $errors['capacity'] = 'Capacity must be a positive number between 1 and 120.';
        }

        return array($data, $errors);
    }
}
