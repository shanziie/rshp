<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- 1. Mengubah default title menjadi RSHP Pemilik --}}
    <title>@yield('title', 'RSHP Unair - Pemilik')</title> 

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- NAVBAR (HEADER) --}}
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
    
    {{-- SIDEBAR (MENU) --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        {{-- 2. Mengubah Brand ke RSHP Pemilik (Icon: Paw) --}}
        <a href="{{ route('pemilik.dashboard') }}" class="brand-link text-center"> 
            <span class="brand-text font-weight-light font-weight-bold">
                <i class="fas fa-paw mr-1"></i> RSHP Pemilik
            </span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    
                    {{-- 3. Menu DASHBOARD --}}
                    <li class="nav-item">
                        <a href="{{ route('pemilik.dashboard') }}"
                           class="nav-link {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">AKSES DATA</li>

                    {{-- 4. Menu PROFIL & PET SAYA (Icon: User Circle) --}}
                    <li class="nav-item">
                        <a href="{{ route('pemilik.profile.index') }}" 
                           class="nav-link {{ request()->routeIs('pemilik.profile.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-circle"></i>
                            <p>Profil & Pet Saya</p>
                        </a>
                    </li>

                    {{-- 5. Menu JADWAL TEMU DOKTER (Icon: Calendar) --}}
                    <li class="nav-item">
                        <a href="{{ route('pemilik.reservasi.index') }}"
                           class="nav-link {{ request()->routeIs('pemilik.reservasi.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Jadwal Temu Dokter</p>
                        </a>
                    </li>

                    {{-- 6. Menu RIWAYAT REKAM MEDIS (Icon: History) --}}
                    <li class="nav-item">
                        <a href="{{ route('pemilik.rekam_medis.index') }}" 
                           class="nav-link {{ request()->routeIs('pemilik.rekam_medis.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat Medis</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGATURAN</li>

                    {{-- 7. Menu LOGOUT (Opsional, karena sudah ada di Navbar) --}}
                    {{-- Jika ingin menempatkan Logout di sini juga --}}
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" style="display: none;" id="sidebar-logout-form">@csrf</form>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"
                           class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- CONTENT WRAPPER --}}
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                {{-- INI TEMPAT KONTEN HALAMAN AKAN MUNCUL --}}
                @yield('content')
            </div>
        </section>
    </div>

    {{-- FOOTER --}}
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