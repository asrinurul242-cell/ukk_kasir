<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$row  = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($koneksi,
        "UPDATE produk SET
         nama_produk='$nama',
         harga='$harga',
         stok='$stok'
         WHERE id_produk='$id'"
    );

    echo "<script>
            alert('Data berhasil diubah');
            window.location='?page=produk';
          </script>";
}
?>

<div class="container-fluid mt-4 px-4">
    <h1 class="fw-semibold mb-3">Ubah Produk</h1>

    <!-- KEMBALI (MERAH KECIL, SAMA DENGAN TAMBAH) -->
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
                                <td width="200">Nama Produk</td>
                                <td width="10">:</td>
                                <td>
                                    <input type="text" name="nama_produk"
                                           class="form-control form-control-lg"
                                           value="<?= $row['nama_produk']; ?>" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Harga</td>
                                <td>:</td>
                                <td>
                                    <input type="number" name="harga"
                                           class="form-control form-control-lg"
                                           value="<?= $row['harga']; ?>" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Stok</td>
                                <td>:</td>
                                <td>
                                    <input type="number" name="stok"
                                           class="form-control form-control-lg"
                                           value="<?= $row['stok']; ?>" required>
                                </td>
                            </tr>
                        </table>

                        <button type="submit" name="update" class="btn btn-primary btn-lg">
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