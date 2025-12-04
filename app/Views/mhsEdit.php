<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Data Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background-color: #fff3e0; font-family: 'Inter', sans-serif; }
.card { border-radius: 15px; }
.card-title { color: #ff6f00; }
</style>
</head>
<body>
<div class="container mt-5">
  <div class="card shadow-lg w-50 mx-auto">
    <div class="card-body">
      <h3 class="card-title mb-4 text-center">Edit Data Mahasiswa</h3>
      <form method="post" action="/updelmvc/?act=update">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="mb-3">
          <label class="form-label">NIM</label>
          <input type="text" class="form-control" name="nim" value="<?= $data['nim'] ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control" name="nama" value="<?= $data['nama'] ?>" required>
        </div>
        <button type="submit" class="btn btn-warning w-100">Update</button>
      </form>
      <div class="text-center mt-3">
        <a href="/updelmvc/?act=tampil-data" class="btn btn-outline-warning">Kembali ke Daftar</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
