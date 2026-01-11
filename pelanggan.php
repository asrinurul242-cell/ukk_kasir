<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Mulai session jika belum aktif
}
include "koneksi.php"; // Biar $koneksi tersedia
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Pelanggan</h1>
   

    <!-- Tombol Tambah Data -->
    <a href="?page=pelanggan_tambah" class="btn btn-primary mb-3">+ Tambah Data</a>
    <hr>

    <table class="table table-bordered">
        <tr>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>No. Telepon</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM pelanggan");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['nama_pelanggan']; ?></td>
                <td><?= $data['alamat']; ?></td>
                <td><?= $data['no_telpon']; ?></td>
                <td>
                    <a href="?page=pelanggan_ubah&id=<?= $data['no_telpon']; ?>" class="btn btn-secondary">Ubah</a>
                    <a href="?page=pelanggan_hapus&id=<?= $data['no_telpon']; ?>" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</div>
