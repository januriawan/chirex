<?php

return [
    'defaults' => ['guard' => 'web'],
    'guards' => [
        'web' => ['driver' => 'session', 'provider' => 'admins'],
    ],
    'providers' => [
        'admins' => ['driver' => 'eloquent', 'model' => App\Admin::class],
    ],
];
