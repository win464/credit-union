<?php

return [
    'guards' => [
        'web' => [/* default if you use users */],
        'staff' => [
            'driver' => 'session',
            'provider' => 'staffs',
        ],
        'customer' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],
    ],
    'providers' => [
        'staffs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Staff::class,
        ],
        'customers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Customer::class,
        ],
    ],
];
