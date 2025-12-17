<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Menampilkan form lupa password.
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Override response setelah email dikirim sukses
     */
    protected function sendResetLinkResponse($response)
    {
        return back()->with('success', 'Link reset password berhasil dikirim!');
    }

    /**
     * Override response jika gagal
     */
    protected function sendResetLinkFailedResponse($request, $response)
    {
        return back()->withErrors(['email' => trans($response)]);
    }
}
