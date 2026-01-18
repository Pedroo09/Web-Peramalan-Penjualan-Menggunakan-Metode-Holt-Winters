
<?php include "auth.php"; ?>
<?php
include "config.php";

// Default parameters (can be overridden by GET form)
$alpha = isset($_GET['alpha']) ? (float)$_GET['alpha'] : 0.2;
$beta  = isset($_GET['beta'])  ? (float)$_GET['beta']  : 0.1;
$gamma = isset($_GET['gamma']) ? (float)$_GET['gamma'] : 0.3;
$prediksi_ke = isset($_GET['prediksi']) ? (int)$_GET['prediksi'] : 12;
$m = 12; // musim tahunan

// Ambil daftar barang
$barang_list = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang");
$id_barang = isset($_GET['id_barang']) ? (int)$_GET['id_barang'] : 0;

// Ambil data penjualan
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

$forecast = [];
$mapeh = null;
$errors = [];
if ($n >= 2*$m) {
    // Inisialisasi ala Excel (seasonal averages)
    $L0 = array_sum(array_slice($data, 0, $m)) / $m;
    $T0 = ( (array_sum(array_slice($data, $m, $m)) / $m) - (array_sum(array_slice($data, 0, $m)) / $m) ) / $m;
    $season = [];
    for ($i=0;$i<$m;$i++) $season[$i] = $data[$i] / $L0;

    $level = $L0;
    $trend = $T0;

    // One-step ahead forecasting: tidak meramalkan untuk t < m
    for ($t=0;$t<$n;$t++) {
        if ($t < $m) {
            $forecast[$t] = null;
        } else {
            $forecast[$t] = ($level + $trend) * $season[$t % $m];
        }

        // update states with actual observation at t
        $last_level = $level;
        if ($season[$t % $m] == 0) $season[$t % $m] = 1;
        $level = $alpha * ($data[$t] / $season[$t % $m]) + (1-$alpha) * ($last_level + $trend);
        $trend = $beta * ($level - $last_level) + (1-$beta) * $trend;
        $season[$t % $m] = $gamma * ($data[$t] / $level) + (1-$gamma) * $season[$t % $m];
    }

    // Prediksi ke depan
    for ($k=1; $k<=$prediksi_ke; $k++) {
        $pred = ($level + $k*$trend) * $season[($n + $k - 1) % $m];
        $forecast[] = $pred;
        $periode[] = date("Y-m", strtotime(end($periode) . " +1 month"));
        $data[] = null;
    }

    // Hitung MAPE mulai periode ke-13 (t = m ... n-1)
    for ($i=$m; $i<$n; $i++) {
        if ($data[$i] != 0 && $forecast[$i] !== null) {
            $errors[] = abs(($data[$i] - $forecast[$i]) / $data[$i]);
        }
    }
    $mapeh = (count($errors) > 0) ? round(array_sum($errors)/count($errors)*100, 2) : null;
}
?>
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
$forecas = [];
$mapes = null;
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
        $forecas[$i] = $f;
        if ($data[$i] != 0) $errors[] = abs(($data[$i] - $f) / $data[$i]);
    }

    // prediksi ke depan
    for ($k=1;$k<=$prediksi_ke;$k++) {
        $f = $a + $b * ($n + $k);
        $forecas[] = $f;
        $periode[] = date("Y-m", strtotime(end($periode) . " +1 month"));
        $data[] = null;
    }

    $mapes = count($errors)>0 ? round(array_sum($errors)/count($errors)*100,2) : null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Forecast Holt-Winters</title>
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
        <li class="nav-item"><a class="nav-link" href="forecast.php">Peramalan</a></li>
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
      <h4 class="card-title">Peramalan Holt-Winters Multiplikatif </h4>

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
          <label class="form-label">Alpha (α)</label>
          <input type="number" step="0.01" min="0" max="1" name="alpha" class="form-control" value="<?= htmlspecialchars($alpha); ?>">
        </div>
        <div class="col-md-2">
          <label class="form-label">Beta (β)</label>
          <input type="number" step="0.01" min="0" max="1" name="beta" class="form-control" value="<?= htmlspecialchars($beta); ?>">
        </div>
        <div class="col-md-2">
          <label class="form-label">Gamma (γ)</label>
          <input type="number" step="0.01" min="0" max="1" name="gamma" class="form-control" value="<?= htmlspecialchars($gamma); ?>">
        </div>
        <div class="col-md-2">
          <label class="form-label">Prediksi ke depan (bulan)</label>
          <input type="number" name="prediksi" min="1" class="form-control" value="<?= htmlspecialchars($prediksi_ke); ?>">
        </div>

        <div class="col-12">
          <button class="btn btn-primary">Hitung</button>
        </div>
      </form>
    </div>
  </div>

  <?php if ($id_barang>0 && $n < 2*$m) { ?>
    <div class="alert alert-warning">Data belum cukup (minimal 2 musim / 24 bulan) untuk melakukan peramalan Holt-Winters.</div>
  <?php } ?>

  <?php if ($id_barang>0 && $n >= 2*$m) { ?>
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>Grafik</h5>
        <canvas id="myChart" height="100"></canvas>
      </div>
    </div>
<div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>MAPE HW</h5>
        <p><span class="badge bg-info text-dark"><?= $mapeh !== null ? $mapeh . ' %' : '-'; ?></span></p>
      </div>
    </div>
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5>MAPE RLS</h5>
        <p><span class="badge bg-info text-dark"><?= $mapes !== null ? $mapes . ' %' : '-'; ?></span></p>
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
                <th>HW</th>
                <th>RLS</th>
                <th>MAPE HW(%)</th>
                <th>MAPE RLS(%)</th>
              </tr>
            </thead>
            <tbody>
              <?php for ($i=0;$i<count($periode);$i++): ?>
                <tr>
                  <td><?= $periode[$i]; ?></td>
                  <td><?= isset($data[$i]) && $data[$i] !== null ? $data[$i] : '-'; ?></td>
                  <td><?= isset($forecast[$i]) && $forecast[$i] !== null ? round($forecast[$i]) : '-'; ?></td>
                  <td><?= isset($forecas[$i]) ? round($forecas[$i]) : '-'; ?></td>
                  <td>
                    <?php
                      if (isset($data[$i]) && $data[$i] !== null && isset($forecast[$i]) && $forecast[$i] !== null && $data[$i] != 0) {
                        echo round(abs(($data[$i] - $forecast[$i]) / $data[$i]) * 100) . ' %';
                      } else {
                        echo '-';
                      }
                    ?>
                  </td>
                  <td>
                    <?php
                      if (isset($data[$i]) && $data[$i] !== null && isset($forecas[$i]) && $forecas[$i] !== null && $data[$i] != 0) {
                        echo round(abs(($data[$i] - $forecas[$i]) / $data[$i]) * 100) . ' %';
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

<?php if ($id_barang > 0 && $n >= 2 * $m) { ?>

  <div class="card-body">
    <canvas id="myChart" height="100"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= json_encode($periode); ?>;
const actual = <?= json_encode($data); ?>;
const fcastHW = <?= json_encode(array_map(fn($v) => $v !== null ? round($v,2) : null, $forecast)); ?>;
const fcastRLS = <?= json_encode(array_map(fn($v) => $v !== null ? round($v,2) : null, $forecas ?? [])); ?>; 
// ↑ pastikan $forecast_rls dihasilkan di PHP saat menghitung RLS

const ctx = document.getElementById('myChart').getContext('2d');

new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      {
        label: 'Data Aktual',
        data: actual,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(255,255,255,0)',
        fill: true,
        tension: 0.3,
        pointRadius: 3
      },
      {
        label: 'Peramalan Holt-Winters',
        data: fcastHW,
        borderColor: '#dc3545',
        backgroundColor: 'rgba(220,53,69,0.1)',
        borderDash: [6, 6],
        fill: false,
        tension: 0.3,
        pointRadius: 3
      },
      {
        label: 'Peramalan RLS',
        data: fcastRLS,
        borderColor: '#198754',
        backgroundColor: 'rgba(25,135,84,0.1)',
        borderDash: [3, 3],
        fill: false,
        tension: 0.3,
        pointRadius: 3
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      title: {
        display: true,
        text: 'Perbandingan Data Aktual, Holt-Winters, dan Regresi Linear Sederhana',
        font: { size: 14 }
      }
    },
    scales: {
      x: { title: { display: true, text: 'Periode (Bulan)' } },
      y: { title: { display: true, text: 'Jumlah Penjualan' }, beginAtZero: true }
    }
  }
});
</script>
<?php } ?>

</body>
</html>
