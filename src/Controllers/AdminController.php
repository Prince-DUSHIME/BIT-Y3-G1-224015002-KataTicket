<?php

namespace App\Controllers;

use App\Support\Auth;
use App\Models\Route;
use App\Services\RouteValidator;
use App\Support\Csrf;
use App\Support\Flash;

use App\Models\Bus;
use App\Services\BusValidator;

use App\Models\Schedule;
use App\Services\ScheduleValidator;

// Handles administrative pages
class AdminController
{
    public function index(): void
    {
        // Protect the entire admin dashboard
        Auth::requireAdmin();

        $admin = Auth::user();

        render('admin/dashboard', [
            'pageTitle' => t('admin.dashboard'),
            'adminName' => $admin['username'] ?? '',
        ]);
    }

    // Display all routes in the administration area
    public function routes(): void
    {
    Auth::requireAdmin();

    $search = get_string('q', 80);
    $status = get_string('status', 10);

    if (!in_array($status, ['all', 'active', 'inactive'], true)) {
        $status = 'all';
    }

    $perPage = 10;
    $total = Route::countForAdmin($search, $status);
    $totalPages = max(1, (int) ceil($total / $perPage));

    $page = filter_var(
        $_GET['page'] ?? 1,
        FILTER_VALIDATE_INT
    );

    $page = ($page === false || $page < 1) ? 1 : $page;
    $page = min($page, $totalPages);

    $routes = Route::allForAdmin(
        $search,
        $status,
        $perPage,
        ($page - 1) * $perPage
    );

    render('admin/routes/index', [
        'pageTitle'  => t('admin.routes_title'),
        'routes'     => $routes,
        'search'     => $search,
        'status'     => $status,
        'page'       => $page,
        'totalPages' => $totalPages,
        'total'      => $total,
    ]);
    }
    
