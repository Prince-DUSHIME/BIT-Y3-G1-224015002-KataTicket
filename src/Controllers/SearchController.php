<?php

namespace App\Controllers;

use App\Models\Booking;
use App\Models\Route;
use App\Models\Schedule;

// The departures page: what you see after pressing Search
class SearchController
{
    public function index(): void
    {
        $from   = get_string('from');
        $to     = get_string('to');
        $agency = get_string('agency');
        $today  = date('Y-m-d');
        $date   = get_string('date', 10) ?: $today;
        $errors = [];

        // The date must be a real date, today or later
        $parsed = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date || $date < $today) {
            $errors[] = t('results.bad_date');
            $date     = $today;
        }

        // The route must exist
        $route = ($from !== '' && $to !== '' && $from !== $to) ? Route::find($from, $to) : null;
        if ($route === null) {
            $errors[] = t('results.bad_route');
        }

        $departures = [];
        if ($route !== null) {
            Booking::expireStale(); // unpaid bookings that waited too long free their seats
            $departures = Schedule::departures((int) $route['route_id'], $agency !== '' ? $agency : null, $date);
        }

        render('search', [
            'pageTitle'  => $route ? $route['origin'] . ' → ' . $route['destination'] : t('results.back'),
            'route'      => $route,
            'agency'     => $agency,
            'date'       => $date,
            'departures' => $departures,
            'errors'     => $errors,
        ]);
    }
}
