<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        $data = Pet::all();
        return view('admin.pet.index', compact('data'));
    }

    public function show($id)
    {
        $item = Pet::find($id);
        if (!$item) abort(404, 'Data pet tidak ditemukan');
        return view('admin.pet.show', compact('item'));
    }
}
