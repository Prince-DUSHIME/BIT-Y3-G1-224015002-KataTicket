<?php
// src/routes.php: the list of pages. The address ?route=search runs SearchController::index().

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Controllers\AdminController;
use App\Controllers\SearchController;
use App\Controllers\PageController;

return [
    'home'             => [HomeController::class, 'index'],
    'search'           => [SearchController::class, 'index'],

    // Public information pages
    'routes'   => [PageController::class, 'routes'],
    'agencies' => [PageController::class, 'agencies'],
    'about'    => [PageController::class, 'about'],
    'help'     => [PageController::class, 'help'],
    'faq'      => [PageController::class, 'faq'],
    'contact'  => [PageController::class, 'contact'],
    'privacy'  => [PageController::class, 'privacy'],
    'terms'    => [PageController::class, 'terms'],

    'admin'            => [AdminController::class, 'index'],
    'admin/routes' => [AdminController::class, 'routes'],

    'admin/routes/create' => [AdminController::class, 'routeForm'],
    'admin/routes/edit'   => [AdminController::class, 'routeForm'],
    'admin/routes/save'   => [AdminController::class, 'saveRoute'],
    'admin/routes/delete' => [AdminController::class, 'deleteRoute'],
    
    'admin/buses'         => [AdminController::class, 'buses'],
    'admin/buses/create'  => [AdminController::class, 'busForm'],
    'admin/buses/edit'    => [AdminController::class, 'busForm'],
    'admin/buses/save'    => [AdminController::class, 'saveBus'],
    'admin/buses/delete'  => [AdminController::class, 'deleteBus'],

    'admin/schedules'        => [AdminController::class, 'schedules'],
    'admin/schedules/create' => [AdminController::class, 'scheduleForm'],
    'admin/schedules/edit'   => [AdminController::class, 'scheduleForm'],
    'admin/schedules/save'   => [AdminController::class, 'saveSchedule'],
    'admin/schedules/delete' => [AdminController::class, 'deleteSchedule'],

    'login'            => [AuthController::class, 'login'],
    'register'         => [AuthController::class, 'register'],
    'logout'           => [AuthController::class, 'logout'],

    'book'             => [BookingController::class, 'seats'],
    'book/store'       => [BookingController::class, 'store'],
    'pay'              => [BookingController::class, 'pay'],
    'ticket'           => [BookingController::class, 'ticket'],
    'my-bookings'      => [BookingController::class, 'mine'],
    'booking/cancel'   => [BookingController::class, 'cancel'],

    'api/destinations' => [ApiController::class, 'destinations'],
    'api/agencies'     => [ApiController::class, 'agencies'],
];
