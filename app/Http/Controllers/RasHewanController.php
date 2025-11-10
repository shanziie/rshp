<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RasHewan;

class RasHewanController extends Controller
{
    // Menampilkan semua data Ras Hewan
    public function index()
    {
        $data = RasHewan::all();
        return view('admin.ras-hewan.index', compact('data'));
    }

    // Menampilkan satu data berdasarkan ID
    public function show($id)
    {
        $item = RasHewan::find($id);

        if (!$item) {
            abort(404, 'Data Ras Hewan tidak ditemukan');
        }

        return view('admin.ras-hewan.show', compact('item'));
    }
}
