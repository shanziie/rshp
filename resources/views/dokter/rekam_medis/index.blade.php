@extends('layouts.lte_dokter')
@section('title', 'Daftar Rekam Medis')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Pemeriksaan</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tgl Periksa</th>
                    <th>Nama Hewan</th>
                    <th>Jenis/Ras</th>
                    <th>Pemilik</th>
                    <th>Diagnosa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekamMedis as $rm)
                <tr>
                    {{-- Akses data via relasi berantai --}}
                    <td>{{ \Carbon\Carbon::parse($rm->created_at)->format('d M Y') }}</td>
                    <td>{{ $rm->temuDokter->pet->nama ?? '-' }}</td>
                    <td>
                        {{ $rm->temuDokter->pet->ras->jenisHewan->nama_jenis_hewan ?? '' }} - 
                        {{ $rm->temuDokter->pet->ras->nama_ras ?? '' }}
                    </td>
                    <td>
                        {{-- Pemilik -> User -> Nama --}}
                        {{ $rm->temuDokter->pet->pemilik->user->nama ?? 'Guest' }}
                    </td>
                    <td>{{ Str::limit($rm->diagnosa, 50) }}</td>
                    <td>
                        <a href="{{ route('dokter.rekam_medis.show', $rm->idrekam_medis) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Detail & Obat
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection