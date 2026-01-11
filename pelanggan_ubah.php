<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";

// cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_pelanggan']; // id lama / no_telpon
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $no_telpon = $_POST['no_telpon'];

    // update database
    $update = mysqli_query($koneksi, 
        "UPDATE pelanggan SET 
            nama_pelanggan='$nama', 
            alamat='$alamat', 
            no_telpon='$no_telpon'
         WHERE no_telpon='$id'"
    );

    if ($update) {
        echo '<script>alert("Data berhasil diubah"); window.location="?page=pelanggan";</script>';
        exit;
    } else {
        echo '<script>alert("Gagal mengubah data");</script>';
    }
}

// ambil data lama untuk form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE no_telpon='$id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        die("Data pelanggan tidak ditemukan!");
    }
} else {
    die("ID pelanggan tidak diberikan!");
}
?>



<div class="container-fluid">
    <h1 class="mt-4">Ubah Pelanggan</h1>


    <a href="?page=pelanggan" class="btn btn-danger mb-3">Kembali</a>
    <hr>

    <form method="post" action="">
        <!-- hidden id (tidak mengubah tampilan) -->
        <input type="hidden" name="id_pelanggan" value="<?= $_GET['id']; ?>">

        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td>
                    <input class="form-control" value="<?php echo $data['nama_pelanggan']; ?>" type="text" name="nama_pelanggan" required>
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>
                    <textarea name="alamat" rows="5" class="form-control" required><?php echo $data['alamat']; ?></textarea>
                </td>
            </tr>
           <tr>
    <td>No. Telepon</td>
    <td>:</td>
    <td>
        <input class="form-control" type="text" 
               name="no_telpon" 
               value="<?= htmlspecialchars($data['no_telpon']); ?>" 
               required>
    </td>
</tr>

            <tr>
                <td></td>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-danger">Reset</button>
                </td>
            </tr>
        </table>
    </form>
</div>
