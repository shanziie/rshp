@extends('layouts.lte_resepsionis') 

@section('title', 'Edit Data Pasien')

@section('content')
<div class="container-fluid">
    {{-- ... (Error Display) ... --}}

    {{-- Form Action menggunakan objek $pet --}}
    <form action="{{ route('resepsionis.pasien.update', $pet) }}" method="POST">
        @csrf
        @method('PUT')
        
        @php
            // Ambil data Pemilik dan User dengan pengecekan aman
            $pemilik = $pet->pemilik; 
            // Menggunakan optional chaining (?->) untuk mencegah 'Attempt to read property "user" on null'
            $user = $pemilik?->user; 
        @endphp

        <div class="row">
            {{-- KOLOM KIRI: DATA PEMILIK (KLIEN) --}}
            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">1. Data Pemilik (Klien) - ID Klien: {{ $pemilik->idpemilik ?? 'N/A' }}</h3>
                    </div>
                    <div class="card-body">
                        
                        {{-- Nama User --}}
                        <div class="form-group">
                            <label for="nama_pemilik">Nama Lengkap Pemilik *</label>
                            {{-- Menggunakan $user?->nama untuk mencegah error jika user null --}}
                            <input type="text" name="nama_pemilik" id="nama_pemilik" class="form-control @error('nama_pemilik') is-invalid @enderror" 
                                value="{{ old('nama_pemilik', $user?->nama ?? '') }}" required>
                            @error('nama_pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        {{-- Email User --}}
                        <div class="form-group">
                            <label for="email">Email (Username Login) *</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                value="{{ old('email', $user?->email ?? '') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        {{-- Nomor WA Pemilik --}}
                        <div class="form-group">
                            <label for="no_wa">Nomor WhatsApp *</label>
                            <input type="text" name="no_wa" id="no_wa" class="form-control @error('no_wa') is-invalid @enderror" 
                                value="{{ old('no_wa', $pemilik->no_wa ?? '') }}" required>
                            @error('no_wa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        {{-- Alamat Pemilik --}}
                        <div class="form-group">
                            <label for="alamat">Alamat Lengkap *</label>
                            <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pemilik->alamat ?? '') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: DATA PET --}}
            <div class="col-md-6">
                {{-- ... (Bagian Data Pet, menggunakan $pet) ... --}}
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">2. Data Hewan Peliharaan (Pet) - ID Pet: {{ $pet->idpet }}</h3>
                    </div>
                    <div class="card-body">
                        
                        {{-- Nama Pet --}}
                        <div class="form-group">
                            <label for="nama_pet">Nama Hewan *</label>
                            <input type="text" name="nama_pet" id="nama_pet" class="form-control @error('nama_pet') is-invalid @enderror" 
                                value="{{ old('nama_pet', $pet->nama) }}" required>
                            @error('nama_pet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        {{-- Ras Hewan (Dropdown select) --}}
                        <div class="form-group">
                            <label for="idras_hewan">Jenis & Ras *</label>
                            <select name="idras_hewan" id="idras_hewan" class="form-control select2 @error('idras_hewan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis dan Ras --</option>
                                {{-- $rasHewan dikirim dari controller --}}
                                @foreach ($rasHewan->groupBy('idjenis_hewan') as $jenisId => $rasList)
                                    <optgroup label="{{ $rasList->first()->jenisHewan->nama_jenis_hewan ?? 'Jenis Lain' }}">
                                        @foreach ($rasList as $ras)
                                            <option value="{{ $ras->idras_hewan }}" 
                                                {{ old('idras_hewan', $pet->idras_hewan) == $ras->idras_hewan ? 'selected' : '' }}>
                                                {{ $ras->nama_ras }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('idras_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        {{-- ... (Input Tanggal Lahir, Jenis Kelamin, Warna Tanda) ... --}}

                        <hr>
                        <button type="submit" class="btn btn-warning btn-lg btn-block">
                            <i class="fas fa-sync"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    {{-- ... (Script Select2) ... --}}
@endpush
@endsection