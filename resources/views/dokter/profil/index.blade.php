@extends('layouts.lte_dokter')

@section('title', 'Profil Dokter')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Profil Dokter</h1>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <div class="row">

        {{-- FOTO & IDENTITAS --}}
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile text-center">

                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('img/default-doctor.png') }}"
                         alt="Foto Dokter">

                    <h3 class="profile-username mt-3">
                        Dr. {{ Auth::user()->name }}
                    </h3>

                    <p class="text-muted">Dokter Hewan</p>
                </div>
            </div>
        </div>

        {{-- DETAIL AKUN --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Akun</h3>
                </div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="180">Nama</th>
                            <td>{{ Auth::user()->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ Auth::user()->email }}</td>
                        </tr>
                        <tr>
                            <th>Username</th>
                            <td>{{ Auth::user()->username ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td>
                                <span class="badge badge-success">Dokter</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Bergabung Sejak</th>
                            <td>{{ Auth::user()->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="card-footer text-right">
                    <a href="#" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
</section>
@endsection
