@extends('layouts.lte_resepsionis') 

@section('title', 'Dashboard Resepsionis')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">🛎️ Dashboard Resepsionis</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalPemilik ?? 0 }}</h3>
                        <p>Total Data Klien</p>
                    </div>
                    <div class="icon"> <i class="fas fa-users"></i> </div>
                    <a href="{{ route('resepsionis.pasien.index') }}" class="small-box-footer">Kelola Klien <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $antrianHariIni ?? 0 }}</h3> 
                        <p>Antrian Aktif Hari Ini</p>
                    </div>
                    <div class="icon"> <i class="fas fa-clipboard-list"></i> </div>
                    <a href="{{ route('resepsionis.reservasi.index') }}" class="small-box-footer">Lihat Antrian <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <div class="callout callout-warning mb-4">
            <h5>Halo, {{ Auth::user()->nama ?? Auth::user()->name ?? 'Receptions' }}!</h5>
            <p>Siap melayani pendaftaran pasien hari ini? Semangat!</p>
        </div>
        
        {{-- DAFTAR ANTRIAN AKTIF HARI INI --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Antrian Aktif Terkini</h3>
                <div class="card-tools">
                    <a href="{{ route('resepsionis.reservasi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 5%">No.</th>
                            <th>Pet (Pasien)</th>
                            <th>Pemilik</th>
                            <th>Waktu Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antrianAktif as $antrian)
                        <tr>
                            <td><span class="badge badge-primary">{{ $antrian->no_urut }}</span></td>
                                <td>{{ $antrian->pet_name }}</td>
                                <td>{{ $antrian->owner_name }}</td>
                                <td>{{ $antrian->waktu_formatted }}</td>
                            <td>
                                <span class="badge badge-{{ $antrian->status == 'P' ? 'warning' : 'info' }}">
                                    {{ $antrian->status == 'P' ? 'Proses' : 'Menunggu' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada antrian yang sedang aktif.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</section>
@endsection