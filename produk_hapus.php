<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";

if (!isset($_GET['id'])) {
    echo '<script>alert("ID produk tidak ditemukan"); window.location="?page=produk";</script>';
    exit;
}

$id = $_GET['id'];

// cek dulu apakah produk ada
$cek = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");

if (mysqli_num_rows($cek) > 0) {
    // hapus produk
    $hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'");
    if ($hapus) {
        echo '<script>alert("Data berhasil dihapus"); window.location="?page=produk";</script>';
    } else {
        echo '<script>alert("Gagal menghapus data: ' . mysqli_error($koneksi) . '"); window.location="?page=produk";</script>';
    }
} else {
    echo '<script>alert("Data produk tidak ditemukan"); window.location="?page=produk";</script>';
}
exit;
