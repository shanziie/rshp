<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role; // PENTING: Pakai Model Role, bukan User
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Menampilkan daftar Master Role
     */
    public function index(Request $request)
    {
        // 1. Ambil Parameter Filter & Search
        // Ini perbaikan untuk error "Undefined variable $filter"
        $filter = $request->get('filter', 'all'); 
        $search = $request->get('search');

        // 2. Query Dasar ke Model ROLE
        $query = Role::query();

        // 3. Logika Filter Sampah (Soft Delete)
        if ($filter == 'trashed') {
            $query->onlyTrashed();
        }

        // 4. Logika Search
        if ($search) {
            $query->where('nama_role', 'like', "%{$search}%");
        }

        // 5. Ambil Data (Paginate)
        $roles = $query->orderBy('idrole', 'asc')->paginate(10);

        // 6. Kirim ke View (Wajib compact filter & search)
        return view('admin.role.index', compact('roles', 'filter', 'search'));
    }

    /**
     * Simpan Role Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role'
        ]);

        Role::create([
            'nama_role' => $request->nama_role
        ]);

        return redirect()->back()->with('success', 'Role berhasil ditambahkan');
    }

    /**
     * Update Role
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role,' . $role->idrole . ',idrole'
        ]);

        $role->update([
            'nama_role' => $request->nama_role
        ]);

        return redirect()->back()->with('success', 'Role berhasil diperbarui');
    }

    /**
     * Hapus Sementara (Soft Delete)
     */
    public function destroy($id)
    {
        // Cegah hapus Administrator Utama
        if ($id == 1) {
            return redirect()->back()->withErrors(['Role Administrator tidak boleh dihapus!']);
        }

        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', 'Role berhasil dihapus sementara');
    }

    /**
     * Kembalikan Data (Restore)
     */
    public function restore($id)
    {
        $role = Role::onlyTrashed()->findOrFail($id);
        $role->restore();

        return redirect()->route('admin.role.index', ['filter' => 'trashed'])
                         ->with('success', 'Role berhasil dikembalikan');
    }

    /**
     * Hapus Permanen (Force Delete)
     */
    public function forceDelete($id)
    {
        $role = Role::onlyTrashed()->findOrFail($id);
        
        // Lepaskan dulu hubungan dengan user agar tidak error constraint
        $role->users()->detach(); 

        $role->forceDelete();

        return redirect()->route('admin.role.index', ['filter' => 'trashed'])
                         ->with('success', 'Role berhasil dihapus permanen');
    }
}