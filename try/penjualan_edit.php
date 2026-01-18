<?php include "auth.php"; ?>
<?php
include "config.php";

// ambil data lama
$id = (int)$_GET['id'];
$res = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan=$id");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Data tidak ditemukan!");
}

// ambil list barang
$barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang");

// update data
if (isset($_POST['update'])) {
    $id_barang = (int)$_POST['id_barang'];
    $periode = mysqli_real_escape_string($koneksi, $_POST['periode']);
    $jumlah = (int)$_POST['jumlah'];

    mysqli_query($koneksi, "UPDATE penjualan 
        SET id_barang=$id_barang, periode='$periode', jumlah=$jumlah 
        WHERE id_penjualan=$id");

    header("Location: penjualan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3>Edit Data Penjualan</h3>
  <form method="post" class="row g-3">
    <div class="col-md-4">
      <label>Barang</label>
      <select name="id_barang" class="form-control" required>
        <?php while($b = mysqli_fetch_assoc($barang)) { ?>
          <option value="<?= $b['id_barang'] ?>" 
            <?= ($b['id_barang'] == $data['id_barang']) ? 'selected' : '' ?>>
            <?= $b['nama_barang'] ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Periode</label>
      <input type="date" name="periode" value="<?= $data['periode'] ?>" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Jumlah</label>
      <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" required>
    </div>
    <div class="col-12">
      <button type="submit" name="update" class="btn btn-primary">Update</button>
      <a href="penjualan.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
