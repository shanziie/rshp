<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login?
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // 2. Cek apakah user punya SALAH SATU role yang diizinkan
        // Kita pakai fungsi hasRole() yang BARUSAN kamu tambahkan di User.php
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // 3. Kalau role-nya gak cocok, tolak akses
        abort(403, 'Akses Ditolak. Anda tidak memiliki izin.');
    }
}