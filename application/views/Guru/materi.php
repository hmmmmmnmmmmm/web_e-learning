<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body { background-color: #cfdafe; font-family: 'Segoe UI', sans-serif; }
    .sidebar { background-color: #cfdafe; height: 100vh; padding: 20px; border-radius: 0 30px 30px 0; }
    .sidebar img { width: 90px; height: 90px; border-radius: 50%; margin-bottom: 10px; }
    .sidebar h5 { margin: 0; font-weight: bold; }
    .sidebar small { color: gray; }
    .menu a { display: flex; align-items: center; padding: 10px 15px; margin: 8px 0; border-radius: 10px; text-decoration: none; color: black; font-weight: 500; transition: 0.3s; }
    .menu a.active, .menu a:hover { background-color: #5468ff; color: white; }
    .content { background: #fff; border-radius: 30px; padding: 30px; height: 90vh; margin: 20px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); position: relative; overflow-y: auto; }
    .tab-buttons button { border: none; background: #f1f1f1; margin-right: 10px; padding: 10px 20px; border-radius: 10px; font-weight: 500; }
    .tab-buttons button.active { background: #5468ff; color: white; }
    .materi-card { background: #f8f9fa; border-radius: 15px; padding: 20px; margin-bottom: 15px; box-shadow: 0px 2px 5px rgba(0,0,0,0.1); position: relative; }
    .materi-card h6 { font-weight: bold; }
    .materi-card small { color: gray; }
    .action-icons { position: absolute; top: 20px; right: 30px; }
    .action-icons a { color: #5468ff; margin-left: 12px; font-size: 20px; }
    .top-actions { position: absolute; top: 20px; right: 30px; }
    .top-actions a { color: #5468ff; margin-left: 15px; font-size: 22px; }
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
        <a href="<?= site_url('guru/dashboard'); ?>"><i class="fa fa-home me-2"></i> Dashboard</a>
        <a href="<?= site_url('guru/materi'); ?>" class="active"><i class="fa fa-book me-2"></i> Materi</a>
        <a href="<?= site_url('guru/soal'); ?>"><i class="fa fa-pen me-2"></i> Soal</a>
        <a href="<?= site_url('guru/siswa'); ?>"><i class="fa fa-users me-2"></i> Daftar Siswa</a>
        <a href="<?= site_url('guru/nilai'); ?>"><i class="fa fa-check me-2"></i> Nilai</a>
        <a href="<?= site_url('auth/logout'); ?>"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
      </div>
    </div>

    <!-- Content -->
    <div class="col-md-9 col-lg-10">
      <div class="content">

        <!-- Top Actions -->
        <div class="top-actions">
          <a href="<?= site_url('guru/materi/tambah'); ?>" title="Tambah Materi"><i class="fa fa-plus"></i></a>
          <a href="#" title="Lihat Buku"><i class="fa fa-book"></i></a>
        </div>

        <!-- Tabs -->
        <div class="tab-buttons mb-4">
          <a href="<?= site_url('guru/materi/index/narasi'); ?>"><button class="<?= ($kategori=='narasi')?'active':'' ?>">Narasi</button></a>
          <a href="<?= site_url('guru/materi/index/literasi'); ?>"><button class="<?= ($kategori=='literasi')?'active':'' ?>">Literasi</button></a>
          <a href="<?= site_url('guru/materi/index/numerasi'); ?>"><button class="<?= ($kategori=='numerasi')?'active':'' ?>">Numerasi</button></a>
        </div>

        <!-- Daftar Materi -->
        <?php if (!empty($materi)): ?>
          <?php foreach ($materi as $row): ?>
            <div class="materi-card">
              <h6><?= $row->judul ?></h6>
              <p><?= $row->isi ?></p>
              <small><i class="fa fa-clock"></i> <?= $row->created_at ?></small>

              <div class="action-icons">
                <a href="<?= site_url('guru/materi/edit/'.$row->id); ?>" title="Edit"><i class="fa fa-edit"></i></a>
                <a href="<?= site_url('guru/materi/hapus/'.$row->id); ?>" title="Hapus" onclick="return confirm('Yakin hapus materi ini?')"><i class="fa fa-trash"></i></a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="alert alert-info">Belum ada materi di kategori ini.</div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

</body>
</html>
