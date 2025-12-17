@extends('layouts.lte_perawat')

@section('title', 'Detail Pasien: ' . $pet->nama)

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Detail Pasien: {{ $pet->nama }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            {{-- KOLOM KIRI: DATA PASIEN & PEMILIK --}}
            <div class="col-md-4">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <h3 class="profile-username text-center">{{ $pet->nama }}</h3>
                        <p class="text-muted text-center">{{ $pet->jenis_hewan }} ({{ $pet->ras_hewan }})</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>Pemilik</b> <a class="float-right">{{ $pet->owner->nama ?? 'N/A' }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>Usia</b> <a class="float-right">{{ $pet->usia_tahun ?? 0 }} Tahun</a>
                            </li>
                            <li class="list-group-item">
                                <b>Tanggal Lahir</b> <a class="float-right">{{ $pet->tanggal_lahir ?? '-' }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>Warna/Ciri</b> <a class="float-right">{{ $pet->warna_bulu ?? '-' }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: RIWAYAT REKAM MEDIS --}}
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header p-2">
                        <h3 class="card-title">Riwayat Rekam Medis ({{ $pet->rekamMedis->count() }} Kasus)</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($pet->rekamMedis as $rm)
                        <div class="callout callout-secondary">
                            <h4>
                                <a href="{{ route('perawat.rekam_medis.show', $rm->idrekam_medis) }}">
                                    Kasus #RM{{ $rm->idrekam_medis }}
                                </a>
                                <small class="float-right text-muted">{{ $rm->created_at->format('d M Y, H:i') }}</small>
                            </h4>
                            <p>
                                **Anamnesa Awal:** {{ Str::limit($rm->anamnesa ?? 'Belum ada catatan awal', 100) }}<br>
                                **Diagnosis Akhir:** {{ $rm->diagnosis_akhir ?? 'Belum terdiagnosis' }}<br>
                                **Dokter Pencatat:** {{ $rm->doctor->name ?? 'N/A' }}
                            </p>
                        </div>
                        @empty
                        <div class="alert alert-info text-center">
                            Belum ada riwayat rekam medis untuk pasien ini.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection