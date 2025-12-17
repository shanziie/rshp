@extends('layouts.lte_pemilik')

@section('title', 'Profil & Hewan Saya')

@section('content')
<div class="container-fluid">
    <div class="row">
        
        {{-- Kolom Profil Pemilik --}}
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <h3 class="profile-username text-center">{{ $user->nama }}</h3>
                    <p class="text-muted text-center">Pemilik Hewan</p>
                    
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Email</b> <a class="float-right">{{ $user->email }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>No WA</b> <a class="float-right">{{ $pemilik->no_wa ?? '-' }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>Alamat</b> <a class="float-right">{{ Str::limit($pemilik->alamat ?? '-', 30) }}</a>
                        </li>
                    </ul>
                    <a href="#" class="btn btn-primary btn-block"><b>Edit Profil</b></a>
                </div>
            </div>
        </div>
        
        {{-- Kolom Daftar Pet --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Daftar Hewan Peliharaan ({{ $listPet->count() }})</h3></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        {{-- Tabel daftar Pet --}}
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jenis/Ras</th>
                                <th>Umur</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($listPet as $pet)
                            <tr>
                                <td>{{ $pet->nama }}</td>
                                <td>{{ $pet->ras->nama_ras ?? '-' }} ({{ $pet->ras->jenisHewan->nama_jenis_hewan ?? '-' }})</td>
                                <td>{{ $pet->umur_lengkap }}</td>
                                <td>
                                    <a href="{{ route('pemilik.rekam_medis.index', ['pet_id' => $pet->idpet]) }}" class="btn btn-sm btn-secondary">Riwayat Medis</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection