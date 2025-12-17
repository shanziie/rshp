<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pet;

class ProfilePetController extends Controller
{
    /**
     * Menampilkan profil pemilik dan daftar Pet.
     */
    public function index()
    {
        $user = Auth::user();
        // Load data Pemilik dan daftar Pet yang dimiliki
        $user->load(['pemilik', 'pemilik.pets.ras.jenisHewan']);
        
        $pemilik = $user->pemilik;
        $listPet = $user->pemilik->pets ?? collect(); // Daftar Pet

        return view('pemilik.profile_pet.index', compact('user', 'pemilik', 'listPet'));
    }
    
    // Anda bisa menambahkan method 'updateProfile' atau 'createPet' di sini jika diperlukan.
}