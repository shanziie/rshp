<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdministrator
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'administrator') {
            return $next($request);
        }

        return redirect('/home')->with('error', 'Akses hanya untuk Administrator.');
    }
}
