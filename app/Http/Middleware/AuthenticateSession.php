<?php

namespace App\Http\Middleware;

use Illuminate\Session\Middleware\AuthenticateSession as Middleware;

class AuthenticateSession extends Middleware
{
    // This middleware proxies the core middleware for session authentication.
}
