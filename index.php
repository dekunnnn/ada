<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YuPerpus</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/a2e0fc371a.js" crossorigin="anonymous"></script>

  <!-- File CSS eksternal -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- ======== Navbar ======== -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">📚 YuPerpus</a>

      <!-- Tombol toggle menu (untuk tampilan mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPerpus">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu Navigasi -->
      <div class="collapse navbar-collapse justify-content-end mt-2" id="navbarPerpus">
        <ul class="navbar-nav mb-1 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#koleksi">Koleksi</a></li>
          <li class="nav-item"><a class="nav-link" href="#anggota">Anggota</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>

          <!-- Tombol Login -->
          <li class="nav-item ms-3">
            <a href="login/login.php" class="btn btn-login d-flex align-items-center">
              <i class="fa-solid fa-right-to-bracket"></i> Login
            </a>
          </li>

          <!-- Tombol Daftar -->
          <li class="nav-item ms-3">
            <a href="login/daftar.php" class="btn btn-Daftar">
              <i class="fa-solid fa-user-plus"></i> Sign Up
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- ======== Akhir Navbar ======== -->

  <!-- ======== Carousel / Banner ======== -->
  <div id="carouselExample" class="carousel slide" data-bs-ride="carousel"
    style="max-width: 1200px; margin: 40px auto; position: relative;">

    <!-- Wrapper Carousel -->
    <div class="carousel-inner" style="border-radius: 25px; overflow: hidden; height: 450px;">

      <!-- Slide 1 -->
      <div class="carousel-item active position-relative">
        <img src="foto/perpus.jpg" class="d-block w-100" alt="Banner 1" style="object-fit: cover; height: 100%;">

        <!-- Caption teks -->
        <div class="carousel-caption position-absolute text-start"
          style="top: 41%; left: 70px; transform: translateY(-50%);
                 background: rgba(0, 0, 0, 0.45); padding: 30px 35px;
                 border-radius: 15px; max-width: 480px;">
          <h1 class="fw-bold mb-3" style="font-size: 2.3rem; color: #fff;">
            Selamat Datang di <span style="color:#FFD54F;">YuPerpus</span>
          </h1>
          <p style="font-size: 16px; color: #f1f1f1; line-height: 1.6;">
            Temukan koleksi buku terbaik dan referensi belajar digital dengan tampilan yang menarik
            serta mudah diakses kapan saja.
          </p>
          <a href="#" class="btn btn-warning mt-3 fw-semibold px-4 py-2" style="border-radius: 30px;">
            Jelajahi Sekarang
          </a>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item position-relative">
        <img src="foto/perpus.jpg" class="d-block w-100" alt="Banner 2" style="object-fit: cover; height: 100%;">

        <!-- Caption teks -->
        <div class="carousel-caption position-absolute text-start"
          style="top: 42%; left: 70px; transform: translateY(-50%);
                 background: rgba(0, 0, 0, 0.45); padding: 30px 35px;
                 border-radius: 15px; max-width: 480px;">
          <h1 class="fw-bold mb-3" style="font-size: 2.3rem; color: #fff;">
            Perpustakaan Digital Modern
          </h1>
          <p style="font-size: 16px; color: #f1f1f1; line-height: 1.6;">
            Nikmati pengalaman membaca dan mencari referensi dengan fitur interaktif yang memudahkan.
          </p>
          <a href="#" class="btn btn-warning mt-3 fw-semibold px-4 py-2" style="border-radius: 30px;">
            Pelajari Lebih Lanjut
          </a>
        </div>
      </div>
    </div>

    <!-- Tombol navigasi kiri -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev"
      style="position: absolute; left: -55px; top: 50%; transform: translateY(-50%);
             width: 45px; height: 45px; background: rgba(255,255,255,0.6); border-radius: 50%;">
      <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
      <span class="visually-hidden">Previous</span>
    </button>

    <!-- Tombol navigasi kanan -->
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next"
      style="position: absolute; right: -55px; top: 50%; transform: translateY(-50%);
             width: 45px; height: 45px; background: rgba(255,255,255,0.6); border-radius: 50%;">
      <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- ======== Akhir Carousel ======== -->

<!-- ======== Koleksi ======== -->
<section id="about" class="about py-" style="background-color: #f8f9fa;">
  <div class="container p-4 rounded-4 shadow-sm" style="background-color: #e9ecef;">
    <h2 class="text-center mb-4 fw-bold">Koleksi</h2>
    <div class="row justify-content-center g-4">

      <!-- Card 1 -->
      <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0 text-center koleksi-card" style="background-color:#ffffff; border-radius:10px;">
          <img src="foto/buku5.jpg" class="card-img-top mx-auto mt-3 buku-img" alt="Gambar Koleksi 1" style="width:100px; height:140px; object-fit:cover; border-radius:8px; transition:transform 0.3s ease;">
          <div class="card-body">
            <h6 class="card-title fw-bold">Koleksi 1</h6>
            <p class="card-text small text-muted">Penulis: Andi Nugroho<br>Deskripsi: Matematika</p>
            <a href="#" class="btn btn-primary btn-sm px-3">Lihat</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0 text-center koleksi-card" style="background-color:#ffffff; border-radius:10px;">
          <img src="foto/buku2.jpg" class="card-img-top mx-auto mt-3 buku-img" alt="Gambar Koleksi 2" style="width:100px; height:140px; object-fit:cover; border-radius:8px; transition:transform 0.3s ease;">
          <div class="card-body">
            <h6 class="card-title fw-bold">Koleksi 2</h6>
            <p class="card-text small text-muted">Penulis: R. Putri Ayu<br>Deskripsi: Ilmu Pengetahuan Sosial</p>
            <a href="#" class="btn btn-primary btn-sm px-3">Lihat</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0 text-center koleksi-card" style="background-color:#ffffff; border-radius:10px;">
          <img src="foto/buku7.jpg" class="card-img-top mx-auto mt-3 buku-img" alt="Gambar Koleksi 3" style="width:100px; height:140px; object-fit:cover; border-radius:8px; transition:transform 0.3s ease;">
          <div class="card-body">
            <h6 class="card-title fw-bold">Koleksi 3</h6>
            <p class="card-text small text-muted">Penulis: S. Prasetyo<br>Deskripsi: Matematika IX</p>
            <a href="#" class="btn btn-primary btn-sm px-3">Lihat</a>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0 text-center koleksi-card" style="background-color:#ffffff; border-radius:10px;">
          <img src="foto/buku6.jpg" class="card-img-top mx-auto mt-3 buku-img" alt="Gambar Koleksi 4" style="width:100px; height:140px; object-fit:cover; border-radius:8px; transition:transform 0.3s ease;">
          <div class="card-body">
            <h6 class="card-title fw-bold">Koleksi 4</h6>
            <p class="card-text small text-muted">Penulis: D. Rahmawati<br>Deskripsi: Matematika</p>
            <a href="#" class="btn btn-primary btn-sm px-3">Lihat</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ======== Akhir Koleksi ======== -->

  <!-- ======== Tentang Kami (About) ======== -->
<section id="about" class="about">
  <div class="container">
    <div class="row align-items-center w-100">
      <!-- Gambar -->
      <div class="col-lg-6 video-box">
        <img src="foto/da.jpg" class="img-fluid rounded" alt="Tentang YuPerpus">
      </div>

      <!-- Teks -->
      <div class="col-lg-6 d-flex flex-column justify-content-center about-content">
        <div class="section-title">
          <h2 class="fw-bold">Tentang YuPerpus</h2>
          <p>
            YuPerpus adalah perpustakaan digital modern yang memudahkan siswa dan masyarakat
            dalam membaca, mencari, serta meminjam buku secara online. Dengan tampilan yang menarik
            dan fitur interaktif, YuPerpus hadir untuk meningkatkan minat baca dan akses literasi di era digital.
          </p>
        </div>

        <div class="icon-box">
          <div class="icon d-flex align-items-center mb-2">
            <i class="fa-solid fa-book-open"></i>
            <h4 class="title mb-0">Akses Mudah</h4>
          </div>
          <p class="description">
            Pengguna dapat membaca dan menemukan buku favorit hanya dengan beberapa klik, kapan pun dan di mana pun.
          </p>
        </div>

        <div class="icon-box">
          <div class="icon d-flex align-items-center mb-2">
            <i class="fa-solid fa-library"></i>
            <h4 class="title mb-0">Koleksi Lengkap</h4>
          </div>
          <p class="description">
            Ribuan buku pelajaran, referensi, dan bacaan umum tersedia untuk mendukung kegiatan belajar mengajar.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ======== Akhir Tentang Kami ======== -->



  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
