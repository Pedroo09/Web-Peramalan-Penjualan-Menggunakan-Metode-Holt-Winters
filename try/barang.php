<?php include "auth.php"; ?>
<?php
include "config.php";

// Tambah barang
if (isset($_POST['tambah'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    mysqli_query($koneksi, "INSERT INTO barang (nama_barang) VALUES ('$nama_barang')");
    header("Location: barang.php");
    exit;
}

// Hapus barang
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang=$id");
    header("Location: barang.php");
    exit;
}

// Ambil data barang
$barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="barang.php">Grosir Ratna</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="barang.php">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="penjualan.php">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="forecast.php">Peramalan</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="btn btn-outline-light" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">

  <h3 class="mb-3">Tambah Barang</h3>
  <form method="post" class="row g-3 mb-4">
    <div class="col-md-6">
      <input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang" required>
    </div>
    <div class="col-md-2">
      <button type="submit" name="tambah" class="btn btn-success w-100">Tambah</button>
    </div>
  </form>

  <h3 class="mb-3">Daftar Barang</h3>
  <table class="table table-striped table-bordered">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1;
      while ($row = mysqli_fetch_assoc($barang)) { ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['nama_barang'] ?></td>
          <td>
            <a href="barang_edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="barang.php?hapus=<?= $row['id_barang'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini?')">Hapus</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

</div>
</body>
</html>
