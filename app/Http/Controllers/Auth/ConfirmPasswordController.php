<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

class ConfirmPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Confirm Password Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani konfirmasi password sebelum user
    | mengakses halaman sensitif (misalnya: ubah email, ubah password, 
    | halaman admin, dll.).
    |
    */

    use ConfirmsPasswords;

    /**
     * Ke mana user diarahkan setelah selesai konfirmasi password.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Hanya user yang sudah login yang boleh konfirmasi password
        $this->middleware('auth');
    }

    /**
     * Menampilkan halaman confirm-password.
     */
    public function showConfirmForm()
    {
        return view('auth.passwords.confirm');
    }
}
