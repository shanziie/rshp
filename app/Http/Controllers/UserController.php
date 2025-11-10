<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $data = User::with('role')->get();
        return view('admin.user.index', compact('data'));
    }

    public function show($id)
    {
        $item = User::with('role')->find($id);
        if (!$item) abort(404, 'User tidak ditemukan');
        return view('admin.user.show', compact('item'));
    }
}
