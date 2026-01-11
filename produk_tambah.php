<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($koneksi,
        "INSERT INTO produk (nama_produk, harga, stok)
         VALUES ('$nama','$harga','$stok')"
    );

    echo "<script>
            alert('Data berhasil ditambah');
            window.location='?page=produk';
          </script>";
}
?>

<div class="container-fluid mt-4 px-4">
    <h1 class="fw-semibold mb-3">Tambah Produk</h1>

    <!-- KEMBALI (MERAH KECIL) -->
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
                                           class="form-control form-control-lg" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Harga</td>
                                <td>:</td>
                                <td>
                                    <input type="number" name="harga"
                                           class="form-control form-control-lg" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Stok</td>
                                <td>:</td>
                                <td>
                                    <input type="number" name="stok"
                                           class="form-control form-control-lg" required>
                                </td>
                            </tr>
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