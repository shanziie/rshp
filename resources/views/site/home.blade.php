<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP Universitas Airlangga</title>
    <link rel="stylesheet" href="{{ asset('css_style/homepage.css') }}">
</head>
<body>

<!-- Header -->
<div class="header">
    <img alt="Logo Universitas Airlangga" src="https://arsip.unair.ac.id/wp-content/uploads/2022/05/Logo-Branding-UNAIR-Biru-1-Copy-e1717994429190.png">
    <div class="header-title">
        <h1>RUMAH SAKIT HEWAN PENDIDIKAN</h1>
        <h2>Universitas Airlangga</h2>
    </div>
    <img alt="Logo RSHP Unair" src="{{ asset('img/img_logo_rshp.png') }}">
</div>

<!-- Navbar -->
<nav>
    <ul>
        <li><a href="{{ url('/home') }}">Home</a></li>
        <li><a href="{{ url('/dokter_jaga') }}">Dokter Jaga</a></li>
        <li><a href="{{ url('/layanan_umum') }}">Layanan Umum</a></li>
        <li><a href="{{ url('/instalasi_pendukung') }}">Instalasi Pendukung</a></li>
        <li><a href="{{ url('/pendidikan') }}">Pendidikan</a></li>
        <li><a href="{{ url('/penelitian') }}">Penelitian</a></li>
        <li><a href="{{ url('/tentang_kami') }}">Tentang Kami</a></li>
        <li><a href="{{ url('/pelatihan') }}">Pelatihan</a></li>

        {{-- Autentikasi Laravel --}}
        @auth
            <li class="nav-user">Halo, {{ Auth::user()->nama }}</li>
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn-logout">Logout</button>
                </form>
            </li>
        @endauth

        @guest
            <li>
                <a href="{{ route('login') }}" class="btn-login">Login</a>
            </li>
        @endguest
    </ul>
</nav>

<!-- Hero Section -->
<div class="hero">
    <div class="text">
        <p>
            Rumah Sakit Hewan Pendidikan Universitas Airlangga berinovasi untuk selalu meningkatkan kualitas pelayanan.
            Oleh karena itu, RSHP Universitas Airlangga kini memiliki fitur <strong>pendaftaran online</strong>
            yang mempermudah Anda dalam mendaftarkan hewan kesayangan.
        </p>

        @auth
            @php $role = Auth::user()->firstRole(); @endphp
            <p>
                <b>
                    Halo, {{ Auth::user()->nama }}!
                    @if($role)
                        Anda login sebagai <u>{{ $role }}</u>.
                    @endif
                    Selamat datang kembali di RSHP 🐾
                </b>
            </p>
        @else
            <p><i>Silakan login untuk akses fitur pendaftaran online</i></p>
        @endauth

        <div class="buttons">
            <a href="{{ Auth::check() ? url('/pendaftaran') : route('login') }}">
                <button class="btn-yellow">PENDAFTARAN ONLINE</button>
            </a>

            <a href="{{ url('/dokter_jaga') }}">
                <button class="btn-blue">INFORMASI JADWAL DOKTER JAGA</button>
            </a>
        </div>
    </div>

    <div>
        <iframe allowfullscreen src="https://www.youtube.com/embed/rCfvZPECZvE"
            title="Profil RSHP Universitas Airlangga"></iframe>
    </div>
</div>

<!-- News Section -->
<div class="news">
    <h2>Berita Terkini</h2>
    <div class="news-container">
        <div class="news-item">
            <img alt="RSHP Goes to Banyuwangi" src="{{ asset('asset/savana.png') }}">
            <div class="content">
                <h3>RSHP Goes to Banyuwangi</h3>
                <p>RSHP Unair tahun 2024 ini mengadakan kegiatan kesehatan mental...</p>
            </div>
        </div>
        <div class="news-item">
            <img alt="Seminar FIESTA UROLOGY" src="{{ asset('asset/rapat.webp') }}">
            <div class="content">
                <h3>Seminar dan Workshop FIESTA UROLOGY</h3>
                <p>RSHP Unair menjadi tempat berlangsungnya 14th FIESTA UROLOGY...</p>
            </div>
        </div>
        <div class="news-item">
            <img alt="Juara 1 Senam Bugar Airlangga" src="{{ asset('asset/senam.jpg') }}">
            <div class="content">
                <h3>Tim Satu Sehat, Juara 1 Senam Bugar Airlangga</h3>
                <p>Tim Satu Sehat, terdiri dari RSHP, RSGM, dan lainnya...</p>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="map">
    <h2>Lokasi RSHP</h2>
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.2804025652796!2d112.78813457593167!3d-7.27028537142421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbd40a9784f5%3A0xe756f6ae03eab99!2sAnimal%20Hospital%2C%20Universitas%20Airlangga%20Kampus%20C!5e0!3m2!1sid!2sid!4v1693381785876!5m2!1sid!2sid"
        width="100%" height="400" style="border:0;" allowfullscreen loading="lazy">
    </iframe>
</div>

<!-- Footer -->
<footer>
    <p><strong>RUMAH SAKIT HEWAN PENDIDIKAN</strong></p>
    <p>GEDUNG RS HEWAN PENDIDIKAN</p>
    <p>Email: rshp@fkh.unair.ac.id | Telp : 031 5927832</p>
    <p>Kampus C Universitas Airlangga, Surabaya 60115, Jawa Timur</p>
    <p>© 2025 RSHP Universitas Airlangga. All rights reserved.</p>
</footer>

</body>
</html>
