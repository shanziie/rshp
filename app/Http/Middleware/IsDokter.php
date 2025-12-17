<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsDokter
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user punya role 'Dokter' (menggunakan helper hasRole di Model User)
        if (Auth::check() && Auth::user()->hasRole('Dokter')) {
            return $next($request);
        }
        abort(403, 'Akses Ditolak. Anda bukan Dokter.');
    }
}