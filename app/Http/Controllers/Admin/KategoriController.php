<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\KodeTindakanTerapi; 
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        
        // Eager load relasi yang diperlukan untuk pencegahan hapus dan auditing
        $query = Kategori::with('kodeTindakanTerapi'); 

        if ($filter == 'trashed') {
            $query->onlyTrashed()->with('deletedByUser'); 
        }

        if ($search) {
            $query->where('nama_kategori', 'like', "%{$search}%");
        }
        
        // Menggunakan get() karena data Kategori umumnya sedikit
        $list = $query->orderBy('nama_kategori')->get(); 
        
        return view('admin.kategori.index', compact('list', 'filter', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori',
        ]);

        Kategori::create($request->all());

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        // Parameter binding Laravel otomatis mengambil instance Kategori berdasarkan ID
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,' . $kategori->idkategori . ',idkategori',
        ]);

        $kategori->update($request->all());

        return redirect()->back()->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(Kategori $kategori)
    {
        // Pencegahan Hapus jika masih memiliki relasi
        if ($kategori->kodeTindakanTerapi()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori ini masih memiliki data tindakan/terapi dan tidak dapat dihapus.');
        }

        // ✅ Auditing: Catat user yang menghapus
        $kategori->deleted_by = Auth::id();
        $kategori->save();

        $kategori->delete(); // Soft Delete

        return redirect()->back()->with('success', 'Kategori berhasil dihapus sementara.');
    }

    public function restore($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        
        // Bersihkan catatan deleted_by
        $kategori->deleted_by = null;
        $kategori->save();
        
        $kategori->restore();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        
        $kategori->forceDelete();

        return redirect()->route('admin.kategori.index', ['filter'=>'trashed'])->with('success', 'Kategori berhasil dihapus permanen.');
    }
}