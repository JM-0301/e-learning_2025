<?php

return [
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s,%s',
        'localhost',
        parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)
    ))),

    'guard' => ['web'],

    'expiration' => env('SANCTUM_EXPIRATION'),

    'middleware' => [
        'authenticate_session' => Illuminate\Session\Middleware\AuthenticateSession::class,
        'ensure_front_cookie' => Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ],
];
