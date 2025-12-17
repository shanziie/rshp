<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\RoleUser;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Redirect setelah register.
     */
    protected $redirectTo = '/login'; // setelah daftar langsung login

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
        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Set role default, misal role "Pemilik" (idrole = 5)
        \App\Models\RoleUser::create([
            'iduser' => $user->iduser,
            'idrole' => 5, // sesuai role "Pemilik"
        ]);

        return $user;
    }
}
