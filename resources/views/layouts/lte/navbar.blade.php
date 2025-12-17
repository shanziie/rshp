<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="nav-link font-weight-bold">Sistem Informasi RSHP</span>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user mr-1"></i>
                {{-- Menampilkan Nama User yang Login --}}
                <span class="font-weight-bold">
                    {{ Auth::user()->nama ?? 'User' }}
                </span>
                <i class="fas fa-caret-down ml-1"></i>
            </a>
            
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">Pengaturan Akun</span>
                <div class="dropdown-divider"></div>
                
                {{-- Tombol Logout --}}
                {{-- Laravel mewajibkan Logout pakai form POST demi keamanan --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar / Logout
                    </button>
                </form>

            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>