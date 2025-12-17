@extends('layouts.lte_resepsionis') 

@section('title', 'Pendaftaran Pasien Baru')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-sm-12">
            <h1>✍️ Pendaftaran Pasien & Klien Baru</h1>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5>Error: Harap perbaiki kesalahan berikut:</h5>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('resepsionis.pasien.store') }}" method="POST">
        @csrf
        
        <div class="row">
            {{-- KOLOM KIRI: DATA PEMILIK (KLIEN) --}}
            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">1. Data Pemilik (Klien)</h3>
                    </div>
                    <div class="card-body">
                        
                        {{-- OPSI 1: PILIH PEMILIK LAMA (JIKA ADA) --}}
                        <div class="form-group">
                            <label for="idpemilik_existing">Pilih Pemilik Lama (Jika Hewan Baru Milik Klien Lama)</label>
                            <select name="idpemilik_existing" id="idpemilik_existing" class="form-control select2">
                                <option value="">-- Pilih Klien yang Sudah Ada --</option>
                                {{-- $listPemilik dikirim dari controller --}}
                                @foreach ($listPemilik as $pemilik)
                                    <option value="{{ $pemilik->idpemilik }}" {{ old('idpemilik_existing') == $pemilik->idpemilik ? 'selected' : '' }}>
                                        [{{ $pemilik->idpemilik }}] {{ $pemilik->user->nama ?? 'Nama Tidak Ada' }} ({{ $pemilik->no_wa }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <hr>
                        <h5 class="text-muted text-center mb-3">ATAU ISI DATA BARU:</h5>
                        
                        {{-- OPSI 2: BUAT PEMILIK BARU --}}
                        
                        <div class="form-group">
                            <label for="nama_pemilik">Nama Lengkap Pemilik Baru *</label>
                            <input type="text" name="nama_pemilik" id="nama_pemilik" class="form-control @error('nama_pemilik') is-invalid @enderror" value="{{ old('nama_pemilik') }}">
                            @error('nama_pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email (Username Login) *</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password Default *</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" value="password123">
                            <small class="form-text text-muted">Password default harus diubah oleh klien nanti.</small>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="no_wa">Nomor WhatsApp *</label>
                            <input type="text" name="no_wa" id="no_wa" class="form-control @error('no_wa') is-invalid @enderror" value="{{ old('no_wa') }}">
                            @error('no_wa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="alamat">Alamat Lengkap *</label>
                            <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: DATA PET --}}
            <div class="col-md-6">
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">2. Data Hewan Peliharaan (Pet)</h3>
                    </div>
                    <div class="card-body">
                        
                        <div class="form-group">
                            <label for="nama_pet">Nama Hewan *</label>
                            <input type="text" name="nama_pet" id="nama_pet" class="form-control @error('nama_pet') is-invalid @enderror" value="{{ old('nama_pet') }}">
                            @error('nama_pet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="idras_hewan">Jenis & Ras *</label>
                            <select name="idras_hewan" id="idras_hewan" class="form-control select2 @error('idras_hewan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis dan Ras --</option>
                                {{-- $rasHewan dikirim dari controller --}}
                                @foreach ($rasHewan->groupBy('idjenis_hewan') as $jenisId => $rasList)
                                    <optgroup label="{{ $rasList->first()->jenisHewan->nama_jenis_hewan ?? 'Jenis Lain' }}">
                                        @foreach ($rasList as $ras)
                                            <option value="{{ $ras->idras_hewan }}" {{ old('idras_hewan') == $ras->idras_hewan ? 'selected' : '' }}>
                                                {{ $ras->nama_ras }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('idras_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir (Estimasi) *</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label>Jenis Kelamin *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_jantan" value="J" {{ old('jenis_kelamin') == 'J' ? 'checked' : '' }}>
                                <label class="form-check-label" for="jk_jantan">Jantan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_betina" value="B" {{ old('jenis_kelamin') == 'B' ? 'checked' : '' }}>
                                <label class="form-check-label" for="jk_betina">Betina</label>
                            </div>
                            @error('jenis_kelamin')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="warna_tanda">Warna dan Tanda Khas</label>
                            <input type="text" name="warna_tanda" id="warna_tanda" class="form-control @error('warna_tanda') is-invalid @enderror" value="{{ old('warna_tanda') }}">
                            @error('warna_tanda')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-save"></i> Simpan Pendaftaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    {{-- Memuat Select2 untuk dropdown ras hewan dan pemilik --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Pilih...",
                allowClear: true
            });
            
            // Logika untuk menonaktifkan input Pemilik Baru jika Pemilik Lama dipilih
            $('#idpemilik_existing').on('change', function() {
                var isExistingSelected = $(this).val() !== '';
                
                $('#nama_pemilik, #email, #password, #no_wa, #alamat').prop('disabled', isExistingSelected);
                
                if (isExistingSelected) {
                    $('#nama_pemilik, #email, #password, #no_wa, #alamat').val('');
                }
            });
            
            // Memicu pengecekan saat load halaman jika ada input lama
            if ($('#idpemilik_existing').val() !== '') {
                 $('#idpemilik_existing').trigger('change');
            }
        });
    </script>
@endpush
@endsection