@extends('layouts.lte.main')

@section('title', 'Kode Tindakan/Terapi')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">💉 Daftar Kode Tindakan & Terapi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kode Tindakan</li>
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
                <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" href="{{ route('admin.kode_tindakan_terapi.index', ['filter'=>'all', 'search'=>$search, 'idkategori'=>$kategoriId, 'idkategori_klinis'=>$kategoriKlinisId]) }}">Semua Data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" href="{{ route('admin.kode_tindakan_terapi.index', ['filter'=>'trashed', 'search'=>$search, 'idkategori'=>$kategoriId, 'idkategori_klinis'=>$kategoriKlinisId]) }}">Sampah (Dihapus)</a>
            </li>
        </ul>

        {{-- Filter Search & Dropdown --}}
        <form method="GET" class="mb-3">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="row mb-2">
                <div class="col-md-4">
                    {{-- Filter Kategori --}}
                    <select name="idkategori" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->idkategori }}" {{ $kategoriId == $k->idkategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    {{-- Filter Kategori Klinis --}}
                    <select name="idkategori_klinis" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori Klinis --</option>
                        @foreach($kategoriKlinisList as $kk)
                            <option value="{{ $kk->idkategori_klinis }}" {{ $kategoriKlinisId == $kk->idkategori_klinis ? 'selected' : '' }}>{{ $kk->nama_kategori_klinis }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari Kode atau Deskripsi...">
                        <div class="input-group-append">
                            <button class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
                            @if($search || $kategoriId || $kategoriKlinisId)
                                <a href="{{ route('admin.kode_tindakan_terapi.index', ['filter'=>$filter]) }}" class="btn btn-danger"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>

        {{-- Alert Success/Error --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">Validasi gagal. Cek input Anda.</div>
        @endif

        {{-- Card Table --}}
        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title text-white">Daftar Kode Tindakan/Terapi</h3>
                <div class="card-tools">
                    @if($filter != 'trashed')
                      <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah Kode
                      </button>
                    @endif
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="80">Kode</th>
                            <th width="200">Kategori</th>
                            <th width="150">Jenis Tindakan</th>
                            <th>Deskripsi</th>
                            @if($filter == 'trashed')
                                <th width="150">Dihapus Oleh</th>
                            @endif
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $item)
                            <tr @if($item->trashed()) class="table-danger" @endif>
                                <td class="text-center">{{ $item->kode }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->kategoriKlinis->nama_kategori_klinis ?? '-' }}</td>
                                <td>{{ $item->deskripsi_tindakan_terapi }}</td>
                                
                                @if($filter == 'trashed')
                                    <td>{{ $item->deletedByUser->nama ?? 'Sistem' }}</td>
                                @endif
                                
                                <td class="text-center">
                                    @if($item->trashed())
                                        {{-- Tombol Restore --}}
                                        <form action="{{ route('admin.kode_tindakan_terapi.restore', $item->idkode_tindakan_terapi) }}" 
                                            method="POST" 
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin mengembalikan kode {{ $item->kode }}?')">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-success btn-sm" title="Kembalikan"><i class="fas fa-trash-restore"></i></button>
                                        </form>
                                        
                                        {{-- Tombol Force Delete --}}
                                        <form action="{{ route('admin.kode_tindakan_terapi.forceDelete', $item->idkode_tindakan_terapi) }}" 
                                            method="POST" 
                                            class="d-inline" 
                                            onsubmit="return confirm('Yakin hapus PERMANEN? Data tidak bisa kembali!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus Permanen"><i class="fas fa-times"></i></button>
                                        </form>
                                    @else
                                        {{-- Tombol Edit --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $item->idkode_tindakan_terapi }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        {{-- Tombol Soft Delete --}}
                                        <form action="{{ route('admin.kode_tindakan_terapi.destroy', $item->idkode_tindakan_terapi) }}" 
                                            method="POST" 
                                            class="d-inline" 
                                            onsubmit="return confirm('Hapus sementara kode {{ $item->kode }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            
                            {{-- Modal Edit (di dalam loop) --}}
                            @include('admin.kode_tindakan_terapi.edit_modal', ['item' => $item, 'kategoris' => $kategoris, 'kategoriKlinisList' => $kategoriKlinisList])

                        @empty
                            <tr>
                                <td colspan="{{ $filter == 'trashed' ? '6' : '5' }}" class="text-center text-muted py-3">Tidak ada data Kode Tindakan/Terapi yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if ($list instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer clearfix">
                {{ $list->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>

    </div>
</section>

{{-- MODAL TAMBAH --}}
@include('admin.kode_tindakan_terapi.create_modal', ['kategoris' => $kategoris, 'kategoriKlinisList' => $kategoriKlinisList])

@endsection
