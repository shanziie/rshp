<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Role;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        // Middleware guest kecuali untuk logout
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input email & password
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Ambil user beserta role aktif
        $user = User::with(['roleUser' => function($query) {
            $query->where('status', 1); // hanya role aktif
        }, 'roleUser.role'])
        ->where('email', $request->email)
        ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        // Cek password (plaintext akan dibandingkan dengan hash di DB)
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah.'])->withInput();
        }

        // Pastikan user memiliki role aktif
        if (!$user->roleUser || $user->roleUser->isEmpty()) {
            return back()->withErrors(['email' => 'Akun tidak memiliki role aktif.'])->withInput();
        }

        // Ambil role aktif pertama
        $activeRole = $user->roleUser->first();
        $role = Role::find($activeRole->idrole);

        // Login user
        Auth::login($user);

        // Simpan session
        session([
            'user_id' => $user->iduser,
            'user_name' => $user->nama,
            'user_email' => $user->email,
            'user_role' => $activeRole->idrole,
            'user_status' => $activeRole->status,
            'user_role_name' => $role->nama_role ?? 'User',
        ]);

        // Redirect otomatis sesuai role
        return match($role->idrole ?? 0) {
            1 => redirect()->route('admin.dashboard-admin')->with('success', 'Login berhasil!'),      // Admin
            2 => redirect()->route('dokter.dashboard')->with('success', 'Login berhasil!'),           // Dokter
            3 => redirect()->route('perawat.dashboard')->with('success', 'Login berhasil!'),          // Perawat
            4 => redirect()->route('resepsionis.dashboard')->with('success', 'Login berhasil!'),     // Resepsionis
            default => redirect()->route('pemilik.dashboard')->with('success', 'Login berhasil!'),   // Pemilik (default)
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil!');
    }
}
