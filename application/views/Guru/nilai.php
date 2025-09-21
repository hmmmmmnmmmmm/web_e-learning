<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?></title>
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
    }
    .sidebar img {
      width: 90px;
      height: 90px;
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
    .menu a {
      display: flex;
      align-items: center;
      padding: 10px 15px;
      margin: 8px 0;
      border-radius: 10px;
      text-decoration: none;
      color: black;
      font-weight: 500;
      transition: 0.3s;
    }
    .menu a.active, .menu a:hover {
      background-color: #5468ff;
      color: white;
    }
    .content {
      background: #fff;
      border-radius: 30px;
      padding: 30px;
      min-height: 90vh;
      margin: 20px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      position: relative;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 sidebar d-flex flex-column align-items-center">
      <img src="https://cdn-icons-png.flaticon.com/512/706/706830.png" alt="Profile">
      <h5><?= $nama ?></h5>
      <small>Teacher</small>
      <hr class="w-100">

      <div class="menu w-100">
        <a href="<?= site_url('guru/dashboard'); ?>" 
           class="<?= ($this->uri->uri_string() == 'guru/dashboard') ? 'active' : '' ?>">
           <i class="fa fa-home me-2"></i> Dashboard
        </a>
        <a href="<?= site_url('guru/materi'); ?>" 
           class="<?= ($this->uri->uri_string() == 'guru/materi') ? 'active' : '' ?>">
           <i class="fa fa-book me-2"></i> Materi
        </a>
        <a href="<?= site_url('guru/soal'); ?>" 
           class="<?= ($this->uri->uri_string() == 'guru/soal') ? 'active' : '' ?>">
           <i class="fa fa-pen me-2"></i> Soal
        </a>
        <a href="<?= site_url('guru/siswa'); ?>" 
           class="<?= ($this->uri->uri_string() == 'guru/siswa') ? 'active' : '' ?>">
           <i class="fa fa-users me-2"></i> Daftar Siswa
        </a>
        <a href="<?= site_url('guru/nilai'); ?>" 
           class="<?= ($this->uri->uri_string() == 'guru/nilai') ? 'active' : '' ?>">
           <i class="fa fa-check me-2"></i> Nilai
        </a>
        <a href="<?= site_url('auth/logout'); ?>">
           <i class="fa fa-sign-out-alt me-2"></i> Logout
        </a>
      </div>
    </div>

    <!-- Content -->
    <div class="col-md-9 col-lg-10">
      <div class="content">
        <h4 class="mb-4">Daftar Nilai Siswa</h4>

        <table class="table table-bordered table-striped">
          <thead class="table-primary">
            <tr>
              <th>No</th>
              <th>Nama Siswa</th>
              <th>Materi</th>
              <th>Nilai</th>
              <th>Tanggal Input</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($nilai)): ?>
              <?php $no=1; foreach($nilai as $row): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $row->nama_siswa ?></td>
                <td><?= $row->nama_materi ?? '-' ?></td>
                <td><?= $row->skor ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row->created_at)) ?></td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center">Belum ada data nilai</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-3">
          <?= $pagination ?>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
