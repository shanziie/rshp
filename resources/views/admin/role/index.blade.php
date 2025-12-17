@extends('layouts.lte.main')

@section('title', 'Manajemen Role')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">🛡️ Manajemen Role</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Role</li>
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
                <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" href="{{ route('admin.role.index', ['filter'=>'all']) }}">Semua Role</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" href="{{ route('admin.role.index', ['filter'=>'trashed']) }}">Sampah (Dihapus)</a>
            </li>
        </ul>

        {{-- Filter Search --}}
        <form method="GET" class="mb-3">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="input-group">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama role...">
                <div class="input-group-append">
                    <button class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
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

        {{-- Alert Error --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Card Table --}}
        <div class="card">
            <div class="card-header bg-purple">
                <h3 class="card-title text-white">Daftar Role Akses</h3>
                <div class="card-tools">
                    @if($filter != 'trashed')
                      <button class="btn btn-light btn-sm font-weight-bold" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus-circle"></i> Tambah Role
                      </button>
                    @endif
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Role</th>
                            <th>Status</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr @if($role->trashed()) class="table-danger" @endif>
                                <td class="text-center">{{ $loop->iteration + $roles->firstItem() - 1 }}</td>
                                <td>
                                    <strong>{{ $role->nama_role }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($role->trashed())
                                        <span class="badge badge-danger">Deleted</span>
                                    @else
                                        <span class="badge badge-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($role->trashed())
                                        
                                        {{-- Tombol Restore --}}
                                        <form action="{{ route('admin.role.restore', $role->idrole) }}" 
                                            method="POST" 
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin mengembalikan role {{ $role->nama_role }}?')">
                                            @csrf
                                            @method('PUT') {{-- <--- PERBAIKAN KRITIS: Ganti POST ke PUT --}}
                                            <button class="btn btn-success btn-sm" title="Kembalikan"><i class="fas fa-trash-restore"></i></button>
                                        </form>
                                        
                                        {{-- Tombol Force Delete --}}
                                        <form action="{{ route('admin.role.forceDelete', $role->idrole) }}" 
                                            method="POST" 
                                            class="d-inline" 
                                            onsubmit="return confirm('Yakin hapus PERMANEN? Data role ini akan hilang selamanya!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus Permanen"><i class="fas fa-times"></i></button>
                                        </form>
                                        
                                    @else
                                        {{-- Tombol Edit & Soft Delete --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $role->idrole }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        {{-- Cegah hapus Administrator (ID 1) --}}
                                        @if($role->idrole != 1)
                                            <form action="{{ route('admin.role.destroy', $role->idrole) }}" 
                                                method="POST" 
                                                class="d-inline" 
                                                onsubmit="return confirm('Hapus sementara role ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit (Looping) --}}
                            @if(!$role->trashed())
                            <div class="modal fade" id="editModal{{ $role->idrole }}">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.role.update', $role->idrole) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Role</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Nama Role</label>
                                                    <input type="text" name="nama_role" class="form-control" value="{{ $role->nama_role }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary">Update</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif

                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada data role.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="card-footer clearfix">
                {{ $roles->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>
</section>

{{-- Modal Tambah --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.role.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Role Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Role</label>
                        <input type="text" name="nama_role" class="form-control" placeholder="Contoh: Apoteker" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection