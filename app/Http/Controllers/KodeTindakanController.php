<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KodeTindakan;

class KodeTindakanController extends Controller
{
    public function index()
    {
        $data = KodeTindakan::all();
        return view('admin.kode-tindakan.index', compact('data'));
    }

    public function show($id)
    {
        $item = KodeTindakan::find($id);
        if (!$item) abort(404, 'Data tindakan tidak ditemukan');
        return view('admin.kode-tindakan.show', compact('item'));
    }
}
