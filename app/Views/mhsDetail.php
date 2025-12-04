<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Detail Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>body { background-color: #f5f5f5; font-family: 'Inter', sans-serif; }</style>
</head>
<body>
<div class="container mt-5">
  <div class="card shadow-sm w-50 mx-auto">
    <div class="card-body">
      <h3 class="card-title mb-4 text-center">Detail Mahasiswa</h3>
      <p><strong>ID:</strong> <?php echo $rs['id']; ?></p>
      <p><strong>NIM:</strong> <?php echo $rs['nim']; ?></p>
      <p><strong>Nama:</strong> <?php echo $rs['nama']; ?></p>
      <div class="text-center mt-3">
        <a href="/updelmvc/?act=tampil-data" class="btn btn-outline-secondary">Kembali</a>
      </div>
    </div>
  </div>
</div>
</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Detail Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background-color: #e0f7fa; font-family: 'Inter', sans-serif; }
.card { border-radius: 15px; }
.card p { font-size: 1.1rem; }
</style>
</head>
<body>
<div class="container mt-5">
  <div class="card shadow-lg w-50 mx-auto">
    <div class="card-body">
      <h3 class="card-title mb-4 text-center text-primary">Detail Mahasiswa</h3>
      <ul class="list-group list-group-flush mb-3">
        <li class="list-group-item"><strong>ID:</strong> <?= $rs['id'] ?></li>
        <li class="list-group-item"><strong>NIM:</strong> <?= $rs['nim'] ?></li>
        <li class="list-group-item"><strong>Nama:</strong> <?= $rs['nama'] ?></li>
      </ul>
      <div class="text-center">
        <a href="/updelmvc/?act=tampil-data" class="btn btn-outline-primary">Kembali ke Daftar</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>

