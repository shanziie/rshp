@extends('layouts.lte_perawat')

@section('title', 'Detail Rekam Medis')

@section('content')
<div class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title">Detail Rekam Medis</h3>
            </div>

            <div class="card-body">
                <p><strong>Nama Pasien:</strong> {{ $rm->pet->nama }}</p>
                <p><strong>Keluhan:</strong> {{ $rm->keluhan }}</p>
                <p><strong>Diagnosa:</strong> {{ $rm->diagnosa }}</p>
                <p><strong>Tanggal:</strong> {{ $rm->created_at }}</p>
            </div>
        </div>

    </div>
</div>
@endsection
