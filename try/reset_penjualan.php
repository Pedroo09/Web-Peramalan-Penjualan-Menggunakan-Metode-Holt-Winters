<?php
include 'config.php';

// Pastikan koneksi ke database berhasil
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Hapus semua data dari tabel penjualan
mysqli_query($koneksi, "DELETE FROM penjualan");

// Reset auto increment agar mulai lagi dari 1
mysqli_query($koneksi, "ALTER TABLE penjualan AUTO_INCREMENT = 1");

// Arahkan kembali ke halaman penjualan
echo "<script>
    alert('Semua data penjualan telah dihapus dan ID telah direset mulai dari 1.');
    window.location.href = 'penjualan.php';
</script>";
?>
