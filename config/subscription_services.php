<?php

return [
    'services' => [
        'Hosting' => [
            'type' => 'Hosting',
            'default_fee' => 10000.00,
            'default_profit' => 5000.00,
            'billing_cycles' => ['Yearly'],
        ],
        'Domain' => [
            'type' => 'Domain',
            'default_fee' => 5500.00,
            'default_profit' => 500.00,
            'billing_cycles' => ['Yearly'],
        ],
        'Freepik Monthly' => [
            'type' => 'Freepik_Monthly',
            'default_fee' => 1500.00,
            'default_profit' => 300.00,
            'billing_cycles' => ['Monthly'],
        ],
        'Freepik Yearly' => [
            'type' => 'Freepik_Yearly',
            'default_fee' => 16000.00,
            'default_profit' => 1000.00,
            'billing_cycles' => ['Yearly'],
        ],
        'Freepik Files' => [
            'type' => 'Freepik Files',
            'default_fee' => 100.00,
            'default_profit' => 90.00,
            'billing_cycles' => ['One-time'],
        ],
     
        'Post/Flyer Package' => [
            'type' => 'Post/Flyer Package',
            'default_fee' => 1800.00,
            'default_profit' => 800.00,
            'billing_cycles' => ['One-time'],
        ],
    ],
    'payment_methods' => [
        'Bank Transfer',
        'Cash Payment',
        'Card Payment',
        'Crypto Payment',
    ],
];
