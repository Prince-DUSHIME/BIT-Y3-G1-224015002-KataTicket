<?php

namespace App\Models;

use App\Support\Database;
use PDO;

class Bus
{
    
// Retrieve all buses for the administration dashboard    
public static function allForAdmin(
    string $search = '',
    string $status = 'all',
    int $limit = 10,
    int $offset = 0
): array {
    $sql = '
        SELECT
            b.bus_id,
            b.plate_no,
            b.capacity,
            b.operator_name,
            b.is_active,

            (SELECT COUNT(*)
             FROM schedules s
             WHERE s.bus_id = b.bus_id) AS schedules_count,

            (SELECT COUNT(*)
             FROM bookings bk
             WHERE bk.bus_id = b.bus_id) AS bookings_count

        FROM buses b
        WHERE 1 = 1
    ';

    $params = [];

    if ($search !== '') {
        $sql .= '
            AND (
                b.plate_no LIKE ?
                OR b.operator_name LIKE ?
                OR CAST(b.bus_id AS CHAR) LIKE ?
            )
        ';

        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }

    if ($status === 'active') {
        $sql .= ' AND b.is_active = 1';
    } elseif ($status === 'inactive') {
        $sql .= ' AND b.is_active = 0';
    }

    $sql .= ' ORDER BY b.operator_name, b.plate_no LIMIT ? OFFSET ?';

    $params[] = $limit;
    $params[] = $offset;

    $statement = Database::connection()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

public static function countForAdmin(
    string $search = '',
    string $status = 'all'
): int {
    $sql = 'SELECT COUNT(*) FROM buses b WHERE 1 = 1';
    $params = [];

    if ($search !== '') {
        $sql .= '
            AND (
                b.plate_no LIKE ?
                OR b.operator_name LIKE ?
                OR CAST(b.bus_id AS CHAR) LIKE ?
            )
        ';

        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }

    if ($status === 'active') {
        $sql .= ' AND b.is_active = 1';
    } elseif ($status === 'inactive') {
        $sql .= ' AND b.is_active = 0';
    }

    $statement = Database::connection()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn();
}


    // Find one bus by ID
    public static function findForAdmin(int $id): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT bus_id, plate_no, capacity, operator_name, is_active
             FROM buses
             WHERE bus_id = ?'
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    // Check whether a registration plate is already registered
    public static function plateExists(
        string $plateNo,
        ?int $excludeId = null
    ): bool {
        $sql = 'SELECT 1 FROM buses WHERE plate_no = ?';
        $params = [$plateNo];

        if ($excludeId !== null) {
            $sql .= ' AND bus_id <> ?';
            $params[] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return (bool) $statement->fetchColumn();
    }

    // Register a new bus
    public static function create(
        string $plateNo,
        int $capacity,
        string $operatorName
    ): int {
        $pdo = Database::connection();

        $statement = $pdo->prepare(
            'INSERT INTO buses
                (plate_no, capacity, operator_name)
             VALUES (?, ?, ?)'
        );

        $statement->execute([
            $plateNo,
            $capacity,
            $operatorName
        ]);

        return (int) $pdo->lastInsertId();
    }

    // Update an existing bus
    public static function update(
        int $id,
        string $plateNo,
        int $capacity,
        string $operatorName
    ): void {
        $statement = Database::connection()->prepare(
            'UPDATE buses
             SET plate_no = ?,
                 capacity = ?,
                 operator_name = ?
             WHERE bus_id = ?'
        );

        $statement->execute([
            $plateNo,
            $capacity,
            $operatorName,
            $id
        ]);
    }

    // Delete an unused bus or deactivate a referenced bus
    public static function deleteOrDeactivate(int $id): string
    {
        $pdo = Database::connection();

        try {
            $pdo->beginTransaction();

            $check = $pdo->prepare(
                'SELECT bus_id FROM buses WHERE bus_id = ? FOR UPDATE'
            );

            $check->execute([$id]);

            if (!$check->fetchColumn()) {
                $pdo->commit();
                return 'missing';
            }

            // Check for existing schedules and bookings
            $references = $pdo->prepare(
                'SELECT
                    (SELECT COUNT(*) FROM schedules WHERE bus_id = ?)
                    +
                    (SELECT COUNT(*) FROM bookings WHERE bus_id = ?)'
            );

            $references->execute([$id, $id]);

            if ((int) $references->fetchColumn() > 0) {
                $deactivate = $pdo->prepare(
                    'UPDATE buses SET is_active = 0 WHERE bus_id = ?'
                );

                $deactivate->execute([$id]);

                $pdo->commit();
                return 'deactivated';
            }

            $delete = $pdo->prepare(
                'DELETE FROM buses WHERE bus_id = ?'
            );

            $delete->execute([$id]);

            $pdo->commit();

            return $delete->rowCount() > 0
                ? 'deleted'
                : 'missing';

        } catch (\PDOException $error) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // MySQL/MariaDB foreign-key restriction
            if (($error->errorInfo[1] ?? null) === 1451) {
                $deactivate = $pdo->prepare(
                    'UPDATE buses SET is_active = 0 WHERE bus_id = ?'
                );

                $deactivate->execute([$id]);

                return $deactivate->rowCount() > 0
                    ? 'deactivated'
                    : 'missing';
            }

            throw $error;
        }
    }
}