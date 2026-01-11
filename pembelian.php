<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Pembelian</h1>

    <a href="?page=pembelian_tambah" class="btn btn-primary mb-3">
        + Tambah Pembelian
    </a>

    <hr>

    <table class="table table-bordered">
        <tr>
            <th>Tanggal Pembelian</th>
            <th>Pelanggan</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query(
            $koneksi,
            "SELECT * 
             FROM penjualan 
             LEFT JOIN pelanggan 
             ON pelanggan.id_pelanggan = penjualan.id_pelanggan"
        );

        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $data['tanggal_penjualan']; ?></td>
            <td><?= $data['nama_pelanggan']; ?></td>
            <td><?= $data['total_harga']; ?></td>
            <td>
                <a href="?page=penjualan_detail&id=<?= $data['id_penjualan']; ?>" 
                   class="btn btn-secondary btn-sm">
                    Detail
                </a>
                <a href="?page=penjualan_hapus&id=<?= $data['id_penjualan']; ?>" 
                   class="btn btn-danger btn-sm">
                    Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>