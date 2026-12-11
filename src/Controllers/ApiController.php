<?php

namespace App\Controllers;

use App\Models\Route;

// JSON answers used by the search card (Fetch API)
class ApiController
{
    // GET index.php?route=api/destinations&from=Huye  ->  {"data": ["Nyabugogo (Kigali)", ...]}
    public function destinations(): void
    {
        $this->onlyGet();

        $from = get_string('from');
        if ($from === '') {
            json_response(['error' => 'Missing parameter: from'], 400);
        }

        json_response(['data' => Route::destinations($from)]);
    }

    // GET index.php?route=api/agencies&from=...&to=...  ->  {"data": ["RITCO", ...]}
    public function agencies(): void
    {
        $this->onlyGet();

        $from = get_string('from');
        $to   = get_string('to');
        if ($from === '' || $to === '') {
            json_response(['error' => 'Missing parameter: from and to'], 400);
        }

        json_response(['data' => Route::agencies($from, $to)]);
    }

    private function onlyGet(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Allow: GET');
            json_response(['error' => 'Method not allowed'], 405);
        }
    }
}