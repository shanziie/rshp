{{-- resources/views/pemilik/dashboard.blade.php --}}
@extends('layouts.lte_pemilik')

@section('title', 'Dashboard Pemilik')

@section('content')
<div class="container-fluid">
    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="row">
        {{-- Statistik 1: Total Hewan --}}
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalPet ?? 0 }}</h3>
                    <p>Total Hewan Saya</p>
                </div>
                <a href="{{ route('pemilik.profile.index') }}" class="small-box-footer">Lihat Semua Pet <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        
        {{-- Statistik 2: Reservasi Aktif --}}
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $reservasiAktif ?? 0 }}</h3>
                    <p>Reservasi Aktif</p>
                </div>
                <a href="{{ route('pemilik.reservasi.index', ['filter' => 'aktif']) }}" class="small-box-footer">Cek Jadwal <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    {{-- Card Daftar Hewan --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">Daftar Hewan Saya</h3></div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Ras</th>
                        <th>Umur</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listPet ?? [] as $pet)
                    <tr>
                        <td>{{ $pet->nama }}</td>
                        <td>{{ $pet->ras->nama_ras ?? '-' }}</td>
                        <td>{{ $pet->umur_lengkap }}</td>
                        <td>
                            <a href="{{ route('pemilik.profile.index', ['pet_id' => $pet->idpet]) }}" class="btn btn-sm btn-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada hewan terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection