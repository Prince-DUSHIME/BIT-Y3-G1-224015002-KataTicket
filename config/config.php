<?php
// config/config.php: settings that can change from one computer to another

return [
    'app_name' => 'KataTicket',

    'base_url' => '/KataTicket/public',

    'timezone' => 'Africa/Kigali',

        // Database connection (these are the XAMPP defaults)
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'kataticket',
        'user'     => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],

    // Languages offered in the header (code => name shown to the visitor)
    'languages'    => [
        'en' => 'English',
        'rw' => 'Kinyarwanda',
        'fr' => 'Français',
    ],
    'default_lang' => 'en',
    
    // Shown in the footer when filled in (leave empty to hide)
    'support_email' => '',
    'support_phone' => '',
    
    // Links for the footer icons. Replace '#' with your real page addresses.
    'social' => [
        'facebook'  => '#',
        'x'         => '#',
        'instagram' => '#',
        'youtube'   => '#',
    ],

    // Booking rules
    'cancel_hours_before' => 2,   // a booking can be cancelled until this many hours before departure
    'pending_minutes'     => 15,  // an unpaid booking keeps its seat for this long
    'max_days_ahead'      => 90,  // how far ahead a ticket can be booked

    // true while developing (shows errors), false for the final demo
    'debug' => true,
];