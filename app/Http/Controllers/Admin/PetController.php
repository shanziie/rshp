<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\RasHewan;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        $pemilik_id = $request->get('pemilik');
        $ras_id = $request->get('ras');

        $query = Pet::with(['pemilik', 'ras', 'deletedByUser']);

        // Filter status
        if ($filter === 'trashed') {
            $query->onlyTrashed();
        } else {
            $query->withTrashed();
        }

        // Search & filter dropdown
        if ($search) {
            $query->where('nama', 'like', "%$search%");
        }

        if ($pemilik_id) {
            $query->where('idpemilik', $pemilik_id);
        }

        if ($ras_id) {
            $query->where('idras_hewan', $ras_id);
        }

        $pets = $query->get();
        $pemiliks = Pemilik::all();
        $rasHewans = RasHewan::all();

        return view('admin.pet.index', compact('pets', 'pemiliks', 'rasHewans', 'filter', 'search', 'pemilik_id', 'ras_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'warna_tanda' => 'nullable|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'idpemilik' => 'required|exists:pemilik,idpemilik',
            'idras_hewan' => 'required|exists:ras_hewan,idras_hewan',
        ]);

        Pet::create($request->all());

        return redirect()->route('admin.pet.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::withTrashed()->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'warna_tanda' => 'nullable|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'idpemilik' => 'required|exists:pemilik,idpemilik',
            'idras_hewan' => 'required|exists:ras_hewan,idras_hewan',
        ]);

        $pet->update($request->all());

        return redirect()->route('admin.pet.index')->with('success', 'Data hewan berhasil diupdate.');
    }

    public function destroy($id)
{
    $pet = Pet::findOrFail($id);

    // Cek role user
    if (in_array(auth()->user()->idrole, [1,2])) { // 1=Admin, 2=Resepsionis
        $pet->deleted_by = auth()->id(); // catat user
    } else {
        $pet->deleted_by = null; // user lain hapus, tetap null
    }

    $pet->save();
    $pet->delete(); // Soft delete otomatis set deleted_at

    return redirect()->route('admin.pet.index')->with('success', 'Data hewan berhasil dihapus (soft delete).');
}


    public function restore($id)
{
    $pet = Pet::withTrashed()->findOrFail($id);
    $pet->restore();
    $pet->deleted_by = null;
    $pet->save();

    return redirect()->route('admin.pet.index')->with('success', 'Data hewan berhasil direstore.');
}


    public function forceDelete($id)
    {
        $pet = Pet::withTrashed()->findOrFail($id);
        $pet->forceDelete();

        return redirect()->route('admin.pet.index')->with('success', 'Data hewan berhasil dihapus permanen.');
    }
}
