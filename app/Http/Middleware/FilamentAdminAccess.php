<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FilamentAdminAccess
{
    public function handle(Request $request, Closure $next)
    {
if (! auth('web')->check() || auth('web')->user()->email !== 'admin@amarinte.com') {
    abort(403, 'Accès non autorisé');
}

        return $next($request);
    }
}
