@extends('layouts.lte.main')

@section('title', 'Data Hewan')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">🐾 Data Hewan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hewan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ $filter=='all' ? 'active' : '' }}" href="{{ route('admin.pet.index', ['filter'=>'all']) }}">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $filter=='trashed' ? 'active' : '' }}" href="{{ route('admin.pet.index', ['filter'=>'trashed']) }}">Hapus Sementara</a>
            </li>
        </ul>

        {{-- Filter Search --}}
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama hewan...">
                </div>
                <div class="col-md-3">
                    <select name="pemilik" class="form-control">
                        <option value="">-- Filter Pemilik --</option>
                        @foreach($pemiliks as $p)
                            <option value="{{ $p->idpemilik }}" {{ $pemilik_id == $p->idpemilik ? 'selected' : '' }}>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="ras" class="form-control">
                        <option value="">-- Filter Ras --</option>
                        @foreach($rasHewans as $r)
                            <option value="{{ $r->idras_hewan }}" {{ $ras_id == $r->idras_hewan ? 'selected' : '' }}>{{ $r->nama_ras }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>

        {{-- Card Table --}}
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">Daftar Hewan</h3>
                <div class="card-tools">
                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#tambahModal">
                        <i class="fas fa-plus"></i> Tambah Hewan
                    </button>
                </div>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nama Hewan</th>
                            <th>Pemilik</th>
                            <th>Ras</th>
                            <th>Tanggal Lahir</th>
                            <th>Warna/Tanda</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th width="250">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pets as $pet)
                            <tr @if($pet->trashed()) class="table-danger" @endif>
                                <td>{{ $pet->nama }}</td>
                                <td>{{ $pet->pemilik->nama ?? '-' }}</td>
                                <td>{{ $pet->ras->nama_ras ?? '-' }}</td>
                                <td>{{ $pet->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $pet->warna_tanda ?? '-' }}</td>
                                <td>{{ $pet->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td class="text-center">
                                    @if($pet->trashed())
                                        <span class="badge badge-danger">Deleted</span><br>
                                        <small>Deleted at: {{ $pet->deleted_at?->format('d-m-Y H:i') ?? '-' }}</small><br>
                                        <small>Deleted by: {{ $pet->deletedByUser?->nama ?? '-' }}</small>
                                    @else
                                        <span class="badge badge-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pet->trashed())
                                        {{-- FORM RESTORE - PERBAIKAN DI SINI --}}
                                        <form action="{{ route('admin.pet.restore', $pet->idpet) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin mengembalikan {{ $pet->nama }}?')">
                                            @csrf
                                            @method('PUT') {{-- <--- PERBAIKAN KRITIS DITAMBAHKAN --}}
                                            <button class="btn btn-success btn-sm">Restore</button>
                                        </form>
                                        {{-- END FORM RESTORE --}}

                                        <form action="{{ route('admin.pet.forceDelete', $pet->idpet) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen {{ $pet->nama }}? Data tidak bisa dikembalikan!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                                        </form>
                                    @else
                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $pet->idpet }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.pet.destroy', $pet->idpet) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sementara {{ $pet->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- Modal Edit (Diletakkan di luar loop agar tidak duplikat id) --}}
                            {{-- Catatan: Agar modal ini berfungsi, pastikan hanya di-render sekali jika Anda menggunakan pagination --}}
                            @if(!$pet->trashed())
                            <div class="modal fade" id="editModal{{ $pet->idpet }}">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.pet.update', $pet->idpet) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Hewan</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Nama Hewan</label>
                                                    <input type="text" name="nama" class="form-control" value="{{ $pet->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Pemilik</label>
                                                    <select name="idpemilik" class="form-control" required>
                                                        @foreach($pemiliks as $pemilik)
                                                            <option value="{{ $pemilik->idpemilik }}" {{ $pemilik->idpemilik == $pet->idpemilik ? 'selected' : '' }}>
                                                                {{ $pemilik->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Ras Hewan</label>
                                                    <select name="idras_hewan" class="form-control" required>
                                                        @foreach($rasHewans as $ras)
                                                            <option value="{{ $ras->idras_hewan }}" {{ $ras->idras_hewan == $pet->idras_hewan ? 'selected' : '' }}>
                                                                {{ $ras->nama_ras }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Tanggal Lahir</label>
                                                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ $pet->tanggal_lahir?->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Warna/Tanda</label>
                                                    <input type="text" name="warna_tanda" class="form-control" value="{{ $pet->warna_tanda }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label>Jenis Kelamin</label>
                                                    <select name="jenis_kelamin" class="form-control" required>
                                                        <option value="L" {{ $pet->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                        <option value="P" {{ $pet->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                                    </select>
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
                            {{-- End Modal Edit --}}

                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data hewan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{-- Tambahkan Pagination jika menggunakan paginate() di Controller --}}
                {{-- @if (method_exists($pets, 'links'))
                    <div class="mt-3">
                        {{ $pets->links('pagination::bootstrap-4') }}
                    </div>
                @endif --}}
            </div>
        </div>

    </div>
</section>

{{-- Modal Tambah (Diletakkan di luar loop) --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.pet.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Hewan</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Hewan</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama hewan" required>
                    </div>
                    <div class="mb-3">
                        <label>Pemilik</label>
                        <select name="idpemilik" class="form-control" required>
                            <option value="">-- Pilih Pemilik --</option>
                            @foreach($pemiliks as $pemilik)
                                <option value="{{ $pemilik->idpemilik }}">{{ $pemilik->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Ras Hewan</label>
                        <select name="idras_hewan" class="form-control" required>
                            <option value="">-- Pilih Ras Hewan --</option>
                            @foreach($rasHewans as $ras)
                                <option value="{{ $ras->idras_hewan }}">{{ $ras->nama_ras }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Warna/Tanda</label>
                        <input type="text" name="warna_tanda" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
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