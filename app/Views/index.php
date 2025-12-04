<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mahasiswa UpdelMVC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background-color: #f0f8ff; font-family: 'Inter', sans-serif; }
</style>
</head>
<body>
<div class="container mt-5">
  <div class="row">
    <!-- Form Input -->
    <div class="col-md-4">
      <div class="card shadow-lg">
        <div class="card-body">
          <h4 class="text-center mb-3">Tambah Mahasiswa</h4>
          <form method="post" action="?act=simpan">
            <div class="mb-3">
              <label class="form-label">NIM</label>
              <input type="text" class="form-control" name="nim" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="nama" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Daftar Mahasiswa -->
    <div class="col-md-8">
      <h4 class="mb-3 text-center">Daftar Mahasiswa</h4>
      <table class="table table-striped table-bordered shadow-sm bg-white">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($rs)): foreach($rs as $mahasiswa): ?>
          <tr>
            <td><?= $mahasiswa['id'] ?></td>
            <td><?= $mahasiswa['nim'] ?></td>
            <td><?= $mahasiswa['nama'] ?></td>
            <td>
              <a href="?act=edit&id=<?= $mahasiswa['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="?act=delete&id=<?= $mahasiswa['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
