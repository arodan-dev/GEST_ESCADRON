<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Debug temporaire (optionnel)
        //dd(auth()->check(), auth()->user(), auth()->user()?->role);

        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        abort(403, 'Accès interdit');
    }
}
