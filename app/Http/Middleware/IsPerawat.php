<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsPerawat
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'perawat') {
            return $next($request);
        }

        return redirect('/home')->with('error', 'Akses hanya untuk Perawat.');
    }
}
