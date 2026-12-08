<?php
namespace App\Models;

use App\Config\Database;

final class Bus {
    public static function all() {
        return Database::pdo()->query('
            SELECT b.*, r.name as route_name 
            FROM buses b
            LEFT JOIN routes r ON b.route_id = r.route_id
            ORDER BY b.bus_id ASC
        ')->fetchAll();
    }

    public static function getByRoute($routeId) {
        $stmt = Database::pdo()->prepare('
            SELECT * FROM buses 
            WHERE route_id = :route_id 
            ORDER BY plate_no ASC
        ');
        $stmt->execute(array(':route_id' => $routeId));
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::pdo()->prepare('
            SELECT b.*, r.name as route_name 
            FROM buses b 
            LEFT JOIN routes r ON b.route_id = r.route_id 
            WHERE b.bus_id = :id
        ');
        $stmt->execute(array(':id' => $id));
        return $stmt->fetch() ?: null;
    }

    public static function findByDriverName($driverName) {
        $stmt = Database::pdo()->prepare('
            SELECT b.*, r.name as route_name, r.description as route_description 
            FROM buses b
            LEFT JOIN routes r ON b.route_id = r.route_id
            WHERE b.driver_name LIKE :driver_name
            LIMIT 1
        ');
        $stmt->execute(array(':driver_name' => "%{$driverName}%"));
        return $stmt->fetch() ?: null;
    }

    public static function create($data) {
        $stmt = Database::pdo()->prepare('
            INSERT INTO buses (route_id, plate_no, driver_name, capacity)
            VALUES (:route_id, :plate_no, :driver_name, :capacity)
        ');
        $stmt->execute(array(
            ':route_id'    => !empty($data['route_id']) ? $data['route_id'] : null,
            ':plate_no'    => $data['plate_no'],
            ':driver_name' => $data['driver_name'],
            ':capacity'    => $data['capacity'],
        ));
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update($id, $data) {
        $stmt = Database::pdo()->prepare('
            UPDATE buses
            SET route_id = :route_id, plate_no = :plate_no, 
                driver_name = :driver_name, capacity = :capacity
            WHERE bus_id = :id
        ');
        $stmt->execute(array(
            ':id'          => $id,
            ':route_id'    => !empty($data['route_id']) ? $data['route_id'] : null,
            ':plate_no'    => $data['plate_no'],
            ':driver_name' => $data['driver_name'],
            ':capacity'    => $data['capacity'],
        ));
        return $stmt->rowCount();
    }

    public static function delete($id) {
        $stmt = Database::pdo()->prepare('DELETE FROM buses WHERE bus_id = :id');
        $stmt->execute(array(':id' => $id));
        return $stmt->rowCount();
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM buses')->fetchColumn();
    }
}
