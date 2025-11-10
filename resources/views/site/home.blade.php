<!DOCTYPE html>
<html lang="id">
<head>
  <title>RSHP Universitas Airlangga</title>
  <link rel="stylesheet" href="{{  asset('css_style/homepage.css') }}"/>
</head>
<body>

<!-- Header -->
<div class="header">
  <img alt="Logo Universitas Airlangga" src="asset/unair.png"/>
  <div class="header-title">
    <h1>RUMAH SAKIT HEWAN PENDIDIKAN</h1>
    <h2>Universitas Airlangga</h2>
  </div>
  <img alt="Logo RSHP Unair" src="asset/logo_rshp.png"/>
</div>

<!-- Navbar -->
<nav>
  <ul>
    <li><a href="/home">Home</a></li>
    <li><a href="/dokter_jaga">Dokter Jaga</a></li> 
    <li><a href="/layanan_umum">Layanan Umum</a></li>
    <li><a href="/instalasi_pendukung">Instalasi Pendukung</a></li>
    <li><a href="/pendidikan">Pendidikan</a></li>
    <li><a href="/penelitian">Penelitian</a></li>
    <li><a href="/tentang_kami">Tentang Kami</a></li>
    <li><a href="/pelatihan">Pelatihan</a></li>

    <!-- Bagian Login/Logout -->
    <?php if (isset($_SESSION['user']['logged_in']) && $_SESSION['user']['logged_in'] === true): ?>
      <li>Halo, <?= htmlspecialchars($_SESSION['user']['nama']); ?></li>
      <?php if (!empty($_SESSION['user']['role'])): ?>
        <li>Role: <b><?= htmlspecialchars($_SESSION['user']['role']); ?></b></li>
      <?php else: ?>
        <li><a href="pilih_role.php" class="btn-role">Pilih Role</a></li>
      <?php endif; ?>
      <li><a href="logout.php" class="btn-logout">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php" class="btn-login">Login</a></li>
    <?php endif; ?>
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

<?php if (isset($_SESSION['user']['logged_in']) && $_SESSION['user']['logged_in'] === true): ?>
      <p><b>Halo, <?= htmlspecialchars($_SESSION['user']['nama']); ?>! 
        <?php if (!empty($_SESSION['user']['role'])): ?>
          Anda login sebagai <u><?= htmlspecialchars($_SESSION['user']['role']); ?></u>.
        <?php endif; ?>
        Selamat datang kembali di RSHP 🐾</b></p>
    <?php else: ?>
      <p><i>Silakan login untuk akses fitur pendaftaran online</i></p>
    <?php endif; ?>

    <div class="buttons">
      <button class="btn-yellow">PENDAFTARAN ONLINE</button>
      <button class="btn-blue">INFORMASI JADWAL DOKTER JAGA</button>
    </div>
  </div>

  <div>
    <!-- YouTube video RSHP Unair -->
    <iframe allowfullscreen="" src="https://www.youtube.com/embed/rCfvZPECZvE" title="Profil RSHP Universitas Airlangga"></iframe>
  </div>
</div>

<!-- News Section -->
<div class="news">
  <h2>Berita Terkini</h2>
  <div class="news-container">
    <div class="news-item">
      <img alt="RSHP Goes to Banyuwangi" src="asset/savana.png"/>
      <div class="content">
        <h3>RSHP Goes to Banyuwangi</h3>
        <p>RSHP Unair tahun 2024 ini mengadakan kegiatan kesehatan mental...</p>
      </div>
    </div>
    <div class="news-item">
      <img alt="Seminar FIESTA UROLOGY" src="asset/rapat.webp"/>
      <div class="content">
        <h3>Seminar dan Workshop FIESTA UROLOGY</h3>
        <p>RSHP Unair menjadi tempat berlangsungnya 14th FIESTA UROLOGY...</p>
      </div>
    </div>
    <div class="news-item">
      <img alt="Tim Satu Sehat, Juara 1 Senam Bugar Airlangga" src="asset/senam.jpg"/>
      <div class="content">
        <h3>Tim Satu Sehat, Juara 1 Senam Bugar Airlangga</h3>
        <p>Tim Satu Sehat, yang terdiri dari Rumah Sakit Hewan Pendidikan, Rumah Sakit Gigi dan Mulut...</p>
      </div>
    </div>
  </div>
</div>

<!-- Map Section -->
<div class="map">
  <h2>Lokasi RSHP</h2>
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.2804025652796!2d112.78813457593167!3d-7.27028537142421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbd40a9784f5%3A0xe756f6ae03eab99!2sAnimal%20Hospital%2C%20Universitas%20Airlangga%20Kampus%20C!5e0!3m2!1sid!2sid!4v1693381785876!5m2!1sid!2sid"
    width="100%"
    height="400"
    style="border:0;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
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
