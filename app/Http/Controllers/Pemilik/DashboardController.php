<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isPemilik']);
    }

    public function index()
    {
        return view('pemilik.dashboard');
    }
}
