<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Materi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit Materi</h3>
    <form method="post">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" 
                   value="<?= htmlspecialchars($materi->judul) ?>" required>
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="5" required><?= htmlspecialchars($materi->isi) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="narasi"   <?= $materi->kategori == 'narasi' ? 'selected' : '' ?>>Narasi</option>
                <option value="literasi" <?= $materi->kategori == 'literasi' ? 'selected' : '' ?>>Literasi</option>
                <option value="numerasi" <?= $materi->kategori == 'numerasi' ? 'selected' : '' ?>>Numerasi</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('guru/materi/index/'.$materi->kategori) ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
