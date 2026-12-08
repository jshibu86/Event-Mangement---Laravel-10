<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public website (Next.js)
    |--------------------------------------------------------------------------
    |
    | frontend_url       Where the Next.js server listens, as seen from THIS server
    |                    (e.g. http://127.0.0.1:3000). Laravel calls it after every
    |                    edit so the website shows the change within seconds.
    | revalidate_secret  Shared secret. Must be identical in the Next.js .env.
    | public_url         The address visitors use (only for the "Open website" button).
    |
    */
    'frontend_url' => env('SITE_FRONTEND_URL'),
    'revalidate_secret' => env('SITE_REVALIDATE_SECRET'),
    'public_url' => env('SITE_PUBLIC_URL'),

    // Disk used for uploaded website images (run "php artisan storage:link" once).
    'disk' => env('SITE_MEDIA_DISK', 'public'),

    // Contact form: most messages one IP address may send per day.
    'contact_daily_limit' => 30,
];
