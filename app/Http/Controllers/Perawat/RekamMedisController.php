<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use App\Models\Pet;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    public function index()
    {
        return view('perawat.rekam_medis.index', [
            'data' => RekamMedis::with('pet')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('perawat.rekam_medis.create', [
            'pet' => Pet::all()
        ]);
    }

    public function store(Request $request)
    {
        RekamMedis::create($request->all());
        return redirect()->route('perawat.rekam-medis.index');
    }

    public function show($id)
    {
        return view('perawat.rekam_medis.show', [
            'rm' => RekamMedis::with('pet')->findOrFail($id)
        ]);
    }
}
