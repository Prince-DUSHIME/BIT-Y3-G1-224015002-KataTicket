<?php

namespace App\Controllers;

use App\Models\Route;

class HomeController
{
    public function index(): void
    {
        render('home', [
            'pageTitle'    => config('app_name'),
            'bodyClass'    => 'home',
            'scripts'      => ['search.js'],
            'origins'      => Route::origins(),
            'destinations' => Route::allDestinations(),
            'agencies'     => Route::allAgencies(),
        ]);
    }
}