<?php

namespace App\Http\Controllers\Admin; // Pastikan namespace ini benar

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan; // Wajib di-import untuk dropdown/relasi
use App\Models\Pet; // Wajib di-import untuk pencegahan hapus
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
        
        // Ambil semua Jenis Hewan untuk dropdown filter/tambah
        $jenisHewanList = JenisHewan::all(); 
        $jenisHewanId = $request->get('idjenis_hewan');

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

        $list = $query->orderBy('nama_ras')->paginate(10); // Gunakan paginate

        return view('admin.ras_hewan.index', compact('list', 'jenisHewanList', 'jenisHewanId', 'filter', 'search'));
    }

    // Karena Route Resource Anda menggunakan except(['show', 'create', 'edit']),
    // kita tidak perlu mendefinisikan show, create, dan edit.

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
     * Menggunakan Route Model Binding: RasHewan $ras_hewan
     */
    public function update(Request $request, RasHewan $ras_hewan)
    {
        // Parameter binding RasHewan $ras_hewan otomatis mencari ID 
        // dan membuat instance model.
        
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
     * Menggunakan Route Model Binding: RasHewan $ras_hewan
     */
    public function destroy(RasHewan $ras_hewan)
    {
        // Pencegahan Hapus jika masih memiliki relasi ke Pet
        if ($ras_hewan->pets()->count() > 0) {
            return redirect()->back()->with('error', 'Ras Hewan ini masih terhubung dengan data Pet dan tidak dapat dihapus.');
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
        // Harus menggunakan onlyTrashed() dan findOrFail($id) karena restore tidak menggunakan model binding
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
        // Pencegahan Hapus permanen
        $ras_hewan = RasHewan::onlyTrashed()->findOrFail($id);
        
        // Catatan: Jika Anda ingin mencegah Force Delete jika masih ada relasi,
        // Anda harus menghitungnya di sini juga, tetapi umumnya forceDelete dilakukan
        // setelah semua relasi (Pet) sudah dihapus secara soft/hard.
        
        $ras_hewan->forceDelete();

        return redirect()->route('admin.ras_hewan.index', ['filter'=>'trashed'])->with('success', 'Ras Hewan berhasil dihapus permanen.');
    }
}