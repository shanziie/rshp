@extends('layouts.lte_perawat')

@section('title', 'Catat Medis Awal')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <h1 class="m-0">Catat Medis Awal (Anamnesa & Fisik)</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @include('partials.alert') 
        {{-- Pastikan Anda memiliki partials/alert.blade.php untuk notifikasi --}}

        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Pasien: {{ $reservasi->pet->nama }} (Reservasi #{{ $reservasi->idreservasi }})</h3>
                <div class="card-tools">
                    <span class="badge badge-info">{{ $reservasi->status }}</span>
                </div>
            </div>
            
            {{-- Form menggunakan method PUT karena bisa berupa update data yang sudah ada --}}
            <form action="{{ route('perawat.rekam_medis.update_medis', $reservasi->idreservasi) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    
                    {{-- INFORMASI DASAR PASIEN --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Informasi TTV & Fisik</h5>
                            <div class="form-group">
                                <label for="berat_badan">Berat Badan (kg)</label>
                                <input type="number" step="0.1" name="berat_badan" id="berat_badan" class="form-control @error('berat_badan') is-invalid @enderror" value="{{ old('berat_badan', $rekamMedis->berat_badan ?? null) }}" placeholder="Contoh: 5.5">
                                @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="suhu_tubuh">Suhu Tubuh (°C)</label>
                                <input type="number" step="0.1" name="suhu_tubuh" id="suhu_tubuh" class="form-control @error('suhu_tubuh') is-invalid @enderror" value="{{ old('suhu_tubuh', $rekamMedis->suhu_tubuh ?? null) }}" placeholder="Contoh: 38.5">
                                @error('suhu_tubuh')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Pemilik & Dokter</h5>
                            <p>
                                Pemilik: **{{ $reservasi->pet->owner->nama ?? 'N/A' }}**<br>
                                Dokter Target: **{{ $reservasi->doctor->name ?? 'N/A' }}**
                            </p>
                        </div>
                    </div>
                    
                    <hr>

                    {{-- ANAMNESA --}}
                    <div class="form-group">
                        <label for="anamnesa">Anamnesa (Keluhan Utama & Riwayat)</label>
                        <textarea name="anamnesa" id="anamnesa" class="form-control @error('anamnesa') is-invalid @enderror" rows="5" required>{{ old('anamnesa', $rekamMedis->anamnesa ?? $reservasi->keluhan_singkat) }}</textarea>
                        @error('anamnesa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- TEMUAN FISIK --}}
                    <div class="form-group">
                        <label for="temuan_fisik">Temuan Pemeriksaan Fisik (Penting)</label>
                        <textarea name="temuan_fisik" id="temuan_fisik" class="form-control @error('temuan_fisik') is-invalid @enderror" rows="5">{{ old('temuan_fisik', $rekamMedis->temuan_fisik ?? null) }}</textarea>
                        @error('temuan_fisik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Simpan & Lanjutkan ke Dokter
                    </button>
                    <a href="{{ route('perawat.dashboard') }}" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection