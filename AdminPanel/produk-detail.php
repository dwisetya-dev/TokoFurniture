<?php
require "session.php";
require "../koneksi.php";

$id = $_GET['yoi'];

$query = mysqli_query($con, "SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.kategori = b.id WHERE a.id = '$id';");
$data = mysqli_fetch_array($query);

$querykategori = mysqli_query($con, "SELECT * FROM kategori WHERE id != '$data[kategori]'");

function generaterandomstring($length = 30) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $characterslength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $characterslength - 1)];
    }
    return $randomString;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<style>
    form div {
        margin-bottom: 10px;
    }
</style>
<body>
<?php require "navbar.php"; ?>
<div class="container mt-5">
    <h2>Detail Produk</h2>
    <div class="col-12 col-md-6 mb">
        <form action="" method="post" enctype="multipart/form-data">
            <div>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" class="form-control" autocomplete="off" value="<?php echo $data['nama']; ?>">
            </div>
            <div>
                <label for="kategori">Kategori</label>
                <select name="kategori" id="kategori" class="form-control">
                    <option value="<?php echo $data['kategori']; ?>"><?php echo $data['nama_kategori']; ?></option>
                    <?php while ($datakategori = mysqli_fetch_array($querykategori)) { ?>
                        <option value="<?php echo $datakategori['id']; ?>"><?php echo $datakategori['nama']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="harga">Harga</label>
                <input type="number" class="form-control" name="harga" value="<?php echo $data['harga']; ?>">
            </div>
            <div>
                <label>Foto Produk Sekarang</label>
                <img src="../image/<?php echo $data['foto']; ?>" alt="" width="300px">
            </div>
            <div>
                <label for="foto">Foto Baru</label>
                <input type="file" name="foto" id="foto" class="form-control">
            </div>
            <div>
                <label for="detail">Detail</label>
                <textarea name="detail" id="detail" cols="30" rows="10" class="form-control"><?php echo $data['detail']; ?></textarea>
            </div>
            <div>
                <label for="stok">Ketersediaan Stok</label>
                <select name="stok" id="stok" class="form-control">
                    <option value="<?php echo $data['stok']; ?>"><?php echo ucfirst($data['stok']); ?></option>
                    <option value="<?php echo $data['stok'] == 'tersedia' ? 'habis' : 'tersedia'; ?>">
                        <?php echo $data['stok'] == 'tersedia' ? 'Habis' : 'Tersedia'; ?>
                    </option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary mt-2" name="simpan">Simpan</button>
                <button type="submit" class="btn btn-danger mt-2" name="hapus">Hapus</button>
            </div>
        </form>

        <?php
        if (isset($_POST['simpan'])) {
            $nama = htmlspecialchars($_POST['nama']);
            $kategori = htmlspecialchars($_POST['kategori']);
            $harga = htmlspecialchars($_POST['harga']);
            $detail = htmlspecialchars($_POST['detail']);
            $stok = htmlspecialchars($_POST['stok']);

            $target_dir = "../image/";
            $nama_file = basename($_FILES["foto"]["name"]);
            $imageFileType = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            $image_size = $_FILES["foto"]["size"];
            $nama_baru = generaterandomstring(20) . "." . $imageFileType;

            if ($nama == '' || $kategori == '' || $harga == '') {
                echo '<div class="alert alert-warning mt-3">Nama, Kategori, dan Harga wajib diisi!</div>';
            } else {
                if ($nama_file != '') {
                    if ($image_size > 2000000) {
                        echo '<div class="alert alert-warning mt-3">File tidak lebih dari 2MB</div>';
                    } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                        echo '<div class="alert alert-warning mt-3">File harus bertipe jpg, jpeg, png, atau gif</div>';
                    } else {
                        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $nama_baru);
                        unlink($target_dir . $data['foto']); // Hapus file lama
                        $queryupdatefoto = mysqli_query($con, "UPDATE produk SET foto='$nama_baru' WHERE id='$id'");
                    }
                }
                $queryupdate = mysqli_query($con, "UPDATE produk SET kategori='$kategori', nama='$nama', harga='$harga', detail='$detail', stok='$stok' WHERE id='$id'");

                if ($queryupdate) {
                    echo '<div class="alert alert-primary mt-3">Data berhasil diperbarui</div>';
                    echo '<meta http-equiv="refresh" content="2; url=produk.php">';
                } else {
                    echo mysqli_error($con);
                }
            }
        }

        if (isset($_POST['hapus'])) {
            unlink("../image/" . $data['foto']); // Hapus file gambar
            $queryhapus = mysqli_query($con, "DELETE FROM produk WHERE id='$id'");
            if ($queryhapus) {
                echo '<div class="alert alert-primary mt-3">Data berhasil dihapus</div>';
                echo '<meta http-equiv="refresh" content="2; url=produk.php">';
            }
        }
        ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
