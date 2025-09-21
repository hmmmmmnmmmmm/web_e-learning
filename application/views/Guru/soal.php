<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Soal - E-Learning</title>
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
      height: 90vh;
      margin: 20px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      overflow-y: auto;
    }
    .form-label {
      font-weight: 500;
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
        <h4 class="mb-4">Tambah Soal</h4>
        
        <!-- Form tambah soal -->
        <form action="<?= base_url('guru/soal/simpan') ?>" method="post">
          <div class="mb-3">
            <label class="form-label">Pilih Materi</label>
            <select name="materi_id" class="form-control" required>
              <option value="">-- Pilih Materi --</option>
              <?php foreach ($materi as $m): ?>
                <option value="<?= $m->id ?>"><?= $m->judul ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Pertanyaan</label>
            <textarea name="pertanyaan" class="form-control" rows="3" required></textarea>
          </div>

          <div class="mb-2">
            <label class="form-label">Opsi A</label>
            <input type="text" name="opsi_a" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Opsi B</label>
            <input type="text" name="opsi_b" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Opsi C</label>
            <input type="text" name="opsi_c" class="form-control">
          </div>
          <div class="mb-2">
            <label class="form-label">Opsi D</label>
            <input type="text" name="opsi_d" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Jawaban Benar</label>
            <select name="jawaban_benar" class="form-control" required>
              <option value="opsi_a">Opsi A</option>
              <option value="opsi_b">Opsi B</option>
              <option value="opsi_c">Opsi C</option>
              <option value="opsi_d">Opsi D</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>

        <hr class="my-4">

        <!-- List Soal -->
        <h5>Draf Soal</h5>
        <ol>
          <?php foreach ($soal as $s): ?>
            <li class="mb-3">
              <b><?= $s->pertanyaan ?></b><br>
              <small>(Materi: <?= $s->materi_judul ?>)</small><br>
              A. <?= $s->opsi_a ?><br>
              B. <?= $s->opsi_b ?><br>
              C. <?= $s->opsi_c ?><br>
              D. <?= $s->opsi_d ?><br>
              <b>Jawaban Benar:</b> <?= strtoupper(substr($s->jawaban_benar, -1)) ?><br>
              <small><i><?= $s->created_at ?></i></small>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </div>
</div>

</body>
</html>
