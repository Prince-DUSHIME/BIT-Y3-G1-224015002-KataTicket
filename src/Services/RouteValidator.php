<?php

namespace App\Services;

use App\Models\Route;

class RouteValidator
{
    public static function validate(
        array $input,
        ?int $excludeId = null
    ): array {
        $errors = [];

        $origin = trim($input['origin'] ?? '');
        $destination = trim($input['destination'] ?? '');

        // Validate origin
        if ($origin === '') {
            $errors['origin'] = t('admin.origin_required');
        } elseif (mb_strlen($origin) > 80) {
            $errors['origin'] = t('admin.origin_too_long');
        }

        // Validate destination
        if ($destination === '') {
            $errors['destination'] = t('admin.destination_required');
        } elseif (mb_strlen($destination) > 80) {
            $errors['destination'] = t('admin.destination_too_long');
        }

        // Origin and destination must be different
        if (
            $origin !== '' &&
            $destination !== '' &&
            mb_strtolower($origin) === mb_strtolower($destination)
        ) {
            $errors['destination'] = t('admin.towns_different');
        }

        // Distance must be a positive whole number
        $distance = filter_var(
            $input['distance_km'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 65535]]
        );

        if ($distance === false) {
            $errors['distance_km'] = t('admin.distance_invalid');
        }

        // Fare must be a positive whole number
        $fare = filter_var(
            $input['fare'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 4294967295]]
        );

        if ($fare === false) {
            $errors['fare'] = t('admin.fare_invalid');
        }

        // Check for an existing route with the same direction
        if (
            !isset($errors['origin']) &&
            !isset($errors['destination']) &&
            Route::pairExists($origin, $destination, $excludeId)
        ) {
            $errors['destination'] = t('admin.route_duplicate');
        }

        return $errors;
    }
}