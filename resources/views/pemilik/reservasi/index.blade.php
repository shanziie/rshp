{{-- resources/views/pemilik/reservasi/index.blade.php --}}
@extends('layouts.lte_pemilik')

@section('title', 'Jadwal Temu Dokter')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header p-0 pt-1">
            {{-- Tabs Filter --}}
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $filter=='aktif' ? 'active' : '' }}" 
                       href="{{ route('pemilik.reservasi.index', ['filter'=>'aktif']) }}">
                        <i class="fas fa-clock"></i> Aktif/Menunggu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $filter=='riwayat' ? 'active' : '' }}" 
                       href="{{ route('pemilik.reservasi.index', ['filter'=>'riwayat']) }}">
                        <i class="fas fa-history"></i> Riwayat Kunjungan
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No. Antrian</th>
                        <th>Pet</th>
                        <th>Waktu Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $r)
                    <tr>
                        <td>{{ $r->no_urut ?? '-' }}</td>
                        <td>{{ $r->pet->nama ?? '-' }} ({{ $r->pet->ras->nama_ras ?? '-' }})</td>
                        <td>{{ $r->waktu_daftar?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($r->status == 'W')
                                <span class="badge badge-warning">Menunggu</span>
                            @elseif ($r->status == 'P')
                                <span class="badge badge-info">Sedang Diproses</span>
                            @elseif ($r->status == 'S')
                                <span class="badge badge-success">Selesai</span>
                            @else
                                <span class="badge badge-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pemilik.rekam_medis.show', $r->rekamMedis->idrekam_medis ?? 0) }}" 
                               class="btn btn-sm btn-secondary @if(!$r->rekamMedis) disabled @endif">
                                Detail Medis
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada jadwal temu dokter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">
                {{ $list->links() }}
            </div>
        </div>
    </div>
</div>
@endsection