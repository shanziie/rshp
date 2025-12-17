<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // Pastikan Request di-import

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home'; // Default fallback

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * LOGIKA REDIRECT BERDASARKAN ROLE
     * Tambahkan fungsi ini di paling bawah class
     */
    protected function authenticated(Request $request, $user)
    {
        // 1. Cek Role Administrator
        if ($user->hasRole('Administrator')) {
            return redirect()->route('admin.dashboard');
        } 
        
        // 2. Cek Role Dokter
        elseif ($user->hasRole('Dokter')) {
            return redirect()->route('dokter.dashboard');
        } 
        
        // 3. Cek Role Perawat
        elseif ($user->hasRole('Perawat')) {
            return redirect()->route('perawat.dashboard');
        } 
        
        // 4. Cek Role Resepsionis
        elseif ($user->hasRole('Resepsionis')) {
            return redirect()->route('resepsionis.dashboard');
        } 
        
        // 5. Cek Role Pemilik
        elseif ($user->hasRole('Pemilik')) {
            return redirect()->route('pemilik.dashboard');
        }

        // Default jika tidak punya role
        return redirect('/home');
    }
}