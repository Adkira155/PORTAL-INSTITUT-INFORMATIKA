<?php

return [
    'admin' => [
        'name' => 'Administrator',
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => 'Editor',
        'email' => env('EDITOR_EMAIL'),
        'password' => env('EDITOR_PASSWORD'),
    ],
];
