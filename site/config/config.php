<?php

$host = $_SERVER['SERVER_NAME'] ?? '';

return [
    'debug' => $host === 'localhost' || $host === '127.0.0.1' || str_ends_with($host, '.test'),
    'languages' => false,
    'thumbs' => [
        'format' => 'webp',
    ],

    // WireGum storefront settings. Override them per environment with env vars,
    // or with Kirby's host-specific config (e.g. site/config/config.example.com.php).
    // The defaults point at the public WireGum demo workspace so a fresh clone
    // works out of the box. Replace them before going live.
    'wiregum' => [
        'widgetUrl' => getenv('WIREGUM_WIDGET_URL') ?: 'https://wiregum--develop.marcomezzavilla.deno.net/api/storefront/widget',
        'organization' => getenv('WIREGUM_ORGANIZATION') ?: 'iperstudio-a475c5bd',
        'locale' => getenv('WIREGUM_LOCALE') ?: 'en',
    ],
];
