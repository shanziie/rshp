<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsResepsionis
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->hasRole('Resepsionis')) {
            return $next($request);
        }
        abort(403, 'Akses Ditolak. Anda bukan Resepsionis.');
    }
}