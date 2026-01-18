<?php
include 'config.php';

if (isset($_FILES['file_excel']['tmp_name'])) {
    $file = $_FILES['file_excel']['tmp_name'];
    if (($handle = fopen($file, "r")) !== FALSE) {

        // Deteksi delimiter otomatis
        $delimiter = ",";
        $firstLine = fgets($handle);
        if (strpos($firstLine, ";") !== false) $delimiter = ";";
        rewind($handle);

        // Lewati header
        fgetcsv($handle, 1000, $delimiter);

        $count = 0;
        while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
            if (count($data) < 4) continue; // pastikan ada 4 kolom

            $id_barang = (int)$data[0];
            $nama_barang = mysqli_real_escape_string($koneksi, $data[1]);
            $periode_raw = trim($data[2]);
            $jumlah = (int)$data[3];

            // Konversi format tanggal dari DD/MM/YYYY ke YYYY-MM-DD
            $parts = explode("/", $periode_raw);
            if (count($parts) == 3) {
                $periode = $parts[2] . "-" . $parts[1] . "-" . $parts[0];
            } else {
                $periode = $periode_raw; // fallback
            }

            // Masukkan ke database
            $query = "INSERT INTO penjualan (id_barang, periode, jumlah) VALUES ($id_barang, '$periode', $jumlah)";
            if (mysqli_query($koneksi, $query)) {
                $count++;
            }
        }
        fclose($handle);

        echo "<script>alert('Import selesai! $count data berhasil dimasukkan'); window.location='penjualan.php';</script>";
    } else {
        echo "<script>alert('Gagal membuka file CSV!'); window.location='penjualan.php';</script>";
    }
}
?>
