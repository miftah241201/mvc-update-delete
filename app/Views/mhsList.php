<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Daftar Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background-color: #fff3e0; font-family: 'Inter', sans-serif; }
h3 { color: #ff6f00; }
.table thead { background-color: #ff6f00; color: white; }
.table tbody tr:hover { background-color: #ffe0b2; }
.btn { border-radius: 50px; }
</style>
</head>
<body>
<div class="container mt-5">
  <h3 class="text-center mb-4">Daftar Mahasiswa</h3>
  <table class="table table-bordered table-striped shadow-sm bg-white">
    <thead>
      <tr>
        <th>ID</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rs as $mahasiswa): ?>
      <tr>
        <td><?= $mahasiswa['id'] ?></td>
        <td><?= $mahasiswa['nim'] ?></td>
        <td><?= $mahasiswa['nama'] ?></td>
        <td>
          <a href="?act=edit&id=<?= $mahasiswa['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="?act=delete&id=<?= $mahasiswa['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus?')">Delete</a>
          <a href="?act=tampil-data&id=<?= $mahasiswa['id'] ?>" class="btn btn-sm btn-info">Detail</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="text-center mt-3">
    <a href="?act=home" class="btn btn-outline-warning">Tambah Data Baru</a>
  </div>
</div>
</body>
</html>
