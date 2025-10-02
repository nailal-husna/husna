<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website resmi SMKN 4 Tasikmalaya</title>
  
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <!-- Kustom CSS untuk navbar biru tua -->
  <style>
    /* Navbar biru tua dengan shadow dan transisi */
    .navbar-dark-blue {
      background-color: #0d47a1 !important;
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
      <a class="d-flex align-items-center text-white text-decoration-none">
        <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png" alt="Logo SMKN 4" width="40" class="me-2" />
        <span class="navbar-brand fw-bold mb-0">SMKN 4 Tasikmalaya</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link {{ request()->is("/") ? "active" : false}}" aria-current="page" href="/">Beranda</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("profil") ? "active" : false}}" aria-current="page" href="/profile">Profil Sekolah</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("ekskul") ? "active" : false}}" aria-current="page" href="/ekskul">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("galeri") ? "active" : false}}" aria-current="page" href="/galeri">Galeri </a>
        </li>
        <li class="nav-item">
            <a class="nav-link  {{ request()->is("kontak") ? "active" : false}}" aria-current="page" href="/kontak">Kontak </a>
        </li>
    </div>
    </div>
  </nav> 

