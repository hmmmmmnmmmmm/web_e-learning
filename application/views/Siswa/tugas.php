<h3 class="mb-4"><?= $judul ?></h3>

<?php if (!empty($soal)): ?>
  <form method="post" action="<?= site_url('siswa/tugas/jawab_soal'); ?>">
    <?php foreach ($soal as $i => $row): ?>
      <div class="card mb-3">
        <div class="card-body">
          <h6>Soal <?= $i+1 ?>:</h6>
          <p><?= $row->pertanyaan ?></p>
          <div class="form-check">
            <input type="radio" name="jawaban[<?= $row->id ?>]" value="a" class="form-check-input" id="a<?= $row->id ?>">
            <label class="form-check-label" for="a<?= $row->id ?>"><?= $row->opsi_a ?></label>
          </div>
          <div class="form-check">
            <input type="radio" name="jawaban[<?= $row->id ?>]" value="b" class="form-check-input" id="b<?= $row->id ?>">
            <label class="form-check-label" for="b<?= $row->id ?>"><?= $row->opsi_b ?></label>
          </div>
          <div class="form-check">
            <input type="radio" name="jawaban[<?= $row->id ?>]" value="c" class="form-check-input" id="c<?= $row->id ?>">
            <label class="form-check-label" for="c<?= $row->id ?>"><?= $row->opsi_c ?></label>
          </div>
          <div class="form-check">
            <input type="radio" name="jawaban[<?= $row->id ?>]" value="d" class="form-check-input" id="d<?= $row->id ?>">
            <label class="form-check-label" for="d<?= $row->id ?>"><?= $row->opsi_d ?></label>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
  </form>
<?php else: ?>
  <div class="alert alert-info">Belum ada soal tersedia.</div>
<?php endif; ?>
