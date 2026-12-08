<?php
namespace App\Models;

use App\Config\Database;

final class Route {
    public static function all() {
        return Database::pdo()->query('
            SELECT r.*, 
                   COUNT(DISTINCT s.stop_id) as stop_count,
                   COUNT(DISTINCT b.bus_id) as bus_count
            FROM routes r
            LEFT JOIN stops s ON r.route_id = s.route_id
            LEFT JOIN buses b ON r.route_id = b.route_id
            GROUP BY r.route_id
            ORDER BY r.route_id ASC
        ')->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::pdo()->prepare('SELECT * FROM routes WHERE route_id = :id');
        $stmt->execute(array(':id' => $id));
        return $stmt->fetch() ?: null;
    }

    public static function findWithDetails($id) {
        $route = self::find($id);
        if (!$route) return null;

        $route['stops'] = Stop::getByRoute($id);
        $route['buses'] = Bus::getByRoute($id);
        return $route;
    }

    public static function search($query) {
        $stmt = Database::pdo()->prepare('
            SELECT DISTINCT r.*, 
                   COUNT(DISTINCT s.stop_id) as stop_count,
                   COUNT(DISTINCT b.bus_id) as bus_count
            FROM routes r
            LEFT JOIN stops s ON r.route_id = s.route_id
            LEFT JOIN buses b ON r.route_id = b.route_id
            WHERE r.name LIKE :q1 
               OR r.description LIKE :q2 
               OR s.stop_name LIKE :q3
            GROUP BY r.route_id
            ORDER BY r.route_id ASC
        ');
        $param = "%{$query}%";
        $stmt->execute(array(':q1' => $param, ':q2' => $param, ':q3' => $param));
        return $stmt->fetchAll();
    }

    public static function create($data) {
        $stmt = Database::pdo()->prepare('
            INSERT INTO routes (name, description)
            VALUES (:name, :description)
        ');
        $stmt->execute(array(
            ':name'        => $data['name'],
            ':description' => $data['description']
        ));
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update($id, $data) {
        $stmt = Database::pdo()->prepare('
            UPDATE routes
            SET name = :name, description = :description
            WHERE route_id = :id
        ');
        $stmt->execute(array(
            ':id'          => $id,
            ':name'        => $data['name'],
            ':description' => $data['description']
        ));
        return $stmt->rowCount();
    }

    public static function delete($id) {
        $stmt = Database::pdo()->prepare('DELETE FROM routes WHERE route_id = :id');
        $stmt->execute(array(':id' => $id));
        return $stmt->rowCount();
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM routes')->fetchColumn();
    }
}
