<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $judul ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">📘 E-LEARNING</a>
    </div>
  </nav>

  <div class="container mt-5">
    <h3 class="mb-4">Daftar Siswa</h3>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Siswa</button>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>NIS</th>
          <th>No Telp</th>
          <th>Email</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($siswa as $row): ?>
        <tr>
          <td><?= $row->id_siswa ?></td>
          <td><?= $row->nama ?></td>
          <td><?= $row->kelas ?></td>
          <td><?= $row->nis ?></td>
          <td><?= $row->no_telp ?></td>
          <td><?= $row->email ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row->id_siswa ?>">Edit</button>
            <a href="<?= base_url('home/hapus/'.$row->id_siswa) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
          </td>
        </tr>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEdit<?= $row->id_siswa ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post" action="<?= base_url('home/edit/'.$row->id_siswa) ?>">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Siswa</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="text" name="nama" class="form-control mb-2" value="<?= $row->nama ?>" required>
                  <input type="password" name="password" class="form-control mb-2" placeholder="Kosongkan jika tidak ganti password">
                  <select name="kelas" class="form-control mb-2">
                    <option <?= $row->kelas=='kelas 7'?'selected':'' ?>>kelas 7</option>
                    <option <?= $row->kelas=='kelas 8'?'selected':'' ?>>kelas 8</option>
                    <option <?= $row->kelas=='kelas 9'?'selected':'' ?>>kelas 9</option>
                  </select>
                  <input type="number" name="nis" class="form-control mb-2" value="<?= $row->nis ?>" required>
                  <input type="number" name="no_telp" class="form-control mb-2" value="<?= $row->no_telp ?>" required>
                  <input type="email" name="email" class="form-control mb-2" value="<?= $row->email ?>" required>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Simpan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="<?= base_url('home/tambah') ?>">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Siswa</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <select name="kelas" class="form-control mb-2">
              <option>kelas 7</option>
              <option>kelas 8</option>
              <option>kelas 9</option>
            </select>
            <input type="number" name="nis" class="form-control mb-2" placeholder="NIS" required>
            <input type="number" name="no_telp" class="form-control mb-2" placeholder="No Telp" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Tambah</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
