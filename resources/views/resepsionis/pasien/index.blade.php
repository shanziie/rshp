@extends('layouts.lte_resepsionis') 

@section('title', 'Manajemen Pasien & Klien')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>🧑‍⚕️ Manajemen Pasien & Klien</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('resepsionis.pasien.create') }}" class="btn btn-success">
                <i class="fas fa-plus-circle"></i> Tambah Pasien Baru
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Hewan Peliharaan dan Pemilik</h3>
            <div class="card-tools">
                <form action="{{ route('resepsionis.pasien.index') }}" method="GET">
                    <div class="input-group input-group-sm" style="width: 300px;">
                        <input type="text" name="search" class="form-control float-right" placeholder="Cari Pet/Pemilik" value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="width: 5%">ID Pet</th>
                        <th>Nama Pet</th>
                        <th>Jenis/Ras</th>
                        <th>Jenis Kelamin</th>
                        <th>Pemilik (Klien)</th>
                        <th>No. Kontak</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $pet)
                    <tr>
                        <td>{{ $pet->idpet }}</td>
                        <td>
                            <strong>{{ $pet->nama }}</strong>
                        </td>
                        <td>
                            {{ $pet->ras->jenisHewan->nama_jenis_hewan ?? '-' }} / {{ $pet->ras->nama_ras ?? '-' }}
                        </td>
                        <td>{{ $pet->jenis_kelamin == 'J' ? 'Jantan' : 'Betina' }}</td>
                        <td>
                            {{ $pet->pemilik->user->nama ?? 'N/A' }}
                        </td>
                        <td>{{ $pet->pemilik->no_wa ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('resepsionis.pasien.edit', $pet->idpet) }}" class="btn btn-sm btn-warning" title="Edit Data Pasien">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('resepsionis.pasien.destroy', $pet->idpet) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data Pet ini? Pemilik tidak terhapus jika masih punya Pet lain.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus Data Pet">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data pasien dan pemilik belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            {{ $list->links() }}
        </div>
    </div>
</div>
@endsection