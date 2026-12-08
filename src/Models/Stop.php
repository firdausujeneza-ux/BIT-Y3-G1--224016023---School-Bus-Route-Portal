<?php
namespace App\Models;

use App\Config\Database;

final class Stop {
    public static function getByRoute($routeId) {
        $stmt = Database::pdo()->prepare('
            SELECT * FROM stops 
            WHERE route_id = :route_id 
            ORDER BY sequence_no ASC, arrival_time ASC
        ');
        $stmt->execute(array(':route_id' => $routeId));
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $stmt = Database::pdo()->prepare('
            SELECT s.*, r.name as route_name 
            FROM stops s 
            LEFT JOIN routes r ON s.route_id = r.route_id 
            WHERE s.stop_id = :id
        ');
        $stmt->execute(array(':id' => $id));
        return $stmt->fetch() ?: null;
    }

    public static function create($data) {
        $stmt = Database::pdo()->prepare('
            INSERT INTO stops (route_id, stop_name, sequence_no, arrival_time)
            VALUES (:route_id, :stop_name, :sequence_no, :arrival_time)
        ');
        $stmt->execute(array(
            ':route_id'     => $data['route_id'],
            ':stop_name'    => $data['stop_name'],
            ':sequence_no'  => $data['sequence_no'],
            ':arrival_time' => $data['arrival_time']
        ));
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update($id, $data) {
        $stmt = Database::pdo()->prepare('
            UPDATE stops
            SET route_id = :route_id, stop_name = :stop_name, 
                sequence_no = :sequence_no, arrival_time = :arrival_time
            WHERE stop_id = :id
        ');
        $stmt->execute(array(
            ':id'           => $id,
            ':route_id'     => $data['route_id'],
            ':stop_name'    => $data['stop_name'],
            ':sequence_no'  => $data['sequence_no'],
            ':arrival_time' => $data['arrival_time']
        ));
        return $stmt->rowCount();
    }

    public static function delete($id) {
        $stmt = Database::pdo()->prepare('DELETE FROM stops WHERE stop_id = :id');
        $stmt->execute(array(':id' => $id));
        return $stmt->rowCount();
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM stops')->fetchColumn();
    }
}
