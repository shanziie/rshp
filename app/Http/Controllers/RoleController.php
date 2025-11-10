<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $data = Role::all();
        return view('admin.role.index', compact('data'));
    }

    public function show($id)
    {
        $item = Role::find($id);
        if (!$item) abort(404, 'Role tidak ditemukan');
        return view('admin.role.show', compact('item'));
    }
}
