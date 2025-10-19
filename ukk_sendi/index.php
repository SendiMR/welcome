<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
  <title></title>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-success p-3">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="gambar/sma manonjaya.png" class="w-50 h-50" alt="Logo SMAN 1 Manonjaya" />
      </a>
      <h4 class="text-warning p-3">SMAN 1 MANONJAYA</h4>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

     <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
  <ul class="navbar-nav mb-2 mb-lg-0">
    <li class="nav-item">
      <a class="nav-link active text-white fw-bold" aria-current="page" href="index.php">Beranda</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-white fw-bold" href="profil.php">Profil</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-white fw-bold" href="ekskul.php">Ekstrakulikuler</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-white fw-bold" href="Galeri.php">Galeri</a>
    </li>
    <li class="nav-item">
      <a class="nav-link text-white fw-bold" href="Visi.php">Visi & Misi</a>
    </li>
  </ul>
</div>

  </nav>
  <!-- TUTUP NAV -->

  <!-- SECTION BERITA -->
  <div id="carouselExample" class="carousel slide carousel-fade">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="gambar/guru.jpg" class="d-block w-100" alt="Guru" style="object-fit: cover; height: 600px;" />
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
        <h5>Tenaga Pendidik Berkualitas</h5>
        <p>Guru-guru berpengalaman mendukung prestasi siswa.</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="gambar/siswa.jpg" class="d-block w-100" alt="Siswa" style="object-fit: cover; height: 600px;" />
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
        <h5>Aktivitas Siswa</h5>
        <p>Siswa aktif dan kreatif dalam kegiatan sekolah.</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="gambar/batur.jpg" class="d-block w-100" alt="Pemandangan" style="object-fit: cover; height: 600px;" />
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
        <h5>Lingkungan Asri</h5>
        <p>Suasana sekolah yang nyaman dan hijau.</p>
      </div>
    </div>
  </div>

  <!-- Tombol Navigasi -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Sebelumnya</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Selanjutnya</span>
  </button>

  <!-- Indikator Slide -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
</div>


  <!-- TUTUP SECTION BERITA -->

    <!-- SECTION BERITA SEKOLAH -->
  <section class="container my-5">
    <h3 class="text-center fw-bold mb-4 ">Berita Sekolah</h3>
    <div class="row">

      <!-- Card 1 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow">
          <img src="gambar/guru-sman-manonjaya-780x470.jpeg" class="card-img-top" alt="Berita 1" />
          <div class="card-body">
            <h5 class="card-title ">Guru SMAN Manonjaya Dapatkan Kembali Motor yang Hilang</h5>
            <p class="card-text">
              Air mata Mella Lisianti Gustiar (35) tak bisa dibendung ketika sebuah kabar datang menghampiri:  motor yang sempat hilang akhirnya kembali. Bagi Mella, seorang Guru SMAN Manonjaya, motor itu bukan sekadar kendaraan. Ia baru saja membelinya beberapa minggu sebelum raib digondol maling
            </p>
          </div>
          <div class="card-footer bg-transparent border-0">
            <a href="#" class="btn btn-outline-success btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow">
          <img src="gambar/guru-sman-manonjaya-780x470.jpeg" class="card-img-top" alt="Berita 2" />
          <div class="card-body">
            <h5 class="card-title ">Guru SMAN Manonjaya Dapatkan Kembali Motor yang Hilang</h5>
            <p class="card-text">
              Air mata Mella Lisianti Gustiar (35) tak bisa dibendung ketika sebuah kabar datang menghampiri:  motor yang sempat hilang akhirnya kembali. Bagi Mella, seorang Guru SMAN Manonjaya, motor itu bukan sekadar kendaraan. Ia baru saja membelinya beberapa minggu sebelum raib digondol maling
            </p>
          </div>
          <div class="card-footer bg-transparent border-0">
            <a href="#" class="btn btn-outline-success btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 border-0 shadow">
          <img src="gambar/guru-sman-manonjaya-780x470.jpeg" class="card-img-top" alt="Berita 3" />
          <div class="card-body">
            <h5 class="card-title">Guru SMAN Manonjaya Dapatkan Kembali Motor yang Hilang</h5>
            <p class="card-text">
             Air mata Mella Lisianti Gustiar (35) tak bisa dibendung ketika sebuah kabar datang menghampiri:  motor yang sempat hilang akhirnya kembali. Bagi Mella, seorang Guru SMAN Manonjaya, motor itu bukan sekadar kendaraan. Ia baru saja membelinya beberapa minggu sebelum raib digondol maling
            </p>
          </div>
          <div class="card-footer bg-transparent border-0">
            <a href="#" class="btn btn-outline-success btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

    </div>

    <div class="text-center mt-3">
      <a href="#" class="btn btn-success">Lihat Semua Berita</a>
    </div>
  </section>
  <!-- TUTUP SECTION BERITA -->


  <!-- SECTION GALERI -->
  <div class="container mt-4">
    <h4 class="mb-3 text-center">Galeri</h4>
    <div class="row">
      <div class="col-lg-3">
        <div class="card">
          <div class="card-body">
            <img src="gambar/DSC07465.JPG" alt="" class="w-100 h-50" />
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="card">
          <div class="card-body">
            <img src="gambar/DSC09599 (1).JPG" alt="" class="w-100 h-50" />
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="card">
          <div class="card-body">
            <img src="gambar/DSC09599.JPG" alt="" class="w-100 h-50" />
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="card">
          <div class="card-body">
            <img src="gambar/DSC09619 (1).JPG" alt="" class="w-100 h-50" />
          </div>
        </div>
      </div>
    </div>

    <div class="text-center my-4">
      <a class="btn btn-info" href="#">Intip Lainnya</a>
    </div>

    <!-- SECTION STATISTIK -->