    // Display the route form for creating or editing
    public function routeForm(): void
    {
        Auth::requireAdmin();

        $idRaw = $_GET['id'] ?? '';
        $id = $idRaw === '' ? null : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1)) {
            Flash::add('warning', t('admin.route_not_found'));
            redirect(route_url('admin/routes'));
        }

        $route = $id ? Route::findForAdmin((int) $id) : null;

        if ($id !== null && !$route) {
            Flash::add('warning', t('admin.route_not_found'));
            redirect(route_url('admin/routes'));
        }

        $route = $route ?? [
            'origin'      => '',
            'destination' => '',
            'distance_km' => '',
            'fare'        => '',
        ];

        render('admin/routes/form', [
            'pageTitle' => $id ? t('admin.edit_route') : t('admin.add_route'),
            'route'     => $route,
            'routeId'   => $id,
            'errors'    => [],
            'isEditing' => $id !== null,
        ]);
    }   
    
    // Create or update a route
    public function saveRoute(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $idRaw = post_string('route_id', 12);
        $id = $idRaw === '' ? null : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1 || !Route::findForAdmin((int) $id))) {
            Flash::add('warning', t('admin.route_not_found'));
            redirect(route_url('admin/routes'));
        }

        // Collect form data
        $input = [
            'origin'      => post_string('origin', 120),
            'destination' => post_string('destination', 120),
            'distance_km' => post_string('distance_km', 12),
            'fare'        => post_string('fare', 12),
        ];

        // Validate submitted data
        $errors = RouteValidator::validate($input, $id ? (int) $id : null);

        // Preserve input when validation fails
        if ($errors) {
            render('admin/routes/form', [
                'pageTitle' => $id ? t('admin.edit_route') : t('admin.add_route'),
                'route'     => $input,
                'routeId'   => $id,
                'errors'    => $errors,
                'isEditing' => $id !== null,
            ]);

            return;
        }

        try {
            if ($id === null) {
                Route::create(
                    $input['origin'],
                    $input['destination'],
                    (int) $input['distance_km'],
                    (int) $input['fare']
                );

                Flash::add('success', t('admin.route_created'));
            } else {
                Route::update(
                    (int) $id,
                    $input['origin'],
                    $input['destination'],
                    (int) $input['distance_km'],
                    (int) $input['fare']
                );

                Flash::add('success', t('admin.route_updated'));
            }
        } catch (\PDOException $error) {
            // The database UNIQUE constraint is the final duplicate protection
            if ($error->getCode() !== '23000') {
                throw $error;
            }

            $errors['form'] = t('admin.route_duplicate');

            render('admin/routes/form', [
                'pageTitle' => $id ? t('admin.edit_route') : t('admin.add_route'),
                'route'     => $input,
                'routeId'   => $id,
                'errors'    => $errors,
                'isEditing' => $id !== null,
            ]);

            return;
        }

        redirect(route_url('admin/routes'));
    }
    
    // Delete an unused route or deactivate a referenced route
    public function deleteRoute(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $id = filter_var(
            $_POST['route_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Flash::add('warning', t('admin.route_not_found'));
            redirect(route_url('admin/routes'));
        }

        $result = Route::deleteOrDeactivate((int) $id);

        if ($result === 'deleted') {
            Flash::add('success', t('admin.route_deleted'));

        } elseif ($result === 'deactivated') {
            Flash::add('warning', t('admin.route_deactivated'));

        } else {
            Flash::add('warning', t('admin.route_not_found'));
        }

        redirect(route_url('admin/routes'));
    } 
    
    // Display all registered buses
    public function buses(): void
   {
    Auth::requireAdmin();

    $search = get_string('q', 80);
    $status = get_string('status', 10);

    if (!in_array($status, ['all', 'active', 'inactive'], true)) {
        $status = 'all';
    }

    $perPage = 10;
    $total = Bus::countForAdmin($search, $status);
    $totalPages = max(1, (int) ceil($total / $perPage));

    $page = filter_var(
        $_GET['page'] ?? 1,
        FILTER_VALIDATE_INT
    );

    $page = ($page === false || $page < 1) ? 1 : $page;
    $page = min($page, $totalPages);

    $buses = Bus::allForAdmin(
        $search,
        $status,
        $perPage,
        ($page - 1) * $perPage
    );

    render('admin/buses/index', [
        'pageTitle'  => t('admin.buses_title'),
        'buses'      => $buses,
        'search'     => $search,
        'status'     => $status,
        'page'       => $page,
        'totalPages' => $totalPages,
        'total'      => $total,
    ]);
    }

    // Display the create/edit bus form
    public function busForm(): void
    {
        Auth::requireAdmin();

        $idRaw = $_GET['id'] ?? '';
        $id = $idRaw === ''
            ? null
            : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1)) {
            Flash::add('warning', t('admin.bus_not_found'));
            redirect(route_url('admin/buses'));
        }

        $bus = $id ? Bus::findForAdmin((int) $id) : null;

        if ($id !== null && !$bus) {
            Flash::add('warning', t('admin.bus_not_found'));
            redirect(route_url('admin/buses'));
        }

        $bus = $bus ?? [
            'plate_no'     => '',
            'capacity'     => '',
            'operator_name'=> '',
        ];

        render('admin/buses/form', [
            'pageTitle' => $id ? t('admin.edit_bus') : t('admin.add_bus'),
            'bus'       => $bus,
            'busId'     => $id,
            'errors'    => [],
        ]);
    }

    // Save a new bus or update an existing bus
    public function saveBus(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $idRaw = $_POST['bus_id'] ?? '';
        $id = $idRaw === ''
            ? null
            : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1)) {
            Flash::add('warning', t('admin.bus_not_found'));
            redirect(route_url('admin/buses'));
        }

        if ($id !== null && !Bus::findForAdmin((int) $id)) {
            Flash::add('warning', t('admin.bus_not_found'));
            redirect(route_url('admin/buses'));
        }

        // Collect and normalize form input
        $plateNo = post_string('plate_no', 15);
        $plateNo = mb_strtoupper(
            preg_replace('/\s+/', ' ', $plateNo),
            'UTF-8'
        );

        $input = [
            'plate_no'      => $plateNo,
            'capacity'      => post_string('capacity', 3),
            'operator_name' => post_string('operator_name', 80),
        ];

        // Validate submitted values
        $errors = BusValidator::validate(
            $input,
            $id ? (int) $id : null
        );

        if ($errors) {
            render('admin/buses/form', [
                'pageTitle' => $id ? t('admin.edit_bus') : t('admin.add_bus'),
                'bus'       => $input,
                'busId'     => $id,
                'errors'    => $errors,
            ]);

            return;
        }

        try {
            if ($id === null) {
                Bus::create(
                    $input['plate_no'],
                    (int) $input['capacity'],
                    $input['operator_name']
                );

                Flash::add('success', t('admin.bus_created'));

            } else {
                Bus::update(
                    (int) $id,
                    $input['plate_no'],
                    (int) $input['capacity'],
                    $input['operator_name']
                );

                Flash::add('success', t('admin.bus_updated'));
            }

        } catch (\PDOException $error) {

            // MySQL error 1062 means a duplicate unique value
            if (($error->errorInfo[1] ?? null) !== 1062) {
                throw $error;
            }

            $errors['plate_no'] = t('admin.plate_duplicate');

            render('admin/buses/form', [
                'pageTitle' => $id ? t('admin.edit_bus') : t('admin.add_bus'),
                'bus'       => $input,
                'busId'     => $id,
                'errors'    => $errors,
            ]);

            return;
        }

        redirect(route_url('admin/buses'));
    }

    // Delete an unused bus or deactivate a bus with existing records
    public function deleteBus(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $id = filter_var(
            $_POST['bus_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Flash::add('warning', t('admin.bus_not_found'));
            redirect(route_url('admin/buses'));
        }

        $result = Bus::deleteOrDeactivate((int) $id);

        if ($result === 'deleted') {
            Flash::add('success', t('admin.bus_deleted'));

        } elseif ($result === 'deactivated') {
            Flash::add('warning', t('admin.bus_deactivated'));

        } else {
            Flash::add('warning', t('admin.bus_not_found'));
        }

        redirect(route_url('admin/buses'));
    }

    // Display all registered departure schedules
    public function schedules(): void
    {
    Auth::requireAdmin();

    $search = get_string('q', 80);
    $status = get_string('status', 10);

    if (!in_array($status, ['all', 'active', 'inactive'], true)) {
        $status = 'all';
    }

    $perPage = 10;
    $total = Schedule::countForAdmin($search, $status);
    $totalPages = max(1, (int) ceil($total / $perPage));

    $page = filter_var(
        $_GET['page'] ?? 1,
        FILTER_VALIDATE_INT
    );

    $page = ($page === false || $page < 1) ? 1 : $page;
    $page = min($page, $totalPages);

    $schedules = Schedule::allForAdmin(
        $search,
        $status,
        $perPage,
        ($page - 1) * $perPage
    );

    render('admin/schedules/index', [
        'pageTitle'  => t('admin.schedules_title'),
        'schedules'  => $schedules,
        'search'     => $search,
        'status'     => $status,
        'page'       => $page,
        'totalPages' => $totalPages,
        'total'      => $total,
    ]);
    }
    
    // Display the schedule creation or editing form
    public function scheduleForm(): void
    {
        Auth::requireAdmin();

        $idRaw = $_GET['id'] ?? '';

        $id = $idRaw === ''
            ? null
            : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1)) {
            Flash::add('warning', t('admin.schedule_not_found'));
            redirect(route_url('admin/schedules'));
        }

        $schedule = $id
            ? Schedule::findForAdmin((int) $id)
            : null;

        if ($id !== null && !$schedule) {
            Flash::add('warning', t('admin.schedule_not_found'));
            redirect(route_url('admin/schedules'));
        }

        // A booked schedule must retain its original route, bus and time.
        if (
            $schedule &&
            (
                (int) $schedule['bookings_count'] > 0 ||
                (int) $schedule['route_active'] !== 1 ||
                (int) $schedule['bus_active'] !== 1
            )
        ) {
            Flash::add('warning', t('admin.schedule_not_editable'));
            redirect(route_url('admin/schedules'));
        }

        $schedule = $schedule ?? [
            'route_id'      => '',
            'bus_id'        => '',
            'departure_time'=> '',
        ];

        render('admin/schedules/form', [
            'pageTitle' => $id
                ? t('admin.edit_schedule')
                : t('admin.add_schedule'),

            'schedule' => $schedule,
            'scheduleId' => $id,
            'routes'   => Schedule::activeRoutes(),
            'buses'    => Schedule::activeBuses(),
            'errors'   => [],
        ]);
    }
    
    // Create or update a schedule
    public function saveSchedule(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $idRaw = post_string('schedule_id', 12);

        $id = $idRaw === ''
            ? null
            : filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idRaw !== '' && (!$id || $id < 1)) {
            Flash::add('warning', t('admin.schedule_not_found'));
            redirect(route_url('admin/schedules'));
        }

        if ($id !== null) {

            $existing = Schedule::findForAdmin((int) $id);

            if (!$existing) {
                Flash::add('warning', t('admin.schedule_not_found'));
                redirect(route_url('admin/schedules'));
            }

            if (
                (int) $existing['bookings_count'] > 0 ||
                (int) $existing['route_active'] !== 1 ||
                (int) $existing['bus_active'] !== 1
            ) {
                Flash::add('warning', t('admin.schedule_not_editable'));
                redirect(route_url('admin/schedules'));
            }
        }

        $input = [
            'route_id'       => post_string('route_id', 12),
            'bus_id'         => post_string('bus_id', 12),
            'departure_time' => post_string('departure_time', 5),
        ];

        $errors = ScheduleValidator::validate(
            $input,
            $id ? (int) $id : null
        );

        // Preserve form values if validation fails
        if ($errors) {

            render('admin/schedules/form', [
                'pageTitle' => $id
                    ? t('admin.edit_schedule')
                    : t('admin.add_schedule'),

                'schedule'   => $input,
                'scheduleId' => $id,
                'routes'     => Schedule::activeRoutes(),
                'buses'      => Schedule::activeBuses(),
                'errors'     => $errors,
            ]);

            return;
        }

        try {

            // Convert HH:MM into the database TIME format
            $departureTime = $input['departure_time'] . ':00';

            if ($id === null) {

                Schedule::create(
                    (int) $input['route_id'],
                    (int) $input['bus_id'],
                    $departureTime
                );

                Flash::add(
                    'success',
                    t('admin.schedule_created')
                );

            } else {

                Schedule::update(
                    (int) $id,
                    (int) $input['route_id'],
                    (int) $input['bus_id'],
                    $departureTime
                );

                Flash::add(
                    'success',
                    t('admin.schedule_updated')
                );
            }

        } catch (\PDOException $error) {

            if (($error->errorInfo[1] ?? null) !== 1062) {
                throw $error;
            }

            $errors['departure_time'] =
                t('admin.schedule_duplicate');

            render('admin/schedules/form', [
                'pageTitle' => $id
                    ? t('admin.edit_schedule')
                    : t('admin.add_schedule'),

                'schedule'   => $input,
                'scheduleId' => $id,
                'routes'     => Schedule::activeRoutes(),
                'buses'      => Schedule::activeBuses(),
                'errors'     => $errors,
            ]);

            return;
        }

        redirect(route_url('admin/schedules'));
    }
    
    // Delete an unused schedule or deactivate one with booking history
    public function deleteSchedule(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::check();

        $id = filter_var(
            $_POST['schedule_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Flash::add('warning', t('admin.schedule_not_found'));
            redirect(route_url('admin/schedules'));
        }

        $result = Schedule::deleteOrDeactivate((int) $id);

        if ($result === 'deleted') {

            Flash::add(
                'success',
                t('admin.schedule_deleted')
            );

        } elseif ($result === 'deactivated') {

            Flash::add(
                'warning',
                t('admin.schedule_deactivated')
            );

        } else {

            Flash::add(
                'warning',
                t('admin.schedule_not_found')
            );
        }

        redirect(route_url('admin/schedules'));
    }    
}