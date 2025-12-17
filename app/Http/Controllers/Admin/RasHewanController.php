<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan;
use App\Models\Pet; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RasHewanController extends Controller
{
    /**
     * Menampilkan semua data Ras Hewan (index)
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        
        $jenisHewanList = JenisHewan::all(); 
        $jenisHewanId = $request->get('idjenis_hewan');

        // Menggunakan with(['pets', ...]) agar jumlah pet bisa ditampilkan di view dan untuk pencegahan hapus
        $query = RasHewan::with(['jenisHewan', 'pets']); 

        if ($filter == 'trashed') {
            $query->onlyTrashed()->with('deletedByUser');
        }

        if ($search) {
            $query->where('nama_ras', 'like', "%{$search}%");
        }
        
        if ($jenisHewanId) {
            $query->where('idjenis_hewan', $jenisHewanId);
        }

        $list = $query->orderBy('nama_ras')->paginate(10); 

        return view('admin.ras_hewan.index', compact('list', 'jenisHewanList', 'jenisHewanId', 'filter', 'search'));
    }

    /**
     * Menyimpan data Ras Hewan baru (store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ras' => 'required|string|max:100|unique:ras_hewan,nama_ras',
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan',
        ]);

        RasHewan::create($request->all());

        return redirect()->back()->with('success', 'Ras Hewan berhasil ditambahkan.');
    }

    /**
     * Memperbarui data Ras Hewan (update)
     */
    public function update(Request $request, RasHewan $ras_hewan)
    {
        $request->validate([
            'nama_ras' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ras_hewan', 'nama_ras')->ignore($ras_hewan->idras_hewan, 'idras_hewan'),
            ],
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan',
        ]);

        $ras_hewan->update($request->all());

        return redirect()->back()->with('success', 'Ras Hewan berhasil diupdate.');
    }

    /**
     * Menghapus sementara data Ras Hewan (destroy)
     */
    public function destroy(RasHewan $ras_hewan)
    {
        // Pencegahan Hapus jika masih memiliki relasi ke Pet
        if ($ras_hewan->pets()->count() > 0) {
            return redirect()->back()->with('error', 'Ras Hewan ini masih terhubung dengan data Pet (jumlah: ' . $ras_hewan->pets()->count() . ') dan tidak dapat dihapus.');
        }

        // Auditing: Catat user yang menghapus
        $ras_hewan->deleted_by = Auth::id();
        $ras_hewan->save();

        $ras_hewan->delete(); // Soft Delete

        return redirect()->back()->with('success', 'Ras Hewan berhasil dihapus sementara.');
    }

    /**
     * Mengembalikan data yang dihapus (restore)
     */
    public function restore($id)
    {
        $ras_hewan = RasHewan::onlyTrashed()->findOrFail($id);
        
        // Bersihkan catatan deleted_by
        $ras_hewan->deleted_by = null;
        $ras_hewan->save();
        
        $ras_hewan->restore();

        return redirect()->route('admin.ras_hewan.index')->with('success', 'Ras Hewan berhasil direstore.');
    }

    /**
     * Menghapus permanen data Ras Hewan (forceDelete)
     */
    public function forceDelete($id)
    {
        $ras_hewan = RasHewan::onlyTrashed()->findOrFail($id);
        $ras_hewan->forceDelete();

        return redirect()->route('admin.ras_hewan.index', ['filter'=>'trashed'])->with('success', 'Ras Hewan berhasil dihapus permanen.');
    }
}