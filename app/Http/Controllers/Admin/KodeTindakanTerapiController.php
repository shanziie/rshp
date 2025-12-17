<?php

namespace App\Http\Controllers\Admin; // <-- PASTIKAN NAMESPACE INI

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KodeTindakanTerapi; // <-- NAMA MODEL YANG BENAR
use App\Models\Kategori; 
use App\Models\KategoriKlinis; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KodeTindakanTerapiController extends Controller
{
    /**
     * Menampilkan daftar Kode Tindakan/Terapi (index).
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        $kategoriId = $request->get('idkategori');
        $kategoriKlinisId = $request->get('idkategori_klinis');

        // Mengambil daftar untuk dropdown filter
        $kategoris = Kategori::all();
        $kategoriKlinisList = KategoriKlinis::all();

        // Eager loading relasi
        $query = KodeTindakanTerapi::with(['kategori', 'kategoriKlinis']); 

        if ($filter == 'trashed') {
            $query->onlyTrashed()->with('deletedByUser'); 
        }

        // Filter
        if ($search) {
            $query->where('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi_tindakan_terapi', 'like', "%{$search}%");
        }
        if ($kategoriId) {
            $query->where('idkategori', $kategoriId);
        }
        if ($kategoriKlinisId) {
            $query->where('idkategori_klinis', $kategoriKlinisId);
        }
        
        $list = $query->orderBy('kode')->paginate(20); 
        
        return view('admin.kode_tindakan_terapi.index', compact(
            'list', 'kategoris', 'kategoriKlinisList', 'filter', 'search', 'kategoriId', 'kategoriKlinisId'
        ));
    }

    /**
     * Menyimpan Kode Tindakan/Terapi baru (store).
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:5|unique:kode_tindakan_terapi,kode',
            'deskripsi_tindakan_terapi' => 'required|string|max:1000',
            'idkategori' => 'required|exists:kategori,idkategori',
            'idkategori_klinis' => 'required|exists:kategori_klinis,idkategori_klinis',
        ]);

        KodeTindakanTerapi::create($request->all());

        return redirect()->back()->with('success', 'Kode Tindakan/Terapi berhasil ditambahkan.');
    }

    /**
     * Memperbarui Kode Tindakan/Terapi (update).
     */
    public function update(Request $request, KodeTindakanTerapi $kode_tindakan_terapi) 
    {
        $request->validate([
            'kode' => [
                'required',
                'string',
                'max:5',
                Rule::unique('kode_tindakan_terapi', 'kode')
                    ->ignore($kode_tindakan_terapi->idkode_tindakan_terapi, 'idkode_tindakan_terapi')
            ],
            'deskripsi_tindakan_terapi' => 'required|string|max:1000',
            'idkategori' => 'required|exists:kategori,idkategori',
            'idkategori_klinis' => 'required|exists:kategori_klinis,idkategori_klinis',
        ]);

        $kode_tindakan_terapi->update($request->all());

        return redirect()->back()->with('success', 'Kode Tindakan/Terapi berhasil diupdate.');
    }

    /**
     * Menghapus sementara Kode Tindakan/Terapi (destroy).
     */
    public function destroy(KodeTindakanTerapi $kode_tindakan_terapi) 
    {
        // Auditing: Catat user yang menghapus
        $kode_tindakan_terapi->deleted_by = Auth::id();
        $kode_tindakan_terapi->save(); 
        
        $kode_tindakan_terapi->delete(); // Soft Delete

        return redirect()->back()->with('success', 'Kode Tindakan/Terapi berhasil dihapus sementara.');
    }
    
    /**
     * Mengembalikan data yang dihapus (restore).
     */
    public function restore($id)
    {
        $kode_tindakan_terapi = KodeTindakanTerapi::onlyTrashed()->findOrFail($id);
        
        // Bersihkan catatan deleted_by
        $kode_tindakan_terapi->deleted_by = null;
        $kode_tindakan_terapi->save();
        
        $kode_tindakan_terapi->restore();

        return redirect()->route('admin.kode_tindakan_terapi.index')->with('success', 'Kode Tindakan/Terapi berhasil direstore.');
    }

    /**
     * Menghapus permanen data (forceDelete).
     */
    public function forceDelete($id)
    {
        $kode_tindakan_terapi = KodeTindakanTerapi::onlyTrashed()->findOrFail($id);
        
        $kode_tindakan_terapi->forceDelete();

        return redirect()->route('admin.kode_tindakan_terapi.index', ['filter'=>'trashed'])->with('success', 'Kode Tindakan/Terapi berhasil dihapus permanen.');
    }
    
    // NOTE: Method show($id) dari kode Anda sebelumnya dihilangkan karena tidak sesuai dengan Route Resource
    // yang biasanya digunakan untuk CRUD Administrasi.
}