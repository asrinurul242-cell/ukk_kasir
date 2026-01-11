<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Produk</h1>

    <!-- Benar: -->
<a href="?page=produk_tambah" class="btn btn-primary mb-3">+ Tambah Data</a>


    <hr>

    <table class="table table-bordered">
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        // PERBAIKAN DI SINI
        $query = mysqli_query($koneksi, "SELECT * FROM produk");

        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $data['nama_produk']; ?></td>
                <td><?= $data['harga']; ?></td>
                <td><?= $data['stok']; ?></td>
                <td>
                    <a href="?page=produk_ubah&id=<?= $data['id_produk']; ?>" class="btn btn-secondary">Ubah</a>
                    <a href="?page=produk_hapus&id=<?= $data['id_produk']; ?>" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</div>
