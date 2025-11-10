<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriKlinis;

class KategoriKlinisController extends Controller
{
    public function index()
    {
        $data = KategoriKlinis::all();
        return view('admin.kategori-klinis.index', compact('data'));
    }

    public function show($id)
    {
        $item = KategoriKlinis::find($id);
        if (!$item) abort(404, 'Data kategori klinis tidak ditemukan');
        return view('admin.kategori-klinis.show', compact('item'));
    }
}
