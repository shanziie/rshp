<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Kemana user akan diarahkan setelah register.
     */
    protected $redirectTo = '/login'; // setelah daftar langsung login

    /**
     * Middleware guest → hanya user belum login yang boleh register.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Validasi input pendaftaran.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    /**
     * Membuat user baru setelah validasi berhasil.
     */
    protected function create(array $data)
    {
        return User::create([
            'nama' => $data['nama'], // Sesuai database kamu
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
