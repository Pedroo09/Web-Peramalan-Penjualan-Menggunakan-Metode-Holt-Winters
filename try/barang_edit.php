<?php include "auth.php"; ?>
<?php
include "config.php";

$id = (int)$_GET['id'];
$res = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang=$id");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Barang tidak ditemukan!");
}

if (isset($_POST['update'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama_barang' WHERE id_barang=$id");
    header("Location: barang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3>Edit Barang</h3>
  <form method="post" class="row g-3">
    <div class="col-md-6">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" class="form-control" required>
    </div>
    <div class="col-12">
      <button type="submit" name="update" class="btn btn-primary">Update</button>
      <a href="barang.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
