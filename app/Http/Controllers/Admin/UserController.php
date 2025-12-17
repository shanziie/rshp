<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user dengan fitur Search & Filter
     */
    public function index(Request $request)
    {
        // 1. Ambil Parameter
        $filter  = $request->get('filter', 'all');
        $search  = $request->get('search');
        $role_id = $request->get('role');

        // 2. Query Dasar
        $query = User::with('roles');

        // --- Logika Tab (All / Trashed) ---
        if ($filter == 'trashed') {
            $query->onlyTrashed();
        }

        // --- Logika Search ---
        if ($search) {
            $query->where(function($q) use ($search) {
                // PERBAIKAN: Gunakan 'nama' (nama kolom DB), bukan 'name'
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // --- Logika Filter Role ---
        if ($role_id) {
            $query->whereHas('roles', function($q) use ($role_id) {
                $q->where('role.idrole', $role_id);
            });
        }

        // 3. Ambil Data (Pagination otomatis jika pakai paginate, atau get untuk semua)
        // Saya ubah ke paginate(10) agar halaman tidak berat jika data banyak
        $users = $query->orderBy('iduser', 'desc')->paginate(10);

        // 4. Data Pendukung
        $roles = Role::all();

        // 5. Return View (Pastikan folder resources/views/admin/user/index.blade.php ada)
        return view('admin.user.index', compact('users', 'roles', 'filter', 'search', 'role_id'));
    }

    /**
     * Form Tambah User (Method ini sebelumnya HILANG)
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.user.create', compact('roles'));
    }

    /**
     * Menyimpan User Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255', // Input form name="nama"
            'email'    => 'required|email|unique:user,email',
            'password' => 'required|string|min:6',
            'roles'    => 'required|array',
            'roles.*'  => 'exists:role,idrole',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat User
            // Model User punya Mutator setNameAttribute, jadi 'nama' akan otomatis masuk
            $user = User::create([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 2. Pasang Role
            $rolesData = [];
            foreach ($request->roles as $roleId) {
                $rolesData[$roleId] = ['status' => 1];
            }
            $user->roles()->sync($rolesData);
        });

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Form Edit User (Method ini sebelumnya HILANG)
     */
    public function edit($id)
    {
        $user  = User::with('roles')->findOrFail($id);
        $roles = Role::all();
        
        // Ambil ID role yang dimiliki user untuk auto-check di checkbox
        $userRoles = $user->roles->pluck('idrole')->toArray();

        return view('admin.user.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update User
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'    => 'required|string|max:255',
            'email'   => 'required|email|unique:user,email,' . $user->iduser . ',iduser',
            'roles'   => 'required|array',
        ]);

        DB::transaction(function () use ($request, $user) {
            // 1. Update Data Dasar
            $dataToUpdate = [
                'nama'  => $request->nama,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $dataToUpdate['password'] = Hash::make($request->password);
            }

            $user->update($dataToUpdate);

            // 2. Update Role
            $rolesData = [];
            foreach ($request->roles as $roleId) {
                $rolesData[$roleId] = ['status' => 1];
            }
            $user->roles()->sync($rolesData);
        });

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui');
    }

    /**
     * Soft Delete
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Catat siapa yang menghapus
        $user->deleted_by = Auth::id(); // Menggunakan Auth facade
        $user->save(); // Simpan perubahan deleted_by sebelum soft delete

        $user->delete(); // Soft delete (mengisi deleted_at)

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus sementara');
    }

    /**
     * Restore
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        
        // Reset deleted_by
        $user->deleted_by = null;
        $user->save();

        $user->restore();

        return redirect()->route('admin.user.index', ['filter' => 'trashed'])
                         ->with('success', 'User berhasil dikembalikan');
    }

    /**
     * Force Delete
     */
    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        
        // Detach role dulu agar bersih dari tabel pivot
        $user->roles()->detach();
        
        $user->forceDelete(); // Hapus permanen dari tabel user

        return redirect()->route('admin.users.index', ['filter' => 'trashed'])
                         ->with('success', 'User berhasil dihapus permanen');
    }
}