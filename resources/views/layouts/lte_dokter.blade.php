<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'RSHP Unair - Dokter')</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  
  @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <span class="nav-link">Halo, <b>{{ optional(Auth::user())->nama }}</b></span>
      </li>
      <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
      </li>
    </ul>
  </nav>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dokter.dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light font-weight-bold">
            <i class="fas fa-user-md mr-1"></i> RSHP Dokter
        </span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            
            {{-- DASHBOARD --}}
            <li class="nav-item">
                <a href="{{ route('dokter.dashboard') }}"
                   class="nav-link {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            <li class="nav-header">LAYANAN MEDIS</li>

            {{-- 1. DATA PASIEN --}}
            <li class="nav-item">
                <a href="{{ route('dokter.pasien.index') }}"
                   class="nav-link {{ request()->routeIs('dokter.pasien.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-injured"></i>
                    <p>Data Pasien</p>
                </a>
            </li>

            {{-- 2. REKAM MEDIS --}}
            {{-- Lewat menu ini dokter bisa masuk ke halaman detail untuk CRUD --}}
            <li class="nav-item">
                <a href="{{ route('dokter.rekam_medis.antrian') }}" 
                   class="nav-link {{ request()->routeIs('dokter.rekam_medis.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-medical-alt"></i>
                    <p>Rekam Medis</p>
                </a>
            </li>

            <li class="nav-header">PENGATURAN</li>

            {{-- 4. PROFIL DOKTER --}}
            <li class="nav-item">
                <a href="{{ route('dokter.profil.index') }}" 
                   class="nav-link {{ request()->routeIs('dokter.profil.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-circle"></i>
                    <p>Profil Saya</p>
                </a>
            </li>

        </ul>
      </nav>
      </div>
    </aside>

  <div class="content-wrapper">
    <section class="content pt-3">
      <div class="container-fluid">
        {{-- INI TEMPAT KONTEN HALAMAN AKAN MUNCUL --}}
        @yield('content')
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 1.0.0
    </div>
    <strong>Copyright &copy; 2025 <a href="#">RSHP Universitas Airlangga</a>.</strong> All rights reserved.
  </footer>

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@stack('scripts')
</body>
</html>