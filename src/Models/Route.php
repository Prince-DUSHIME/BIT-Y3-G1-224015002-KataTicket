<?php

namespace App\Models;

use App\Support\Database;
use PDO;

// Questions about routes: which towns, which agencies, how much it costs
class Route
{
    // Only routes that are switched on and have at least one active bus departure
    private const ACTIVE = 'FROM routes r
        JOIN schedules s ON s.route_id = r.route_id AND s.is_active = 1
        JOIN buses b ON b.bus_id = s.bus_id AND b.is_active = 1
        WHERE r.is_active = 1';

    // Towns people can leave from (Nyabugogo first)
    public static function origins(): array
    {
        $sql = 'SELECT DISTINCT r.origin ' . self::ACTIVE . "
                ORDER BY r.origin LIKE 'Nyabugogo%' DESC, r.origin";

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    // Every town that can be a destination (used before the visitor has chosen a From town)
    public static function allDestinations(): array
    {
        $sql = 'SELECT DISTINCT r.destination ' . self::ACTIVE . "
                ORDER BY r.destination LIKE 'Nyabugogo%' DESC, r.destination";

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    // Towns you can reach from one town
    public static function destinations(string $from): array
    {
        $sql = 'SELECT DISTINCT r.destination ' . self::ACTIVE . '
                AND r.origin = ? ORDER BY r.destination';
        $statement = Database::connection()->prepare($sql);
        $statement->execute([$from]);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    // Every agency that has a bus on any active route
    public static function allAgencies(): array
    {
        $sql = 'SELECT DISTINCT b.operator_name ' . self::ACTIVE . ' ORDER BY b.operator_name';

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    // Only the agencies that run one route
    public static function agencies(string $from, string $to): array
    {
        $sql = 'SELECT DISTINCT b.operator_name ' . self::ACTIVE . '
                AND r.origin = ? AND r.destination = ? ORDER BY b.operator_name';
        $statement = Database::connection()->prepare($sql);
        $statement->execute([$from, $to]);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    // One route (with its official fare), or null when it does not exist
    public static function find(string $from, string $to): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT route_id, origin, destination, distance_km, fare
             FROM routes WHERE origin = ? AND destination = ? AND is_active = 1'
        );
        $statement->execute([$from, $to]);

        return $statement->fetch() ?: null;
    }

    // Retrieve all routes for the administration dashboard
    
public static function allForAdmin(
    string $search = '',
    string $status = 'all',
    int $limit = 10,
    int $offset = 0
): array {
    $sql = '
        SELECT
            r.route_id,
            r.origin,
            r.destination,
            r.distance_km,
            r.fare,
            r.is_active,

            (SELECT COUNT(*)
             FROM schedules s
             WHERE s.route_id = r.route_id) AS schedules_count,

            (SELECT COUNT(*)
             FROM bookings b
             WHERE b.route_id = r.route_id) AS bookings_count

        FROM routes r
        WHERE 1 = 1
    ';

    $params = [];

    if ($search !== '') {
        $sql .= '
            AND (
                r.origin LIKE ?
                OR r.destination LIKE ?
                OR CAST(r.route_id AS CHAR) LIKE ?
            )
        ';

        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }

    if ($status === 'active') {
        $sql .= ' AND r.is_active = 1';
    } elseif ($status === 'inactive') {
        $sql .= ' AND r.is_active = 0';
    }

    $sql .= ' ORDER BY r.origin, r.destination LIMIT ? OFFSET ?';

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
    $sql = 'SELECT COUNT(*) FROM routes r WHERE 1 = 1';
    $params = [];

    if ($search !== '') {
        $sql .= '
            AND (
                r.origin LIKE ?
                OR r.destination LIKE ?
                OR CAST(r.route_id AS CHAR) LIKE ?
            )
        ';

        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term);
    }

    if ($status === 'active') {
        $sql .= ' AND r.is_active = 1';
    } elseif ($status === 'inactive') {
        $sql .= ' AND r.is_active = 0';
    }

    $statement = Database::connection()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn();
}

    // Find one route by ID for the administration area
public static function findForAdmin(int $id): ?array
{
    $statement = Database::connection()->prepare(
        'SELECT
            route_id,
            origin,
            destination,
            distance_km,
            fare,
            is_active
         FROM routes
         WHERE route_id = ?'
    );

    $statement->execute([$id]);

    return $statement->fetch() ?: null;
}

    // Check whether the same direction already exists
    public static function pairExists(
        string $origin,
        string $destination,
        ?int $excludeId = null
    ): bool {
        $sql = 'SELECT 1 FROM routes
                WHERE origin = ? AND destination = ?';

        $params = [$origin, $destination];

        if ($excludeId !== null) {
            $sql .= ' AND route_id <> ?';
            $params[] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return (bool) $statement->fetchColumn();
    }

    // Create a new route
    public static function create(
        string $origin,
        string $destination,
        int $distanceKm,
        int $fare
    ): int {
        $pdo = Database::connection();

        $statement = $pdo->prepare(
            'INSERT INTO routes
                (origin, destination, distance_km, fare)
             VALUES (?, ?, ?, ?)'
        );

        $statement->execute([
            $origin,
            $destination,
            $distanceKm,
            $fare
        ]);

        return (int) $pdo->lastInsertId();
    }

    // Update an existing route
    public static function update(
        int $id,
        string $origin,
        string $destination,
        int $distanceKm,
        int $fare
    ): void {
        $statement = Database::connection()->prepare(
            'UPDATE routes
             SET origin = ?,
                 destination = ?,
                 distance_km = ?,
                 fare = ?
             WHERE route_id = ?'
        );

        $statement->execute([
            $origin,
            $destination,
            $distanceKm,
            $fare,
            $id
        ]);
    } 
    
    // Delete an unused route, or deactivate one that is already referenced
    public static function deleteOrDeactivate(int $id): string
    {
        $pdo = Database::connection();

        try {
            $statement = $pdo->prepare(
                'DELETE FROM routes WHERE route_id = ?'
            );

            $statement->execute([$id]);

            return $statement->rowCount() > 0
                ? 'deleted'
                : 'missing';

        } catch (\PDOException $error) {

            // SQLSTATE 23000 includes foreign-key constraint violations
            if ($error->getCode() !== '23000') {
                throw $error;
            }

            $statement = $pdo->prepare(
                'UPDATE routes SET is_active = 0 WHERE route_id = ?'
            );

            $statement->execute([$id]);

            return 'deactivated';
        }
    } 
    
    
    // Public routes: only routes with an active schedule and active bus
    public static function allForPublic(): array
    {
        $sql = "
            SELECT
                r.route_id,
                r.origin,
                r.destination,
                r.distance_km,
                r.fare,
                GROUP_CONCAT(
                    DISTINCT b.operator_name
                    ORDER BY b.operator_name
                    SEPARATOR ', '
                ) AS agencies,
                COUNT(DISTINCT s.schedule_id) AS departures_count

            FROM routes r
            JOIN schedules s
                ON s.route_id = r.route_id
                AND s.is_active = 1
            JOIN buses b
                ON b.bus_id = s.bus_id
                AND b.is_active = 1

            WHERE r.is_active = 1

            GROUP BY
                r.route_id,
                r.origin,
                r.destination,
                r.distance_km,
                r.fare

            ORDER BY r.origin, r.destination
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    // Public agencies: only operators with active routes and departures
    public static function allPublicAgencies(): array
    {
        $sql = "
            SELECT
                b.operator_name,
                COUNT(DISTINCT r.route_id) AS routes_count,
                GROUP_CONCAT(
                    DISTINCT CONCAT(r.origin, ' - ', r.destination)
                    ORDER BY r.origin, r.destination
                    SEPARATOR '; '
                ) AS routes

            FROM buses b
            JOIN schedules s
                ON s.bus_id = b.bus_id
                AND s.is_active = 1
            JOIN routes r
                ON r.route_id = s.route_id
                AND r.is_active = 1

            WHERE b.is_active = 1

            GROUP BY b.operator_name
            ORDER BY b.operator_name
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

}