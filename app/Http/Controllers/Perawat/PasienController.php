<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\Pet;

class PasienController extends Controller
{
    public function index()
    {
        return view('perawat.pasien.index', [
            'pasien' => Pet::latest()->get()
        ]);
    }
}
