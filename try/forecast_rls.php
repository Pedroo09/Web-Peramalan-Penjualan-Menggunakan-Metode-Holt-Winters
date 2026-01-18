<?php include "auth.php"; ?>

<?php
include "config.php";

// parameters
$prediksi_ke = isset($_GET['prediksi']) ? (int)$_GET['prediksi'] : 12;

// daftar barang
$barang_list = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang");
$id_barang = isset($_GET['id_barang']) ? (int)$_GET['id_barang'] : 0;

// ambil data
$data = [];
$periode = [];
if ($id_barang > 0) {
    $sql = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_barang=$id_barang ORDER BY periode");
    while ($d = mysqli_fetch_array($sql)) {
        $data[] = (int)$d['jumlah'];
        $periode[] = $d['periode'];
    }
}
$n = count($data);

$a = $b = null;
$forecast = [];
$mape = null;
if ($n > 0) {
    // X = 1..n
    $X = range(1, $n);
    $sumX = array_sum($X);
    $sumY = array_sum($data);
    $sumXY = 0;
    $sumXX = 0;
    for ($i=0;$i<$n;$i++) {
        $sumXY += $X[$i] * $data[$i];
        $sumXX += $X[$i] * $X[$i];
    }
    $b = ($n * $sumXY - $sumX * $sumY) / ($n * $sumXX - $sumX * $sumX);
    $a = ($sumY - $b * $sumX) / $n;

    // in-sample forecast and errors
    $errors = [];
    for ($i=0;$i<$n;$i++) {
        $f = $a + $b * $X[$i];
        $forecast[$i] = $f;
        if ($data[$i] != 0) $errors[] = abs(($data[$i] - $f) / $data[$i]);
    }

    // prediksi ke depan
    for ($k=1;$k<=$prediksi_ke;$k++) {
        $f = $a + $b * ($n + $k);
        $forecast[] = $f;
        $periode[] = date("Y-m", strtotime(end($periode) . " +1 month"));
        $data[] = null;
    }

    $mape = count($errors)>0 ? round(array_sum($errors)/count($errors)*100,2) : null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Forecast RLS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style> td, th { vertical-align: middle; } </style>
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
        <li class="nav-item"><a class="nav-link" href="forecast.php">Holt-Winters</a></li>
        <li class="nav-item"><a class="nav-link" href="forecast_rls.php">Regresi Linear</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <span class="navbar-text text-white me-3">
            👤 <?= $_SESSION['admin'] ?>
          </span>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<div class="container">
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h4 class="card-title">Regresi Linear Sederhana (RLS)</h4>
      <form method="get" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Pilih Barang</label>
          <select name="id_barang" class="form-select">
            <option value="">-- Pilih Barang --</option>
            <?php mysqli_data_seek($barang_list,0); while ($b = mysqli_fetch_array($barang_list)) { ?>
              <option value="<?= $b['id_barang']; ?>" <?= ($id_barang==$b['id_barang'])?'selected':''; ?>><?= $b['nama_barang']; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Prediksi ke depan (bulan)</label>
          <input type="number" name="prediksi" min="1" class="form-control" value="<?= htmlspecialchars($prediksi_ke); ?>">
        </div>
        <div class="col-12">
          <button class="btn btn-primary">Proses</button>
        </div>
      </form>
    </div>
  </div>

  <?php if ($id_barang>0 && $n==0) { ?>
    <div class="alert alert-warning">Belum ada data penjualan untuk barang ini.</div>
  <?php } ?>

  <?php if ($id_barang>0 && $n>0) { ?>
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>Grafik</h5>
        <canvas id="myChart" height="100"></canvas>
      </div>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>MAPE</h5>
        <p><span class="badge bg-info text-dark"><?= $mape !== null ? $mape . ' %' : '-'; ?></span></p>
      </div>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>Tabel Hasil Peramalan</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>Periode</th>
                <th>Data Aktual</th>
                <th>Ramalan</th>
                <th>Error (%)</th>
              </tr>
            </thead>
            <tbody>
              <?php for ($i=0;$i<count($periode);$i++): ?>
                <tr>
                  <td><?= $periode[$i]; ?></td>
                  <td><?= isset($data[$i]) && $data[$i] !== null ? $data[$i] : '-'; ?></td>
                  <td><?= isset($forecast[$i]) ? round($forecast[$i]) : '-'; ?></td>
                  <td>
                    <?php
                      if (isset($data[$i]) && $data[$i] !== null && isset($forecast[$i]) && $forecast[$i] !== null && $data[$i] != 0) {
                        echo round(abs(($data[$i] - $forecast[$i]) / $data[$i]) * 100) . ' %';
                      } else {
                        echo '-';
                      }
                    ?>
                  </td>
                </tr>
              <?php endfor; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<?php if ($id_barang>0 && $n>0) { ?>
<script>
const labels = <?php echo json_encode($periode); ?>;
const actual = <?php echo json_encode($data); ?>;
const fcast = <?php echo json_encode(array_map(function($v){ return $v!==null?round($v,2):null; }, $forecast)); ?>;

const ctx = document.getElementById('myChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      { label: 'Data Aktual', data: actual, borderColor: 'blue', fill: false, tension:0.2, spanGaps: true },
      { label: 'Ramalan', data: fcast, borderColor: 'green', fill: false, borderDash: [5,5], tension:0.2, spanGaps: true }
    ]
  },
  options: { responsive: true, plugins: { legend: { position: 'top' } } }
});
</script>
<?php } ?>
</body>
</html>
