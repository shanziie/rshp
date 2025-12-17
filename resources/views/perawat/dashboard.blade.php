@extends('layouts.lte_perawat') 

@section('title', 'Dashboard Perawat')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">🏥 Dashboard Perawat</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            
            {{-- BOX 1: PASIEN RAWAT INAP --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $pasienRawatInap ?? 0 }}</h3> 
                        <p>Pasien Rawat Inap/Observasi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-procedures"></i>
                    </div>
                    {{-- Ganti rute ini ke rute daftar pasien rawat inap jika ada --}}
                    <a href="{{ route('perawat.pasien.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
            {{-- BOX 2: ANTRIAN AKTIF --}}
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $jumlahPasienAktif ?? 0 }}</h3>
                        <p>Antrian Aktif Hari Ini (W/P)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    {{-- Arahkan ke rute daftar pasien yang lebih detail --}}
                    <a href="{{ route('perawat.pasien.index') }}" class="small-box-footer">Lihat Antrian <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            
        </div>
        
        <div class="callout callout-info">
            <h5>Selamat Datang, Ners {{ $user->nama ?? 'Perawat' }}!</h5>
            <p>Silakan cek daftar antrian pasien yang menunggu di bawah ini.</p>
        </div>
        
        {{-- MEMANGGIL PARTIAL VIEW DENGAN DATA ANTRIAN AKTIF --}}
        {{-- Di sinilah error Undefined variable terjadi jika variabel di dalam partial salah --}}
        @include('perawat.partials.antrian_aktif') 
        
    </div>
</section>
@endsection