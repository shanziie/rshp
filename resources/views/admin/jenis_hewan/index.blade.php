@extends('layouts.lte.main')

@section('title', 'Jenis Hewan')

@section('content')
{{-- HEADER --}}
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">🐾 Jenis Hewan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Jenis Hewan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- MAIN CONTENT --}}
<section class="content">
    <div class="container-fluid">

        <div class="card">
            
            {{-- BAGIAN FILTER DAN SEARCH BARU --}}
            <div class="card-header p-0 pt-1">
                {{-- TAB ALL / TRASHED --}}
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $filter == 'all' ? 'active' : '' }}" 
                           href="{{ route('admin.jenis_hewan.index', ['filter' => 'all', 'search' => $search]) }}">
                            Semua Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filter == 'trashed' ? 'active' : '' }}" 
                           href="{{ route('admin.jenis_hewan.index', ['filter' => 'trashed', 'search' => $search]) }}">
                            Sampah (Dihapus)
                        </a>
                    </li>
                </ul>
                
                {{-- SEARCH & TOMBOL TAMBAH --}}
                <div class="d-flex justify-content-between align-items-center p-3">
                    
                    {{-- SEARCH FORM --}}
                    <form action="{{ route('admin.jenis_hewan.index') }}" method="GET" class="form-inline">
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        <div class="input-group input-group-sm">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari Jenis Hewan..." 
                                   value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if ($search)
                                <a href="{{ route('admin.jenis_hewan.index', ['filter' => $filter]) }}" class="btn btn-danger">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    {{-- TOMBOL TAMBAH (Hanya muncul di tab 'all') --}}
                    @if ($filter == 'all')
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                    @endif
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                
                <table class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nama Jenis Hewan</th>
                            @if ($filter == 'trashed')
                            <th>Dihapus Pada</th>
                            <th width="150">Aksi</th>
                            @else
                            <th width="180">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($list as $item)
                        <tr class="{{ $item->trashed() ? 'table-secondary text-muted' : '' }}">
                            <td class="text-center">{{ $item->idjenis_hewan }}</td>
                            <td>{{ $item->nama_jenis_hewan }}</td>
                            
                            {{-- KOLOM JIKA TRASHED --}}
                            @if ($item->trashed())
                            <td>{{ $item->deleted_at->format('d/m/Y H:i') }}</td>
                            @endif
                            
                            <td class="text-center">

                                @if ($item->trashed())
                                    {{-- RESTORE --}}
                                    <form action="{{ route('admin.jenis_hewan.restore', $item->idjenis_hewan) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-info" title="Restore">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>

                                    {{-- FORCE DELETE --}}
                                    <form action="{{ route('admin.jenis_hewan.forceDelete', $item->idjenis_hewan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('YAKIN HAPUS PERMANEN DATA INI? Tindakan ini tidak dapat dibatalkan dan dapat merusak relasi data Ras Hewan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus Permanen">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    {{-- EDIT (Tetap menggunakan modal) --}}
                                    <button class="btn btn-sm btn-warning"
                                            data-toggle="modal"
                                            data-target="#editModal{{ $item->idjenis_hewan }}">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    {{-- SOFT DELETE (Menggantikan hard delete lama) --}}
                                    <form action="{{ route('admin.jenis_hewan.destroy', $item->idjenis_hewan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin hapus data ini? Data akan dipindahkan ke tempat sampah.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus Sementara">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif

                            </td>
                        </tr>

                        {{-- MODAL EDIT (Dipertahankan di sini atau dipindahkan ke partial) --}}
                        <div class="modal fade" id="editModal{{ $item->idjenis_hewan }}">
                          <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.jenis_hewan.update', $item->idjenis_hewan) }}">
                              @csrf
                              @method('PUT')
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Edit Jenis Hewan</h5>
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                  <input type="text"
                                         name="nama_jenis_hewan"
                                         class="form-control"
                                         value="{{ $item->nama_jenis_hewan }}"
                                         required>
                                </div>
                                <div class="modal-footer">
                                  <button class="btn btn-primary">Simpan</button>
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="{{ $filter == 'trashed' ? '4' : '3' }}" class="text-center text-muted">
                                Tidak ada data {{ $filter == 'trashed' ? 'yang dihapus' : '' }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                
                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $list->appends(['filter' => $filter, 'search' => $search])->links() }}
                </div>
            </div>
        </div>

    </div>
</section>

{{-- MODAL TAMBAH (Dipertahankan) --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.jenis_hewan.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jenis Hewan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="text"
                           name="nama_jenis_hewan"
                           class="form-control"
                           placeholder="Nama jenis hewan"
                           required>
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