@extends('layouts.lte_perawat') 

@section('title', 'Dashboard Perawat')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2 class="mb-3">Antrian Aktif Hari Ini ({{ $jumlahPasienAktif ?? 0 }})</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-valign-middle">
            <thead>
                <tr>
                    <th style="width: 5%">No.</th>
                    <th>Waktu Daftar</th>
                    <th>Hewan (Pasien)</th>
                    <th>Pemilik</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antrianAktif as $antrian)
                <tr>
                    <td>{{ $antrian->no_urut }}</td>
                    <td>{{ $antrian->waktu_daftar?->format('H:i') }}</td>
                    <td>{{ $antrian->pet->nama ?? '-' }} ({{ $antrian->pet->ras->nama_ras ?? '-' }})</td>
                    <td>{{ $antrian->pet->pemilik->user->nama ?? '-' }}</td>
                    <td><span class="badge badge-{{ $antrian->status == 'P' ? 'info' : 'warning' }}">{{ $antrian->status == 'P' ? 'Diproses' : 'Menunggu' }}</span></td>
                    <td>
                        <a href="{{ route('perawat.rekam_medis.catat', $antrian->idreservasi_dokter) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-notes-medical"></i> Catat Tindakan
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada antrian pasien yang aktif saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection