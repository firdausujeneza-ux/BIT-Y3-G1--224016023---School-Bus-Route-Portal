<?php
namespace App\Models;

use App\Config\Database;

final class User {
    public static function findById($id) {
        $stmt = Database::pdo()->prepare('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id');
        $stmt->execute(array(':id' => (int)$id));
        return $stmt->fetch() ?: null;
    }

    public static function findByUsernameOrEmail($login) {
        $stmt = Database::pdo()->prepare('
            SELECT * FROM users 
            WHERE username = :username OR email = :email 
            LIMIT 1
        ');
        $stmt->execute(array(':username' => $login, ':email' => $login));
        return $stmt->fetch() ?: null;
    }

    public static function usernameExists($username, $excludeId = null) {
        $sql = 'SELECT user_id FROM users WHERE username = :username';
        $params = array(':username' => $username);
        if ($excludeId) {
            $sql .= ' AND user_id != :exclude_id';
            $params[':exclude_id'] = (int)$excludeId;
        }
        $sql .= ' LIMIT 1';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return (bool)$stmt->fetch();
    }

    public static function emailExists($email, $excludeId = null) {
        $sql = 'SELECT user_id FROM users WHERE email = :email';
        $params = array(':email' => $email);
        if ($excludeId) {
            $sql .= ' AND user_id != :exclude_id';
            $params[':exclude_id'] = (int)$excludeId;
        }
        $sql .= ' LIMIT 1';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return (bool)$stmt->fetch();
    }

    public static function all() {
        return Database::pdo()->query('SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public static function getDrivers() {
        $stmt = Database::pdo()->prepare("SELECT user_id, username, email, role, created_at FROM users WHERE role = 'driver' ORDER BY username ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create(array $data) {
        $stmt = Database::pdo()->prepare('
            INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :password_hash, :role)
        ');
        $stmt->execute(array(
            ':username'      => $data['username'],
            ':email'         => $data['email'],
            ':password_hash' => $data['password_hash'],
            ':role'          => isset($data['role']) ? $data['role'] : 'driver',
        ));
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update($id, array $data) {
        if (!empty($data['password_hash'])) {
            $stmt = Database::pdo()->prepare('
                UPDATE users 
                SET username = :username, email = :email, role = :role, password_hash = :password_hash
                WHERE user_id = :id
            ');
            return $stmt->execute(array(
                ':id'            => (int)$id,
                ':username'      => $data['username'],
                ':email'         => $data['email'],
                ':role'          => $data['role'],
                ':password_hash' => $data['password_hash'],
            ));
        }

        $stmt = Database::pdo()->prepare('
            UPDATE users 
            SET username = :username, email = :email, role = :role
            WHERE user_id = :id
        ');
        return $stmt->execute(array(
            ':id'       => (int)$id,
            ':username' => $data['username'],
            ':email'    => $data['email'],
            ':role'     => $data['role'],
        ));
    }

    public static function delete($id) {
        $stmt = Database::pdo()->prepare('DELETE FROM users WHERE user_id = :id');
        return $stmt->execute(array(':id' => (int)$id));
    }

    public static function counts() {
        return Database::pdo()->query("
            SELECT 
                COUNT(*) AS total_users,
                SUM(role = 'admin') AS admins,
                SUM(role = 'driver') AS drivers
            FROM users
        ")->fetch();
    }
}