<div class="container my-5">
  <h3 class="mb-4 text-center fw-bold">Statistik</h3>
  <div class="row text-center">

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card bg-primary text-white border-0">
        <div class="card-body">
          <h3 class="fw-bold">1500</h3>
          <p class="mb-0">Siswa</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card bg-success text-white border-0">
        <div class="card-body">
          <h3 class="fw-bold">100</h3>
          <p class="mb-0">Pendidik</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card bg-warning text-dark border-0">
        <div class="card-body">
          <h3 class="fw-bold">5</h3>
          <p class="mb-0">Kejuruan</p>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card bg-danger text-white border-0">
        <div class="card-body">
          <h3 class="fw-bold">45</h3>
          <p class="mb-0">Rombel</p>
        </div>
      </div>
    </div>

  </div>
</div>
  </div>
  

  <!-- TUTUP SECTION GALERI & STATISTIK -->

  <!-- SECTION FOOTER -->
<footer class="bg-success text-white mt-5 w-100">
  <div class="container py-4">
    <div class="row">
      <div class="col-lg-12">
        <h3 class="text-black p-3">Hubungi Kami</h3>
      </div>
    </div>

    <div class="row text-white">
      <div class="col-lg-4">
        <div class="p-4">
          <h4>SMAN 1 Manonjaya</h4>
          <hr />
          <p>Jl. Patrol Kulon RT. 03 RW. 01<br />Kabupaten Tasikmalaya</p>
          <p><img src="gambar/icons8-telephone-50 (3).png" alt="" /> +0265-380054</p>
          <p><img src="gambar/icons8-mail-50.png" alt="" /> isman1manonjaya@gmail.com</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="p-4">
          <h4>Tags</h4>
          <hr />
          <p>Pengumuman</p>
          <p>Berita</p>
          <p>Sekilas Info</p>
          <p>Kegiatan Sekolah</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="p-4">
          <h4>Ikuti Kami</h4>
          <hr />
          <p><img src="gambar/icons8-instagram-logo-50 (2).png" alt="" /> Instagram</p>
          <p><img src="gambar/icons8-twitter-squared-48.png" alt="" /> Twitter</p>
          <p><img src="gambar/icons8-youtube-50 (1).png" alt="" /> YouTube</p>
          <p><img src="gambar/icons8-tiktok-50 (1).png" alt="" /> TikTok</p>
        </div>
      </div>
    </div>

    <div class="text-center pt-3 border-top border-light">
      <h6 class="mb-1">© 2020 - 2025 SMAN 1 MANONJAYA All rights reserved.</h6>
      <h6>Powered By Sendi Muhammad Rizki</h6>
    </div>
  </div>
</footer>
<!-- TUTUP SECTION FOOTER -->


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>
</body>
</html>
