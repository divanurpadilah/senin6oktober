<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Website resmi SMKN 4 Tasikmalaya</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    /* Navbar biru tua dengan shadow dan transisi */
    .navbar-dark-blue {
      background-color: #1072f1 !important;
      box-shadow: 0 4px 8px rgb(13 71 161 / 0.4);
      transition: background-color 0.3s ease;
    }
    .navbar-dark-blue .nav-link {
      transition: color 0.3s ease;
    }
    .navbar-dark-blue .nav-link:hover,
    .navbar-dark-blue .nav-link:focus {
      color: #ffca28 !important; /* warna kuning keemasan untuk hover */
    }

    /* Galeri card dengan hover zoom */
    .card {
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgb(0 0 0 / 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      background-color: #fff;
    }
    .card:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 20px rgb(0 0 0 / 0.2);
      z-index: 10;
    }
    .card img {
      transition: transform 0.3s ease;
      object-fit: cover;
      height: 200px;
      width: 100%;
      display: block;
    }

    /* Footer styling */
    footer {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      letter-spacing: 0.02em;
    }
    footer h5 {
      border-bottom: 2px solid #ffca28;
      padding-bottom: 6px;
      margin-bottom: 15px;
    }
    footer a {
      transition: color 0.3s ease;
    }
    footer a:hover {
      color: #ffca28 !important;
      text-decoration: underline;
    }
    footer ul.list-unstyled.d-flex li a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background-color: #144a91;
      color: #fff;
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    footer ul.list-unstyled.d-flex li a:hover {
      background-color: #ffca28;
      color: #0d47a1;
    }

    /* Responsive tweaks */
    @media (max-width: 576px) {
      .card img {
        height: 150px;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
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


  <!-- SECTION GALERI -->
  <section class="container my-5">
    <h2 class="mb-4 text-center fw-bold" style="color:#1072f1;">Galeri Kegiatan SMKN 4 TASIKMALAYA</h2>
    <div class="row g-4">
      <div class="col-12 col-md-3">
        <div class="card">
          <img src="news.jpg" class="card-img-top" alt="Galeri 1" />
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card">
          <img src="hgur.jpg" class="card-img-top" alt="Galeri 2" />
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card">
          <img src="rdig.jpg" class="card-img-top" alt="Galeri 3" />
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card">
          <img src="idk.jpg" class="card-img-top" alt="Galeri 4" />
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-primary text-light pt-5 pb-3">
    <div class="container">
      <div class="row">
        <!-- Alamat Sekolah -->
        <div class="col-md-3 mb-4">
          <h5>Alamat Sekolah</h5>
          <address class="mb-2">
            SMKN Negeri 4 Tasikmalaya<br />
            Jl. Depok, Sukamenak,<br />
            Purbaratu, Kota Tasikmalaya,<br />
            Jawa Barat 46196<br />
            <abbr title="Telepon">Tel:</abbr> (0265) 123456
          </address>
          <a href="https://www.google.com/maps/search/?api=1&query=SMKN+4+Tasikmalaya" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">Lihat di Google Maps</a>
        </div>

        <!-- Peta Google Maps -->
        <div class="col-md-3 mb-4">
          <h5>Lokasi Kami</h5>
          <div class="ratio ratio-4x3 rounded overflow-hidden">
            <iframe
              src="https://www.google.com/maps?q=SMKN%204%20Tasikmalaya&output=embed"
              style="border:0;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

        <!-- SNS -->
        <div class="col-md-3 mb-4">
          <h5>Ikuti Kami</h5>
          <ul class="list-unstyled d-flex gap-3">
            <li><a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook" class="text-light"><i class="bi bi-facebook fs-4"></i></a></li>
            <li><a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram" class="text-light"><i class="bi bi-instagram fs-4"></i></a></li>
            <li><a href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter" class="text-light"><i class="bi bi-twitter fs-4"></i></a></li>
            <li><a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube" class="text-light"><i class="bi bi-youtube fs-4"></i></a></li>
          </ul>
        </div>

        <!-- Link Eksternal -->
        <div class="col-md-3 mb-4">
          <h5>Tautan Eksternal</h5>
          <ul class="list-unstyled">
            <li><a href="https://smkn4-tsm.sch.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Website Resmi</a></li>
            <li><a href="https://www.kemdikbud.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Kemdikbud</a></li>
            <li><a href="https://disdik.jabarprov.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Disdik Jawa Barat</a></li>
          </ul>
        </div>
      </div>

      <hr class="border-light" />

      <div class="text-center">
        <small>&copy; 2025 SMKN 4 Tasikmalaya. All rights reserved.</small>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>