<?php
// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include koneksi database
include "koneksi.php";

// Pastikan ada parameter ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ganti 'no_telpon' dengan kolom unik sesuai tabel pelanggan
    $query = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE no_telpon='$id'");

    // Cek apakah ada baris yang terhapus
    if (mysqli_affected_rows($koneksi) > 0) {
        echo '<script>alert("Data berhasil dihapus"); window.location="?page=pelanggan";</script>';
        exit;
    } else {
        echo '<script>alert("Data tidak ditemukan atau gagal dihapus"); window.location="?page=pelanggan";</script>';
        exit;
    }
} else {
    echo '<script>alert("ID pelanggan tidak ditemukan"); window.location="?page=pelanggan";</script>';
    exit;
}
?>
