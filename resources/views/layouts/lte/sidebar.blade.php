<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- BRAND --}}
    <a href="{{ route('admin.dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light">RSHP Admin</span>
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
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- DATA USER --}}
                <li class="nav-item">
                    <a href="{{ route('admin.user.index') }}"
                       class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Data User
                            <span class="d-block text-muted text-sm">
                                Kelola akun pengguna
                            </span>
                        </p>
                    </a>
                </li>

                {{-- MANAJEMEN ROLE --}}
                <li class="nav-item">
                    <a href="{{ route('admin.role.index') }}"
                       class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>
                            Manajemen Role
                            <span class="d-block text-muted text-sm">
                                Atur role & hak akses
                            </span>
                        </p>
                    </a>
                </li>

                {{-- JENIS HEWAN --}}
                <li class="nav-item">
                    <a href="{{ route('admin.jenis_hewan.index') }}"
                       class="nav-link {{ request()->routeIs('admin.jenis_hewan.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-paw"></i>
                        <p>
                            Jenis Hewan
                            <span class="d-block text-muted text-sm">
                                Kelola data jenis hewan
                            </span>
                        </p>
                    </a>
                </li>

                {{-- RAS HEWAN --}}
                <li class="nav-item">
                    <a href="{{ route('admin.ras_hewan.index') }}"
                       class="nav-link {{ request()->routeIs('admin.ras_hewan.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-dna"></i>
                        <p>
                            Ras Hewan
                            <span class="d-block text-muted text-sm">
                                Kelola data ras hewan
                            </span>
                        </p>
                    </a>
                </li>

                {{-- DATA PEMILIK --}}
                <li class="nav-item">
                    <a href="{{ route('admin.pemilik.index') }}"
                       class="nav-link {{ request()->routeIs('admin.pemilik.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tag"></i>
                        <p>
                            Data Pemilik
                            <span class="d-block text-muted text-sm">
                                Kelola data pemilik hewan
                            </span>
                        </p>
                    </a>
                </li>

                {{-- DATA PET --}}
                <li class="nav-item">
                    <a href="{{ route('admin.pet.index') }}"
                       class="nav-link {{ request()->routeIs('admin.pet.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-dog"></i>
                        <p>
                            Data Pet
                            <span class="d-block text-muted text-sm">
                                Kelola data hewan peliharaan
                            </span>
                        </p>
                    </a>
                </li>

                {{-- DATA KATEGORI --}}
                <li class="nav-item">
                    <a href="{{ route('admin.kategori.index') }}"
                       class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>
                            Data Kategori
                            <span class="d-block text-muted text-sm">
                                Kelola kategori umum
                            </span>
                        </p>
                    </a>
                </li>

                {{-- KATEGORI KLINIS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.kategori_klinis.index') }}"
                       class="nav-link {{ request()->routeIs('admin.kategori_klinis.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-notes-medical"></i>
                        <p>
                            Kategori Klinis
                            <span class="d-block text-muted text-sm">
                                Kelola kategori klinis hewan
                            </span>
                        </p>
                    </a>
                </li>

                {{-- KODE TINDAKAN TERAPI (SUDAH DIPERBAIKI) --}}
                <li class="nav-item">
                    <a href="{{ route('admin.kode_tindakan_terapi.index') }}"
                       class="nav-link {{ request()->routeIs('admin.kode_tindakan_terapi.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-syringe"></i>
                        <p>
                            Kode Tindakan Terapi
                            <span class="d-block text-muted text-sm">
                                Kelola kode & tindakan terapi
                            </span>
                        </p>
                    </a>
                </li>

            </ul>
        </nav>

        {{-- FOOTER --}}
        <div class="mt-4 text-center text-muted text-sm">
            © 2025 RSHP Universitas Airlangga
        </div>

    </div>
</aside>