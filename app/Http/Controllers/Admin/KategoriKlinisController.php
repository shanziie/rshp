<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriKlinis;
use App\Models\KodeTindakanTerapi; // Sudah di-import
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // Diperlukan untuk Rule::unique di update

class KategoriKlinisController extends Controller
{
    /**
     * Menampilkan daftar Kategori Klinis (index).
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        
        $query = KategoriKlinis::with('kodeTindakanTerapi'); 

        if ($filter == 'trashed') {
            $query->onlyTrashed()->with('deletedByUser'); 
        }

        if ($search) {
            $query->where('nama_kategori_klinis', 'like', "%{$search}%");
        }
        
        // Perbaikan: Gunakan paginate untuk data yang banyak
        $list = $query->orderBy('nama_kategori_klinis')->paginate(10); 
        
        return view('admin.kategori_klinis.index', compact('list', 'filter', 'search'));
    }

    /**
     * Menyimpan Kategori Klinis baru (store).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_klinis' => 'required|string|max:50|unique:kategori_klinis,nama_kategori_klinis',
        ]);

        KategoriKlinis::create($request->all());

        return redirect()->back()->with('success', 'Kategori Klinis berhasil ditambahkan.');
    }

    /**
     * Memperbarui Kategori Klinis (update).
     */
    public function update(Request $request, KategoriKlinis $kategori_klini) // Menggunakan $kategori_klini untuk keamanan binding
    {
        $request->validate([
            'nama_kategori_klinis' => [
                'required',
                'string',
                'max:50',
                // Gunakan Rule::unique untuk menghindari keharusan menulis primary key
                Rule::unique('kategori_klinis', 'nama_kategori_klinis')
                    ->ignore($kategori_klini->idkategori_klinis, 'idkategori_klinis')
            ],
        ]);

        $kategori_klini->update($request->all());

        return redirect()->back()->with('success', 'Kategori Klinis berhasil diupdate.');
    }

    /**
     * Menghapus sementara Kategori Klinis (destroy).
     */
    public function destroy(KategoriKlinis $kategori_klini) // Menggunakan $kategori_klini
    {
        // Pencegahan Hapus jika masih memiliki relasi
        if ($kategori_klini->kodeTindakanTerapi()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori Klinis ini masih memiliki data tindakan/terapi dan tidak dapat dihapus.');
        }

        // Auditing: Catat user yang menghapus
        $kategori_klini->deleted_by = Auth::id();
        $kategori_klini->save(); // Menyimpan deleted_by & updated_at

        $kategori_klini->delete(); // Soft Delete (Menyimpan deleted_at)

        return redirect()->back()->with('success', 'Kategori Klinis berhasil dihapus sementara.');
    }
    // 

    /**
     * Mengembalikan data Kategori Klinis yang dihapus (restore).
     */
    public function restore($id)
    {
        // Menggunakan findOrFail pada onlyTrashed() karena tidak menggunakan model binding
        $kategori_klini = KategoriKlinis::onlyTrashed()->findOrFail($id);
        
        // Bersihkan catatan deleted_by
        $kategori_klini->deleted_by = null;
        $kategori_klini->save();
        
        $kategori_klini->restore();

        return redirect()->route('admin.kategori_klinis.index')->with('success', 'Kategori Klinis berhasil direstore.');
    }

    /**
     * Menghapus permanen data Kategori Klinis (forceDelete).
     */
    public function forceDelete($id)
    {
        // Menggunakan findOrFail pada onlyTrashed()
        $kategori_klini = KategoriKlinis::onlyTrashed()->findOrFail($id);
        
        $kategori_klini->forceDelete();

        return redirect()->route('admin.kategori_klinis.index', ['filter'=>'trashed'])->with('success', 'Kategori Klinis berhasil dihapus permanen.');
    }
}