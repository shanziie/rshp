<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- BRAND --}}
    <a href="{{ route('dokter.dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light font-weight-bold">
            <i class="fas fa-user-md mr-1"></i> RSHP Dokter
        </span>
    </a>

    <div class="sidebar">

        {{-- SIDEBAR MENU --}}
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ route('dokter.dashboard') }}"
                       class="nav-link {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">LAYANAN MEDIS</li>

                {{-- DATA PASIEN --}}
                <li class="nav-item">
                    {{-- Pastikan route ini ada di web.php --}}
                    <a href="{{ route('dokter.pasien.index') }}"
                       class="nav-link {{ request()->routeIs('dokter.pasien.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-injured"></i>
                        <p>
                            Data Pasien
                            <span class="badge badge-info right">Baru</span>
                        </p>
                    </a>
                </li>

                {{-- REKAM MEDIS (Placeholder Route) --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-medical-alt"></i>
                        <p>Rekam Medis</p>
                    </a>
                </li>

                {{-- DIAGNOSA & TINDAKAN (Placeholder) --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-stethoscope"></i>
                        <p>Diagnosa & Tindakan</p>
                    </a>
                </li>

                <li class="nav-header">JADWAL & LAPORAN</li>

                {{-- JADWAL DOKTER --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Jadwal Praktik</p>
                    </a>
                </li>

                {{-- RIWAYAT KONSULTASI --}}
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Riwayat Konsultasi</p>
                    </a>
                </li>

            </ul>
        </nav>

        {{-- FOOTER KECIL --}}
        <div class="mt-4 text-center text-muted text-sm pb-4">
            <small>© 2025 RSHP Unair<br>Panel Dokter</small>
        </div>

    </div>
</aside>