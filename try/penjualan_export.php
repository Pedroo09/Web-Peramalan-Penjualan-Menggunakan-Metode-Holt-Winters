<?php
include 'config.php';

$query = mysqli_query($koneksi, "
    SELECT p.id_penjualan, b.nama_barang, p.periode, p.jumlah
    FROM penjualan p
    JOIN barang b ON p.id_barang = b.id_barang
    ORDER BY p.periode ASC
");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_penjualan.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>ID Penjualan</th>
        <th>Nama Barang</th>
        <th>Periode</th>
        <th>Jumlah</th>
      </tr>";

while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td>".$row['id_penjualan']."</td>";
    echo "<td>".htmlspecialchars($row['nama_barang'])."</td>";
    echo "<td>".$row['periode']."</td>";
    echo "<td>".$row['jumlah']."</td>";
    echo "</tr>";
}

echo "</table>";
?>
