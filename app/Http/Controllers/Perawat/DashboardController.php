<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isPerawat']);
    }

    public function index()
    {
        return view('perawat.dashboard');
    }
}
