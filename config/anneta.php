<?php

return [
    'name' => env('APP_NAME', 'ANNETA Technologies'),
    'short_name' => 'ANNETA',
    'tagline' => 'Engineering Better Business.',
    'supporting_message' => 'Custom software solutions designed to simplify operations, improve productivity, and move your business forward.',
    'website' => 'anneta.cloud',
    'contact' => [
        'email' => env('ANNETA_EMAIL', 'hello@anneta.cloud'),
        'phone_display' => env('ANNETA_PHONE_DISPLAY', '+62 812-3456-7890'),
        'whatsapp_number' => env('ANNETA_WHATSAPP_NUMBER', '6281234567890'),
        'whatsapp_default_message' => env(
            'ANNETA_WHATSAPP_MESSAGE',
            'Hello ANNETA Technologies, I would like to consult on software solutions for my business.'
        ),
    ],
    'socials' => [
        'linkedin' => env('ANNETA_LINKEDIN', '#'),
        'github' => env('ANNETA_GITHUB', '#'),
    ],
];
