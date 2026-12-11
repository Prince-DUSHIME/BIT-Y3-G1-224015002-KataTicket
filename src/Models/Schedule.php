<?php

namespace App\Models;

use App\Support\Database;

// Questions about departures: which buses leave when, and how many seats are left
class Schedule
{
    // Departures of one route on one date, with the seats still free.
    // $agency = null means all agencies. Times that already passed today are left out.
    public static function departures(int $routeId, ?string $agency, string $date): array
    {
        $sql = "SELECT s.schedule_id,
                       s.departure_time,
                       TIME_FORMAT(s.departure_time, '%H:%i') AS time,
                       b.operator_name AS agency,
                       b.capacity,
                       b.capacity - COUNT(bk.booking_id) AS seats_left
                FROM schedules s
                JOIN buses b ON b.bus_id = s.bus_id AND b.is_active = 1
                LEFT JOIN bookings bk
                       ON bk.route_id = s.route_id AND bk.bus_id = s.bus_id
                      AND bk.departure_time = s.departure_time
                      AND bk.travel_date = ? AND bk.status <> 'cancelled'
                WHERE s.route_id = ? AND s.is_active = 1";

        $params = [$date, $routeId];

        if ($agency !== null) {
            $sql .= ' AND b.operator_name = ?';
            $params[] = $agency;
        }

        // Keep past departures visible so passengers can see that they are closed.
        $sql .= ' GROUP BY s.schedule_id, s.departure_time, b.operator_name, b.capacity
          ORDER BY s.departure_time, b.operator_name';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        $departures = $statement->fetchAll();

        $today = date('Y-m-d');
        $now = date('H:i:s');

        foreach ($departures as &$departure) {
            $departure['is_closed'] = $date === $today
                && $departure['departure_time'] <= $now;
        }

        unset($departure);

        return $departures;
    }

    // One departure with its route and bus, or null when it is switched off or does not exist
    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare(
            "SELECT s.schedule_id, s.route_id, s.bus_id, s.departure_time,
                    TIME_FORMAT(s.departure_time, '%H:%i') AS time,
                    r.origin, r.destination, r.fare, r.distance_km,
                    b.capacity, b.operator_name AS agency, b.plate_no
             FROM schedules s
             JOIN routes r ON r.route_id = s.route_id AND r.is_active = 1
             JOIN buses b ON b.bus_id = s.bus_id AND b.is_active = 1
             WHERE s.schedule_id = ? AND s.is_active = 1"
        );
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

// List all schedules for the administration dashboard   
public static function allForAdmin(
    string $search = '',
    string $status = 'all',
    int $limit = 10,
    int $offset = 0
): array {
    $sql = "
        SELECT
            s.schedule_id,
            s.route_id,
            s.bus_id,
            TIME_FORMAT(s.departure_time, '%H:%i') AS departure_time,
            s.is_active,

            r.origin,
            r.destination,
            r.is_active AS route_active,

            b.plate_no,
            b.operator_name,
            b.capacity,
            b.is_active AS bus_active,

            (SELECT COUNT(*)
             FROM bookings bk
             WHERE bk.route_id = s.route_id
               AND bk.bus_id = s.bus_id
               AND bk.departure_time = s.departure_time
            ) AS bookings_count

        FROM schedules s
        JOIN routes r ON r.route_id = s.route_id
        JOIN buses b ON b.bus_id = s.bus_id
        WHERE 1 = 1
    ";

    $params = [];

    if ($search !== '') {
        $sql .= "
            AND (
                r.origin LIKE ?
                OR r.destination LIKE ?
                OR b.plate_no LIKE ?
                OR b.operator_name LIKE ?
                OR TIME_FORMAT(s.departure_time, '%H:%i') LIKE ?
                OR CAST(s.schedule_id AS CHAR) LIKE ?
            )
        ";

        $term = '%' . $search . '%';

        array_push(
            $params,
            $term, $term, $term, $term, $term, $term
        );
    }

    if ($status === 'active') {
        $sql .= '
            AND s.is_active = 1
            AND r.is_active = 1
            AND b.is_active = 1
        ';
    } elseif ($status === 'inactive') {
        $sql .= '
            AND (
                s.is_active = 0
                OR r.is_active = 0
                OR b.is_active = 0
            )
        ';
    }

    $sql .= '
        ORDER BY
            r.origin,
            r.destination,
            s.departure_time,
            b.operator_name
        LIMIT ? OFFSET ?
    ';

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
    $sql = '
        SELECT COUNT(*)
        FROM schedules s
        JOIN routes r ON r.route_id = s.route_id
        JOIN buses b ON b.bus_id = s.bus_id
        WHERE 1 = 1
    ';

    $params = [];

    if ($search !== '') {
        $sql .= "
            AND (
                r.origin LIKE ?
                OR r.destination LIKE ?
                OR b.plate_no LIKE ?
                OR b.operator_name LIKE ?
                OR TIME_FORMAT(s.departure_time, '%H:%i') LIKE ?
                OR CAST(s.schedule_id AS CHAR) LIKE ?
            )
        ";

        $term = '%' . $search . '%';

        array_push(
            $params,
            $term, $term, $term, $term, $term, $term
        );
    }

    if ($status === 'active') {
        $sql .= '
            AND s.is_active = 1
            AND r.is_active = 1
            AND b.is_active = 1
        ';
    } elseif ($status === 'inactive') {
        $sql .= '
            AND (
                s.is_active = 0
                OR r.is_active = 0
                OR b.is_active = 0
            )
        ';
    }

    $statement = Database::connection()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn();
}


