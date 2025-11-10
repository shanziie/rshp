<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isDokter']);
    }

    public function index()
    {
        return view('dokter.dashboard');
    }
}
