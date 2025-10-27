<?php

return [
    'driver' => env('TASKS_DRIVER', 'eloquent'),

    'drivers' => [
        'eloquent' => \App\Drivers\EloquentTaskDriver::class,
        'file' => \App\Drivers\FileTaskDriver::class,
    ],

    'file' => [
        'path' => storage_path('app/tasks.json'),
    ],

    'statuses' => ['pending', 'in_progress', 'done'],
];
