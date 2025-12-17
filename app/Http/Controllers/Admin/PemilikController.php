<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemilik; // <-- PASTIKAN INI ADA
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PemilikController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Parameter Filter dan Search dari URL
        $filter = $request->get('filter', 'all'); // 'all' atau 'trashed'
        $search = $request->get('search');
        
        // 2. Query Dasar: Eager Loading relasi user
        $query = Pemilik::with('user'); 

        if ($filter == 'trashed') {
            // Jika filter 'trashed', hanya ambil data yang terhapus
            $query->onlyTrashed();
            // Eager load 'deletedByUser' HANYA jika melihat data yang dihapus
            $query->with('deletedByUser'); 
        }

        // 3. Logika Pencarian (Search)
        if ($search) {
            $query->where(function($q) use ($search) {
                // Cari berdasarkan Nama Pemilik
                $q->where('nama', 'like', "%{$search}%")
                  // ATAU cari berdasarkan No WA
                  ->orWhere('no_wa', 'like', "%{$search}%")
                  // ATAU cari berdasarkan Email User terkait
                  ->orWhereHas('user', function ($qUser) use ($search) {
                      $qUser->where('email', 'like', "%{$search}%");
                  });
            });
        }
        
        // 4. Ambil Data dengan Pagination
        $list = $query->orderBy('nama')->paginate(10); 

        // Data user yang tersedia untuk digunakan sebagai akun pemilik (untuk form Tambah/Edit)
        // Kita hanya ambil user yang belum menjadi pemilik.
        $existingUserIds = Pemilik::pluck('iduser')->toArray();
        $users = User::whereNotIn('iduser', $existingUserIds)
                     ->orderBy('nama')
                     ->get(); 

        // 5. Return View
        return view('admin.pemilik.index', compact('list', 'users', 'filter', 'search'));
    }


    // Fungsi store, update, destroy, restore, forceDelete sama seperti sebelumnya
    // Saya hanya sertakan destroy dan restore untuk validasi deleted_by
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            // Validasi: harus ada di tabel user DAN unik (hanya 1 pemilik per 1 user)
            'iduser' => 'required|exists:user,iduser|unique:pemilik,iduser', 
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        // Cari user yang dipilih, lalu gunakan namanya sebagai nama pemilik
        $user = User::find($request->iduser);

        Pemilik::create([
            'iduser' => $request->iduser,
            'nama' => $request->nama, // Bisa juga menggunakan $user->nama jika ingin selalu sinkron
            'no_wa' => $request->no_wa,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.pemilik.index')->with('success', 'Pemilik berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $pemilik = Pemilik::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'iduser' => 'required|exists:user,iduser|unique:pemilik,iduser,'.$pemilik->idpemilik.',idpemilik',
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pemilik->update($request->all());

        return redirect()->route('admin.pemilik.index')->with('success', 'Pemilik berhasil diupdate.');
    }

    public function destroy($id)
    {
        $pemilik = Pemilik::findOrFail($id);

        // ✅ LOGIKA AUDITING: Catat user yang menghapus sebelum soft delete
        $pemilik->deleted_by = Auth::id();
        $pemilik->save();

        $pemilik->delete(); // Soft Delete

        return redirect()->route('admin.pemilik.index')->with('success', 'Pemilik berhasil dihapus sementara.');
    }

    public function restore($id)
    {
        $pemilik = Pemilik::onlyTrashed()->findOrFail($id);
        
        // ✅ LOGIKA AUDITING: Bersihkan catatan siapa yang menghapus
        $pemilik->deleted_by = null;
        $pemilik->save();
        
        $pemilik->restore();

        return redirect()->route('admin.pemilik.index')->with('success', 'Pemilik berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $pemilik = Pemilik::onlyTrashed()->findOrFail($id);
        
        // PETUNJUK: Jika Pet juga menggunakan soft deletes, Anda harus forceDelete pet-nya di sini
        // $pemilik->pets()->onlyTrashed()->forceDelete();

        $pemilik->forceDelete();

        return redirect()->route('admin.pemilik.index', ['filter'=>'trashed'])->with('success', 'Pemilik berhasil dihapus permanen.');
    }
}