<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisHewan; // Pastikan model sudah menggunakan SoftDeletes
use Illuminate\Http\Request;

class JenisHewanController extends Controller
{
    /**
     * Menampilkan daftar Jenis Hewan dengan fitur Search & Filter (All/Trashed)
     */
    public function index(Request $request)
    {
        // 1. Ambil Parameter
        $filter = $request->get('filter', 'all');
        $search = $request->get('search');
        
        // 2. Query Dasar
        $query = JenisHewan::query();

        // --- Logika Tab (All / Trashed) ---
        if ($filter == 'trashed') {
            $query->onlyTrashed();
        }

        // --- Logika Search ---
        if ($search) {
            $query->where('nama_jenis_hewan', 'like', "%{$search}%");
        }
        
        // 3. Ambil Data (menggunakan paginate)
        $list = $query->orderBy('idjenis_hewan', 'desc')->paginate(10); 
        
        // 4. Return View
        // Mengirim 'filter' dan 'search' ke view untuk mempertahankan status filter
        return view('admin.jenis_hewan.index', compact('list', 'filter', 'search'));
    }

    /**
     * Menyimpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis_hewan' => 'required|string|max:100|unique:jenis_hewan,nama_jenis_hewan' // Tambah unique
        ]);

        JenisHewan::create([
            'nama_jenis_hewan' => $request->nama_jenis_hewan
        ]);

        return redirect()->back()->with('success', 'Jenis hewan berhasil ditambahkan');
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $jenis = JenisHewan::findOrFail($id);

        $request->validate([
            // Tambah validasi unique, abaikan ID yang sedang diupdate
            'nama_jenis_hewan' => 'required|string|max:100|unique:jenis_hewan,nama_jenis_hewan,' . $id . ',idjenis_hewan' 
        ]);

        $jenis->update([
            'nama_jenis_hewan' => $request->nama_jenis_hewan
        ]);

        return redirect()->back()->with('success', 'Jenis hewan berhasil diperbarui');
    }

    /**
     * Soft Delete (Menggantikan fungsi destroy lama)
     */
    public function destroy($id)
    {
        $jenis = JenisHewan::findOrFail($id);

        // Optional: cegah hapus jika masih dipakai ras (Ini bagus, dipertahankan)
        if ($jenis->rasHewan()->count() > 0) {
             return redirect()->back()->with('error', 'Jenis hewan masih memiliki data ras. Tidak bisa dihapus sementara.');
        }

        $jenis->delete(); // <-- Sekarang ini adalah Soft Delete

        return redirect()->route('admin.jenis_hewan.index')->with('success', 'Jenis hewan berhasil dihapus sementara');
    }

    /**
     * Restore Data dari Soft Delete
     */
    public function restore($id)
    {
        $item = JenisHewan::onlyTrashed()->findOrFail($id);
        
        $item->restore();

        return redirect()->route('admin.jenis_hewan.index')
                         ->with('success', 'Jenis Hewan berhasil dikembalikan');
    }

    /**
     * Hapus Permanen (Force Delete)
     */
    public function forceDelete($id)
    {
        $item = JenisHewan::onlyTrashed()->findOrFail($id);
        
        // Perhatian: Jika Anda menghapus JenisHewan permanen, 
        // pastikan RasHewan yang berelasi ditangani (misalnya dihapus juga atau diset NULL FK-nya).
        // Jika Anda TIDAK menghapus RasHewan terkait, maka RasHewan tersebut akan mengalami "Orphaned Record".
        
        // Contoh: Hapus permanen RasHewan yang terkait juga (Jika RasHewan juga menggunakan SoftDeletes, gunakan forceDelete())
        // $item->rasHewan()->forceDelete();

        $item->forceDelete(); 

        return redirect()->route('admin.jenis_hewan.index', ['filter' => 'trashed'])
                         ->with('success', 'Jenis Hewan berhasil dihapus permanen');
    }
}