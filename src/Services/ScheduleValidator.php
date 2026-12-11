<?php

namespace App\Services;

use App\Models\Schedule;

class ScheduleValidator
{
    public static function validate(
        array $input,
        ?int $excludeId = null
    ): array {

        $errors = [];

        $routeId = filter_var(
            $input['route_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $busId = filter_var(
            $input['bus_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $time = trim($input['departure_time'] ?? '');

        // Route validation
        if (
            $routeId === false ||
            $routeId < 1 ||
            !Schedule::activeRouteExists((int) $routeId)
        ) {
            $errors['route_id'] = t('admin.schedule_route_invalid');
        }

        // Bus validation
        if (
            $busId === false ||
            $busId < 1 ||
            !Schedule::activeBusExists((int) $busId)
        ) {
            $errors['bus_id'] = t('admin.schedule_bus_invalid');
        }

        // Departure time validation: 00:00 to 23:59
        if (!preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $time
        )) {
            $errors['departure_time'] =
                t('admin.schedule_time_invalid');
        }

        // Check whether this combination already exists
        if (
            !isset($errors['route_id']) &&
            !isset($errors['bus_id']) &&
            !isset($errors['departure_time']) &&
            Schedule::existsForTrip(
                (int) $routeId,
                (int) $busId,
                $time . ':00',
                $excludeId
            )
        ) {
            $errors['departure_time'] =
                t('admin.schedule_duplicate');
        }

        return $errors;
    }
}