    // Find one schedule for editing
    public static function findForAdmin(int $id): ?array
    {
        $statement = Database::connection()->prepare(
            "SELECT
                s.schedule_id,
                s.route_id,
                s.bus_id,
                TIME_FORMAT(s.departure_time, '%H:%i') AS departure_time,
                s.is_active,
                r.is_active AS route_active,
                b.is_active AS bus_active,

                (
                    SELECT COUNT(*)
                    FROM bookings bk
                    WHERE bk.route_id = s.route_id
                      AND bk.bus_id = s.bus_id
                      AND bk.departure_time = s.departure_time
                ) AS bookings_count

             FROM schedules s
             JOIN routes r ON r.route_id = s.route_id
             JOIN buses b ON b.bus_id = s.bus_id

             WHERE s.schedule_id = ?"
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    // Retrieve active routes for the schedule form
    public static function activeRoutes(): array
    {
        $statement = Database::connection()->query(
            'SELECT route_id, origin, destination
             FROM routes
             WHERE is_active = 1
             ORDER BY origin, destination'
        );

        return $statement->fetchAll();
    }

    // Retrieve active buses for the schedule form
    public static function activeBuses(): array
    {
        $statement = Database::connection()->query(
            'SELECT bus_id, plate_no, operator_name, capacity
             FROM buses
             WHERE is_active = 1
             ORDER BY operator_name, plate_no'
        );

        return $statement->fetchAll();
    }

    // Check whether a route is active
    public static function activeRouteExists(int $id): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT 1 FROM routes
             WHERE route_id = ? AND is_active = 1'
        );

        $statement->execute([$id]);

        return (bool) $statement->fetchColumn();
    }

    // Check whether a bus is active
    public static function activeBusExists(int $id): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT 1 FROM buses
             WHERE bus_id = ? AND is_active = 1'
        );

        $statement->execute([$id]);

        return (bool) $statement->fetchColumn();
    }

    // Check for a duplicate route, bus and departure-time combination
    public static function existsForTrip(
        int $routeId,
        int $busId,
        string $departureTime,
        ?int $excludeId = null
    ): bool {
        $sql = '
            SELECT 1 FROM schedules
            WHERE route_id = ?
              AND bus_id = ?
              AND departure_time = ?
        ';

        $params = [$routeId, $busId, $departureTime];

        if ($excludeId !== null) {
            $sql .= ' AND schedule_id <> ?';
            $params[] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);

        return (bool) $statement->fetchColumn();
    }

    // Check whether a schedule has booking history
    public static function hasBookings(int $id): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT COUNT(*)
             FROM bookings bk
             JOIN schedules s
               ON s.route_id = bk.route_id
              AND s.bus_id = bk.bus_id
              AND s.departure_time = bk.departure_time
             WHERE s.schedule_id = ?'
        );

        $statement->execute([$id]);

        return (int) $statement->fetchColumn() > 0;
    }

    // Create a departure schedule
    public static function create(
        int $routeId,
        int $busId,
        string $departureTime
    ): int {
        $pdo = Database::connection();

        $statement = $pdo->prepare(
            'INSERT INTO schedules
                (route_id, bus_id, departure_time)
             VALUES (?, ?, ?)'
        );

        $statement->execute([
            $routeId,
            $busId,
            $departureTime
        ]);

        return (int) $pdo->lastInsertId();
    }

    // Update a departure schedule
    public static function update(
        int $id,
        int $routeId,
        int $busId,
        string $departureTime
    ): void {
        $statement = Database::connection()->prepare(
            'UPDATE schedules
             SET route_id = ?,
                 bus_id = ?,
                 departure_time = ?
             WHERE schedule_id = ?'
        );

        $statement->execute([
            $routeId,
            $busId,
            $departureTime,
            $id
        ]);
    }

    // Delete an unused schedule or deactivate one with booking history
    public static function deleteOrDeactivate(int $id): string
    {
        $pdo = Database::connection();

        try {
            $pdo->beginTransaction();

            $statement = $pdo->prepare(
                'SELECT route_id, bus_id, departure_time
                 FROM schedules
                 WHERE schedule_id = ?
                 FOR UPDATE'
            );

            $statement->execute([$id]);

            $schedule = $statement->fetch();

            if (!$schedule) {
                $pdo->commit();
                return 'missing';
            }

            $bookings = $pdo->prepare(
                'SELECT COUNT(*)
                 FROM bookings
                 WHERE route_id = ?
                   AND bus_id = ?
                   AND departure_time = ?'
            );

            $bookings->execute([
                $schedule['route_id'],
                $schedule['bus_id'],
                $schedule['departure_time']
            ]);

            if ((int) $bookings->fetchColumn() > 0) {

                $deactivate = $pdo->prepare(
                    'UPDATE schedules
                     SET is_active = 0
                     WHERE schedule_id = ?'
                );

                $deactivate->execute([$id]);

                $pdo->commit();
                return 'deactivated';
            }

            $delete = $pdo->prepare(
                'DELETE FROM schedules
                 WHERE schedule_id = ?'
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

            // Preserve a schedule if a booking references it.
            if (($error->errorInfo[1] ?? null) === 1451) {

                $deactivate = $pdo->prepare(
                    'UPDATE schedules
                     SET is_active = 0
                     WHERE schedule_id = ?'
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
