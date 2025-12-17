@extends('layouts.lte_dokter')
{{-- Pastikan nama layout ini benar: layouts/lte_dokter.blade.php --}}

@section('title', 'Dashboard Dokter')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">🩺 Dashboard Dokter</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        
        <div class="callout callout-info">
            {{-- Menggunakan Auth::user() karena informasi dokter selalu tersedia --}}
            <h5>Selamat Bertugas, Dr. {{ Auth::user()->name ?? 'Dokter' }}!</h5> 
            <p>Berikut ringkasan statistik dan antrian pasien Anda saat ini.</p>
        </div>
        
        {{-- STATISTIC BOXES (SMALL BOX) --}}
        <div class="row">
            
            {{-- BOX 1: RESERVASI HARI INI --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        {{-- Variabel dari Controller: $pasienHariIni --}}
                        <h3>{{ $pasienHariIni ?? 0 }}</h3> 
                        <p>Reservasi/Janji Temu Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    {{-- Rute menuju daftar antrian lengkap --}}
                    <a href="{{ route('dokter.rekam_medis.antrian') }}" class="small-box-footer">Lihat Antrian <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            {{-- BOX 2: TOTAL PASIEN HEWAN --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        {{-- Variabel dari Controller: $petCount --}}
                        <h3>{{ $petCount ?? 0 }}</h3>
                        <p>Total Pasien (Hewan)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-paw"></i>
                    </div>
                    {{-- Rute menuju daftar semua pasien --}}
                    <a href="{{ route('dokter.pasien.index') }}" class="small-box-footer">Lihat Daftar Pasien <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            {{-- BOX 3: TOTAL RIWAYAT MEDIS DIBUAT --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        {{-- Variabel dari Controller: $konsultasi --}}
                        <h3>{{ $konsultasi ?? 0 }}</h3>
                        <p>Total Konsultasi/Tindakan (Oleh Anda)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    {{-- Rute menuju riwayat medis yang pernah dicatat --}}
                    <a href="{{ route('dokter.pasien.index') }}?filter=riwayat" class="small-box-footer">Lihat Riwayat <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            {{-- BOX 4: TOTAL PEMILIK --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        {{-- Variabel dari Controller: $pemilikCount --}}
                        <h3>{{ $pemilikCount ?? 0 }}</h3>
                        <p>Total Pemilik Terdaftar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <a href="{{ route('dokter.pasien.index') }}" class="small-box-footer">Lihat Semua Data <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        {{-- TABEL PASIEN ANTRIAN TERBARU --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header border-transparent">
                        <h3 class="card-title">Antrian Pasien Terbaru (Hari Ini)</h3>
                        <div class="card-tools">
                             <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                 <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table m-0">
                                <thead>
                                    <tr>
                                        <th>ID Reservasi</th>
                                        <th>Nama Pasien (Jenis)</th>
                                        <th>Usia</th>
                                        <th>Keluhan Singkat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Variabel dari Controller: $pasien (data antrian yang sudah ditransformasi) --}}
                                    @forelse($pasien as $p)
                                    <tr>
                                        <td><a href="{{ route('dokter.rekam_medis.catat', $p->idreservasi) }}">RSV-{{ $p->idreservasi }}</a></td>
                                        <td>{{ $p->nama_pasien }}</td>
                                        <td>{{ $p->usia }}</td>
                                        <td>{{ $p->keluhan }}</td>
                                        <td>
                                            {{-- Rute menuju halaman pencatatan rekam medis --}}
                                            <a href="{{ route('dokter.rekam_medis.catat', $p->idreservasi) }}" class="btn btn-xs btn-danger">
                                                <i class="fas fa-stethoscope"></i> Mulai/Lanjut
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Tidak ada pasien di antrian aktif saat ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer clearfix">
                        <a href="{{ route('dokter.rekam_medis.antrian') }}" class="btn btn-sm btn-secondary float-right">Lihat Semua Antrian</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection