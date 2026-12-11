<?php
namespace App\Controllers;

use App\Models\Route;

class PageController
{
    public function routes(): void
    {
        render('pages/routes', [
            'pageTitle' => 'Routes and fares | KataTicket',
            'routes' => Route::allForPublic(),
        ]);
    }

    public function agencies(): void
    {
        render('pages/agencies', [
            'pageTitle' => 'Bus agencies | KataTicket',
            'agencies' => Route::allPublicAgencies(),
        ]);
    }

    public function about(): void
    {
        render('pages/about', [
            'pageTitle' => t('about.title') . ' | ' . config('app_name'),
        ]);
    }

    public function help(): void
    {
        render('pages/help', [
            'pageTitle' => 'Help | KataTicket',
        ]);
    }

    public function faq(): void
    {
        render('pages/faq', [
            'pageTitle' => 'Frequently asked questions | KataTicket',
        ]);
    }

    public function contact(): void
    {
        render('pages/contact', [
            'pageTitle' => 'Contact us | KataTicket',
        ]);
    }

    public function privacy(): void
    {
        render('pages/privacy', [
            'pageTitle' => 'Privacy policy | KataTicket',
        ]);
    }

    public function terms(): void
    {
        render('pages/terms', [
            'pageTitle' => 'Terms and conditions | KataTicket',
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        render('errors/404', [
            'pageTitle' => t('error.404.title'),
        ]);
    }
}
