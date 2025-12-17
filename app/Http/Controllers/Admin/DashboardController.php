<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pemilik;
use App\Models\Pet;
use App\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Statistik
        $userCount    = User::count();      // Jumlah semua user
        $pemilikCount = Pemilik::count();   // Jumlah pemilik
        $petCount     = Pet::count();       // Jumlah hewan
        $roleCount    = Role::count();      // Jumlah role
        
        // 2. (Opsional) Ambil 5 User terbaru untuk ditampilkan di tabel dashboard
        $latestUsers = User::with('roles')->latest('created_at')->take(5)->get();

        // 3. Kirim data ke View
        // Perhatikan: variable 'users' di view kemungkinan mengharapkan angka atau list
        // Di sini saya kirim sebagai $userCount agar lebih spesifik, 
        // tapi jika view lama kamu minta $users, kita sesuaikan di langkah 2.
        return view('admin.dashboard', compact(
            'userCount', 
            'pemilikCount', 
            'petCount', 
            'roleCount',
            'latestUsers'
        ));
    }
}