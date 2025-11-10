<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemilik;

class PemilikController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $pemilik = Pemilik::all();
        return view('admin.pemilik.index', compact('pemilik'));
    }

    public function show($id)
    {
        $pemilik = Pemilik::find($id);

        if (!$pemilik) {
            abort(404, 'Data pemilik tidak ditemukan');
        }

        return view('admin.pemilik.index', compact('pemilik'));
    }
}
