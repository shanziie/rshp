@extends('layouts.lte_resepsionis') 

@section('title', 'Manajemen Reservasi & Antrian')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">📅 Manajemen Reservasi & Antrian</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            {{-- KOLOM KIRI: DAFTAR ANTRIAN & FILTER --}}
            <div class="col-md-9">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Antrian</h3>
                        <div class="card-tools">
                            <ul class="nav nav-pills ml-auto">
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter == 'aktif' ? 'active' : '' }}" href="{{ route('resepsionis.reservasi.index', ['filter' => 'aktif']) }}">Antrian Aktif</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter == 'riwayat' ? 'active' : '' }}" href="{{ route('resepsionis.reservasi.index', ['filter' => 'riwayat']) }}">Riwayat</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        <table class="table table-striped table-valign-middle">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No.</th>
                                    <th>Waktu Daftar</th>
                                    <th>Pasien (Pet)</th>
                                    <th>Pemilik</th>
                                    <th>Ditugaskan ke</th>
                                    <th style="width: 10%">Status</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($list as $antrian)
                                <tr>
                                    <td><span class="badge badge-primary">{{ $antrian->no_urut }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($antrian->waktu_daftar)->format('d/m H:i') }}</td>
                                    <td>{{ $antrian->pet->nama ?? 'N/A' }}</td>
                                    <td>{{ $antrian->pet->pemilik->user->nama ?? 'N/A' }}</td>
                                    <td>{{ $antrian->dokterRoleUser->user->nama ?? '—' }}</td>
                                    <td>
                                        @php
                                            $badge = [
                                                'W' => 'info',
                                                'P' => 'warning',
                                                'S' => 'success',
                                                'C' => 'danger',
                                            ][$antrian->status] ?? 'secondary';
                                            $label = [
                                                'W' => 'Menunggu',
                                                'P' => 'Proses',
                                                'S' => 'Selesai',
                                                'C' => 'Batal',
                                            ][$antrian->status] ?? 'Unknown';
                                        @endphp
                                        <span class="badge badge-{{ $badge }}">{{ $label }}</span>
                                    </td>
                                    <td>
                                        @if ($antrian->status == 'W')
                                            {{-- Tombol Panggil (Ubah ke Proses) --}}
                                            <form action="{{ route('resepsionis.reservasi.update_status', $antrian) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="P">
                                                <button type="submit" class="btn btn-sm btn-warning" title="Panggil/Mulai Proses">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>

                                            {{-- Tombol Batal --}}
                                            <form action="{{ route('resepsionis.reservasi.destroy', $antrian) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin batalkan reservasi ini?')" title="Batalkan">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>

                                        @elseif ($antrian->status == 'P')
                                            {{-- Tombol Selesai (Hanya Dokter/Perawat yang idealnya menekan ini, tapi disediakan) --}}
                                            <form action="{{ route('resepsionis.reservasi.update_status', $antrian) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="S">
                                                <button type="submit" class="btn btn-sm btn-success" title="Selesai">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">Riwayat</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Tidak ada data antrian yang ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer clearfix">
                        {{ $list->links('vendor.pagination.bootstrap-4') }}
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM PENDAFTARAN CEPAT --}}
            <div class="col-md-3">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">➕ Pendaftaran Antrian Baru</h3>
                    </div>
                    <form action="{{ route('resepsionis.reservasi.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            
                            {{-- Pilih Pasien/Pet --}}
                            <div class="form-group">
                                <label for="idpet">Pilih Pasien (Pet) *</label>
                                <select name="idpet" id="idpet" class="form-control select2 @error('idpet') is-invalid @enderror" style="width: 100%;" required>
                                    <option value="">-- Cari Pasien --</option>
                                    @foreach ($listPet as $pet)
                                        <option value="{{ $pet->idpet }}" {{ old('idpet') == $pet->idpet ? 'selected' : '' }}>
                                            {{ $pet->nama }} (Klien: {{ $pet->pemilik->user->nama ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('idpet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            {{-- Pilih Dokter/Perawat (Opsional) --}}
                            <div class="form-group">
                                <label for="idrole_user">Tugaskan ke (Opsional)</label>
                                <select name="idrole_user" id="idrole_user" class="form-control select2 @error('idrole_user') is-invalid @enderror" style="width: 100%;">
                                    <option value="">-- Belum Ditugaskan --</option>
                                    @foreach ($listDokterPerawat as $ru)
                                        <option value="{{ $ru->idrole_user }}" {{ old('idrole_user') == $ru->idrole_user ? 'selected' : '' }}>
                                            {{ $ru->user->nama ?? 'N/A' }} ({{ $ru->role->nama_role ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('idrole_user')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success btn-block">Daftarkan Antrian</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    {{-- Memuat Select2 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 untuk pencarian Pet/Pemilik
            $('#idpet').select2({
                placeholder: "Cari berdasarkan nama Pet atau Klien...",
                allowClear: true
            });
            // Inisialisasi Select2 untuk penugasan Dokter/Perawat
            $('#idrole_user').select2({
                placeholder: "Pilih Dokter atau Perawat",
                allowClear: true
            });
        });
    </script>
@endpush
@endsection