<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root'   => storage_path('app'),
            'throw'  => false,
        ],

        'public' => [
            'driver'     => 'local',
            'root'       => storage_path('app/public'),
            /*
             * نستعمل '/storage' relative بدل APP_URL المطلق
             * لأن php artisan serve كيتجاهل APP_URL ويستعمل 127.0.0.1:8000
             * مع request()->getSchemeAndHttpHost() كنضمنو الـ URL الصحيح دائماً
             */
            'url'        => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw'      => false,
        ],
    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
