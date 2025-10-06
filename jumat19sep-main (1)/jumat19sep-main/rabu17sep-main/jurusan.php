<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website resmi SMKN 4 Tasikmalaya</title>
  
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <!-- Kustom CSS untuk navbar biru tua -->
  <style>
    .navbar-dark-blue {
      background-color: #1072f1 !important;
    }
  </style>
</head>
<body>

  <!-- ====== NAVBAR ====== -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-dark-blue">
    <div class="container">
      <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png"
           alt="Logo SMKN 4"
           width="40"
           class="d-inline-block align-text-top me-2">
      <a class="navbar-brand fw-bold" href="#">SMKN 4 TASIKMALAYA</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="profil.php">Profil Sekolah</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="ekstrakurikuler.php">Ekstrakurikuler</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="galeri.php">Galeri</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="jurusan.php">Jurusan</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- (Bagian lainnya tetap sama, tidak diubah) -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

        </ul>
      </div>
    </div>
  </nav>

  <!-- ====== SECTION EKSTRAKULIKULER ====== -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-4 text-center fw-bold" style="color:#1072f1;">JURUSAN</h2>
      <div class="row g-4">

        <!-- TBSM -->
        <div class="col-md-4">
          <div class="card h-100">
            <img src="tsm.jpg" class="card-img-top" alt="Tbsm">
            <div class="card-body"><h5 class="card-title">TEKNIK SEPEDA MOTOR</h5></div>
          </div>
        </div>

        <!-- PPLG -->
        <div class="col-md-4">
          <div class="card h-100">
            <img src="pt.jpeg" class="card-img-top" alt="PPLG">
            <div class="card-body"><h5 class="card-title">PENGEMBANGAN PERANGKAT LUNAK</h5></div>
          </div>
        </div>

        <!-- TKJ -->
        <div class="col-md-4">
          <div class="card h-100">
            <img src="tkj.jpg" class="card-img-top" alt="TKJ">
            <div class="card-body"><h5 class="card-title">TEKNIK KOMPUTER JARINGAN</h5></div>
          </div>
        </div>

        <!-- DKV -->
        <div class="col-md-4">
          <div class="card h-100">
            <img src="dkv.jpg" class="card-img-top" alt="DKV">
            <div class="card-body"><h5 class="card-title">DESAIN KOMUNIKASI VISUAL</h5></div>
          </div>
        </div>

        <!-- TOI -->
        <div class="col-md-4">
          <div class="card h-100">
            <img src="toi.jpg"
                 class="card-img-top" alt="TOI">
            <div class="card-body"><h5 class="card-title">TEKNIK OTOMASI INDUSTRI</h5></div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ====== FOOTER ====== -->
  <footer class="bg-primary text-light pt-5 pb-3">
    <div class="container">
      <div class="row">

        <!-- Alamat Sekolah -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Alamat Sekolah</h5>
          <address class="mb-2">
            SMKN Negeri 4 Tasikmalaya<br>
            Jl. Depok, Sukamenak,<br>
            Purbaratu, Kota Tasikmalaya,<br>
            Jawa Barat 46196<br>
            <abbr title="Telepon">Tel:</abbr> (0265) 123456
          </address>
          <a href="https://www.google.com/maps/search/?api=1&query=SMKN+4+Tasikmalaya"
             target="_blank" rel="noopener"
             class="btn btn-sm btn-outline-light">
            Lihat di Google Maps
          </a>
        </div>

        <!-- Peta Google Maps -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Lokasi Kami</h5>
          <div class="ratio ratio-4x3">
            <iframe src="https://www.google.com/maps?q=SMKN%204%20Tasikmalaya&output=embed"
                    style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

        <!-- SNS -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Ikuti Kami</h5>
          <ul class="list-unstyled d-flex gap-3">
            <li><a href="https://facebook.com/" target="_blank" class="text-light"><i class="bi bi-facebook fs-4"></i></a></li>
            <li><a href="https://instagram.com/" target="_blank" class="text-light"><i class="bi bi-instagram fs-4"></i></a></li>
            <li><a href="https://twitter.com/" target="_blank" class="text-light"><i class="bi bi-twitter fs-4"></i></a></li>
            <li><a href="https://youtube.com/" target="_blank" class="text-light"><i class="bi bi-youtube fs-4"></i></a></li>
          </ul>
        </div>

        <!-- Tautan Eksternal -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Tautan Eksternal</h5>
          <ul class="list-unstyled">
            <li><a href="https://smkn4-tsm.sch.id" target="_blank" class="text-light text-decoration-none">Website Resmi</a></li>
            <li><a href="https://www.kemdikbud.go.id" target="_blank" class="text-light text-decoration-none">Kemdikbud</a></li>
            <li><a href="https://disdik.jabarprov.go.id" target="_blank" class="text-light text-decoration-none">Disdik Jawa Barat</a></li>
          </ul>
        </div>

      </div>
      <hr class="border-light">
      <div class="text-center">
        <small>&copy; 2025 SMKN 4 Tasikmalaya. All rights reserved.</small>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>