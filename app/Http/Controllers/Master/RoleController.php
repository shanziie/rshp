<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']); // hanya admin yang boleh
    }

    public function index()
    {
        $roles = Role::all();
        return view('master.role.index', compact('roles'));
    }

    public function create()
    {
        return view('master.role.create');
    }

    public function store(Request $request)
    {
        $this->validateRole($request);

        $data = [
            'nama_role' => $this->formatRoleName($request->nama_role),
        ];

        $role = $this->createRole($data);

        return redirect()->route('admin.role.index')
                         ->with('success', "Role \"{$role->nama_role}\" berhasil ditambahkan.");
    }

    private function validateRole(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:50|unique:role,nama_role',
        ], [
            'nama_role.required' => 'Nama role wajib diisi.',
            'nama_role.unique'   => 'Role sudah ada di database.',
        ]);
    }

    private function createRole(array $data)
    {
        return Role::create($data);
    }

    private function formatRoleName(string $nama): string
    {
        return strtoupper(trim($nama));
    }
}
