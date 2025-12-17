<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles password reset requests dan login otomatis
    | setelah reset, session, dan redirect berdasarkan role.
    |
    */

    use ResetsPasswords;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // Tampilkan form reset password
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Proses reset password
    public function reset(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Ambil user + role
        $user = \App\Models\User::with('roleUser.role')
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Login otomatis
        Auth::login($user);

        // Ambil role pertama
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

        // Redirect berdasarkan role
        return match($role->idrole ?? 0) {
            1 => redirect()->route('admin.dashboard')->with('success', 'Password berhasil direset!'),
            2 => redirect()->route('dokter.dashboard')->with('success', 'Password berhasil direset!'),
            3 => redirect()->route('perawat.dashboard')->with('success', 'Password berhasil direset!'),
            4 => redirect()->route('resepsionis.dashboard')->with('success', 'Password berhasil direset!'),
            default => redirect()->route('pemilik.dashboard')->with('success', 'Password berhasil direset!'),
        };
    }
}
