@extends('layouts.lte_pemilik') {{-- Menggunakan layout yang disatukan --}}

@section('title', 'Riwayat Rekam Medis')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-12">
            <h1>🩺 Riwayat Rekam Medis Pet</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Kunjungan Medis</h3>
        </div>
        
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Pet (Hewan)</th>
                        <th>Dokter Pemeriksa</th>
                        <th>Diagnosa</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat_medis as $rm)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        {{-- rm->created_at adalah tanggal rekam medis dicatat --}}
                        <td>{{ $rm->created_at?->format('d M Y H:i') }}</td> 
                        
                        {{-- Mengakses data Pet melalui TemuDokter --}}
                        <td>{{ $rm->temuDokter->pet->nama ?? 'N/A' }} ({{ $rm->temuDokter->pet->ras->jenisHewan->nama_jenis_hewan ?? 'N/A' }})</td>
                        
                        {{-- Mengakses data Dokter melalui RoleUser --}}
                        <td>{{ $rm->dokterPemeriksa->user->nama ?? 'N/A' }}</td>
                        
                        <td>{{ Str::limit($rm->diagnosa, 50) ?? 'Belum ada diagnosa' }}</td>
                        
                        <td class="text-center">
                            <a href="{{ route('pemilik.rekam_medis.show', $rm->idrekam_medis) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada riwayat rekam medis untuk hewan Anda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            {{ $riwayat_medis->links() }}
        </div>
    </div>
</div>
@endsection