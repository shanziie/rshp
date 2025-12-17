@extends('layouts.lte_perawat')

@section('title', 'Profil Perawat')

@section('content')
<div class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title">Profil Perawat</h3>
            </div>

            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $user->nama }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>Perawat</td>
                    </tr>
                </table>
            </div>

        </div>

    </div>
</div>
@endsection
