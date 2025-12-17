@extends('layouts.lte.main')

@section('title', 'Data Pemilik')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">👤 Data Pemilik</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- CARD CONTAINER --}}
        <div class="card">
            <div class="card-header p-0 pt-1">
                {{-- TAB FILTER INTERAKTIF --}}
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" 
                           href="{{ route('admin.pemilik.index', ['filter'=>'all', 'search' => $search ?? '']) }}">
                            <i class="fas fa-list"></i> Semua Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" 
                           href="{{ route('admin.pemilik.index', ['filter'=>'trashed', 'search' => $search ?? '']) }}">
                            <i class="fas fa-trash-alt"></i> Dihapus ({{ $list->total() }})
                        </a>
                    </li>
                </ul>
                
                {{-- AREA TOMBOL & SEARCH --}}
                <div class="d-flex justify-content-between align-items-center p-3">
                    
                    {{-- SEARCH FORM --}}
                    <form action="{{ route('admin.pemilik.index') }}" method="GET" class="form-inline">
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        <div class="input-group input-group-sm">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari Nama, WA, atau Email User..." 
                                   value="{{ $search ?? '' }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if ($search)
                                <a href="{{ route('admin.pemilik.index', ['filter' => $filter]) }}" class="btn btn-danger" title="Hapus Pencarian">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    {{-- TOMBOL TAMBAH HANYA DI FILTER 'ALL' --}}
                    @if ($filter == 'all')
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah Pemilik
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
                            <th>Nama Pemilik</th>
                            <th>User (Email)</th>
                            <th>No WhatsApp</th>
                            <th>Alamat</th>
                            
                            @if($filter == 'trashed')
                            <th width="180">Info Penghapusan</th>
                            <th width="150">Aksi</th>
                            @else
                            <th width="150">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $p)
                            <tr @if($p->trashed()) class="table-secondary text-muted" @endif>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->user->email ?? $p->user->nama ?? '-' }}</td> 
                                <td>{{ $p->no_wa }}</td>
                                <td>{{ Str::limit($p->alamat, 50) }}</td>
                                
                                @if($p->trashed())
                                    <td class="text-center">
                                        {{-- Menampilkan Deleted By (Interaktif) --}}
                                        <span class="badge badge-danger">Dihapus</span>
                                        <small>Oleh: {{ $p->deletedByUser->nama ?? 'System' }}</small><br>
                                        <small>{{ $p->deleted_at?->format('d/m/Y H:i') ?? '-' }}</small>
                                    </td>
                                @endif
                                
                                <td class="text-center">
                                    @if($p->trashed())
                                        
                                        {{-- RESTORE --}}
                                        <form action="{{ route('admin.pemilik.restore', $p->idpemilik) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin mengembalikan data {{ $p->nama }}?')">
                                            @csrf
                                            @method('PUT') 
                                            <button class="btn btn-sm btn-info" title="Restore"><i class="fas fa-undo"></i></button>
                                        </form>
                                        
                                        {{-- FORCE DELETE --}}
                                        <form action="{{ route('admin.pemilik.forceDelete', $p->idpemilik) }}" method="POST" class="d-inline" onsubmit="return confirm('PERINGATAN! Hapus permanen Pemilik {{ $p->nama }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Hapus Permanen"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    @else
                                        {{-- EDIT --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $p->idpemilik }}" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        {{-- SOFT DELETE --}}
                                        <form action="{{ route('admin.pemilik.destroy', $p->idpemilik) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pemilik {{ $p->nama }}? Data akan dipindahkan ke tempat sampah.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus Sementara"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit (disertakan di sini) --}}
                            <div class="modal fade" id="editModal{{ $p->idpemilik }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('admin.pemilik.update', $p->idpemilik) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Pemilik: {{ $p->nama }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Nama Pemilik</label>
                                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $p->nama) }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>User</label>
                                                    {{-- Gunakan $p->user->iduser sebagai selected, dan gabungkan $users dan $p->user untuk pilihan --}}
                                                    <select name="iduser" class="form-control" required>
                                                        <option value="{{ $p->iduser }}" selected>{{ $p->user->nama }} ({{ $p->user->email }}) - Saat Ini</option>
                                                        {{-- Tampilkan user yang belum terpakai --}}
                                                        @foreach ($users as $u)
                                                            <option value="{{ $u->iduser }}">
                                                                {{ $u->nama }} ({{ $u->email }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label>No WhatsApp</label>
                                                    <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa', $p->no_wa) }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Alamat</label>
                                                    <textarea name="alamat" class="form-control" required>{{ old('alamat', $p->alamat) }}</textarea>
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
                                <td colspan="{{ $filter == 'trashed' ? '6' : '5' }}" class="text-center text-muted">
                                    <i class="fas fa-info-circle"></i> Tidak ada data pemilik {{ $filter == 'trashed' ? 'yang dihapus.' : 'saat ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $list->appends(['filter' => $filter, 'search' => $search ?? ''])->links('vendor.pagination.bootstrap-4') }}
                </div>
            </div>
        </div>
        
    </div>
</section>

{{-- Modal Tambah --}}
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('admin.pemilik.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pemilik Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Pemilik (Nama Kontak)</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label>Akun User</label>
                        {{-- Dropdown hanya menampilkan user yang belum terpakai --}}
                        <select name="iduser" class="form-control @error('iduser') is-invalid @enderror" required>
                            <option value="">-- Pilih User --</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->iduser }}" {{ old('iduser') == $u->iduser ? 'selected' : '' }}>
                                    {{ $u->nama }} ({{ $u->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('iduser')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label>No WhatsApp</label>
                        <input type="text" name="no_wa" class="form-control @error('no_wa') is-invalid @enderror" value="{{ old('no_wa') }}" required>
                        @error('no_wa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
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