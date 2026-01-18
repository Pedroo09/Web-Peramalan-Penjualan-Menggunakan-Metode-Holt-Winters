<?php include "auth.php"; ?>
<?php
include "config.php";

// Tambah data penjualan
if (isset($_POST['tambah'])) {
    $id_barang = (int)$_POST['id_barang'];
    $periode = mysqli_real_escape_string($koneksi, $_POST['periode']);
    $jumlah = (int)$_POST['jumlah'];
    mysqli_query($koneksi, "INSERT INTO penjualan (id_barang, periode, jumlah) VALUES ($id_barang, '$periode', $jumlah)");
    header("Location: penjualan.php");
    exit;
}

// Hapus data penjualan
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan=$id");
    header("Location: penjualan.php");
    exit;
}

// Ambil data barang
$barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang");

// Pencarian
$cari = "";
$where = "";
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where = "WHERE b.nama_barang LIKE '%$cari%' OR DATE_FORMAT(p.periode,'%Y-%m') LIKE '%$cari%'";
}

// Ambil data penjualan
$penjualan = mysqli_query($koneksi, "
    SELECT p.*, b.nama_barang 
    FROM penjualan p 
    JOIN barang b ON p.id_barang=b.id_barang 
    $where
    ORDER BY b.nama_barang ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>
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
    <h2>Data Penjualan</h2>

    <!-- Tombol Tambah, Export, dan Import -->
    <div class="mb-3">
        <a href="penjualan_export.php" class="btn btn-success">Export ke Excel</a>

        <!-- Tombol Import -->
        <form method="post" action="penjualan_import.php" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="importModalLabel">Import Data Penjualan dari Excel</h5>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Pilih File (.csv)</label>
                <input type="file" name="file_excel" class="form-control" accept=".csv" required>
                <small class="text-muted">Gunakan file CSV dengan kolom: id_barang, periode (YYYY-MM-DD), jumlah</small>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Import</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
    </div>
    <a href="reset_penjualan.php" 
   onclick="return confirm('Apakah kamu yakin ingin menghapus semua data penjualan dan mereset ID?');"
   class="btn btn-danger btn-sm">
   Reset Data Penjualan
</a>

   

    <!-- Form Pencarian -->
    <form method="get" class="mb-3">
        <div class="input-group">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama barang atau periode..." value="<?php echo htmlspecialchars($cari); ?>">
            <button class="btn btn-secondary" type="submit">Cari</button>
        </div>
    </form>

    <!-- Tabel Data Penjualan -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Periode</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($p = mysqli_fetch_assoc($penjualan)) { ?>
                <tr>
                    <td><?php echo $p['id_penjualan']; ?></td>
                    <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                    <td><?php echo htmlspecialchars($p['periode']); ?></td>
                    <td><?php echo $p['jumlah']; ?></td>
                    <td>
                        <a href="penjualan_edit.php?id=<?php echo $p['id_penjualan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="penjualan.php?hapus=<?php echo $p['id_penjualan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahModalLabel">Tambah Penjualan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Barang</label>
                <select name="id_barang" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                        <option value="<?php echo $b['id_barang']; ?>"><?php echo htmlspecialchars($b['nama_barang']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Periode (YYYY-MM-DD)</label>
                <input type="date" name="periode" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Import Data -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="penjualan_import.php" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="importModalLabel">Import Data Penjualan dari Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Pilih File (.csv)</label>
                <input type="file" name="file_excel" class="form-control" accept=".csv" required>
                <small class="text-muted">Gunakan file CSV dengan kolom: id_barang, periode (YYYY-MM-DD), jumlah</small>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Import</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="assets/bootstrap.bundle.min.js"></script>
</body>
</html>
