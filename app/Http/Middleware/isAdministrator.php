<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdministrator
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user login DAN punya role 'Administrator'
        if (Auth::check() && Auth::user()->hasRole('Administrator')) {
            return $next($request);
        }

        // Jika tidak, tolak akses
        abort(403, 'Akses Ditolak. Halaman ini khusus Administrator.');
    }
}