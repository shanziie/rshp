<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class VerificationController extends Controller
{
    use VerifiesEmails;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    // Setelah email diverifikasi
    protected function verified($user)
    {
        // Login user jika belum login
        if (!Auth::check()) {
            Auth::login($user);
        }

        // Ambil role pertama user
        $roleUser = $user->roleUser->first();
        $role = $roleUser ? $roleUser->role : null;

        // Simpan session
        session([
            'user_id'        => $user->iduser,
            'user_name'      => $user->nama,
            'user_email'     => $user->email,
            'user_role'      => $role->idrole ?? 0,
            'user_role_name' => $role->nama_role ?? 'User',
        ]);

        // Redirect sesuai role
        return match($role->idrole ?? 0) {
            1 => redirect()->route('admin.dashboard')->with('success', 'Email berhasil diverifikasi!'),
            2 => redirect()->route('dokter.dashboard')->with('success', 'Email berhasil diverifikasi!'),
            3 => redirect()->route('perawat.dashboard')->with('success', 'Email berhasil diverifikasi!'),
            4 => redirect()->route('resepsionis.dashboard')->with('success', 'Email berhasil diverifikasi!'),
            default => redirect()->route('pemilik.dashboard')->with('success', 'Email berhasil diverifikasi!'),
        };
    }
}
