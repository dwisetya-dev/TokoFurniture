<?php
require "session.php";
require "../koneksi.php";

$queryproduk = mysqli_query($con, "SELECT a.id, a.nama AS nama_produk, b.nama AS nama_kategori, a.harga, a.stok FROM produk a JOIN kategori b ON a.kategori = b.id");

$jumlahproduk = mysqli_num_rows($queryproduk);

$querykategori = mysqli_query($con, "SELECT * FROM kategori");
function generaterandomstring($length = 30){
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $characterslength = strlen($characters);
    $randomString = '';
    for($i=0;$i<$length;$i++){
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
        <title>Produk</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            rel="stylesheet">
    </head>
    <style>
        .no-decoration {
            text-decoration: none;
        }
        form div {
            margin-bottom: 10px;
        }
    </style>
    <body>
        <?php require "navbar.php"; ?>
        <div class="container mt-5">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <a href="../AdminPanel" class="no-decoration text-muted">
                            <i class="fas fa-home"></i>
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-box"></i>
                        Produk
                    </li>
                </ol>
            </nav>

            <!-- tambah produk -->
            <div class="my-5 col-12 col-md-6">
                <h3>Tambah Produk</h3>
                <form action="" method="post" enctype="multipart/form-data">
                    <div>
                        <label for="nama">Nama</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control"
                            autocomplete="off">
                    </div>
                    <div>
                        <label for="kategori">Kategori</label>
                        <select name="kategori" id="kategori" class="form-control">
                            <option value="">Pilih Kategori</option>
                            <?php
                        while($data = mysqli_fetch_array($querykategori)) {
                            ?>
                            <option value="<?php echo $data['id']; ?>"><?php echo $data['nama']; ?></option>
                            <?php
                        }
                    ?>
                        </select>
                    </div>
                    <div>
                        <label for="harga">Harga</label>
                        <input type="number" class="form-control" name="harga">
                    </div>
                    <div>
                        <label for="foto">Foto</label>
                        <input type="file" name="foto" id="foto" class="form-control">
                    </div>
                    <div>
                        <label for="detail">Detail</label>
                        <textarea name="detail" id="detail" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div>
                        <label for="stok">Ketersediaan Stok</label>
                        <select name="stok" id="stok" class="form-control">
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary mt-2" name="simpan">Simpan</button>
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
            $target_file = $target_dir . $nama_file;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $image_size = $_FILES["foto"]["size"];
            $random_name = generaterandomstring(20);
            $nama_baru = $random_name . "." . $imageFileType;
            // $nama_baru = $nama_file;

            // echo $target_dir."<br>";
            // echo $nama_file."<br>";
            // echo $target_file."<br>";
            // echo $image_size."<br>";
            // Validasi form
            if ($nama == '' || $kategori == '' || $harga == '') {
                echo '<div class="alert alert-warning mt-3" role="alert">Nama, Kategori, dan Harga wajib diisi!</div>';
            }else{
                if($nama_file!=''){
                    if($image_size>2000000){
                        ?>
                        <div class="alert alert-warning mt-3" role="alert">
                            File tidak lebih dari 2MB
                        </div>
                        <?php
                    }else{
                        if(!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                            ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                File harus bertipe jpg, jpeg, png, atau gif
                            </div>
                            <?php
                        }else{
                            move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $nama_baru);
                        }
                        
                    }
                }
                //query insert to produk tabel
                $querytambah = mysqli_query($con, "INSERT INTO produk (nama, kategori, harga, foto, detail, stok) VALUES ('$nama', '$kategori', '$harga', '$nama_baru', '$detail', '$stok')");


                if($querytambah){
                    ?>
                                    <div class="alert alert-primary mt-3" role="alert">
                                    Data berhasil tersimpan
                                    </div>
                                    <meta http-equiv="refresh" content="2; url= produk.php">
                                    <?php
                }else{
                    echo mysqli_error($con);
                }

            }
           
        }
        ?>
            </div>
            <!-- End Tambah Produk -->

            <div class="mt-3">
                <h2>List Produk</h2>
                <div class="table-responsive mt-5">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Ketersediaan Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                        if ($jumlahproduk == 0) {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data</td>
                            </tr>
                        <?php
                        } else {
                            $number = 1;
                            while ($data = mysqli_fetch_array($queryproduk)) {
                                ?>
                            <tr>
                                <td><?php echo $number++; ?></td>
                                <td><?php echo $data['nama_produk'];  ?></td>
                                <td><?php echo $data['nama_kategori'];  ?></td>
                                <td><?php echo $data['harga']; ?></td> 
                                <td><?php echo $data['stok'] == 'tersedia' ? 'Tersedia' : 'Habis'; ?></td>
                                <td>
                                    <a href="produk-detail.php?yoi=<?php echo$data['id']?>" class="btn btn-info"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                            <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>