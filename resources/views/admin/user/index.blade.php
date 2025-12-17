@extends('layouts.lte.main')

@section('title', 'Data User')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">👥 Data User</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">User</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Tabs Filter Status --}}
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" href="{{ route('admin.user.index', ['filter'=>'all']) }}">Semua User</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" href="{{ route('admin.user.index', ['filter'=>'trashed']) }}">Sampah (Dihapus)</a>
            </li>
        </ul>

        {{-- Filter Search & Role --}}
        <form method="GET" class="mb-3">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau email user...">
                </div>
                <div class="col-md-4">
                    <select name="role" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Semua Role --</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->idrole }}" {{ $role_id == $r->idrole ? 'selected' : '' }}>{{ $r->nama_role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100"><i class="fas fa-search"></i> Cari</button>
                </div>
            </div>
        </form>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Card Table --}}
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">Daftar Pengguna</h3>
                <div class="card-tools">
                    @if($filter != 'trashed')
                      <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-user-plus"></i> Tambah User
                      </button>
                    @endif
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role / Jabatan</th>
                            <th>Status</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr @if($user->trashed()) class="table-danger" @endif>
                                <td class="text-center">{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                                <td>{{ $user->nama }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="badge badge-info">{{ $role->nama_role }}</span>
                                    @endforeach
                                </td>
                                <td class="text-center">
                                    @if($user->trashed())
                                        <span class="badge badge-danger">Deleted</span><br>
                                        <small class="text-muted" style="font-size: 0.7rem;">
                                            By: {{ $user->deletedByUser->nama ?? 'Unknown' }}
                                        </small>
                                    @else
                                        <span class="badge badge-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($user->trashed())
                                        {{-- Tombol Restore --}}
                                        <form action="{{ route('admin.user.restore', $user->iduser) }}" 
                                            method="POST" 
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin mengembalikan user {{ $user->nama }}?')">
                                            @csrf
                                            @method('PUT') {{-- <--- PERBAIKAN KRITIS DI SINI --}}
                                            <button class="btn btn-success btn-sm" title="Kembalikan"><i class="fas fa-trash-restore"></i></button>
                                        </form>
                                        
                                        {{-- Tombol Force Delete --}}
                                        <form action="{{ route('admin.user.forceDelete', $user->iduser) }}" 
                                            method="POST" 
                                            class="d-inline" 
                                            onsubmit="return confirm('Yakin hapus PERMANEN? Data tidak bisa kembali!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus Permanen"><i class="fas fa-times"></i></button>
                                        </form>
                                    @else
                                        {{-- Tombol Edit & Soft Delete --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $user->iduser }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.user.destroy', $user->iduser) }}" 
                                            method="POST" 
                                            class="d-inline" 
                                            onsubmit="return confirm('Hapus sementara user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit (Hanya dirender jika user tidak terhapus) --}}
                            @if(!$user->trashed())
                            <div class="modal fade" id="editModal{{ $user->iduser }}">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.user.update', $user->iduser) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User: {{ $user->nama }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                {{-- Nama --}}
                                                <div class="mb-3">
                                                    <label>Nama Lengkap</label>
                                                    <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required>
                                                </div>
                                                
                                                {{-- Email --}}
                                                <div class="mb-3">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                                </div>

                                                {{-- Password --}}
                                                <div class="mb-3">
                                                    <label>Password Baru <small class="text-muted">(Kosongkan jika tidak ubah)</small></label>
                                                    <input type="password" name="password" class="form-control" placeholder="******">
                                                </div>

                                                {{-- Roles Checkbox --}}
                                                <div class="mb-3">
                                                    <label class="d-block">Role / Jabatan</label>
                                                    @php
                                                        // Ambil ID role yang dimiliki user saat ini
                                                        $userRoleIds = $user->roles->pluck('idrole')->toArray();
                                                    @endphp
                                                    <div class="row">
                                                        @foreach($roles as $role)
                                                            <div class="col-md-6">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input class="custom-control-input" type="checkbox" 
                                                                            name="roles[]" 
                                                                            id="role_edit_{{ $user->iduser }}_{{ $role->idrole }}" 
                                                                            value="{{ $role->idrole }}"
                                                                            {{ in_array($role->idrole, $userRoleIds) ? 'checked' : '' }}>
                                                                    <label class="custom-control-label" for="role_edit_{{ $user->iduser }}_{{ $role->idrole }}">
                                                                        {{ $role->nama_role }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary">Update Data</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif
                            {{-- End Modal Edit --}}

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="card-footer clearfix">
                {{ $users->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>
</section>

{{-- Modal Tambah --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.user.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    {{-- Nama --}}
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Dr. Budi Santoso" required>
                    </div>
                    
                    {{-- Email --}}
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    {{-- Roles Checkbox --}}
                    <div class="mb-3">
                        <label class="d-block">Pilih Role</label>
                        <div class="row">
                            @foreach($roles as $role)
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" 
                                                name="roles[]" 
                                                id="role_add_{{ $role->idrole }}" 
                                                value="{{ $role->idrole }}">
                                        <label class="custom-control-label" for="role_add_{{ $role->idrole }}">
                                            {{ $role->nama_role }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan User</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection