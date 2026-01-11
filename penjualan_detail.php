<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data penjualan + pelanggan
$query = mysqli_query($koneksi, "
    SELECT penjualan.*, pelanggan.nama_pelanggan
    FROM penjualan
    LEFT JOIN pelanggan 
        ON pelanggan.id_pelanggan = penjualan.id_pelanggan
    WHERE penjualan.id_penjualan = '$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="container-fluid mt-4 px-4">
    <h1 class="fw-semibold mb-3">Detail Pembelian</h1>

    <a href="?page=pembelian" class="btn btn-danger btn-sm mb-3">
        Kembali
    </a>

    <div class="row">
        <div class="col-lg-10 col-md-11">
            <div class="card shadow-sm">
                <div class="card-body py-4">

                    <table class="table table-borderless align-middle">
                        <tr>
                            <td width="200">Nama Pelanggan</td>
                            <td width="10">:</td>
                            <td><?= $data['nama_pelanggan']; ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td><?= $data['tanggal_penjualan']; ?></td>
                        </tr>
                    </table>

                    <table class="table table-bordered mt-4">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                        $no = 1;
                        $detail = mysqli_query($koneksi, "
                            SELECT detail_penjualan.*, produk.nama_produk, produk.harga
                            FROM detail_penjualan
                            JOIN produk 
                                ON produk.id_produk = detail_penjualan.id_produk
                            WHERE detail_penjualan.id_penjualan = '$id'
                        ");

                        while ($d = mysqli_fetch_assoc($detail)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $d['nama_produk']; ?></td>
                                <td>Rp <?= number_format($d['harga']); ?></td>
                                <td><?= $d['jumlah_produk']; ?></td>
                                <td>Rp <?= number_format($d['harga'] * $d['jumlah_produk']); ?></td>
                            </tr>
                        <?php } ?>

                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th>Rp <?= number_format($data['total_harga']); ?></th>
                            </tr>
                        </tfoot>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>