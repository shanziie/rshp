@extends('layouts.lte.main')

@section('title', 'Data Kategori Klinis')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">🩺 Data Kategori Klinis</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header p-0 pt-1">
                {{-- TAB FILTER INTERAKTIF --}}
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" 
                           href="{{ route('admin.kategori_klinis.index', ['filter'=>'all', 'search' => $search ?? '']) }}">
                            <i class="fas fa-list"></i> Semua Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" 
                           href="{{ route('admin.kategori_klinis.index', ['filter'=>'trashed', 'search' => $search ?? '']) }}">
                            <i class="fas fa-trash-alt"></i> Dihapus ({{ $list->whereNotNull('deleted_at')->count() }})
                        </a>
                    </li>
                </ul>
                
                {{-- AREA TOMBOL & SEARCH --}}
                <div class="d-flex justify-content-between align-items-center p-3">
                    
                    {{-- SEARCH FORM --}}
                    <form action="{{ route('admin.kategori_klinis.index') }}" method="GET" class="form-inline">
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        <div class="input-group input-group-sm">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari Nama Kategori Klinis..." 
                                   value="{{ $search ?? '' }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if ($search)
                                <a href="{{ route('admin.kategori_klinis.index', ['filter' => $filter]) }}" class="btn btn-danger" title="Hapus Pencarian">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    {{-- TOMBOL TAMBAH --}}
                    @if ($filter == 'all')
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah Kategori Klinis
                    </button>
                    @endif
                </div>
            </div>

            <div class="card-body table-responsive">
                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                {{-- END NOTIFIKASI --}}

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th width="50">ID</th>
                            <th>Nama Kategori Klinis</th>
                            <th width="150">Jumlah Tindakan</th>
                            
                            @if($filter == 'trashed')
                            <th width="180">Dihapus Oleh / Pada</th>
                            @endif
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $kategori)
                            <tr @if($kategori->trashed()) class="table-secondary text-muted" @endif>
                                <td class="text-center">{{ $kategori->idkategori_klinis }}</td>
                                <td>{{ $kategori->nama_kategori_klinis }}</td>
                                <td class="text-center">{{ $kategori->kodeTindakanTerapi->count() }}</td>
                                
                                @if($kategori->trashed())
                                    <td class="text-center">
                                        {{-- Menampilkan Deleted By (Auditing) --}}
                                        <span class="badge badge-danger">Dihapus</span>
                                        <small>Oleh: {{ $kategori->deletedByUser->nama ?? 'System' }}</small><br>
                                        <small>{{ $kategori->deleted_at?->format('d/m/Y H:i') ?? '-' }}</small>
                                    </td>
                                @endif
                                
                                <td class="text-center">
                                    @if($kategori->trashed())
                                        
                                        {{-- RESTORE --}}
                                        <form action="{{ route('admin.kategori_klinis.restore', $kategori->idkategori_klinis) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin mengembalikan {{ $kategori->nama_kategori_klinis }}?')">
                                            @csrf
                                            @method('PUT') 
                                            <button class="btn btn-sm btn-info" title="Restore"><i class="fas fa-undo"></i></button>
                                        </form>
                                        
                                        {{-- FORCE DELETE --}}
                                        <form action="{{ route('admin.kategori_klinis.forceDelete', $kategori->idkategori_klinis) }}" method="POST" class="d-inline" onsubmit="return confirm('PERINGATAN! Hapus permanen Kategori Klinis {{ $kategori->nama_kategori_klinis }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Hapus Permanen"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    @else
                                        {{-- EDIT --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $kategori->idkategori_klinis }}" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        {{-- SOFT DELETE --}}
                                        <form action="{{ route('admin.kategori_klinis.destroy', $kategori->idkategori_klinis) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus Kategori Klinis {{ $kategori->nama_kategori_klinis }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus Sementara"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit --}}
                            <div class="modal fade" id="editModal{{ $kategori->idkategori_klinis }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('admin.kategori_klinis.update', $kategori->idkategori_klinis) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kategori Klinis: {{ $kategori->nama_kategori_klinis }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Nama Kategori Klinis</label>
                                                    <input type="text" name="nama_kategori_klinis" class="form-control" value="{{ old('nama_kategori_klinis', $kategori->nama_kategori_klinis) }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                        @empty
                            <tr>
                                <td colspan="{{ $filter == 'trashed' ? '5' : '4' }}" class="text-center text-muted">
                                    <i class="fas fa-info-circle"></i> Tidak ada data kategori klinis {{ $filter == 'trashed' ? 'yang dihapus.' : 'saat ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</section>

{{-- Modal Tambah --}}
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('admin.kategori_klinis.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori Klinis Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Kategori Klinis</label>
                        <input type="text" name="nama_kategori_klinis" class="form-control" value="{{ old('nama_kategori_klinis') }}" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success"><i class="fas fa-check"></i> Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection