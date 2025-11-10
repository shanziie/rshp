<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isResepsionis']);
    }

    public function index()
    {
        return view('resepsionis.dashboard');
    }
}
