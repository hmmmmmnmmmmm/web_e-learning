<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?? 'Dashboard Siswa' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      background-color: #cfdafe;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      background-color: #cfdafe;
      height: 100vh;
      padding: 20px;
      border-radius: 0 30px 30px 0;
      text-align: center;
    }
    .sidebar img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      margin-bottom: 10px;
    }
    .sidebar h5 {
      margin: 0;
      font-weight: bold;
    }
    .sidebar small {
      color: gray;
    }
    .top-menu {
      display: flex;
      gap: 40px;
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .top-menu a {
      text-decoration: none;
      color: black;
      transition: 0.3s;
    }
    .top-menu a.active, .top-menu a:hover {
      color: #5468ff;
    }
    .content {
      background: #fff;
      border-radius: 30px;
      padding: 30px;
      height: 90vh;
      margin: 20px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      overflow-y: auto;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 sidebar d-flex flex-column align-items-center">
      <img src="https://cdn-icons-png.flaticon.com/512/201/201818.png" alt="Profile">
      <h5><?= $nama ?? '' ?></h5>
      <small>Students</small>
      <hr class="w-100">
      <a href="<?= site_url('auth/logout'); ?>" class="btn btn-sm btn-danger mt-3">
        <i class="fa fa-sign-out-alt"></i> Logout
      </a>
    </div>

    <!-- Content -->
    <div class="col-md-9 col-lg-10">
      <div class="content">
        <div class="top-menu">
          <a href="<?= site_url('siswa/tugas'); ?>" class="<?= ($this->uri->uri_string() == 'siswa/tugas') ? 'active' : '' ?>">Tugas</a>
          <a href="<?= site_url('siswa/nilai'); ?>" class="<?= ($this->uri->uri_string() == 'siswa/nilai') ? 'active' : '' ?>">Nilai</a>
        </div>

        <!-- Konten halaman -->
        <div>
          <?= $konten ?? '<p>Selamat datang di dashboard siswa</p>' ?>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
