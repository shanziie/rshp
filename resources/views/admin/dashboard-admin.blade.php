@extends('layouts.lte.main')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Header --}}
<div class="content-header"> 
  <div class="container-fluid">
    <div class="row mb-2">

      <div class="col-sm-6">
        <h1 class="m-0">Dashboard Admin</h1>
        <span class="text-muted">Halo Admin 👋 selamat datang di panel kontrol!</span>
      </div>

      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>

    </div>
  </div>
</div>

{{-- Main Content --}}
<section class="content">
  <div class="container-fluid">

    {{-- Small Boxes --}}
    <div class="row">

      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>150</h3>
            <p>New Orders</p>
          </div>
          <div class="icon"><i class="ion ion-bag"></i></div>
          <a href="#" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>53%</h3>
            <p>Bounce Rate</p>
          </div>
          <div class="icon"><i class="ion ion-stats-bars"></i></div>
          <a href="#" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>44</h3>
            <p>User Registrations</p>
          </div>
          <div class="icon"><i class="ion ion-person-add"></i></div>
          <a href="#" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>65</h3>
            <p>Unique Visitors</p>
          </div>
          <div class="icon"><i class="ion ion-pie-graph"></i></div>
          <a href="#" class="small-box-footer">
            More info <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>

    </div>

    {{-- Chart & To-Do --}}
    <div class="row">

      {{-- Chart --}}
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-chart-line"></i> Statistik Penjualan</h3>
          </div>
          <div class="card-body">
            <canvas id="salesChart" style="height:260px;"></canvas>
          </div>
        </div>
      </div>

      {{-- To Do List --}}
      <div class="col-lg-4">
        <div class="card">
          <div class="card-header bg-success text-white">
            <h3 class="card-title"><i class="fas fa-tasks"></i> To Do List</h3>
          </div>
          <div class="card-body">
            <ul class="list-group">
              <li class="list-group-item">Update stok barang</li>
              <li class="list-group-item">Review vendor baru</li>
              <li class="list-group-item">Analisis laporan penjualan</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

@push('scripts')
<script>
var ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Penjualan',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 2
        }]
    }
});
</script>
@endpush

@endsection
