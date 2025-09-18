<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $judul ?></title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    .hero-section {
      background-color: #cfdafe;
      padding: 60px 0;
    }
    .hero-img {
      width: 100%;
      max-width: 350px;
      border-radius: 15px;
    }
    .about-section {
      padding: 60px 0;
    }
    .categories {
      padding: 60px 0;
      background-color: #f8f9fa;
    }
    .category-card {
      border-radius: 12px;
      transition: 0.3s;
      background: #cfdafe;
    }
    .category-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .footer {
      background-color: #cfdafe;
      padding: 40px 0;
    }
    .footer h6 {
      font-weight: bold;
      margin-bottom: 20px;
    }
    .footer a {
      text-decoration: none;
      color: #000;
      display: block;
      margin-bottom: 8px;
    }
    .footer a:hover {
      color: #0d6efd;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">📘 E-LEARNING</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?= base_url('')?>">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('about')?>">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
          <li class="nav-item"><a class="nav-link" href="#review">Review</a></li>
          <li class="nav-item"><a class="btn btn-primary ms-2" href="<?= base_url('auth')?>">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h3><i>e - Learning</i></h3>
          <h4 class="fw-bold">untuk Generasi Cerdas</h4>
          <p>Akses materi pembelajaran interaktif hanya dengan sekali klik.</p>
          <a href="#" class="btn btn-dark">Read More</a>
        </div>
        <div class="col-md-6 text-center">
          <img src="https://img.freepik.com/free-photo/three-indonesian-students-uniform-standing-isolated_53876-144783.jpg" class="hero-img" alt="Students">
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <div class="container">
      <h5 class="fw-bold mb-4">About us</h5>
      <div class="row align-items-center">
        <div class="col-md-4">
          <img src="https://img.freepik.com/free-photo/young-woman-holding-stack-books-covering-her-face_23-2148209394.jpg" class="img-fluid rounded" alt="About">
        </div>
        <div class="col-md-8">
          <p>
            Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. 
            Clita erat ipsum et lorem et sit.
          </p>
          <p>
            Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. 
            Clita erat ipsum et lorem et sit.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Section -->
  <section class="categories" id="categories">
    <div class="container text-center">
      <h5 class="mb-4">CATEGORIES</h5>
      <div class="row">
        <div class="col-md-4 mb-3">
          <div class="card category-card p-3">
            <img src="https://img.freepik.com/free-vector/back-school-equipment-supplies-cartoon-vector-illustration_107791-16295.jpg" class="card-img-top" alt="kelas 7">
            <div class="card-body">
              <a href="#" class="btn btn-primary">Kelas 7</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card category-card p-3">
            <img src="https://img.freepik.com/free-vector/school-supplies-concept-illustration_114360-904.jpg" class="card-img-top" alt="kelas 8">
            <div class="card-body">
              <a href="#" class="btn btn-primary">Kelas 8</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card category-card p-3">
            <img src="https://img.freepik.com/free-vector/back-school-concept-illustration_114360-906.jpg" class="card-img-top" alt="kelas 9">
            <div class="card-body">
              <a href="#" class="btn btn-primary">Kelas 9</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h6>Quick Link</h6>
          <a href="#about">About</a>
          <a href="#categories">Categories</a>
          <a href="#">Home</a>
          <a href="#review">Review</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
