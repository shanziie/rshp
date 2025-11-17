<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Forgot Password Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani permintaan reset password. Trait di bawah akan
    | mengirim email berisi link reset password kepada user.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Hanya user guest (belum login) yang boleh mengakses form ini
        $this->middleware('guest');
    }

    /**
     * Menampilkan form lupa password.
     * (Opsional: override untuk custom view)
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }
}
