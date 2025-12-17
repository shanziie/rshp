<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilePetController extends Controller
{
    public function index()
    {
        return view('dokter.profil.index');
    }
}
