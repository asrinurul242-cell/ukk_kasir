<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $produk = $_POST['produk'];
    $total = 0;
    $tanggal = date("Y-m-d");

    // INSERT penjualan
    $insertPenjualan = mysqli_query(
        $koneksi,
        "INSERT INTO penjualan (tanggal_penjualan, id_pelanggan)
         VALUES ('$tanggal', '$id_pelanggan')"
    );

    if (!$insertPenjualan) {
        echo "<script>alert('Gagal menambah penjualan');</script>";
        exit;
    }

    $id_penjualan = mysqli_insert_id($koneksi);

    foreach ($produk as $key => $val) {

        if ($val > 0) {

            $pr = mysqli_fetch_array(
                mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $key")
            );

            // CEK STOK
            if ($val > $pr['stok']) {
                echo "<script>
                    alert('Stok {$pr['nama_produk']} tidak mencukupi!');
                    window.location='?page=pembelian';
                </script>";
                exit;
            }

            $sub = $val * $pr['harga'];
            $total += $sub;

            // INSERT detail (TANPA total_harga)
            $insertDetail = mysqli_query(
                $koneksi,
                "INSERT INTO detail_penjualan
                (id_penjualan, id_produk, jumlah_produk)
                VALUES ('$id_penjualan', '$key', '$val')"
            );

            // UPDATE stok
            mysqli_query(
                $koneksi,
                "UPDATE produk 
                 SET stok = stok - $val 
                 WHERE id_produk = $key AND stok >= $val"
            );

            if (!$insertDetail || mysqli_affected_rows($koneksi) == 0) {
                echo "<script>alert('Gagal menyimpan pembelian');</script>";
                exit;
            }
        }
    }

    // UPDATE total harga penjualan (INI BARU ADA total_harga)
    $updateTotal = mysqli_query(
        $koneksi,
        "UPDATE penjualan 
         SET total_harga = $total 
         WHERE id_penjualan = $id_penjualan"
    );

    if ($updateTotal) {
        echo "<script>
            alert('Pembelian berhasil ditambah');
            window.location='?page=pembelian';
        </script>";
    } else {
        echo "<script>alert('Gagal update total');</script>";
    }
}
?>

<div class="container-fluid mt-4 px-4">
    <h1 class="fw-semibold mb-3">Tambah Pembelian</h1>

    <!-- KEMBALI (TETAP SAMA) -->
    <a href="?page=produk" class="btn btn-danger btn-sm mb-3">
        Kembali
    </a>

    <div class="row">
        <div class="col-lg-10 col-md-11">
            <div class="card shadow-sm">
                <div class="card-body py-4">
                    <form method="post">
                        <table class="table table-borderless align-middle">

                            <tr>
                                <td width="200">Nama Pelanggan</td>
                                <td width="10">:</td>
                                <td>
                                    <select class="form-control form-select" name="id_pelanggan" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        <?php
                                        $p = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                                        while ($pel = mysqli_fetch_assoc($p)) {
                                        ?>
                                            <option value="<?= $pel['id_pelanggan']; ?>">
                                                <?= $pel['nama_pelanggan']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>

                            <?php
                            $pro = mysqli_query($koneksi, "SELECT * FROM produk");
                            while ($produk = mysqli_fetch_assoc($pro)) {
                            ?>
                                <tr>
                                    <td>
                                        <?= $produk['nama_produk']; ?> 
                                        (stok: <?= $produk['stok']; ?>)
                                    </td>
                                    <td>:</td>
                                    <td>
                                        <input
                                            class="form-control"
                                            type="number"
                                            max="<?php echo $produk['stok']; ?>"
                                            value="0"
                                            name="produk[<?= $produk['id_produk']; ?>]">
                                    </td>
                                </tr>
                            <?php } ?>

                        </table>

                        <button type="submit" name="simpan" class="btn btn-primary btn-lg">
                            Simpan
                        </button>
                        <button type="reset" class="btn btn-danger btn-lg">
                            Reset
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>