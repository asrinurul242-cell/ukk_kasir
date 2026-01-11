<?php
include 'koneksi.php'; // ← WAJIB ADA

$id = $_GET['id'];

$query1 = mysqli_query($koneksi, "DELETE FROM detail_penjualan WHERE id_penjualan='$id'");
$query2 = mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan='$id'");

if ($query1 && $query2) {
    echo "<script>
            alert('Hapus data berhasil');
            location.href='?page=penjualan';
          </script>";
} else {
    echo "<script>
            alert('Hapus data gagal');
          </script>";
}
?>