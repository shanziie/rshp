<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $data = Kategori::all();
        return view('admin.kategori.index', compact('data'));
    }

    public function show($id)
    {
        $item = Kategori::find($id);
        if (!$item) abort(404, 'Data kategori tidak ditemukan');
        return view('admin.kategori.show', compact('item'));
    }
}
