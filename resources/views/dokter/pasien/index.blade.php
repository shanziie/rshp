@extends('layouts.lte_dokter')

@section('title', 'Data Pasien')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-paw mr-1"></i> Data Pasien (Hewan)
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 20%">Nama Hewan</th>
                            <th style="width: 15%">Jenis & Ras</th>
                            <th style="width: 10%">Gender</th>
                            <th style="width: 15%">Umur</th>
                            <th style="width: 15%">Warna/Tanda</th>
                            <th style="width: 20%">Pemilik & Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasien as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            
                            {{-- Nama Hewan --}}
                            <td class="font-weight-bold">{{ $p->nama }}</td>
                            
                            {{-- Jenis & Ras --}}
                            <td>
                                <span class="badge badge-info">
                                    {{ $p->ras->jenisHewan->nama_jenis_hewan ?? '-' }}
                                </span>
                                <br>
                                <small class="text-muted">{{ $p->ras->nama_ras ?? '-' }}</small>
                            </td>

                            {{-- Gender (Pakai Accessor dari Model Pet) --}}
                            <td>
                                @if($p->jenis_kelamin == 'J' || $p->jenis_kelamin == 'L')
                                    <span class="text-primary"><i class="fas fa-mars"></i> {{ $p->gender_label }}</span>
                                @else
                                    <span class="text-pink" style="color: #e83e8c"><i class="fas fa-venus"></i> {{ $p->gender_label }}</span>
                                @endif
                            </td>

                            {{-- Umur (Pakai Accessor dari Model Pet) --}}
                            <td>{{ $p->umur_lengkap }}</td>

                            {{-- Warna --}}
                            <td>{{ $p->warna_tanda ?? '-' }}</td>

                            {{-- Info Pemilik --}}
                            <td>
                                <b>{{ $p->pemilik->user->nama ?? 'Guest' }}</b>
                                <br>
                                <small>
                                    <i class="fab fa-whatsapp text-success"></i> 
                                    {{ $p->pemilik->no_wa ?? '-' }}
                                </small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-dog fa-3x mb-3"></i><br>
                                Belum ada data pasien yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                <small class="text-muted float-right">Total Pasien: {{ count($pasien) }}</small>
            </div>
        </div>
        </div>
</div>
@endsection