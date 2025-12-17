@extends('layouts.lte.main')

@section('title', 'Ras Hewan')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">🐕 Manajemen Ras Hewan</h1>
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
                           href="{{ route('admin.ras_hewan.index', ['filter' => 'all', 'search' => $search, 'idjenis_hewan' => $jenisHewanId]) }}">
                           {{-- Menggunakan $jenisHewanId --}}
                            Semua Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filter == 'trashed' ? 'active' : '' }}" 
                           href="{{ route('admin.ras_hewan.index', ['filter' => 'trashed', 'search' => $search, 'idjenis_hewan' => $jenisHewanId]) }}">
                           {{-- Menggunakan $jenisHewanId --}}
                            Sampah (Dihapus) 
                            {{-- $list adalah paginator, hitung trashed dari koleksi --}}
                            ({{ $list->getCollection()->filter(fn($item) => $item->trashed())->count() }}) 
                        </a>
                    </li>
                </ul>
                
                {{-- SEARCH, FILTER JENIS, & TOMBOL TAMBAH --}}
                <div class="d-flex justify-content-between align-items-center p-3">
                    
                    <form action="{{ route('admin.ras_hewan.index') }}" method="GET" class="form-inline">
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        
                        {{-- FILTER JENIS HEWAN --}}
                        <select name="idjenis_hewan" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="">-- Filter Jenis Hewan --</option>
                            {{-- NAMA VARIABEL DIKOREKSI DARI $jenisHewan MENJADI $jenisHewanList --}}
                            @foreach ($jenisHewanList as $j)
                                <option value="{{ $j->idjenis_hewan }}"
                                    {{-- NAMA VARIABEL DIKOREKSI DARI $jenis_id MENJADI $jenisHewanId --}}
                                    {{ $jenisHewanId == $j->idjenis_hewan ? 'selected' : '' }}> 
                                    {{ $j->nama_jenis_hewan }}
                                </option>
                            @endforeach
                        </select>

                        {{-- SEARCH FORM --}}
                        <div class="input-group input-group-sm">
                            <input type="text" 
                                    name="search" 
                                    class="form-control" 
                                    placeholder="Cari Nama Ras..." 
                                    value="{{ $search }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                {{-- NAMA VARIABEL DIKOREKSI DARI $jenis_id MENJADI $jenisHewanId --}}
                                @if ($search || $jenisHewanId)
                                <a href="{{ route('admin.ras_hewan.index', ['filter' => $filter]) }}" class="btn btn-danger">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    {{-- TOMBOL TAMBAH (Hanya muncul di tab 'all') --}}
                    @if ($filter == 'all')
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah Ras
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
                
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th width="200">Jenis Hewan</th>
                            <th>Ras</th>
                            <th width="80">Jumlah Pet</th>
                            @if ($filter == 'trashed')
                            <th>Dihapus Pada</th>
                            <th width="150">Aksi</th>
                            @else
                            <th width="180">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            // Mengelompokkan data (list adalah Paginator, kita ambil collection-nya)
                            $grouped = $list->getCollection()->groupBy(function($item) {
                                return $item->jenisHewan->nama_jenis_hewan ?? 'Jenis Tidak Dikenal';
                            });
                        @endphp

                        @forelse ($grouped as $jenis => $rasArray)
                            @foreach ($rasArray as $index => $ras)
                                <tr class="{{ $ras->trashed() ? 'table-secondary text-muted' : '' }}">
                                    @if ($index === 0)
                                        <td rowspan="{{ count($rasArray) }}" class="text-center align-middle fw-bold">
                                            {{ $jenis }}
                                        </td>
                                    @endif

                                    <td>{{ $ras->nama_ras }}</td>
                                    <td class="text-center">
                                        {{-- Hitung jumlah Pet menggunakan relasi pets() --}}
                                        <span class="badge badge-info">{{ $ras->pets->count() }}</span>
                                    </td>
                                    
                                    {{-- KOLOM TAMBAHAN JIKA TRASHED --}}
                                    @if ($ras->trashed())
                                    <td>{{ $ras->deleted_at->format('d/m/Y H:i') }}</td>
                                    @endif

                                    <td class="text-center">

                                        @if ($ras->trashed())
                                            {{-- RESTORE --}}
                                            <form action="{{ route('admin.ras_hewan.restore', $ras->idras_hewan) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin mengembalikan ras {{ $ras->nama_ras }}?')">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-sm btn-info" title="Restore">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>

                                            {{-- FORCE DELETE --}}
                                            <form action="{{ route('admin.ras_hewan.forceDelete', $ras->idras_hewan) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('YAKIN HAPUS PERMANEN DATA INI? Tindakan ini tidak dapat dibatalkan!')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" title="Hapus Permanen">
                                                    <i class="fas fa-times-circle"></i>
                                                </button>
                                            </form>
                                        @else
                                            {{-- EDIT (Modal) --}}
                                            <button class="btn btn-sm btn-warning"
                                                     data-toggle="modal"
                                                     data-target="#editModal{{ $ras->idras_hewan }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- SOFT DELETE --}}
                                            <form action="{{ route('admin.ras_hewan.destroy', $ras->idras_hewan) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus ras {{ $ras->nama_ras }}? Data akan dipindahkan ke tempat sampah.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" title="Hapus Sementara">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                @if(!$ras->trashed())
                                <div class="modal fade" id="editModal{{ $ras->idras_hewan }}">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('admin.ras_hewan.update', $ras->idras_hewan) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Ras Hewan</h5>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label>Jenis Hewan</label>
                                                        <select name="idjenis_hewan" class="form-control" required>
                                                            {{-- NAMA VARIABEL DIKOREKSI DARI $jenisHewan MENJADI $jenisHewanList --}}
                                                            @foreach ($jenisHewanList as $j)
                                                                <option value="{{ $j->idjenis_hewan }}"
                                                                    {{ $j->idjenis_hewan == $ras->idjenis_hewan ? 'selected' : '' }}>
                                                                    {{ $j->nama_jenis_hewan }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Nama Ras</label>
                                                        <input type="text"
                                                                name="nama_ras"
                                                                class="form-control"
                                                                value="{{ $ras->nama_ras }}"
                                                                required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @endif
                                {{-- END MODAL EDIT --}}
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="{{ $filter == 'trashed' ? '5' : '4' }}" class="text-center text-muted">
                                    Tidak ada data ras hewan {{ $filter == 'trashed' ? 'yang dihapus' : '' }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $list->withQueryString()->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

    </div>
</section>

{{-- MODAL TAMBAH (Disarankan menggunakan $jenisHewanList) --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.ras_hewan.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Ras Hewan Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Jenis Hewan</label>
                        <select name="idjenis_hewan" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            {{-- NAMA VARIABEL DIKOREKSI DARI $jenisHewan MENJADI $jenisHewanList --}}
                            @foreach ($jenisHewanList as $j) 
                                <option value="{{ $j->idjenis_hewan }}">{{ $j->nama_jenis_hewan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Nama Ras</label>
                        <input type="text" name="nama_ras" class="form-control" placeholder="Contoh: Bulldog" required>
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