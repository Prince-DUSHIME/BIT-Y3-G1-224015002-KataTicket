<?php

namespace App\Services;

use App\Models\Bus;

class BusValidator
{
    public static function validate(
        array $input,
        ?int $excludeId = null
    ): array {

        $errors = [];

        $plateNo = trim($input['plate_no'] ?? '');
        $operator = trim($input['operator_name'] ?? '');

        // Registration plate validation
        if ($plateNo === '') {
            $errors['plate_no'] = t('admin.plate_required');

        } elseif (mb_strlen($plateNo) > 15) {
            $errors['plate_no'] = t('admin.plate_too_long');
        }

        // Operator validation
        if ($operator === '') {
            $errors['operator_name'] = t('admin.operator_required');

        } elseif (mb_strlen($operator) > 80) {
            $errors['operator_name'] = t('admin.operator_too_long');
        }

        // Bus capacity validation
        $capacity = filter_var(
            $input['capacity'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => [
                'min_range' => 10,
                'max_range' => 80
            ]]
        );

        if ($capacity === false) {
            $errors['capacity'] = t('admin.capacity_invalid');
        }

        // Duplicate registration plate
        if (
            !isset($errors['plate_no']) &&
            Bus::plateExists($plateNo, $excludeId)
        ) {
            $errors['plate_no'] = t('admin.plate_duplicate');
        }

        return $errors;
    }
}