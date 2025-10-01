<h3 class="mb-4"><?= $judul ?></h3>

<?php if (!empty($nilai)): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Materi ID</th>
          <th>Skor</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($nilai as $i => $row): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= $row->materi_id ?></td>
            <td><span class="badge bg-success"><?= $row->skor ?></span></td>
            <td><?= $row->created_at ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-info">Belum ada nilai yang tercatat.</div>
<?php endif; ?>
