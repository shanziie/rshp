<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class ConfirmPasswordController extends Controller
{
    use ConfirmsPasswords;

    /**
     * Default redirect after confirmation
     */
    protected $redirectTo = '/home'; // fallback, nanti diganti sesuai role

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan halaman confirm-password.
     */
    public function showConfirmForm()
    {
        return view('auth.passwords.confirm');
    }

    /**
     * Setelah password dikonfirmasi, redirect sesuai role
     */
    protected function confirmed()
    {
        $user = Auth::user();

        // Ambil role aktif user
        $roleUser = $user->roleUser->first();
        $role = $roleUser ? Role::find($roleUser->idrole) : null;

        // Simpan session jika belum ada
        session([
            'user_id' => $user->iduser,
            'user_name' => $user->nama,
            'user_email' => $user->email,
            'user_role' => $roleUser->idrole ?? 0,
            'user_role_name' => $role->nama_role ?? 'User',
        ]);

        // Redirect sesuai role
        return match($role->idrole ?? 0) {
            1 => redirect()->route('admin.dashboard')->with('success', 'Password dikonfirmasi!'),
            2 => redirect()->route('dokter.dashboard')->with('success', 'Password dikonfirmasi!'),
            3 => redirect()->route('perawat.dashboard')->with('success', 'Password dikonfirmasi!'),
            4 => redirect()->route('resepsionis.dashboard')->with('success', 'Password dikonfirmasi!'),
            default => redirect()->route('pemilik.dashboard')->with('success', 'Password dikonfirmasi!'),
        };
    }
}
