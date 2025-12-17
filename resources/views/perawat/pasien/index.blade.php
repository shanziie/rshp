@extends('layouts.lte_perawat')

@section('title', 'Data Pasien')

@section('content')
<div class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Pasien</h3>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Umur</th>
                    </tr>
                    @foreach ($pasien as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->jenis }}</td>
                        <td>{{ $p->umur }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
